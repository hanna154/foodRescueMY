<?php
include 'includes/header.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Jika merchant atau owner membuka halaman ini, alihkan ke dashboard masing-masing
if (($_SESSION['user']['role'] ?? 'consumer') === 'merchant') {
    header("Location: merchant-dashboard.php");
    exit;
}
if (($_SESSION['user']['role'] ?? 'consumer') === 'owner') {
    header("Location: owner-dashboard.php");
    exit;
}

$userId = (int)$_SESSION['user']['id'];
$userName = $_SESSION['user']['full_name'];
$userAddress = $_SESSION['user']['address'] ?? 'Parit Raja, Johor';

// Statistik peribadi pengguna daripada jadual orders
$statStmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_orders,
        COALESCE(SUM(total_amount), 0) AS total_spent,
        COALESCE(SUM(total_saved), 0) AS total_saved,
        COALESCE(SUM(co2_saved_kg), 0) AS total_co2
    FROM orders
    WHERE user_id = ?
");
$statStmt->execute([$userId]);
$stats = $statStmt->fetch();

// 5 tempahan terkini pengguna
$recentOrdersStmt = $pdo->prepare("
    SELECT order_code, total_amount, total_saved, co2_saved_kg, payment_method, status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 5
");
$recentOrdersStmt->execute([$userId]);
$recentOrders = $recentOrdersStmt->fetchAll();

// 3 tawaran makanan lebihan tersedia
$recommendedFoods = $pdo->query("
    SELECT f.*, u.business_name
    FROM food_listings f
    JOIN users u ON f.merchant_id = u.id
    WHERE f.status = 'available' AND f.quantity > 0
    ORDER BY f.discounted_price ASC
    LIMIT 3
")->fetchAll();
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:22px;">
    <div>
        <span class="badge-sdg">User Dashboard • SDG 9 Impact</span>
        <h2 style="margin-top:6px;">Selamat datang, <?= htmlspecialchars($userName) ?>!</h2>
        <p style="color:#64748b;font-size:0.92rem;">Lokasi lalai: <?= htmlspecialchars($userAddress) ?></p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="browse.php" class="btn-primary">Cari Makanan Lebihan</a>
        <a href="cart.php" class="btn-outline">Troli (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a>
        <a href="orders.php" class="btn-outline">Semua Tempahan</a>
    </div>
</div>

<div class="grid-4">
    <div class="stat-card">
        <small>Jumlah Penjimatan</small>
        <h3>RM <?= number_format((float)$stats['total_saved'], 2) ?></h3>
    </div>
    <div class="stat-card">
        <small>Karbon Dielakkan</small>
        <h3><?= number_format((float)$stats['total_co2'], 2) ?> kg CO₂e</h3>
    </div>
    <div class="stat-card">
        <small>Jumlah Tempahan</small>
        <h3><?= (int)$stats['total_orders'] ?> Orders</h3>
    </div>
    <div class="stat-card">
        <small>Jumlah Perbelanjaan</small>
        <h3>RM <?= number_format((float)$stats['total_spent'], 2) ?></h3>
    </div>
</div>

<h3 style="margin:24px 0 12px;">🎟️ Tempahan Terkini Anda</h3>
<?php if (empty($recentOrders)): ?>
    <div class="card card-body" style="margin-bottom:24px;">
        <p>Anda belum membuat sebarang tempahan makanan lebihan. <a href="browse.php" style="color:#15803d;font-weight:600;">Terokai tawaran hari ini</a>.</p>
    </div>
<?php else: ?>
    <div style="margin-bottom:26px;overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Kod Pickup</th>
                    <th>Tarikh</th>
                    <th>Dibayar</th>
                    <th>Jimat</th>
                    <th>CO₂e Dielakkan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $ord): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($ord['order_code']) ?></strong></td>
                    <td><?= date('d M Y, H:i', strtotime($ord['created_at'])) ?></td>
                    <td>RM <?= number_format((float)$ord['total_amount'], 2) ?></td>
                    <td style="color:#15803d;font-weight:600;">RM <?= number_format((float)$ord['total_saved'], 2) ?></td>
                    <td><?= number_format((float)$ord['co2_saved_kg'], 2) ?> kg</td>
                    <td><span class="badge-sdg"><?= htmlspecialchars($ord['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<h3 style="margin:20px 0 12px;">🍽️ Cadangan Makanan Lebihan Untuk Anda</h3>
<div class="grid-3">
    <?php foreach ($recommendedFoods as $food): ?>
        <?php
        $imgSrc = function_exists('resolveFoodImage')
            ? resolveFoodImage($food['image_url'])
            : $food['image_url'];
        ?>
        <div class="card">
            <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($food['title']) ?>">
            <div class="card-body">
                <span class="badge-discount"><?= calcDiscount($food['original_price'], $food['discounted_price']) ?>% OFF</span>
                <span class="badge-sdg"><?= htmlspecialchars($food['category']) ?></span>
                <h4 style="margin:8px 0 4px;"><?= htmlspecialchars($food['title']) ?></h4>
                <p style="font-size:0.86rem;color:#64748b;"><?= htmlspecialchars($food['business_name']) ?></p>
                <p style="margin:10px 0;">
                    <del style="color:#94a3b8;">RM <?= number_format((float)$food['original_price'], 2) ?></del>
                    <strong style="color:#15803d;font-size:1.15rem;margin-left:6px;">RM <?= number_format((float)$food['discounted_price'], 2) ?></strong>
                </p>
                <p style="font-size:0.84rem;margin-bottom:12px;">⏰ Pickup: <?= substr($food['pickup_start'], 0, 5) ?> – <?= substr($food['pickup_end'], 0, 5) ?> (<?= (int)$food['quantity'] ?> baki)</p>
                <a href="food-details.php?id=<?= (int)$food['id'] ?>" class="btn-primary" style="width:100%;text-align:center;">Lihat & Tempah</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>