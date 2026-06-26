<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Add Company</h1>
        <a class="btn btn-secondary" href="view_company.php">View Companies</a>
    </header>

    <form action="insert_company.php" method="POST">
        <div class="input-group">
            <input type="text" name="name" placeholder="Company Name" required>
        </div>
        <div class="input-group">
            <input type="text" name="phone" placeholder="Phone" required>
        </div>
        <div class="input-group">
            <input type="text" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
            <input type="text" name="address" placeholder="Address" required>
        </div>

        <button class="btn" type="submit">Add Company</button>
    </form>
</div>

<?php include 'footer.php'; ?>
