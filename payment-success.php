<?php include 'includes/header.php';
$code = htmlspecialchars($_GET['code'] ?? 'FR-DEMO01');
?>

<div class="form-box" style="text-align:center;">
    <div style="font-size:3rem;">✅</div>
    <h2 style="color:#15803d;margin:10px 0;">Surplus Meal Reserved!</h2>
    <p style="color:#64748b;margin-bottom:16px;">Present your pickup verification code at the outlet counter during the pickup window.</p>
    <div style="background:#dcfce7;padding:15px;border-radius:8px;font-size:1.4rem;font-weight:800;letter-spacing:2px;color:#14532d;margin-bottom:20px;">
        <?= $code ?>
    </div>
    <a href="orders.php" class="btn-primary">View My Reservations</a>
</div>

<?php include 'includes/footer.php'; ?>