<?php
session_start();
require 'db.php';

function redirectWithAlert($message, $type = 'error', $showRegister = false)
{
    $alert = [
        'message' => $message,
        'type' => $type
    ];
    $_SESSION['alert'] = $alert;

    // If it's a registration error, redirect to show the register form
    if ($showRegister) {
        header("Location: index.php?form=register");
    } else {
        header("Location: index.php");
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = $_POST['first_name'] ?? '';
    $lastName = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validate input
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($confirmPassword)) {
        redirectWithAlert("Please fill in all fields", 'error', true);
    }

    if ($password !== $confirmPassword) {
        redirectWithAlert("Passwords don't match. Please try again.", 'error', true);
    }

    if (strlen($password) < 8) {
        redirectWithAlert("Password must be at least 8 characters long", 'error', true);
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        redirectWithAlert("This email is already registered.", 'error', true);
    }

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashedPassword);

    if ($stmt->execute()) {
        redirectWithAlert("Registration successful! You can login now.", "success", false);
    } else {
        redirectWithAlert("Registration failed. Please try again later.", 'error', true);
    }

    $stmt->close();
    $conn->close();
}
