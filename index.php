<?php include 'includes/header.php';
$foods = $pdo->query("SELECT f.*, u.business_name, u.address FROM food_listings f JOIN users u ON f.merchant_id = u.id WHERE f.status='available' AND f.quantity > 0 LIMIT 3")->fetchAll();
$impact = $pdo->query("SELECT COALESCE(SUM(rescued_kg),0) as kg, COALESCE(SUM(revenue_recovered),0) as rev FROM waste_logs")->fetch();
?>

<section class="hero">
    <span class="badge-sdg" style="background:#fff;color:#14532d;">UN SDG 9 • Sustainable Digital Infrastructure</span>
    <h1 style="margin-top:12px;">Rescue End-of-Day Surplus Meals. Cut Food Waste.</h1>
    <p style="max-width:680px;margin-bottom:22px;opacity:0.95;">
        Connecting university students and local communities with campus cafeterias and retail outlets to reserve quality surplus meals at up to 60% off before closing.
    </p>
    <a href="browse.php" class="btn-primary" style="background:#f59e0b;color:#000 !important;">Explore Surplus Meals</a>
    <a href="register.php" class="btn-outline" style="border-color:#fff;color:#fff !important;margin-left:10px;">Partner as Merchant</a>
</section>

<div class="grid-4">
    <div class="stat-card">
        <small>Total Food Rescued</small>
        <h3><?= number_format($impact['kg'], 1) ?> kg</h3>
    </div>
    <div class="stat-card">
        <small>Carbon Emissions Prevented</small>
        <h3><?= number_format(calcCO2($impact['kg']), 1) ?> kg CO₂e</h3>
    </div>
    <div class="stat-card">
        <small>Merchant Revenue Recovered</small>
        <h3>RM <?= number_format($impact['rev'], 2) ?></h3>
    </div>
    <div class="stat-card">
        <small>Infrastructure Capex Model</small>
        <h3>RM 25,000.00</h3>
    </div>
</div>

<h2 style="margin-bottom:16px;">Today's Featured Surplus Deals</h2>
<div class="grid-3">
    <?php foreach ($foods as $f): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($f['image_url']) ?>" alt="<?= htmlspecialchars($f['title']) ?>">
            <div class="card-body">
                <span class="badge-discount"><?= calcDiscount($f['original_price'], $f['discounted_price']) ?>% OFF</span>
                <span class="badge-sdg"><?= htmlspecialchars($f['category']) ?></span>
                <h3 style="margin:8px 0 4px;"><?= htmlspecialchars($f['title']) ?></h3>
                <p style="font-size:0.88rem;color:#64748b;"><?= htmlspecialchars($f['business_name']) ?></p>
                <p style="margin:10px 0;">
                    <del style="color:#94a3b8;">RM <?= number_format($f['original_price'], 2) ?></del>
                    <strong style="color:#15803d;font-size:1.2rem;margin-left:6px;">RM <?= number_format($f['discounted_price'], 2) ?></strong>
                </p>
                <p style="font-size:0.85rem;margin-bottom:12px;">⏰ Pickup: <?= substr($f['pickup_start'],0,5) ?> – <?= substr($f['pickup_end'],0,5) ?> | <strong><?= $f['quantity'] ?> left</strong></p>
                <a href="food-details.php?id=<?= $f['id'] ?>" class="btn-primary" style="width:100%;text-align:center;">Reserve Meal</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>