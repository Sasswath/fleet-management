<?php
include 'db.php';

$name=$_POST['name'];
$phone=$_POST['phone'];
$city=$_POST['city'];

$conn->query("INSERT INTO Customer (customer_name, customer_ph, customer_city)
VALUES ('$name','$phone','$city')");

header("Location: view_customer.php");
?>
