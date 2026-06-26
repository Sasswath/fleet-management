<?php
include 'db.php';

$customer_id=$_POST['customer_id'];
$location=$_POST['location'];

$conn->query("INSERT INTO Orders (customer_id, delivery_location, delivery_status)
VALUES ('$customer_id','$location','Pending')");

header("Location: view_orders.php");
?>
