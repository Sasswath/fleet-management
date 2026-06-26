<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Add Driver</h1>
        <a class="btn btn-secondary" href="view_driver.php">View Drivers</a>
    </header>

    <form action="insert_driver.php" method="POST">
        <div class="input-group">
            <label>Select Company</label>
            <select name="company_id" required>
                <option value="">Select company</option>
                <?php
                $res = $conn->query("SELECT company_id, company_name FROM Company");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['company_id']}'>" . htmlspecialchars($row['company_name']) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="input-group">
            <label>Driver Name</label>
            <input type="text" name="driver_name" placeholder="Driver Name" required>
        </div>
        <div class="input-group">
            <label>Driver Phone</label>
            <input type="text" name="driver_ph" placeholder="Driver Phone" required>
        </div>
        <div class="input-group">
            <label>Licence Number</label>
            <input type="text" name="licence_no" placeholder="Licence Number" required>
        </div>
        <button class="btn" type="submit">Add Driver</button>
    </form>
</div>

<?php include 'footer.php'; ?>