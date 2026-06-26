<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("DELETE FROM Orders WHERE order_id=$id");

header("Location: view_orders.php");
?>