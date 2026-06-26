<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Place Order</h1>
        <a class="btn btn-secondary" href="view_orders.php">View Orders</a>
    </header>

    <form action="insert_order.php" method="POST">
        <div class="input-group">
            <label>Select Customer</label>
            <select name="customer_id" required>
                <option value="">Select Customer</option>
                <?php
                $res = $conn->query("SELECT * FROM Customer");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($row['customer_id']) . "'>" . htmlspecialchars($row['customer_name']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="input-group">
            <label>Delivery Location</label>
            <input type="text" name="location" placeholder="Delivery Location (e.g., Street Address, City)" required>
        </div>

        <button class="btn" type="submit">Place Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>
