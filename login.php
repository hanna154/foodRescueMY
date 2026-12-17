<?php include 'includes/header.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedRole = $_POST['role'] ?? 'consumer';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        if ($selectedRole === 'merchant' && $user['role'] === 'merchant') {
            $_SESSION['user'] = $user;
            header("Location: merchant-dashboard.php");
            exit;
        } elseif ($selectedRole === 'consumer') {
            $user['role'] = 'consumer';
            $_SESSION['user'] = $user;
            header("Location: browse.php");
            exit;
        } else {
            $error = "Akaun ini tidak dibenarkan masuk sebagai Merchant.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<div class="form-box">
    <h2 style="margin-bottom:14px;">🔐 Sign In to FoodRescue MY</h2>
    <?php if ($error): ?><div class="alert" style="background:#fee2e2;color:#991b1b;"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>User Role</label>
            <select name="role" class="form-control" required>
                <option value="consumer">Customer</option>
                <option value="merchant">Merchant (Manage Stok Makanan)</option>
            </select>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required placeholder="student@foodrescue.my">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="password123">
        </div>
        <button type="submit" class="btn-primary" style="width:100%;">Login</button>
    </form>

    <div style="margin-top:18px;font-size:0.85rem;background:#f1f5f9;padding:12px;border-radius:8px;">
        <strong>Demo Credentials (Password: <code>password123</code>):</strong><br>
        • Customer: <code>student@foodrescue.my</code><br>
        • Merchant (Manage Stok Makanan): <code>merchant@foodrescue.my</code>
    </div>
</div>

<?php include 'includes/footer.php'; ?>