<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("DELETE FROM Customer WHERE customer_id=$id");

header("Location: view_customer.php");
?>