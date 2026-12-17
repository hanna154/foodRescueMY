<?php include 'includes/header.php';

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

$cartItems = [];
$total = 0;
$totalSaved = 0;
$totalCO2 = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $rows = $pdo->query("SELECT * FROM food_listings WHERE id IN ($ids)")->fetchAll();
    foreach ($rows as $r) {
        $qty = $_SESSION['cart'][$r['id']];
        $sub = $r['discounted_price'] * $qty;
        $saved = ($r['original_price'] - $r['discounted_price']) * $qty;
        $co2 = calcCO2($r['weight_kg'] * $qty);
        $total += $sub;
        $totalSaved += $saved;
        $totalCO2 += $co2;
        $cartItems[] = ['item' => $r, 'qty' => $qty, 'sub' => $sub];
    }
}
?>

<h2 style="margin-bottom:18px;">🛒 Your Surplus Rescue Cart</h2>

<?php if (empty($cartItems)): ?>
    <div class="card card-body">
        <p>Your rescue cart is currently empty. <a href="browse.php">Browse nearby surplus meals</a>.</p>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Meal Item</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartItems as $ci): ?>
            <tr>
                <td><?= htmlspecialchars($ci['item']['title']) ?></td>
                <td>RM <?= number_format($ci['item']['discounted_price'], 2) ?></td>
                <td><?= $ci['qty'] ?></td>
                <td><strong>RM <?= number_format($ci['sub'], 2) ?></strong></td>
                <td><a href="cart.php?remove=<?= $ci['item']['id'] ?>" class="btn-danger">Remove</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="card card-body" style="margin-top:20px;max-width:420px;margin-left:auto;">
        <p>Consumer Money Saved: <strong style="color:#15803d;">RM <?= number_format($totalSaved, 2) ?></strong></p>
        <p>Carbon Footprint Prevented: <strong><?= number_format($totalCO2, 2) ?> kg CO₂e</strong></p>
        <h3 style="margin:12px 0;">Total Payable: RM <?= number_format($total, 2) ?></h3>
        <a href="checkout.php" class="btn-primary" style="width:100%;text-align:center;">Proceed to Sandboxed Checkout</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>