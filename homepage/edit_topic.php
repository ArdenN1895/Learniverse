<?php
session_start();
require_once('../Loginform/db.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in to edit topics']);
    exit;
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['topicId']) || !isset($data['topicName'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$topicId = (int)$data['topicId'];
$topicName = trim($data['topicName']);
$userId = $_SESSION['user_id'];

// Validate topic name
if (empty($topicName)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Topic name cannot be empty']);
    exit;
}

// Check if user owns the topic
$check_sql = "SELECT user_id FROM topics WHERE id = ?";
$stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($stmt, "i", $topicId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$topic = mysqli_fetch_assoc($result);

if (!$topic || $topic['user_id'] != $userId) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'You do not have permission to edit this topic']);
    exit;
}

// Check if the new name already exists for this user
$check_duplicate = "SELECT id FROM topics WHERE title = ? AND user_id = ? AND id != ?";
$stmt = mysqli_prepare($conn, $check_duplicate);
mysqli_stmt_bind_param($stmt, "sii", $topicName, $userId, $topicId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'A topic with this name already exists']);
    exit;
}

// Update the topic
$update_sql = "UPDATE topics SET title = ? WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $update_sql);
mysqli_stmt_bind_param($stmt, "sii", $topicName, $topicId, $userId);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Topic updated successfully']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error updating topic']);
}

mysqli_close($conn);
?> 