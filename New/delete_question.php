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

$data = json_decode(file_get_contents('php://input'), true);
$question_id = $data['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$question_id) {
    echo json_encode(['success' => false, 'message' => 'Missing question id']);
    exit();
}

$stmt = $conn->prepare("DELETE FROM questions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $question_id, $user_id);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'DB error: ' . $stmt->error]);
}
$stmt->close(); 