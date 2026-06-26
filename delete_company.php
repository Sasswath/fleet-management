<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("DELETE FROM Company WHERE company_id=$id");

header("Location: view_company.php");
?>
