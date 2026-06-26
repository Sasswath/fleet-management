<?php
include 'header.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM Vehicle WHERE vehicle_id=$id");
$row = $result->fetch_assoc();
?>

<div class="container">
    <header class="page-header">
        <h1>Update Vehicle</h1>
        <a class="btn btn-secondary" href="view_vehicle.php">Back to Vehicles</a>
    </header>

    <form action="update_vehicle.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['vehicle_id']); ?>">

        <div class="input-group">
            <label>Select Company</label>
            <select name="company_id" required>
                <option value="">Select Company</option>
                <?php
                $res = $conn->query("SELECT * FROM Company");
                while ($comp = $res->fetch_assoc()) {
                    $selected = ($comp['company_id'] == $row['company_id']) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($comp['company_id']) . "' $selected>" . htmlspecialchars($comp['company_name']) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="input-group">
            <label>Vehicle Type</label>
            <input type="text" name="type" value="<?php echo htmlspecialchars($row['type']); ?>" required>
        </div>
        <div class="input-group">
            <label>Manufacturer Year</label>
            <input type="number" name="manufacturer_year" value="<?php echo htmlspecialchars($row['manufacturer_year']); ?>" required min="1900" max="2100">
        </div>
        <div class="input-group">
            <label>License Plate</label>
            <input type="text" name="license_plate" value="<?php echo htmlspecialchars($row['license_plate']); ?>" required>
        </div>

        <button class="btn" type="submit">Update Vehicle</button>
    </form>
</div>

<?php include 'footer.php'; ?>