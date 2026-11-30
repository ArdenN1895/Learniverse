<?php
session_start();
require '../Loginform/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit();
}

$topic_id = $data['topic_id'] ?? null;
$questions = $data['questions'] ?? [];
$is_update = $data['is_update'] ?? false;
$question_id = $data['question_id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$topic_id || empty($questions) || !$user_id) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

try {
    if ($is_update && $question_id) {
        // Update existing question
        $question = $questions[0]; // We're updating one question at a time
        $question_text = $question['question'];
        
        // Format answer_text based on question type
        if ($question['type'] === 'mcq') {
            $answer_text = json_encode([
                'choices' => $question['choices'],
                'correct' => $question['correct']
            ]);
        } else if ($question['type'] === 'id') {
            $answer_text = $question['correct'];
        } else if ($question['type'] === 'tf') {
            $answer_text = $question['choices'][$question['correct']];
        }
        
        $stmt = $conn->prepare("UPDATE questions SET question_text = ?, answer_text = ? WHERE id = ? AND topic_id = ?");
        $stmt->bind_param("ssii", $question_text, $answer_text, $question_id, $topic_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Question updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update question']);
        }
    } else {
        // Insert new questions
        $stmt = $conn->prepare("INSERT INTO questions (user_id, topic_id, question_text, answer_text) VALUES (?, ?, ?, ?)");
        
        foreach ($questions as $question) {
            $question_text = $question['question'];
            $answer_text = '';
            
            if ($question['type'] === 'mcq') {
                $answer_text = json_encode([
                    'choices' => $question['choices'],
                    'correct' => $question['correct']
                ]);
            } else if ($question['type'] === 'id') {
                $answer_text = $question['correct'];
            } else if ($question['type'] === 'tf') {
                $answer_text = $question['choices'][$question['correct']];
            }
            
            $stmt->bind_param("iiss", $user_id, $topic_id, $question_text, $answer_text);
            $stmt->execute();
        }
        
        echo json_encode(['success' => true, 'message' => 'Questions saved successfully']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn->close();
?> 