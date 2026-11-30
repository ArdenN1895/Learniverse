<?php
session_start();
require '../Loginform/db.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $topicTitle = $data['topicName'] ?? '';
    $userId = $_SESSION['user_id'];

    if (empty($topicTitle)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Topic title cannot be empty']);
        exit();
    }

    // Check if topic name already exists for this user
    $check_duplicate = $conn->prepare("SELECT id FROM topics WHERE title = ? AND user_id = ?");
    if (!$check_duplicate) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error preparing duplicate check: ' . $conn->error
        ]);
        exit();
    }

    $check_duplicate->bind_param("si", $topicTitle, $userId);
    $check_duplicate->execute();
    $result = $check_duplicate->get_result();

    if ($result->num_rows > 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'The topic name is already exists']);
        $check_duplicate->close();
        exit();
    }
    $check_duplicate->close();

    // Insert the new topic
    $stmt = $conn->prepare("INSERT INTO topics (user_id, title) VALUES (?, ?)");
    if (!$stmt) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error preparing statement: ' . $conn->error
        ]);
        exit();
    }

    $stmt->bind_param("is", $userId, $topicTitle);

    if ($stmt->execute()) {
        $new_id = $stmt->insert_id;
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Topic created successfully', 'topic_id' => $new_id]);
    } else {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error creating topic: ' . $stmt->error
        ]);
    }

    $stmt->close();
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
