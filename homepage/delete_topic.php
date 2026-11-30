<?php
session_start();
require_once('../Loginform/db.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in to delete topics']);
    exit;
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['topicId'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Topic ID is required']);
    exit;
}

$topicId = (int)$data['topicId'];
$userId = $_SESSION['user_id'];

// Check if user owns the topic
$check_sql = "SELECT user_id FROM topics WHERE id = ?";
$stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($stmt, "i", $topicId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$topic = mysqli_fetch_assoc($result);

if (!$topic || $topic['user_id'] != $userId) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'You do not have permission to delete this topic']);
    exit;
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Delete associated quiz results first (to handle foreign key constraint)
    $delete_quiz_results = "DELETE FROM quiz_results WHERE topic_id = ?";
    $stmt = mysqli_prepare($conn, $delete_quiz_results);
    mysqli_stmt_bind_param($stmt, "i", $topicId);
    mysqli_stmt_execute($stmt);

    // Delete associated questions
    $delete_questions = "DELETE FROM questions WHERE topic_id = ?";
    $stmt = mysqli_prepare($conn, $delete_questions);
    mysqli_stmt_bind_param($stmt, "i", $topicId);
    mysqli_stmt_execute($stmt);

    // Delete the topic
    $delete_topic = "DELETE FROM topics WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $delete_topic);
    mysqli_stmt_bind_param($stmt, "ii", $topicId, $userId);
    mysqli_stmt_execute($stmt);

    // Commit transaction
    mysqli_commit($conn);
    echo json_encode(['success' => true, 'message' => 'Topic deleted successfully']);
} catch (Exception $e) {
    // Rollback on error
    mysqli_rollback($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error deleting topic: ' . $e->getMessage()]);
}

mysqli_close($conn);
