<?php
include 'db.php';

$id=$_POST['id'];
$name=$_POST['name'];
$phone=$_POST['phone'];
$city=$_POST['city'];

$sql="UPDATE Customer 
SET customer_name='$name',
customer_ph='$phone',
customer_city='$city'
WHERE customer_id=$id";

$conn->query($sql);

header("Location: view_customer.php");
?>