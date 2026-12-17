<?php include 'includes/header.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$u = $_SESSION['user'];
?>

<div class="form-box">
    <h2>👤 User Profile & Sustainability Identity</h2>
    <hr style="margin:15px 0;border:0;border-top:1px solid #e2e8f0;">
    <p><strong>Name:</strong> <?= htmlspecialchars($u['full_name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($u['email']) ?></p>
    <p><strong>Role:</strong> <?= ucfirst($u['role']) ?></p>
    <?php if ($u['business_name']): ?>
        <p><strong>Outlet Name:</strong> <?= htmlspecialchars($u['business_name']) ?></p>
    <?php endif; ?>
    <p><strong>Registered Location:</strong> <?= htmlspecialchars($u['address']) ?></p>
</div>

<?php include 'includes/footer.php'; ?>