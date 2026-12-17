<?php include 'includes/header.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'merchant') {
    header("Location: login.php");
    exit;
}

$merchantId = $_SESSION['user']['id'];
$msg = '';

// Padam item makanan
if (isset($_GET['delete'])) {
    $del = $pdo->prepare("DELETE FROM food_listings WHERE id = ? AND merchant_id = ?");
    $del->execute([(int)$_GET['delete'], $merchantId]);
    header("Location: manage-listings.php?msg=deleted");
    exit;
}

// Tandakan Sold Out
if (isset($_GET['soldout'])) {
    $so = $pdo->prepare("UPDATE food_listings SET quantity = 0, status = 'sold_out' WHERE id = ? AND merchant_id = ?");
    $so->execute([(int)$_GET['soldout'], $merchantId]);
    header("Location: manage-listings.php?msg=soldout");
    exit;
}

// Kemas kini stok & harga diskaun secara inline
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $editId = (int)$_POST['edit_id'];
    $qty = max(0, (int)$_POST['quantity']);
    $discPrice = (float)$_POST['discounted_price'];
    $status = $qty > 0 ? 'available' : 'sold_out';

    $upd = $pdo->prepare("UPDATE food_listings SET quantity = ?, discounted_price = ?, status = ? WHERE id = ? AND merchant_id = ?");
    $upd->execute([$qty, $discPrice, $status, $editId, $merchantId]);
    $msg = "Listing updated successfully.";
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = "Listing removed successfully.";
    if ($_GET['msg'] === 'soldout') $msg = "Listing marked as Sold Out.";
}

$stmt = $pdo->prepare("SELECT * FROM food_listings WHERE merchant_id = ? ORDER BY created_at DESC");
$stmt->execute([$merchantId]);
$listings = $stmt->fetchAll();
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
    <div>
        <h2>📋 Manage Surplus Food Listings</h2>
        <p style="color:#64748b;font-size:0.9rem;">Edit stock quantities, adjust end-of-day discount prices, or remove expired items.</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="merchant-dashboard.php" class="btn-outline">← Dashboard</a>
        <a href="add-food.php" class="btn-primary">+ Add New Listing</a>
    </div>
</div>

<?php if ($msg): ?>
    <div class="alert"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if (empty($listings)): ?>
    <div class="card card-body">
        <p>No surplus food listings found. <a href="add-food.php" style="color:#15803d;font-weight:600;">Add your first surplus item</a>.</p>
    </div>
<?php else: ?>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Meal Title & Category</th>
                    <th>Original Price</th>
                    <th>Rescue Price (RM)</th>
                    <th>Stock Qty</th>
                    <th>Pickup Window</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listings as $l): ?>
                <tr>
                    <td>
                        <img src="<?= htmlspecialchars($l['image_url']) ?>" alt="" style="width:60px;height:48px;object-fit:cover;border-radius:6px;">
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($l['title']) ?></strong><br>
                        <span class="badge-sdg"><?= htmlspecialchars($l['category']) ?></span>
                    </td>
                    <td><del style="color:#94a3b8;">RM <?= number_format($l['original_price'], 2) ?></del></td>
                    <td>
                        <form method="POST" style="display:flex;gap:6px;align-items:center;">
                            <input type="hidden" name="edit_id" value="<?= $l['id'] ?>">
                            <input type="number" step="0.10" name="discounted_price" value="<?= number_format($l['discounted_price'], 2, '.', '') ?>" class="form-control" style="width:85px;padding:5px 8px;">
                    </td>
                    <td>
                            <input type="number" min="0" name="quantity" value="<?= (int)$l['quantity'] ?>" class="form-control" style="width:72px;padding:5px 8px;">
                    </td>
                    <td><?= substr($l['pickup_start'], 0, 5) ?> – <?= substr($l['pickup_end'], 0, 5) ?></td>
                    <td>
                        <?php if ($l['status'] === 'available' && $l['quantity'] > 0): ?>
                            <span class="badge-sdg">Available</span>
                        <?php else: ?>
                            <span class="badge-discount" style="background:#fee2e2;color:#991b1b;">Sold Out</span>
                        <?php endif; ?>
                    </td>
                    <td style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                            <button type="submit" class="btn-primary" style="padding:5px 10px;font-size:0.82rem;">Save</button>
                        </form>
                        <?php if ($l['status'] === 'available'): ?>
                            <a href="manage-listings.php?soldout=<?= $l['id'] ?>" class="btn-outline" style="padding:5px 10px;font-size:0.82rem;">Sold Out</a>
                        <?php endif; ?>
                        <a href="manage-listings.php?delete=<?= $l['id'] ?>" class="btn-danger" style="padding:5px 10px;font-size:0.82rem;" onclick="return confirm('Delete this surplus listing?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>