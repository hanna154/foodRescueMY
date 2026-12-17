<?php include 'includes/header.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'merchant') {
    header("Location: login.php"); exit;
}
$mid = (int)$_SESSION['user']['id'];

$activeCount = $pdo->query("SELECT COUNT(*) FROM food_listings WHERE merchant_id = $mid AND quantity > 0")->fetchColumn();

// 1. Kira terus daripada transaksi tempahan Customer (order_items)
$orderStats = $pdo->query("
    SELECT 
        COALESCE(SUM(f.weight_kg * oi.quantity), 0) AS rescued,
        COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS rev
    FROM order_items oi
    JOIN food_listings f ON oi.food_id = f.id
    WHERE f.merchant_id = $mid
")->fetch();

// 2. Ambil rekod dari waste_logs
$logStats = $pdo->query("
    SELECT 
        COALESCE(SUM(rescued_kg), 0) AS rescued,
        COALESCE(SUM(unsold_waste_kg), 0) AS waste,
        COALESCE(SUM(revenue_recovered), 0) AS rev
    FROM waste_logs
    WHERE merchant_id = $mid
")->fetch();

$stats = [
    'rescued' => max((float)$orderStats['rescued'], (float)$logStats['rescued']),
    'waste'   => (float)$logStats['waste'],
    'rev'     => max((float)$orderStats['rev'], (float)$logStats['rev']),
];

$diversionRate = ($stats['rescued'] + $stats['waste']) > 0 ? round(($stats['rescued'] / ($stats['rescued'] + $stats['waste'])) * 100, 1) : 0;

// Senarai tempahan Customer yang membeli menu milik Merchant ini
$ordersStmt = $pdo->prepare("
    SELECT 
        o.order_code,
        o.payment_method,
        o.created_at,
        u.full_name AS customer_name,
        f.title AS food_title,
        oi.quantity,
        (oi.unit_price * oi.quantity) AS subtotal
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN food_listings f ON oi.food_id = f.id
    JOIN users u ON o.user_id = u.id
    WHERE f.merchant_id = ?
    ORDER BY o.created_at DESC
");
$ordersStmt->execute([$mid]);
$incomingOrders = $ordersStmt->fetchAll();
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;">
    <div>
        <h2>🏪 <?= htmlspecialchars($_SESSION['user']['business_name']) ?></h2>
        <p style="color:#64748b;">Surplus-Food Operations & SDG 9 Sustainability Command Center</p>
    </div>
    <a href="add-food.php" class="btn-primary">+ Post Surplus Food</a>
</div>

<div class="grid-4">
    <div class="stat-card">
        <small>Active Surplus Listings</small>
        <h3><?= $activeCount ?> Items</h3>
    </div>
    <div class="stat-card">
        <small>Revenue Recovered</small>
        <h3>RM <?= number_format($stats['rev'], 2) ?></h3>
    </div>
    <div class="stat-card">
        <small>Surplus Food Rescued</small>
        <h3><?= number_format($stats['rescued'], 1) ?> kg</h3>
    </div>
    <div class="stat-card">
        <small>Waste Diversion Rate</small>
        <h3><?= $diversionRate ?>%</h3>
    </div>
</div>

<div class="grid-3">
    <div class="card card-body">
        <h3>📦 Manage Inventory</h3>
        <p style="color:#64748b;margin:8px 0 14px;">Update surplus quantities, expiry windows, and dynamic discount markdowns.</p>
        <a href="manage-listings.php" class="btn-outline">Open Listings</a>
    </div>
    <div class="card card-body">
        <h3>📈 Sales & Revenue Analytics</h3>
        <p style="color:#64748b;margin:8px 0 14px;">Evaluate recovered revenue trends from end-of-day surplus meal sales.</p>
        <a href="sales-analytics.php" class="btn-outline">View Sales Report</a>
    </div>
    <div class="card card-body">
        <h3>♻️ Food Waste Analytics</h3>
        <p style="color:#64748b;margin:8px 0 14px;">Compare rescued food mass against unsold waste and carbon footprint reduction.</p>
        <a href="waste-analytics.php" class="btn-outline">View Waste Insights</a>
    </div>
</div>

<h3 style="margin:26px 0 12px;">🧾 Incoming Customer Reservations</h3>

<?php if (empty($incomingOrders)): ?>
    <div class="card card-body">
        <p style="color:#64748b;">No customer reservations for your listings yet. Once a customer checks out your item, their pickup code will appear here.</p>
    </div>
<?php else: ?>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Pickup Code</th>
                    <th>Customer</th>
                    <th>Meal Reserved</th>
                    <th>Qty</th>
                    <th>Paid Amount</th>
                    <th>Payment Method</th>
                    <th>Order Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($incomingOrders as $ord): ?>
                <tr>
                    <td><span class="badge-sdg"><?= htmlspecialchars($ord['order_code']) ?></span></td>
                    <td><strong><?= htmlspecialchars($ord['customer_name']) ?></strong></td>
                    <td><?= htmlspecialchars($ord['food_title']) ?></td>
                    <td><?= (int)$ord['quantity'] ?></td>
                    <td><strong style="color:#15803d;">RM <?= number_format((float)$ord['subtotal'], 2) ?></strong></td>
                    <td><?= htmlspecialchars($ord['payment_method']) ?></td>
                    <td><?= htmlspecialchars($ord['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>