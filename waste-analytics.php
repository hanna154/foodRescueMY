<?php include 'includes/header.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'merchant') {
    header("Location: login.php");
    exit;
}
$mid = (int)$_SESSION['user']['id'];
$msg = '';

// Benarkan Merchant merekodkan sisa makanan tidak terjual (unsold waste) jika ada di akhir hari
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unsold_waste_kg'])) {
    $wasteKg = max(0, (float)$_POST['unsold_waste_kg']);
    $logDate = $_POST['log_date'] ?? date('Y-m-d');

    $chk = $pdo->prepare("SELECT id FROM waste_logs WHERE merchant_id = ? AND log_date = ? LIMIT 1");
    $chk->execute([$mid, $logDate]);
    $existing = $chk->fetch();

    if ($existing) {
        $pdo->prepare("UPDATE waste_logs SET unsold_waste_kg = unsold_waste_kg + ? WHERE id = ?")
            ->execute([$wasteKg, (int)$existing['id']]);
    } else {
        $pdo->prepare("INSERT INTO waste_logs (merchant_id, log_date, rescued_kg, unsold_waste_kg, revenue_recovered) VALUES (?, ?, 0, ?, 0)")
            ->execute([$mid, $logDate, $wasteKg]);
    }
    $msg = "Unsold waste record updated successfully.";
}

// Kira jumlah makanan diselamatkan daripada transaksi sebenar
$orderRescued = (float)$pdo->query("
    SELECT COALESCE(SUM(f.weight_kg * oi.quantity), 0)
    FROM order_items oi
    JOIN food_listings f ON oi.food_id = f.id
    WHERE f.merchant_id = $mid
")->fetchColumn();

$logTotals = $pdo->query("
    SELECT 
        COALESCE(SUM(rescued_kg), 0) AS log_rescued,
        COALESCE(SUM(unsold_waste_kg), 0) AS total_waste
    FROM waste_logs
    WHERE merchant_id = $mid
")->fetch();

$totalRescued = max($orderRescued, (float)$logTotals['log_rescued']);
$totalWaste = (float)$logTotals['total_waste'];
$co2Avoided = calcCO2($totalRescued);
$diversionRate = ($totalRescued + $totalWaste) > 0 ? round(($totalRescued / ($totalRescued + $totalWaste)) * 100, 1) : 0;

// Rekod log harian
$logsStmt = $pdo->prepare("SELECT * FROM waste_logs WHERE merchant_id = ? ORDER BY log_date DESC");
$logsStmt->execute([$mid]);
$logs = $logsStmt->fetchAll();
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:22px;">
    <div>
        <h2>♻️ Food Waste & SDG 9 Impact Analytics</h2>
        <p style="color:#64748b;">Track diverted food mass, unsold disposal logs, and prevented CO₂e emissions.</p>
    </div>
    <a href="merchant-dashboard.php" class="btn-outline">← Back to Dashboard</a>
</div>

<?php if ($msg): ?>
    <div class="alert"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="grid-4">
    <div class="stat-card">
        <small>Total Food Rescued</small>
        <h3><?= number_format($totalRescued, 2) ?> kg</h3>
    </div>
    <div class="stat-card">
        <small>Unsold Food Waste</small>
        <h3 style="color:#b91c1c;"><?= number_format($totalWaste, 2) ?> kg</h3>
    </div>
    <div class="stat-card">
        <small>Waste Diversion Rate</small>
        <h3><?= $diversionRate ?>%</h3>
    </div>
    <div class="stat-card">
        <small>CO₂e Emissions Prevented</small>
        <h3><?= number_format($co2Avoided, 2) ?> kg</h3>
    </div>
</div>

<div class="card card-body" style="margin:22px 0;">
    <h3 style="margin-bottom:10px;">📝 Log End-of-Day Unsold Waste (Optional)</h3>
    <form method="POST" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
        <div class="form-group" style="margin-bottom:0;">
            <label>Date</label>
            <input type="date" name="log_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>Unsold Waste Mass (kg)</label>
            <input type="number" step="0.05" min="0" name="unsold_waste_kg" class="form-control" placeholder="e.g., 1.50" required>
        </div>
        <button type="submit" class="btn-primary">Record Waste Log</button>
    </form>
</div>

<h3 style="margin-bottom:12px;">📅 Daily Sustainability & Waste Logs</h3>

<?php if (empty($logs)): ?>
    <div class="card card-body">
        <p>No daily logs recorded yet. Logs automatically populate whenever customers complete a checkout.</p>
    </div>
<?php else: ?>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Food Rescued (kg)</th>
                    <th>Unsold Waste (kg)</th>
                    <th>CO₂e Avoided (kg)</th>
                    <th>Revenue Recovered</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($l['log_date']) ?></strong></td>
                    <td style="color:#15803d;font-weight:600;"><?= number_format((float)$l['rescued_kg'], 2) ?> kg</td>
                    <td style="color:#b91c1c;"><?= number_format((float)$l['unsold_waste_kg'], 2) ?> kg</td>
                    <td><?= number_format(calcCO2((float)$l['rescued_kg']), 2) ?> kg CO₂e</td>
                    <td><strong>RM <?= number_format((float)$l['revenue_recovered'], 2) ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>