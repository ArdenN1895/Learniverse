<?php
session_start();
require_once('../Loginform/db.php');

// Function to prevent brute force attacks
function checkLoginAttempts($ip) {
    $attempts_file = 'login_attempts.json';
    $max_attempts = 5;
    $lockout_time = 900; // 15 minutes
    
    $attempts = [];
    if (file_exists($attempts_file)) {
        $attempts = json_decode(file_get_contents($attempts_file), true);
    }
    
    // Clean up old attempts
    foreach ($attempts as $key => $data) {
        if (time() - $data['time'] > $lockout_time) {
            unset($attempts[$key]);
        }
    }
    
    if (isset($attempts[$ip])) {
        if ($attempts[$ip]['count'] >= $max_attempts && 
            time() - $attempts[$ip]['time'] < $lockout_time) {
            return false;
        }
    }
    
    return true;
}

// Function to record login attempt
function recordLoginAttempt($ip, $success) {
    $attempts_file = 'login_attempts.json';
    $attempts = [];
    
    if (file_exists($attempts_file)) {
        $attempts = json_decode(file_get_contents($attempts_file), true);
    }
    
    if ($success) {
        unset($attempts[$ip]);
    } else {
        if (!isset($attempts[$ip])) {
            $attempts[$ip] = ['count' => 0, 'time' => time()];
        }
        $attempts[$ip]['count']++;
        $attempts[$ip]['time'] = time();
    }
    
    file_put_contents($attempts_file, json_encode($attempts));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = $_SERVER['REMOTE_ADDR'];
    
    // Check if IP is locked out
    if (!checkLoginAttempts($ip)) {
        echo json_encode(['success' => false, 'message' => 'Too many login attempts. Please try again later.']);
        exit;
    }
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Prepare SQL statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, "SELECT id, password FROM admins WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $row['id'];
            
            recordLoginAttempt($ip, true);
            echo json_encode(['success' => true]);
            exit;
        }
    }
    
    // Record failed attempt
    recordLoginAttempt($ip, false);
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    exit;
}

// If not POST request or not logged in
header('Location: admin_login.php');
exit;
?> 