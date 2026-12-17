<?php include 'includes/header.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'merchant') {
    header("Location: login.php");
    exit;
}
$mid = (int)$_SESSION['user']['id'];

// Ringkasan jualan keseluruhan daripada transaksi sebenar
$summaryStmt = $pdo->prepare("
    SELECT 
        COUNT(DISTINCT oi.order_id) AS total_orders,
        COALESCE(SUM(oi.quantity), 0) AS total_packs_sold,
        COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS total_revenue,
        COALESCE(SUM((f.original_price - oi.unit_price) * oi.quantity), 0) AS total_discount_given
    FROM order_items oi
    JOIN food_listings f ON oi.food_id = f.id
    WHERE f.merchant_id = ?
");
$summaryStmt->execute([$mid]);
$summary = $summaryStmt->fetch();

// Pecahan jualan mengikut setiap item makanan
$itemSalesStmt = $pdo->prepare("
    SELECT 
        f.id,
        f.title,
        f.category,
        f.original_price,
        f.discounted_price,
        f.quantity AS remaining_qty,
        COALESCE(SUM(oi.quantity), 0) AS sold_qty,
        COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS item_revenue
    FROM food_listings f
    LEFT JOIN order_items oi ON f.id = oi.food_id
    WHERE f.merchant_id = ?
    GROUP BY f.id
    ORDER BY item_revenue DESC, f.id DESC
");
$itemSalesStmt->execute([$mid]);
$itemSales = $itemSalesStmt->fetchAll();
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:22px;">
    <div>
        <h2>📈 Sales & Revenue Analytics</h2>
        <p style="color:#64748b;">Recovered revenue breakdown by surplus meal item for <strong><?= htmlspecialchars($_SESSION['user']['business_name']) ?></strong></p>
    </div>
    <a href="merchant-dashboard.php" class="btn-outline">← Back to Dashboard</a>
</div>

<div class="grid-4">
    <div class="stat-card">
        <small>Total Orders Received</small>
        <h3><?= (int)$summary['total_orders'] ?> Orders</h3>
    </div>
    <div class="stat-card">
        <small>Surplus Packs Sold</small>
        <h3><?= (int)$summary['total_packs_sold'] ?> Packs</h3>
    </div>
    <div class="stat-card">
        <small>Revenue Recovered</small>
        <h3>RM <?= number_format((float)$summary['total_revenue'], 2) ?></h3>
    </div>
    <div class="stat-card">
        <small>Student Savings Enabled</small>
        <h3>RM <?= number_format((float)$summary['total_discount_given'], 2) ?></h3>
    </div>
</div>

<h3 style="margin:22px 0 12px;">🍽️ Revenue Breakdown Per Food Item</h3>

<?php if (empty($itemSales)): ?>
    <div class="card card-body">
        <p>No surplus food listings found yet. <a href="add-food.php" style="color:#15803d;font-weight:600;">Add your first surplus meal</a>.</p>
    </div>
<?php else: ?>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Food Item</th>
                    <th>Category</th>
                    <th>Rescue Price</th>
                    <th>Packs Sold</th>
                    <th>Remaining Stock</th>
                    <th>Revenue Recovered</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itemSales as $row): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                    <td><span class="badge-sdg"><?= htmlspecialchars($row['category']) ?></span></td>
                    <td>
                        <del style="color:#94a3b8;">RM <?= number_format((float)$row['original_price'], 2) ?></del>
                        <strong style="color:#15803d;">RM <?= number_format((float)$row['discounted_price'], 2) ?></strong>
                    </td>
                    <td><strong><?= (int)$row['sold_qty'] ?></strong> packs</td>
                    <td><?= (int)$row['remaining_qty'] ?> packs</td>
                    <td><strong style="color:#15803d;">RM <?= number_format((float)$row['item_revenue'], 2) ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>