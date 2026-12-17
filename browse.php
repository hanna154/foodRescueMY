<?php include 'includes/header.php';
$cat = $_GET['category'] ?? '';
$search = $_GET['q'] ?? '';

$sql = "SELECT f.*, u.business_name, u.address, u.location_lat, u.location_lng 
        FROM food_listings f JOIN users u ON f.merchant_id = u.id 
        WHERE f.status='available' AND f.quantity > 0";
$params = [];

if ($cat) {
    $sql .= " AND f.category = ?";
    $params[] = $cat;
}
if ($search) {
    $sql .= " AND (f.title LIKE ? OR u.business_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$listings = $stmt->fetchAll();
?>

<h2 style="margin-bottom:8px;">📍 Nearby Surplus Food & Cafeteria Map</h2>
<p style="color:#64748b;margin-bottom:15px;">Real-time geolocation markers of participating retail outlets and campus cafeterias.</p>
<div id="map"></div>

<form method="GET" style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
    <input type="text" name="q" class="form-control" style="max-width:300px;" placeholder="Search meals or cafeteria..." value="<?= htmlspecialchars($search) ?>">
    <select name="category" class="form-control" style="max-width:180px;">
        <option value="">All Categories</option>
        <?php foreach (['Meals', 'Bakery', 'Groceries', 'Beverages'] as $c): ?>
            <option value="<?= $c ?>" <?= $cat === $c ? 'selected' : '' ?>><?= $c ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn-primary">Filter Deals</button>
    <a href="browse.php" class="btn-outline">Reset</a>
</form>

<div class="grid-3">
    <?php foreach ($listings as $item): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="">
            <div class="card-body">
                <span class="badge-discount"><?= calcDiscount($item['original_price'], $item['discounted_price']) ?>% OFF</span>
                <span class="badge-sdg">🌱 <?= calcCO2($item['weight_kg']) ?> kg CO₂e saved</span>
                <h3 style="margin-top:8px;"><?= htmlspecialchars($item['title']) ?></h3>
                <p style="font-size:0.88rem;color:#64748b;"><?= htmlspecialchars($item['business_name']) ?> • <?= htmlspecialchars($item['address']) ?></p>
                <p style="margin:10px 0;">
                    <del style="color:#94a3b8;">RM <?= number_format($item['original_price'], 2) ?></del>
                    <strong style="color:#15803d;font-size:1.2rem;margin-left:6px;">RM <?= number_format($item['discounted_price'], 2) ?></strong>
                </p>
                <p style="font-size:0.85rem;margin-bottom:12px;">Pickup Window: <?= substr($item['pickup_start'],0,5) ?> - <?= substr($item['pickup_end'],0,5) ?> (<?= $item['quantity'] ?> packs left)</p>
                <a href="food-details.php?id=<?= $item['id'] ?>" class="btn-primary" style="width:100%;text-align:center;">View & Reserve</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
const map = L.map('map').setView([1.8586, 103.0856], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

const outlets = <?= json_encode($listings) ?>;
outlets.forEach(o => {
    L.marker([o.location_lat, o.location_lng]).addTo(map)
     .bindPopup(`<strong>${o.business_name}</strong><br>${o.title} - RM ${parseFloat(o.discounted_price).toFixed(2)}<br><a href="food-details.php?id=${o.id}">Reserve Now</a>`);
});
</script>

<?php include 'includes/footer.php'; ?>