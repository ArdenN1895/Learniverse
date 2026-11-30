<?php
session_start();
require 'db.php';

function redirectWithAlert($message, $type = 'error', $location = 'index.php')
{
    $alert = [
        'message' => $message,
        'type' => $type
    ];
    $_SESSION['alert'] = $alert;
    header("Location: $location");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validate input
    if (empty($email) || empty($password)) {
        redirectWithAlert("Please fill in all fields");
    }

    // First check if it's an admin account
    $admin_stmt = $conn->prepare("SELECT id, password FROM admins WHERE email = ?");
    $admin_stmt->bind_param("s", $email);
    $admin_stmt->execute();
    $admin_result = $admin_stmt->get_result();

    if ($admin_result->num_rows == 1) {
        $admin = $admin_result->fetch_assoc();

        // Verify admin password
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: ../admin/admin_dashboard.php");
            exit();
        }
    }
    $admin_stmt->close();

    // If not admin, check regular user
    $user_stmt = $conn->prepare("SELECT id, password, first_name FROM users WHERE email = ?");
    $user_stmt->bind_param("s", $email);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();

    if ($user_result->num_rows == 1) {
        $user = $user_result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'];
            header("Location: ../homepage/home.php");
            exit();
        } else {
            redirectWithAlert("Invalid password. Please try again.");
        }
    } else {
        redirectWithAlert("Email not found. Please check your email or register.");
    }

    $user_stmt->close();
    $conn->close();
}
