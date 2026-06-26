<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Vehicles</h1>
        <a class="btn" href="vehicle.php">Add Vehicle</a>
    </header>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Company</th>
                    <th>Type</th>
                    <th>Year</th>
                    <th>License Plate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT Vehicle.*, Company.company_name 
                        FROM Vehicle 
                        JOIN Company ON Vehicle.company_id=Company.company_id";
                $res = $conn->query($sql);
                while ($row = $res->fetch_assoc()) {
                    echo "<tr>
                    <td>" . htmlspecialchars($row['vehicle_id']) . "</td>
                    <td>" . htmlspecialchars($row['company_name']) . "</td>
                    <td>" . htmlspecialchars($row['type']) . "</td>
                    <td>" . htmlspecialchars($row['manufacturer_year']) . "</td>
                    <td>" . htmlspecialchars($row['license_plate']) . "</td>
                    <td>
                        <a class='action-btn edit' href='edit_vehicle.php?id=" . urlencode($row['vehicle_id']) . "'>Edit</a>
                        <a class='action-btn delete' href='delete_vehicle.php?id=" . urlencode($row['vehicle_id']) . "' onclick=\"return confirm('Are you sure you want to delete this vehicle?');\">Delete</a>
                    </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
