<?php include 'includes/header.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'merchant') { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO food_listings (merchant_id, title, category, description, original_price, discounted_price, quantity, weight_kg, pickup_start, pickup_end, expiry_date, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE(), ?)");
    $stmt->execute([
        $_SESSION['user']['id'],
        $_POST['title'],
        $_POST['category'],
        $_POST['description'],
        $_POST['original_price'],
        $_POST['discounted_price'],
        $_POST['quantity'],
        $_POST['weight_kg'],
        $_POST['pickup_start'],
        $_POST['pickup_end'],
        $_POST['image_url'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600'
    ]);
    header("Location: manage-listings.php");
    exit;
}
?>

<div class="form-box" style="max-width:600px;">
    <h2 style="margin-bottom:14px;">➕ Publish Surplus Food Listing</h2>
    <form method="POST">
        <div class="form-group">
            <label>Meal / Item Title</label>
            <input type="text" name="title" class="form-control" required placeholder="e.g., Nasi Goreng Kampung Surplus Pack">
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control">
                <option value="Meals">Meals</option>
                <option value="Bakery">Bakery</option>
                <option value="Groceries">Groceries</option>
                <option value="Beverages">Beverages</option>
            </select>
        </div>
        <div class="form-group">
            <label>Description & Allergen Info</label>
            <textarea name="description" class="form-control" rows="2" required></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group">
                <label>Original Price (RM)</label>
                <input type="number" step="0.10" id="original_price" name="original_price" class="form-control" oninput="updateDynamicDiscount()" required>
            </div>
            <div class="form-group">
                <label>Dynamic Discount Price (RM)</label>
                <input type="number" step="0.10" id="discounted_price" name="discounted_price" class="form-control" oninput="updateDynamicDiscount()" required>
            </div>
        </div>
        <div id="discount_preview" style="margin-bottom:14px;"></div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group">
                <label>Quantity Available</label>
                <input type="number" name="quantity" class="form-control" value="5" required>
            </div>
            <div class="form-group">
                <label>Est. Weight per Pack (kg)</label>
                <input type="number" step="0.05" name="weight_kg" class="form-control" value="0.50" required>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group">
                <label>Pickup Start Time</label>
                <input type="time" name="pickup_start" class="form-control" value="17:00" required>
            </div>
            <div class="form-group">
                <label>Pickup End Time</label>
                <input type="time" name="pickup_end" class="form-control" value="19:30" required>
            </div>
        </div>
        <div class="form-group">
            <label>Image URL (Optional)</label>
            <input type="url" name="image_url" class="form-control" placeholder="https://...">
        </div>
        <button type="submit" class="btn-primary" style="width:100%;">Publish to Marketplace</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>