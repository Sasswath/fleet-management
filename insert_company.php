<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

$sql = "INSERT INTO Company (company_name, company_ph, company_email, company_add)
VALUES ('$name', '$phone', '$email', '$address')";

if($conn->query($sql) === TRUE){
    header("Location: view_company.php");
} else {
    echo "Error: " . $conn->error;
}
?>
