<?php
$host = "localhost";
$user = "root"; // change if needed
$pass = "";     // change if you set a password
$dbname = "studentreviewerdb"; // replace with your DB name

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
