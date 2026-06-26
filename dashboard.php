<?php
include 'header.php';

$counts = [
    'companies' => $conn->query("SELECT COUNT(*) AS n FROM Company")->fetch_assoc()['n'],
    'customers' => $conn->query("SELECT COUNT(*) AS n FROM Customer")->fetch_assoc()['n'],
    'orders' => $conn->query("SELECT COUNT(*) AS n FROM Orders")->fetch_assoc()['n'],
    'vehicles' => $conn->query("SELECT COUNT(*) AS n FROM Vehicle")->fetch_assoc()['n'],
    'drivers' => $conn->query("SELECT COUNT(*) AS n FROM driver")->fetch_assoc()['n'],
];
?>

<section class="dashboard-top">
    <div class="dashboard-intro">
        <h1>Dashboard</h1>
        <p>Track your fleet in real time. Click any menu to manage the data.</p>
    </div>
    <div class="overview-cards">
        <article class="card">
            <h3>Companies</h3>
            <p><?php echo $counts['companies']; ?></p>
        </article>
        <article class="card">
            <h3>Customers</h3>
            <p><?php echo $counts['customers']; ?></p>
        </article>
        <article class="card">
            <h3>Orders</h3>
            <p><?php echo $counts['orders']; ?></p>
        </article>
        <article class="card">
            <h3>Vehicles</h3>
            <p><?php echo $counts['vehicles']; ?></p>
        </article>
        <article class="card">
            <h3>Drivers</h3>
            <p><?php echo $counts['drivers']; ?></p>
        </article>
        <article class="card revenue-card">
            <h3>Revenue</h3>
            <p><a href="revenue.php">View Report ➔</a></p>
        </article>
    </div>
</section>

<section class="services-card">
    <h2>About Our System</h2>
    <p class="info-text">
        Welcome to Fleet Systems, a comprehensive enterprise resource planner built for logistics coordination and transportation optimization. 
        We help businesses streamline operations by integrating customer accounts, vehicle logs, driver schedules, and client orders into a single, unified database dashboard. 
        Our goal is to assist you in tracking delivery statuses, maximizing vehicle capacity, and monitoring daily revenues to drive growth and efficiency.
    </p>
    
    <h3 style="margin-top: 24px; margin-bottom: 12px; font-family: 'Outfit', sans-serif; font-size: 1.15rem; color: var(--text-main);">Core Features</h3>
    <ul>
        <li>Quick customer accounts and order placement.</li>
        <li>Vehicle capacity monitoring and automated dispatch logging.</li>
        <li>Driver profile management and company link logs.</li>
        <li>Interactive order assignment and shipment status pipelines.</li>
        <li>Automated metrics reports and daily billing charts.</li>
    </ul>
</section>

<?php include 'footer.php'; ?>
