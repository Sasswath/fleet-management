<?php
include 'db.php';

$id=$_POST['id'];
$customer_id=$_POST['customer_id'];
$location=$_POST['location'];
$status=$_POST['status'];

$sql="UPDATE Orders 
SET customer_id='$customer_id',
delivery_location='$location',
delivery_status='$status'
WHERE order_id=$id";

$conn->query($sql);

header("Location: view_orders.php");
?>