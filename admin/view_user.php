<?php
session_start();
require_once('../Loginform/db.php');

// Check admin authentication
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || !isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// Verify CSRF token
if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid CSRF token']);
    exit;
}

// Validate user ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user ID']);
    exit;
}

$user_id = (int)$_GET['id'];

// Prepare and execute query with joins to get all user information
$query = "SELECT 
            u.*,
            COUNT(DISTINCT t.id) as total_topics,
            COUNT(DISTINCT q.id) as total_questions,
            GROUP_CONCAT(DISTINCT t.title) as topic_titles,
            GROUP_CONCAT(DISTINCT q.question_text) as questions
          FROM users u
          LEFT JOIN topics t ON u.id = t.user_id
          LEFT JOIN questions q ON u.id = q.user_id
          WHERE u.id = ?
          GROUP BY u.id";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {
    // Clean and format the data
    $response = [
        'id' => $user['id'],
        'firstname' => htmlspecialchars($user['first_name']),
        'lastname' => htmlspecialchars($user['last_name']),
        'email' => htmlspecialchars($user['email']),
        'created_at' => date('Y-m-d H:i', strtotime($user['created_at'])),
        'total_topics' => (int)$user['total_topics'],
        'total_questions' => (int)$user['total_questions'],
        'topics' => $user['topic_titles'] ? array_map('htmlspecialchars', explode(',', $user['topic_titles'])) : [],
        'questions' => $user['questions'] ? array_map('htmlspecialchars', explode(',', $user['questions'])) : []
    ];
    
    echo json_encode($response);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'User not found']);
}

mysqli_close($conn);
?> 