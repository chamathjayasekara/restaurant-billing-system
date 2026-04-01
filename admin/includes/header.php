<?php
// C:\xampp\htdocs\POS System\admin\includes\header.php
require_once dirname(__DIR__) . '/../includes/config.php';

// Check admin session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    redirect('../login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | POS System</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="app-container">
<?php
// Function to check if current page is active
function isActive($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current == $page) ? 'active' : '';
}
?>
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="brand">
                <i class="fas fa-user-shield"></i>
                <span>ADMIN PANEL</span>
            </div>
            <nav class="nav-links">
                <li class="nav-item"><a href="index.php" class="nav-link <?php echo isActive('index.php'); ?>"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a href="categories.php" class="nav-link <?php echo isActive('categories.php'); ?>"><i class="fas fa-th-list"></i> Categories</a></li>
                <li class="nav-item"><a href="items.php" class="nav-link <?php echo isActive('items.php'); ?>"><i class="fas fa-hamburger"></i> Menu Items</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link <?php echo isActive('orders.php'); ?>"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li class="nav-item"><a href="reports.php" class="nav-link <?php echo isActive('reports.php'); ?>"><i class="fas fa-chart-bar"></i> Reports</a></li>
                <li class="nav-item"><a href="settings.php" class="nav-link <?php echo isActive('settings.php'); ?>"><i class="fas fa-cog"></i> Settings</a></li>
                <li class="nav-item" style="margin-top: 2rem;"><a href="../index.php" class="nav-link"><i class="fas fa-desktop"></i> Go to POS</a></li>
            </nav>
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                    <span class="user-role">System Administrator</span>
                </div>
                <a href="../logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-power-off"></i>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-nav">
                <div class="greeting">
                    <h1>Administration</h1>
                    <p class="text-muted"><?php echo date('l, d M Y'); ?></p>
                </div>
            </header>
