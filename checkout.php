<?php include 'includes/header.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
if (empty($_SESSION['cart'])) {
    header("Location: browse.php");
    exit;
}

$ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
$rows = $pdo->query("SELECT * FROM food_listings WHERE id IN ($ids)")->fetchAll();

$total = 0; $totalSaved = 0; $totalWeight = 0;
foreach ($rows as $r) {
    $qty = min((int)$r['quantity'], (int)($_SESSION['cart'][$r['id']] ?? 0));
    if ($qty <= 0) continue;
    $total += $r['discounted_price'] * $qty;
    $totalSaved += ($r['original_price'] - $r['discounted_price']) * $qty;
    $totalWeight += $r['weight_kg'] * $qty;
}
$co2Saved = calcCO2($totalWeight);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['payment_method'] ?? 'FPX Online Banking (Sandbox)';
    $orderCode = 'FR-' . strtoupper(substr(uniqid(), -6));

    $stmt = $pdo->prepare("INSERT INTO orders (order_code, user_id, total_amount, total_saved, co2_saved_kg, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$orderCode, $_SESSION['user']['id'], $total, $totalSaved, $co2Saved, $method]);
    $orderId = $pdo->lastInsertId();

    $chkLog = $pdo->prepare("SELECT id FROM waste_logs WHERE merchant_id = ? AND log_date = CURDATE() LIMIT 1");
    $updLog = $pdo->prepare("UPDATE waste_logs SET rescued_kg = rescued_kg + ?, revenue_recovered = revenue_recovered + ? WHERE id = ?");
    $insLog = $pdo->prepare("INSERT INTO waste_logs (merchant_id, log_date, rescued_kg, unsold_waste_kg, revenue_recovered) VALUES (?, CURDATE(), ?, 0, ?)");

    foreach ($rows as $r) {
        $qty = min((int)$r['quantity'], (int)($_SESSION['cart'][$r['id']] ?? 0));
        if ($qty <= 0) continue;

        $lineRevenue = (float)$r['discounted_price'] * $qty;
        $lineWeight = (float)$r['weight_kg'] * $qty;
        $merchantId = (int)$r['merchant_id'];

        $pdo->prepare("INSERT INTO order_items (order_id, food_id, quantity, unit_price) VALUES (?, ?, ?, ?)")
            ->execute([$orderId, $r['id'], $qty, $r['discounted_price']]);

        // Deduct inventory & mark sold_out when quantity reaches 0
        $pdo->prepare("UPDATE food_listings SET quantity = GREATEST(0, quantity - ?), status = IF(GREATEST(0, quantity - ?) <= 0, 'sold_out', 'available') WHERE id = ?")
            ->execute([$qty, $qty, $r['id']]);

        // Record revenue & rescued food weight for the item's merchant
        $chkLog->execute([$merchantId]);
        $existingLog = $chkLog->fetch();
        if ($existingLog) {
            $updLog->execute([$lineWeight, $lineRevenue, (int)$existingLog['id']]);
        } else {
            $insLog->execute([$merchantId, $lineWeight, $lineRevenue]);
        }
    }

    $_SESSION['cart'] = [];
    header("Location: payment-success.php?code=$orderCode");
    exit;
}
?>

<div class="form-box">
    <h2 style="margin-bottom:8px;">💳 Sandboxed E-Commerce Checkout</h2>
    <p style="color:#64748b;font-size:0.9rem;margin-bottom:18px;">Simulated Malaysian payment gateway for surplus meal reservation.</p>

    <div style="background:#f8fafc;padding:14px;border-radius:8px;margin-bottom:18px;border:1px solid #e2e8f0;">
        <p><strong>Total Amount:</strong> RM <?= number_format($total, 2) ?></p>
        <p><strong>Total Savings:</strong> RM <?= number_format($totalSaved, 2) ?></p>
        <p><strong>Environmental Impact:</strong> <?= $co2Saved ?> kg CO₂e prevented</p>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Select Sandbox Payment Channel</label>
            <select name="payment_method" class="form-control">
                <option value="FPX Online Banking (Maybank2u / CIMB Sandbox)">FPX Online Banking (Maybank2u / CIMB Sandbox)</option>
                <option value="Touch 'n Go eWallet (Sandbox)">Touch 'n Go eWallet (Sandbox)</option>
                <option value="DuitNow QR (Sandbox)">DuitNow QR (Sandbox)</option>
            </select>
        </div>
        <button type="submit" class="btn-primary" style="width:100%;">Confirm & Pay RM <?= number_format($total, 2) ?></button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>