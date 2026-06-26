<?php
include 'header.php';

// application processing logic: revenue report and billing summary
$baseFare = 500; // per order

$totalOrdersRs = $conn->query("SELECT COUNT(*) as total FROM Orders");
$totalOrders = $totalOrdersRs->fetch_assoc()['total'];

$deliveredRs = $conn->query("SELECT COUNT(*) as delivered FROM Orders WHERE delivery_status = 'Delivered'");
$deliveredOrders = $deliveredRs->fetch_assoc()['delivered'];

$pendingRs = $conn->query("SELECT COUNT(*) as pending FROM Orders WHERE delivery_status = 'Pending'");
$pendingOrders = $pendingRs->fetch_assoc()['pending'];

$totalRevenue = $deliveredOrders * $baseFare;
$averageOrderValue = $deliveredOrders > 0 ? round($totalRevenue / $deliveredOrders, 2) : 0;

$customerRs = $conn->query("SELECT COUNT(*) as total_customers FROM Customer");
$totalCustomers = $customerRs->fetch_assoc()['total_customers'];
?>

<div class="container">
    <header class="page-header">
        <h1>Revenue Dashboard</h1>
        <a class="btn btn-secondary" href="dashboard.php">Dashboard</a>
    </header>

    <div class="stats-grid">
        <div class="card">
            <h3>Total Orders</h3>
            <p><?php echo htmlspecialchars($totalOrders); ?></p>
        </div>
        <div class="card">
            <h3>Delivered Orders</h3>
            <p><?php echo htmlspecialchars($deliveredOrders); ?></p>
        </div>
        <div class="card">
            <h3>Pending Orders</h3>
            <p><?php echo htmlspecialchars($pendingOrders); ?></p>
        </div>
        <div class="card">
            <h3>Total Customers</h3>
            <p><?php echo htmlspecialchars($totalCustomers); ?></p>
        </div>
    </div>

    <div class="report-summary-text">
        <p><strong>Base Fare per Delivered Order:</strong> ₹<?php echo number_format($baseFare, 2); ?></p>
        <p><strong>Total Revenue (Delivered Orders):</strong> ₹<?php echo number_format($totalRevenue, 2); ?></p>
        <p><strong>Average Value per Delivered Order:</strong> ₹<?php echo number_format($averageOrderValue, 2); ?></p>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Metric</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Orders</td>
                    <td><?php echo htmlspecialchars($totalOrders); ?></td>
                </tr>
                <tr>
                    <td>Delivered Orders</td>
                    <td><?php echo htmlspecialchars($deliveredOrders); ?></td>
                </tr>
                <tr>
                    <td>Pending Orders</td>
                    <td><?php echo htmlspecialchars($pendingOrders); ?></td>
                </tr>
                <tr>
                    <td>Total Revenue</td>
                    <td>₹<?php echo number_format($totalRevenue, 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
