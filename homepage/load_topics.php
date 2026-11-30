<?php
session_start();
require '../Loginform/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$userId = $_SESSION['user_id'];

// Get topics for the current user
$stmt = $conn->prepare("SELECT id, title FROM topics WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$topics = [];
while ($row = $result->fetch_assoc()) {
    $topics[] = [
        'id' => $row['id'],
        'title' => $row['title']
    ];
}

header('Content-Type: application/json');
echo json_encode(['success' => true, 'topics' => $topics]);

$stmt->close();
