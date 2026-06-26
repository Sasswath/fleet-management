<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Customers</h1>
        <a class="btn" href="customer.php">Add Customer</a>
    </header>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM Customer");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                    <td>" . htmlspecialchars($row['customer_id']) . "</td>
                    <td>" . htmlspecialchars($row['customer_name']) . "</td>
                    <td>" . htmlspecialchars($row['customer_ph']) . "</td>
                    <td>" . htmlspecialchars($row['customer_city']) . "</td>
                    <td>
                        <a class='action-btn edit' href='edit_customer.php?id=" . urlencode($row['customer_id']) . "'>Edit</a>
                        <a class='action-btn delete' href='delete_customer.php?id=" . urlencode($row['customer_id']) . "' onclick=\"return confirm('Are you sure you want to delete this customer?');\">Delete</a>
                    </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
