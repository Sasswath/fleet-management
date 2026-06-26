<?php include 'header.php'; ?>

<div class="container">
    <header class="page-header">
        <h1>Company Records</h1>
        <div>
            <a class="btn" href="company.php">Add Company</a>
        </div>
    </header>

    <form class="search-form" action="search_company.php" method="POST">
        <div class="input-group">
            <input type="text" name="search" placeholder="Search company name, email, or address...">
        </div>
        <button class="btn btn-secondary" type="submit">Search</button>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM Company");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                    <td>" . htmlspecialchars($row['company_id']) . "</td>
                    <td>" . htmlspecialchars($row['company_name']) . "</td>
                    <td>" . htmlspecialchars($row['company_ph']) . "</td>
                    <td>" . htmlspecialchars($row['company_email']) . "</td>
                    <td>
                        <a class='action-btn edit' href='edit_company.php?id=" . urlencode($row['company_id']) . "'>Edit</a>
                        <a class='action-btn delete' href='delete_company.php?id=" . urlencode($row['company_id']) . "' onclick=\"return confirm('Are you sure you want to delete this company?');\">Delete</a>
                    </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
