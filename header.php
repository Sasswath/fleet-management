<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fleet Management System</title>
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const menus = document.querySelectorAll('.menu');
        
        menus.forEach(menu => {
            const btn = menu.querySelector('.menu-btn');
            
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                const isActive = menu.classList.contains('active');
                
                // Close all other dropdowns
                menus.forEach(m => m.classList.remove('active'));
                
                // Toggle the current one
                if (!isActive) {
                    menu.classList.add('active');
                }
            });
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', () => {
            menus.forEach(m => m.classList.remove('active'));
        });
    });
    </script>
</head>
<body>
<div class="wrapper">
    <header class="navbar">
        <a href="dashboard.php" class="brand">
            <span class="brand-text">Fleet System</span>
        </a>
        <nav class="menu-wrap">
            <div class="menu">
                <button class="menu-btn">Company <span class="arrow">▾</span></button>
                <div class="dropdown">
                    <a href="company.php">Add Company</a>
                    <a href="view_company.php">View Companies</a>
                </div>
            </div>
            <div class="menu">
                <button class="menu-btn">Customer <span class="arrow">▾</span></button>
                <div class="dropdown">
                    <a href="customer.php">Add Customer</a>
                    <a href="view_customer.php">View Customers</a>
                </div>
            </div>
            <div class="menu">
                <button class="menu-btn">Driver <span class="arrow">▾</span></button>
                <div class="dropdown">
                    <a href="driver.php">Add Driver</a>
                    <a href="view_driver.php">View Drivers</a>
                </div>
            </div>
            <div class="menu">
                <button class="menu-btn">Vehicle <span class="arrow">▾</span></button>
                <div class="dropdown">
                    <a href="vehicle.php">Add Vehicle</a>
                    <a href="view_vehicle.php">View Vehicles</a>
                </div>
            </div>
            <div class="menu">
                <button class="menu-btn">Orders <span class="arrow">▾</span></button>
                <div class="dropdown">
                    <a href="orders.php">Add Order</a>
                    <a href="view_orders.php">View Orders</a>
                </div>
            </div>
            <div class="menu">
                <button class="menu-btn">Reports <span class="arrow">▾</span></button>
                <div class="dropdown">
                    <a href="revenue.php">Revenue</a>
                </div>
            </div>
        </nav>
        <div class="right-group">
            <span class="user-badge">👤 <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            <a class="btn btn-logout" href="logout.php">Logout</a>
        </div>
    </header>
