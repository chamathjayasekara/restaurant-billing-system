<?php
// C:\xampp\htdocs\POS System\admin\orders.php
include 'includes/header.php';

// Pagination or filtering can be added here
$query = "SELECT * FROM orders ORDER BY order_date DESC";
$orders = $pdo->query($query)->fetchAll();
?>

<div class="glass" style="padding: 2.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
        <div>
            <h3 style="font-size: 1.75rem; margin-bottom: 0.5rem;">Sales Transactions</h3>
            <p class="text-muted">Review all orders and payment history recorded in the system.</p>
        </div>
        <div class="header-actions">
            <button class="btn-outline" onclick="window.print()"><i class="fas fa-print"></i> Print Report</button>
            <button class="btn-primary" onclick="exportToExcel()"><i class="fas fa-file-export"></i> Export CSV</button>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date & Time</th>
                <th>Payment Method</th>
                <th>Subtotal</th>
                <th>Tax</th>
                <th style="text-align: right;">Net Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($orders)): ?>
            <tr><td colspan="6" style="text-align: center; padding: 4rem; color: var(--text-muted);">No sales recorded yet.</td></tr>
            <?php else: foreach($orders as $order): ?>
            <tr>
                <td style="font-family: monospace; font-weight: 700; color: var(--text-main);">#<?php echo $order['id']; ?></td>
                <td style="color: var(--text-muted); font-size: 0.9rem;">
                    <i class="far fa-calendar-alt" style="margin-right: 0.5rem; opacity: 0.5;"></i>
                    <?php echo date('d M Y, H:i', strtotime($order['order_date'])); ?>
                </td>
                <td>
                    <span class="badge badge-primary">
                        <i class="fas fa-credit-card" style="margin-right: 0.4rem; font-size: 0.8rem;"></i>
                        <?php echo $order['payment_method']; ?>
                    </span>
                </td>
                <td style="font-weight: 600;"><?php echo $settings['currency_symbol'] . number_format($order['total_amount'], 2); ?></td>
                <td style="color: var(--secondary); font-weight: 600;"><?php echo $settings['currency_symbol'] . number_format($order['tax'], 2); ?></td>
                <td style="text-align: right;">
                    <span style="font-size: 1.1rem; font-weight: 800; color: var(--primary);">
                        <?php echo $settings['currency_symbol'] . number_format($order['net_total'], 2); ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
