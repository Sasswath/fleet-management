<?php
include 'header.php';

$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM driver WHERE driver_id=$id");
$row = $res->fetch_assoc();
?>

<div class="container">
    <header class="page-header">
        <h1>Update Driver</h1>
        <a class="btn btn-secondary" href="view_driver.php">Back to Drivers</a>
    </header>

    <form action="update_driver.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['driver_id']); ?>">
        
        <div class="input-group">
            <label>Select Company</label>
            <select name="company_id" required>
                <option value="">Select company</option>
                <?php
                $companies = $conn->query("SELECT company_id, company_name FROM Company");
                while ($c = $companies->fetch_assoc()) {
                    $sel = ($c['company_id'] == $row['company_id']) ? 'selected' : '';
                    echo "<option value='{$c['company_id']}' $sel>" . htmlspecialchars($c['company_name']) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="input-group">
            <label>Driver Name</label>
            <input type="text" name="driver_name" value="<?php echo htmlspecialchars($row['driver_name']); ?>" required>
        </div>
        <div class="input-group">
            <label>Driver Phone</label>
            <input type="text" name="driver_ph" value="<?php echo htmlspecialchars($row['driver_ph']); ?>" required>
        </div>
        <div class="input-group">
            <label>Licence Number</label>
            <input type="text" name="licence_no" value="<?php echo htmlspecialchars($row['licence_no']); ?>" required>
        </div>
        <button class="btn" type="submit">Update Driver</button>
    </form>
</div>

<?php include 'footer.php'; ?>