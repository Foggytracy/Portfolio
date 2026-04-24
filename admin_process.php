<?php
session_start();

$conn = new mysqli("localhost", "root", "", "attendance_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $conn->real_escape_string($_POST['username']);
$password = $conn->real_escape_string($_POST['password']);

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result && $result->num_rows == 1) {
    $_SESSION['admin'] = $username;
    header("Location: admin_dashboard.php");
    exit;
} else {
    header("Location: admin_login.php?error=1");
    exit;
}
?>