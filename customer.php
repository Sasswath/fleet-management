<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Add Customer</h1>
        <a class="btn btn-secondary" href="view_customer.php">View Customers</a>
    </header>

    <form action="insert_customer.php" method="POST">
        <div class="input-group">
            <label>Customer Name</label>
            <input type="text" name="name" placeholder="Customer Name" required>
        </div>
        <div class="input-group">
            <label>Phone</label>
            <input type="text" name="phone" placeholder="Phone" required>
        </div>
        <div class="input-group">
            <label>City</label>
            <input type="text" name="city" placeholder="City" required>
        </div>

        <button class="btn" type="submit">Add Customer</button>
    </form>
</div>

<?php include 'footer.php'; ?>
