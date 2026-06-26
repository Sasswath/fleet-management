<?php
include 'db.php';

$id=$_POST['id'];
$name=$_POST['name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$address=$_POST['address'];

$sql="UPDATE Company 
SET company_name='$name',
company_ph='$phone',
company_email='$email',
company_add='$address'
WHERE company_id=$id";

$conn->query($sql);

header("Location: view_company.php");
?>
