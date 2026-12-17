<?php require_once __DIR__ . '/../config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodRescue MY | SDG 9 Surplus Food Marketplace & Analytics</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Leaflet.js for Geolocation Mapping Services -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Chart.js for Surplus-Food & Waste Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar">
    <div class="container nav-flex">
        <a href="index.php" class="brand">🌱 FoodRescue <span>MY</span></a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="browse.php">Browse Surplus</a></li>
            <?php if (isset($_SESSION['user'])): ?>
                <?php if ($_SESSION['user']['role'] === 'merchant'): ?>
                    <li><a href="merchant-dashboard.php">Merchant Hub</a></li>
                    <li><a href="manage-listings.php">Listings</a></li>
                    <li><a href="sales-analytics.php">Sales</a></li>
                    <li><a href="waste-analytics.php">Waste Analytics</a></li>
                <?php else: ?>
                    <li><a href="cart.php">Cart (<?= array_sum($_SESSION['cart']) ?>)</a></li>
                    <li><a href="orders.php">My Reservations</a></li>
                <?php endif; ?>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="login.php?logout=1" class="btn-outline">Logout</a></li>
            <?php else: ?>
                <li><a href="cart.php">Cart (<?= array_sum($_SESSION['cart']) ?>)</a></li>
                <li><a href="login.php" class="btn-outline">Login</a></li>
                <li><a href="register.php" class="btn-primary">Join Now</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<main class="container main-content">