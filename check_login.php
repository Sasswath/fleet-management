<?php
session_start();
include 'db.php';

$user = isset($_POST['username']) ? $_POST['username'] : '';
$pass = isset($_POST['password']) ? $_POST['password'] : '';

$user_esc = $conn->real_escape_string($user);
$pass_esc = $conn->real_escape_string($pass);

$res = $conn->query("SELECT * FROM users WHERE username='$user_esc' AND password='$pass_esc'");

if ($res && $res->num_rows > 0) {
    $_SESSION['user'] = $user;
    header("Location: dashboard.php");
} else {
    header("Location: login.php?error=1");
}
exit();
?>
