 <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../Loginform/login.php');
        exit();
    }

    include_once '../Loginform/db.php';
    ?>