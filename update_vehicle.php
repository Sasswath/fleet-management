<?php
include 'db.php';

$id=$_POST['id'];
$company_id=$_POST['company_id'];
$type=$_POST['type'];
$manufacturer_year=$_POST['manufacturer_year'];
$license_plate=$_POST['license_plate'];

$sql="UPDATE Vehicle 
SET company_id='$company_id',
type='$type',
manufacturer_year='$manufacturer_year',
license_plate='$license_plate'
WHERE vehicle_id=$id";

$conn->query($sql);

header("Location: view_vehicle.php");
?>