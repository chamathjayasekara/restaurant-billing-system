<?php
// C:\xampp\htdocs\POS System\admin\categories.php
include 'includes/header.php';

// Handle Add/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $name = sanitize($_POST['name']);
        if (!empty($name)) {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
        }
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem;">
    <!-- Add Category Form -->
    <div class="glass" style="padding: 2.5rem; height: fit-content;">
        <h3 style="margin-bottom: 0.5rem;">New Category</h3>
        <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 2rem;">Group your menu items for better organization.</p>
        
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Desserts, Pizza" required>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-plus"></i> Create Category
            </button>
        </form>
    </div>

    <!-- Categories List -->
    <div class="glass" style="padding: 2rem;">
        <div style="margin-bottom: 2rem;">
            <h3>Category Management</h3>
            <p class="text-muted">Edit or remove existing item groups.</p>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 100px;">ID</th>
                    <th>Category Name</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($cats)): ?>
                <tr>
                    <td colspan="3" class="text-center" style="padding: 6rem 2rem;">
                         <i class="fas fa-folder-open" style="font-size: 3rem; color: #e2e8f0; margin-bottom: 1.5rem; display: block;"></i>
                         <p class="text-muted" style="font-weight: 600;">No categories found.</p>
                         <p style="font-size: 0.85rem; color: #94a3b8;">Start by adding a new one on the left.</p>
                    </td>
                </tr>
                <?php else: foreach($cats as $cat): ?>
                <tr>
                    <td style="font-family: monospace; font-weight: 700; color: #94a3b8; font-size: 0.9rem;">#<?php echo $cat['id']; ?></td>
                    <td style="font-weight: 700; font-size: 1rem; color: var(--text-main);"><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td class="text-right">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="?delete=<?php echo $cat['id']; ?>" class="btn-outline" style="color: var(--danger); border-color: rgba(239, 68, 68, 0.1); padding: 0.5rem 0.75rem; border-radius: 8px;" onclick="return confirm('Delete this category?')">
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
