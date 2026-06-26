<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = isset($_POST['company_id']) ? intval($_POST['company_id']) : 0;
    $type = isset($_POST['type']) ? $conn->real_escape_string(trim($_POST['type'])) : '';
    $manufacturer_year = isset($_POST['manufacturer_year']) ? intval($_POST['manufacturer_year']) : 0;
    $license_plate = isset($_POST['license_plate']) ? $conn->real_escape_string(trim($_POST['license_plate'])) : '';

    $columnMap = [
        'type' => null,
        'manufacturer_year' => null,
        'license_plate' => null,
    ];

    $result = $conn->query("SHOW COLUMNS FROM Vehicle");
    while ($col = $result->fetch_assoc()) {
        if ($col['Field'] === 'type' || $col['Field'] === 'vehicle_type') {
            $columnMap['type'] = $col['Field'];
        }
        if ($col['Field'] === 'manufacturer_year' || $col['Field'] === 'year' || $col['Field'] === 'vehicle_year') {
            $columnMap['manufacturer_year'] = $col['Field'];
        }
        if ($col['Field'] === 'license_plate' || $col['Field'] === 'license' || $col['Field'] === 'vehicle_license') {
            $columnMap['license_plate'] = $col['Field'];
        }
    }

    if (!$columnMap['type'] || !$columnMap['manufacturer_year'] || !$columnMap['license_plate']) {
        echo '<div style="margin:20px; padding:20px; color:#b91c1c; background:#fee2e2; border-radius:8px;">Vehicle table missing required columns (type/manufacturer_year/license_plate). Please update schema.</div>';
        exit;
    }

    if ($company_id > 0 && $type !== '' && $manufacturer_year > 0 && $license_plate !== '') {
        $sql = "INSERT INTO Vehicle (company_id, `{$columnMap['type']}`, `{$columnMap['manufacturer_year']}`, `{$columnMap['license_plate']}`) VALUES ($company_id, '$type', $manufacturer_year, '$license_plate')";
        if ($conn->query($sql) === TRUE) {
            header('Location: view_vehicle.php');
            exit;
        } else {
            echo '<div style="margin:20px; padding:20px; color:#b91c1c; background:#fee2e2; border-radius:8px;">Error adding vehicle: ' . $conn->error . '</div>';
        }
    } else {
        echo '<div style="margin:20px; padding:20px; color:#b91c1c; background:#fee2e2; border-radius:8px;">Please select a company, type, manufacturer year, and license plate.</div>';
    }
} else {
    header('Location: vehicle.php');
    exit;
}
?>