<?php
// C:\xampp\htdocs\POS System\admin\index.php
include 'includes/header.php';

// Fetch Summary Stats
$today = date('Y-m-d');
$sales_stmt = $pdo->prepare("SELECT SUM(net_total) as total_sales, COUNT(id) as total_orders FROM orders WHERE DATE(order_date) = ?");
$sales_stmt->execute([$today]);
$stats = $sales_stmt->fetch();

$item_count = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
$cat_count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
?>

<div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="stat-card glass" style="padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(0, 122, 255, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-wallet"></i>
        </div>
        <div>
            <span class="stat-label" style="display: block; font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Today's Sales</span>
            <span class="stat-value" style="display: block; font-size: 1.6rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.02em;"><?php echo $settings['currency_symbol'] . number_format($stats['total_sales'] ?? 0, 2); ?></span>
        </div>
    </div>
    <div class="stat-card glass" style="padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(52, 199, 89, 0.1); color: var(--success); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <div>
            <span class="stat-label" style="display: block; font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Orders Today</span>
            <span class="stat-value" style="display: block; font-size: 1.6rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.02em;"><?php echo $stats['total_orders'] ?? 0; ?></span>
        </div>
    </div>
    <div class="stat-card glass" style="padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(255, 149, 0, 0.1); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-utensils"></i>
        </div>
        <div>
            <span class="stat-label" style="display: block; font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Menu Items</span>
            <span class="stat-value" style="display: block; font-size: 1.6rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.02em;"><?php echo $item_count; ?></span>
        </div>
    </div>
    <div class="stat-card glass" style="padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(255, 59, 48, 0.1); color: var(--danger); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-tags"></i>
        </div>
        <div>
            <span class="stat-label" style="display: block; font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Categories</span>
            <span class="stat-value" style="display: block; font-size: 1.6rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.02em;"><?php echo $cat_count; ?></span>
        </div>
    </div>
</div>

<?php
// Fetch Sales Data for Mini Chart (Last 7 days)
$days = [];
$totals = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $days[] = date('D', strtotime($date));
    $stmt = $pdo->prepare("SELECT SUM(net_total) FROM orders WHERE DATE(order_date) = ?");
    $stmt->execute([$date]);
    $totals[] = (float)$stmt->fetchColumn() ?: 0;
}
?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <div class="recent-orders-section glass" style="padding: 1.5rem;">
        <h3>Recent Orders</h3>
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 0.75rem; margin-top: 1rem;">
            <thead>
                <tr style="text-align: left; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 0.75rem 1rem;">Order ID</th>
                    <th style="padding: 0.75rem 1rem;">Time</th>
                    <th style="padding: 0.75rem 1rem;">Amount</th>
                    <th style="padding: 0.75rem 1rem;">Method</th>
                    <th style="padding: 0.75rem 1rem;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $orders_stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");
                $orders = $orders_stmt->fetchAll();
                if(empty($orders)):
                ?>
                <tr><td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">No orders found today.</td></tr>
                <?php else: foreach($orders as $order): ?>
                <tr style="background: rgba(255,255,255,0.4); transition: transform 0.2s;">
                    <td style="padding: 1rem; border-radius: 12px 0 0 12px; font-weight: 700;">#<?php echo $order['id']; ?></td>
                    <td style="padding: 1rem; color: var(--text-muted);"><?php echo date('H:i', strtotime($order['order_date'])); ?></td>
                    <td style="padding: 1rem; font-weight: 700; color: var(--primary);"><?php echo $settings['currency_symbol'] . number_format($order['net_total'], 2); ?></td>
                    <td style="padding: 1rem;"><span style="font-size: 0.85rem; background: #e2e8f0; padding: 0.25rem 0.6rem; border-radius: 6px; font-weight: 600;"><?php echo $order['payment_method']; ?></span></td>
                    <td style="padding: 1rem; border-radius: 0 12px 12px 0;">
                        <span style="display: inline-flex; align-items: center; gap: 0.4rem; color: var(--success); background: rgba(16, 185, 129, 0.1); padding: 0.4rem 0.8rem; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                            <i class="fas fa-check-circle" style="font-size: 0.85rem;"></i> Completed
                        </span>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Mini Chart for Visuals -->
    <div class="glass" style="padding: 1.5rem;">
        <h3>Quick Sales View</h3>
        <div style="height: 250px;">
            <canvas id="miniSalesChart"></canvas>
        </div>
    </div>
</div>

<script>
    const mCtx = document.getElementById('miniSalesChart').getContext('2d');
    const gradient = mCtx.createLinearGradient(0, 0, 0, 250);
    gradient.addColorStop(0, '#6366f1');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0.1)');

    new Chart(mCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($days); ?>,
            datasets: [{
                label: 'Sales',
                data: <?php echo json_encode($totals); ?>,
                borderColor: '#6366f1',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { 
                y: { 
                    display: true, 
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: { color: '#64748b', font: { size: 10 } }
                }, 
                x: { 
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { size: 10, weight: '600' } }
                } 
            }
        }
    });
</script>
<?php include 'includes/footer.php'; ?>
