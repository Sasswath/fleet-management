<?php
include 'db.php';

$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";

if($conn->query($sql)){
    header("Location: login.php");
} else {
    echo "Registration failed";
}
?>