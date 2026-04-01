<?php
// C:\xampp\htdocs\POS System\admin\reports.php
include 'includes/header.php';

// Fetch Sales Data for Chart (Last 7 days)
$days = [];
$totals = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $days[] = date('D, d M', strtotime($date));
    
    $stmt = $pdo->prepare("SELECT SUM(net_total) FROM orders WHERE DATE(order_date) = ?");
    $stmt->execute([$date]);
    $totals[] = (float)$stmt->fetchColumn() ?: 0;
}

// Fetch Category-wise breakdown
$cat_stmt = $pdo->query("
    SELECT c.name, SUM(oi.subtotal) as total_sales 
    FROM order_items oi
    JOIN menu_items mi ON oi.item_id = mi.id
    JOIN categories c ON mi.category_id = c.id
    GROUP BY c.id
");
$cat_data = $cat_stmt->fetchAll();
?>

<div style="display: flex; flex-direction: column; gap: 2.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="font-size: 1.75rem; margin-bottom: 0.5rem;">Business Intelligence Reports</h3>
            <p class="text-muted">Analyze your restaurant's performance and inventory trends.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button class="btn-outline" onclick="window.print()"><i class="fas fa-print"></i> Print PDF</button>
            <button class="btn-primary" onclick="window.print()"><i class="fas fa-file-export"></i> Export Report</button>
        </div>
    </div>

    <!-- Charts Row -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div class="glass" style="padding: 2rem; min-height: 400px; display: flex; flex-direction: column;">
            <h4 style="margin-bottom: 1.5rem;"><i class="fas fa-chart-line" style="margin-right: 0.5rem; color: var(--primary);"></i> Revenue Trend (Last 7 Days)</h4>
            <div style="flex-grow: 1; position: relative;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="glass" style="padding: 2rem; min-height: 400px; display: flex; flex-direction: column;">
            <h4 style="margin-bottom: 1.5rem;"><i class="fas fa-chart-pie" style="margin-right: 0.5rem; color: var(--secondary);"></i> Sales by Category</h4>
            <div style="flex-grow: 1; position: relative;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Performance Details Table -->
    <div class="glass" style="padding: 2rem;">
        <div style="margin-bottom: 1.5rem;">
            <h3>Detailed Performance</h3>
            <p class="text-muted">Breakdown of revenue across all menu categories.</p>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Total Sales</th>
                    <th>Status</th>
                    <th style="text-align: right;">Performance</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($cat_data)): ?>
                <tr><td colspan="4" style="text-align: center; padding: 4rem; color: var(--text-muted);">No sales data available.</td></tr>
                <?php else: foreach($cat_data as $row): ?>
                <tr>
                    <td style="font-weight: 700; font-size: 1.1rem; color: var(--text-main);"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td style="font-weight: 800; color: var(--primary);"><?php echo $settings['currency_symbol'] . number_format($row['total_sales'], 2); ?></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td style="text-align: right;">
                        <span style="color: var(--success); font-weight: 700;">
                            <i class="fas fa-arrow-up" style="font-size: 0.8rem;"></i> Dynamic
                        </span>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Revenue Line Chart
    const ctx1 = document.getElementById('revenueChart').getContext('2d');
    const revGradient = ctx1.createLinearGradient(0, 0, 0, 300);
    revGradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
    revGradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($days); ?>,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode($totals); ?>,
                borderColor: '#6366f1',
                backgroundColor: revGradient,
                fill: true,
                tension: 0.4,
                borderWidth: 4,
                pointRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 2,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: { color: '#64748b', font: { size: 11, weight: '600' } }
                },
                x: { 
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { size: 11, weight: '600' } }
                }
            }
        }
    });

    // Category Doughnut Chart
    const ctx2 = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_column($cat_data, 'name')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($cat_data, 'total_sales')); ?>,
                backgroundColor: ['#6366f1', '#f43f5e', '#f59e0b', '#10b981', '#8b5cf6', '#06b6d4'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { 
                    position: 'bottom', 
                    labels: { 
                        usePointStyle: true, 
                        padding: 20,
                        font: { size: 12, weight: '600' },
                        color: '#64748b'
                    } 
                }
            }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
