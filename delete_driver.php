<?php
include 'db.php';
$id = intval($_GET['id']);
$conn->query("DELETE FROM driver WHERE driver_id=$id");
header('Location: view_driver.php');
exit;
?>