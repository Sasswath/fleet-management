<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Add Vehicle</h1>
        <a class="btn btn-secondary" href="view_vehicle.php">View Vehicles</a>
    </header>

    <form action="insert_vehicle.php" method="POST">
        <div class="input-group">
            <label>Select Company</label>
            <select name="company_id" required>
                <option value="">Select company</option>
                <?php
                $res = $conn->query("SELECT * FROM Company");
                while($row = $res->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($row['company_id']) . "'>" . htmlspecialchars($row['company_name']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="input-group">
            <label>Vehicle Type</label>
            <input type="text" name="type" placeholder="Type (e.g., Truck, Cargo Van, SUV)" required>
        </div>
        <div class="input-group">
            <label>Manufacturer Year</label>
            <input type="number" name="manufacturer_year" placeholder="Manufacturer Year" required min="1900" max="2100">
        </div>
        <div class="input-group">
            <label>License Plate</label>
            <input type="text" name="license_plate" placeholder="License Plate" required>
        </div>

        <button class="btn" type="submit">Add Vehicle</button>
    </form>
</div>

<?php include 'footer.php'; ?>
