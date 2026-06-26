<?php
include 'header.php';

$search = isset($_POST['search']) ? $conn->real_escape_string($_POST['search']) : '';
$result = $conn->query("SELECT * FROM Company WHERE company_name LIKE '%$search%'");
?>

<div class="container">
    <header class="page-header">
        <h1>Search Results</h1>
        <a class="btn btn-secondary" href="view_company.php">Back to Companies</a>
    </header>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                        <td>" . htmlspecialchars($row['company_name']) . "</td>
                        <td>" . htmlspecialchars($row['company_ph']) . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='2' style='text-align: center; color: var(--text-muted);'>No companies found matching '" . htmlspecialchars($search) . "'</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
