<?php
include 'header.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM Orders WHERE order_id=$id");
$row = $result->fetch_assoc();
?>

<div class="container">
    <header class="page-header">
        <h1>Update Order</h1>
        <a class="btn btn-secondary" href="view_orders.php">Back to Orders</a>
    </header>

    <form action="update_orders.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['order_id']); ?>">

        <div class="input-group">
            <label>Select Customer</label>
            <select name="customer_id" required>
                <option value="">Select Customer</option>
                <?php
                $res = $conn->query("SELECT * FROM Customer");
                while ($cust = $res->fetch_assoc()) {
                    $selected = ($cust['customer_id'] == $row['customer_id']) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($cust['customer_id']) . "' $selected>" . htmlspecialchars($cust['customer_name']) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="input-group">
            <label>Delivery Location</label>
            <input type="text" name="location" value="<?php echo htmlspecialchars($row['delivery_location']); ?>" required>
        </div>
        <div class="input-group">
            <label>Delivery Status</label>
            <select name="status" required>
                <option value="Pending" <?php echo ($row['delivery_status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Delivered" <?php echo ($row['delivery_status'] === 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
            </select>
        </div>

        <button class="btn" type="submit">Update Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>