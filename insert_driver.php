<?php
include 'db.php';

$company_id = isset($_POST['company_id']) ? intval($_POST['company_id']) : 0;
$driver_name = isset($_POST['driver_name']) ? $conn->real_escape_string(trim($_POST['driver_name'])) : '';
$driver_ph = isset($_POST['driver_ph']) ? $conn->real_escape_string(trim($_POST['driver_ph'])) : '';
$licence_no = isset($_POST['licence_no']) ? $conn->real_escape_string(trim($_POST['licence_no'])) : '';

if ($company_id > 0 && $driver_name !== '' && $driver_ph !== '' && $licence_no !== '') {
    $sql = "INSERT INTO driver (company_id, driver_name, driver_ph, licence_no) VALUES ($company_id, '$driver_name', '$driver_ph', '$licence_no')";
    if ($conn->query($sql)) {
        header('Location: view_driver.php');
        exit;
    } else {
        echo '<div style="margin:20px; padding:14px; color:#b91c1c; background:#fee2e2; border-radius:8px;">'. $conn->error .'</div>';
    }
} else {
    echo '<div style="margin:20px; padding:14px; color:#b91c1c; background:#fee2e2; border-radius:8px;">Please fill in all driver fields.</div>';
}
?>