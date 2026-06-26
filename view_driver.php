<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Drivers</h1>
        <a class="btn" href="driver.php">Add Driver</a>
    </header>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Company</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Licence</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT d.*, c.company_name FROM driver d LEFT JOIN Company c ON d.company_id=c.company_id";
                $res = $conn->query($sql);
                while ($row = $res->fetch_assoc()) {
                    echo "<tr>
                    <td>" . htmlspecialchars($row['driver_id']) . "</td>
                    <td>" . htmlspecialchars($row['company_name']) . "</td>
                    <td>" . htmlspecialchars($row['driver_name']) . "</td>
                    <td>" . htmlspecialchars($row['driver_ph']) . "</td>
                    <td>" . htmlspecialchars($row['licence_no']) . "</td>
                    <td>
                        <a class='action-btn edit' href='edit_driver.php?id=" . urlencode($row['driver_id']) . "'>Edit</a>
                        <a class='action-btn delete' href='delete_driver.php?id=" . urlencode($row['driver_id']) . "' onclick=\"return confirm('Are you sure you want to delete this driver?');\">Delete</a>
                    </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>