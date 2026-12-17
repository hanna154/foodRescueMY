<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'foodrescue_my';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper: Calculate Discount Percentage
function calcDiscount($orig, $disc) {
    if ($orig <= 0) return 0;
    return round((($orig - $disc) / $orig) * 100);
}

// Helper: Estimate CO2e saved (1 kg food rescued ≈ 2.5 kg CO2e prevented)
function calcCO2($weight_kg) {
    return round($weight_kg * 2.5, 2);
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>