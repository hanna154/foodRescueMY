<?php include 'includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT f.*, u.business_name, u.address FROM food_listings f JOIN users u ON f.merchant_id = u.id WHERE f.id = ?");
$stmt->execute([$id]);
$food = $stmt->fetch();

if (!$food) {
    echo "<p>Listing not found.</p>";
    include 'includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, min($food['quantity'], (int)$_POST['qty']));
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    header("Location: cart.php");
    exit;
}
?>

<div class="card" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <img src="<?= htmlspecialchars($food['image_url']) ?>" style="height:100%;min-height:340px;" alt="">
    <div class="card-body" style="padding:28px;">
        <span class="badge-discount"><?= calcDiscount($food['original_price'], $food['discounted_price']) ?>% OFF SURPLUS DEAL</span>
        <span class="badge-sdg">Saves <?= calcCO2($food['weight_kg']) ?> kg CO₂e</span>
        <h1 style="margin:12px 0 6px;"><?= htmlspecialchars($food['title']) ?></h1>
        <p style="color:#64748b;margin-bottom:14px;"><strong>Merchant:</strong> <?= htmlspecialchars($food['business_name']) ?> (<?= htmlspecialchars($food['address']) ?>)</p>
        <p style="margin-bottom:16px;"><?= htmlspecialchars($food['description']) ?></p>

        <div style="background:#f1f5f9;padding:15px;border-radius:8px;margin-bottom:18px;">
            <p>Original Retail Price: <del>RM <?= number_format($food['original_price'], 2) ?></del></p>
            <p style="font-size:1.4rem;color:#15803d;font-weight:700;">Rescue Price: RM <?= number_format($food['discounted_price'], 2) ?></p>
            <p style="font-size:0.9rem;margin-top:6px;">⏰ Self-Pickup Window: <strong><?= substr($food['pickup_start'],0,5) ?> – <?= substr($food['pickup_end'],0,5) ?></strong></p>
            <p style="font-size:0.9rem;">📦 Available Surplus Packs: <strong><?= $food['quantity'] ?></strong></p>
        </div>

        <form method="POST" style="display:flex;gap:12px;align-items:center;">
            <input type="number" name="qty" value="1" min="1" max="<?= $food['quantity'] ?>" class="form-control" style="width:90px;">
            <button type="submit" class="btn-primary">Add to Rescue Cart</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>