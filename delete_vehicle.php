<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("DELETE FROM Vehicle WHERE vehicle_id=$id");

header("Location: view_vehicle.php");
?>