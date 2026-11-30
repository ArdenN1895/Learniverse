<?php
session_start();
require '../Loginform/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$topic_id = $_GET['topic_id'] ?? null;
if (!$topic_id) {
    echo json_encode(['success' => false, 'message' => 'Missing topic_id']);
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, question_text, answer_text FROM questions WHERE topic_id = ? AND user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("ii", $topic_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($row = $result->fetch_assoc()) {
    $type = 'id';
    $answer = $row['answer_text'];
    // Try to detect MCQ by checking if answer_text is JSON
    $decoded = json_decode($row['answer_text'], true);
    if (is_array($decoded) && isset($decoded['choices'])) {
        $type = 'mcq';
        $answer = $decoded;
    } else if (strtolower($row['answer_text']) === 'true' || strtolower($row['answer_text']) === 'false') {
        $type = 'tf';
    }
    $questions[] = [
        'id' => $row['id'],
        'question_text' => $row['question_text'],
        'answer_text' => $answer,
        'type' => $type
    ];
}

$stmt->close();
echo json_encode(['success' => true, 'questions' => $questions]); 