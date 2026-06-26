<?php
include 'header.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM Company WHERE company_id=$id");
$row = $result->fetch_assoc();
?>

<div class="container">
    <header class="page-header">
        <h1>Update Company</h1>
        <a class="btn btn-secondary" href="view_company.php">Back to Companies</a>
    </header>

    <form action="update_company.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['company_id']); ?>">

        <div class="input-group">
            <label>Company Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['company_name']); ?>" required>
        </div>
        <div class="input-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($row['company_ph']); ?>" required>
        </div>
        <div class="input-group">
            <label>Email</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($row['company_email']); ?>" required>
        </div>
        <div class="input-group">
            <label>Address</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($row['company_add']); ?>" required>
        </div>

        <button class="btn" type="submit">Update Company</button>
    </form>
</div>

<?php include 'footer.php'; ?>
