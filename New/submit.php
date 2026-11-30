<?php
session_start();
require '../Loginform/db.php'; // adjust path if needed

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['topic_id'], $data['score'], $data['total_questions'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

$user_id = $_SESSION['user_id'];
$topic_id = $data['topic_id'];
$score = $data['score'];
$total_questions = $data['total_questions'];

$stmt = $conn->prepare("INSERT INTO quiz_results (user_id, topic_id, score, total_questions, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("iiii", $user_id, $topic_id, $score, $total_questions);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Score saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

$stmt->close();
$conn->close();
