<?php include 'includes/header.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll();
?>

<h2 style="margin-bottom:18px;">🎟️ My Surplus Meal Reservations</h2>
<table>
    <thead>
        <tr>
            <th>Pickup Code</th>
            <th>Date</th>
            <th>Paid</th>
            <th>Money Saved</th>
            <th>CO₂e Prevented</th>
            <th>Payment Method</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><strong><?= $o['order_code'] ?></strong></td>
            <td><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></td>
            <td>RM <?= number_format($o['total_amount'], 2) ?></td>
            <td style="color:#15803d;">RM <?= number_format($o['total_saved'], 2) ?></td>
            <td><?= $o['co2_saved_kg'] ?> kg</td>
            <td><?= htmlspecialchars($o['payment_method']) ?></td>
            <td><span class="badge-sdg"><?= $o['status'] ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>