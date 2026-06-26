<?php
include 'header.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM Customer WHERE customer_id=$id");
$row = $result->fetch_assoc();
?>

<div class="container">
    <header class="page-header">
        <h1>Update Customer</h1>
        <a class="btn btn-secondary" href="view_customer.php">Back to Customers</a>
    </header>

    <form action="update_customer.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['customer_id']); ?>">

        <div class="input-group">
            <label>Customer Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['customer_name']); ?>" required>
        </div>
        <div class="input-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($row['customer_ph']); ?>" required>
        </div>
        <div class="input-group">
            <label>City</label>
            <input type="text" name="city" value="<?php echo htmlspecialchars($row['customer_city']); ?>" required>
        </div>

        <button class="btn" type="submit">Update Customer</button>
    </form>
</div>

<?php include 'footer.php'; ?>