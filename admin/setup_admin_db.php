<?php
require_once('../Loginform/db.php');

// Create admin table
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    // Insert default admin if not exists
    $admin_email = 'admin@gmail.com';
    $admin_password = password_hash('Admin123', PASSWORD_DEFAULT);
    
    $check_sql = "SELECT id FROM admins WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, "s", $admin_email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 0) {
        $insert_sql = "INSERT INTO admins (email, password) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($stmt, "ss", $admin_email, $admin_password);
        mysqli_stmt_execute($stmt);
        echo "Default admin account created successfully\n";
    }
    
    echo "Admin table setup completed successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

mysqli_close($conn);
?> 