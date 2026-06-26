<?php
include 'db.php';

$id = intval($_POST['id']);
$company_id = intval($_POST['company_id']);
$driver_name = $conn->real_escape_string(trim($_POST['driver_name']));
$driver_ph = $conn->real_escape_string(trim($_POST['driver_ph']));
$licence_no = $conn->real_escape_string(trim($_POST['licence_no']));

$sql = "UPDATE driver SET company_id=$company_id, driver_name='$driver_name', driver_ph='$driver_ph', licence_no='$licence_no' WHERE driver_id=$id";
$conn->query($sql);
header('Location: view_driver.php');
exit;
?>