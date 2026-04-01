<?php
// C:\xampp\htdocs\POS System\admin\items.php
include 'includes/header.php';

// Ensure upload directory exists
$upload_dir = '../uploads/';
if (!file_exists($upload_dir)) { mkdir($upload_dir, 0777, true); }

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $name = sanitize($_POST['name']);
        $cat_id = (int)$_POST['category_id'];
        $price = (float)$_POST['price'];
        $image_name = '';

        // Handle Image Upload
        if (!empty($_FILES['image']['name'])) {
            $image_name = time() . '_' . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        }

        $stmt = $pdo->prepare("INSERT INTO menu_items (name, category_id, price, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $cat_id, $price, $image_name]);
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
}

$items = $pdo->query("SELECT m.*, c.name as cat_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id ORDER BY m.name ASC")->fetchAll();
$cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem;">
    <!-- Add Item Form -->
    <div class="glass" style="padding: 2.5rem; height: fit-content;">
        <h3 style="margin-bottom: 0.5rem;">New Menu Item</h3>
        <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 2rem;">Add a new dish or beverage to your stock.</p>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">Item Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Classic Burger" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php foreach($cats as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Price (<?php echo $settings['currency_symbol']; ?>)</label>
                <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label class="form-label">Item Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" style="padding: 0.5rem;">
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-plus"></i> Save to Menu
            </button>
        </form>
    </div>

    <!-- Items List -->
    <div class="glass" style="padding: 2rem;">
        <div style="margin-bottom: 2rem;">
            <h3>Menu Inventory</h3>
            <p class="text-muted">Track and manage your restaurant's digital menu.</p>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Photo</th>
                    <th>Product Details</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($items)): ?>
                <tr>
                    <td colspan="5" class="text-center" style="padding: 6rem 2rem;">
                         <i class="fas fa-utensils" style="font-size: 3rem; color: #e2e8f0; margin-bottom: 1.5rem; display: block;"></i>
                         <p class="text-muted" style="font-weight: 600;">No items found in menu.</p>
                         <p style="font-size: 0.85rem; color: #94a3b8;">Add a new product using the form on the left.</p>
                    </td>
                </tr>
                <?php else: foreach($items as $item): ?>
                <tr>
                    <td>
                        <img src="<?php echo $item['image'] ? '../uploads/'.$item['image'] : 'https://placehold.co/100x100/f1f5f9/4f46e5?text=Food'; ?>" 
                             style="width: 50px; height: 50px; border-radius: 10px; object-fit: cover; border: 1px solid #e2e8f0;">
                    </td>
                    <td>
                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main);"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div style="font-size: 0.75rem; color: #94a3b8;">SKU: #ITEM<?php echo $item['id']; ?></div>
                    </td>
                    <td><span class="badge badge-primary"><?php echo htmlspecialchars($item['cat_name']); ?></span></td>
                    <td><span style="font-weight: 800; color: var(--primary); font-size: 1rem;"><?php echo $settings['currency_symbol'] . number_format($item['price'], 2); ?></span></td>
                    <td class="text-right">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="?delete=<?php echo $item['id']; ?>" class="btn-outline" style="color: var(--danger); border-color: rgba(239, 68, 68, 0.1); padding: 0.5rem 0.75rem; border-radius: 8px;" onclick="return confirm('Delete this menu item?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
