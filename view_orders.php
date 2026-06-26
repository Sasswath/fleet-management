<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Orders</h1>
        <a class="btn" href="orders.php">Place Order</a>
    </header>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT Orders.*, Customer.customer_name 
                        FROM Orders 
                        JOIN Customer ON Orders.customer_id = Customer.customer_id";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                    $status = htmlspecialchars($row['delivery_status']);
                    $statusStyle = ($status === 'Delivered') 
                        ? 'color: #10b981; background: rgba(16, 185, 129, 0.12); padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 0.82rem;' 
                        : 'color: #fbbf24; background: rgba(251, 191, 36, 0.12); padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 0.82rem;';
                    
                    echo "<tr>
                    <td>" . htmlspecialchars($row['order_id']) . "</td>
                    <td>" . htmlspecialchars($row['customer_name']) . "</td>
                    <td>" . htmlspecialchars($row['delivery_location']) . "</td>
                    <td><span style='{$statusStyle}'>{$status}</span></td>
                    <td>
                        <a class='action-btn edit' href='edit_orders.php?id=" . urlencode($row['order_id']) . "'>Edit</a>
                        <a class='action-btn delete' href='delete_orders.php?id=" . urlencode($row['order_id']) . "' onclick=\"return confirm('Are you sure you want to delete this order?');\">Delete</a>
                    </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
