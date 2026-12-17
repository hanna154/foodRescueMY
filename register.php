<?php include 'includes/header.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $biz = $role === 'merchant' ? $_POST['business_name'] : null;
    $addr = $_POST['address'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, business_name, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $pass, $role, $biz, $addr]);
        $msg = "Registration successful! You can now log in.";
    } catch (PDOException $e) {
        $msg = "Email already registered.";
    }
}
?>

<div class="form-box">
    <h2 style="margin-bottom:14px;">Create an Account</h2>
    <?php if ($msg): ?><div class="alert"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Account Role</label>
            <select name="role" class="form-control" onchange="document.getElementById('bizField').style.display = this.value==='merchant'?'block':'none'">
                <option value="consumer">Consumer / University Student</option>
                <option value="merchant">Food Outlet / Campus Cafeteria Merchant</option>
            </select>
        </div>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="form-group" id="bizField" style="display:none;">
            <label>Cafeteria / Outlet Name</label>
            <input type="text" name="business_name" class="form-control" placeholder="e.g., Kafeteria Kolej Kediaman">
        </div>
        <div class="form-group">
            <label>Campus / Outlet Address</label>
            <input type="text" name="address" class="form-control" value="Parit Raja, Johor" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-primary" style="width:100%;">Register</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>