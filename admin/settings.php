<?php
// C:\xampp\htdocs\POS System\admin\settings.php
include 'includes/header.php';

// Handle Update
$settings['receipt_footer'] = $settings['receipt_footer'] ?? 'Thank you for your business!';
$settings['receipt_font_size'] = $settings['receipt_font_size'] ?? 12;
$settings['receipt_logo'] = $settings['receipt_logo'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $business_name = sanitize($_POST['business_name']);
    $business_address = sanitize($_POST['business_address']);
    $business_phone = sanitize($_POST['business_phone']);
    $tax_percent = (float)$_POST['tax_percent'];
    $currency_symbol = sanitize($_POST['currency_symbol']);
    $receipt_footer = sanitize($_POST['receipt_footer']);
    $receipt_font_size = (int)$_POST['receipt_font_size'];
    
    // Handle Logo Upload
    $receipt_logo = $settings['receipt_logo'];
    if (!empty($_FILES['receipt_logo']['name'])) {
        $receipt_logo = 'logo_' . time() . '_' . $_FILES['receipt_logo']['name'];
        move_uploaded_file($_FILES['receipt_logo']['tmp_name'], '../uploads/' . $receipt_logo);
    }

    $stmt = $pdo->prepare("UPDATE settings SET business_name=?, business_address=?, business_phone=?, tax_percent=?, currency_symbol=?, receipt_footer=?, receipt_logo=?, receipt_font_size=? WHERE id = 1");
    $stmt->execute([$business_name, $business_address, $business_phone, $tax_percent, $currency_symbol, $receipt_footer, $receipt_logo, $receipt_font_size]);
    
    // Refresh settings variable
    $settings['business_name'] = $business_name;
    $settings['business_address'] = $business_address;
    $settings['business_phone'] = $business_phone;
    $settings['tax_percent'] = $tax_percent;
    $settings['currency_symbol'] = $currency_symbol;
    $settings['receipt_footer'] = $receipt_footer;
    $settings['receipt_logo'] = $receipt_logo;
    $settings['receipt_font_size'] = $receipt_font_size;
    $msg = "Settings updated successfully!";
}
?>

<div style="max-width: 900px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem;">
    <?php if(isset($msg)): ?>
        <div class="glass" style="padding: 1.25rem; border-left: 5px solid var(--success); color: var(--success); font-weight: 700; display: flex; align-items: center; gap: 0.75rem;">
            <i class="fas fa-check-circle" style="font-size: 1.25rem;"></i> <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <div class="glass" style="padding: 2.5rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; right: 0; padding: 2rem; opacity: 0.05; font-size: 8rem; pointer-events: none;">
            <i class="fas fa-cog"></i>
        </div>

        <div style="margin-bottom: 2.5rem;">
            <h3 style="font-size: 1.75rem; margin-bottom: 0.5rem;">System Configuration</h3>
            <p class="text-muted">Manage your business profile, tax settings, and receipt preferences.</p>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div class="form-group">
                    <label class="form-label">Business Name</label>
                    <input type="text" name="business_name" class="form-control" value="<?php echo htmlspecialchars($settings['business_name']); ?>" placeholder="Enter business name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" name="business_phone" class="form-control" value="<?php echo htmlspecialchars($settings['business_phone']); ?>" placeholder="+1 234 567 890">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Business Address</label>
                <textarea name="business_address" class="form-control" rows="3" placeholder="Full business address..."><?php echo htmlspecialchars($settings['business_address']); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div class="form-group">
                    <label class="form-label">Default Tax Rate (%)</label>
                    <div style="position: relative;">
                        <input type="number" step="0.01" name="tax_percent" class="form-control" value="<?php echo $settings['tax_percent']; ?>" placeholder="0.00">
                        <span style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-weight: 700;">%</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Currency Symbol</label>
                    <input type="text" name="currency_symbol" class="form-control" value="<?php echo htmlspecialchars($settings['currency_symbol']); ?>" placeholder="$">
                </div>
            </div>

            <div style="border-top: 1px solid var(--glass-border); margin: 1rem 0 2rem 0; padding-top: 2rem;">
                <h4 style="margin-bottom: 1.5rem; color: var(--primary);"><i class="fas fa-print"></i> Receipt Customization</h4>
                
                <div class="form-group">
                    <label class="form-label">Receipt Footer Note</label>
                    <input type="text" name="receipt_footer" class="form-control" value="<?php echo htmlspecialchars($settings['receipt_footer']); ?>" placeholder="Thank you for your visit!">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div class="form-group">
                        <label class="form-label">Bill Font Size (px)</label>
                        <input type="number" name="receipt_font_size" class="form-control" value="<?php echo $settings['receipt_font_size']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Business Logo</label>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <?php if($settings['receipt_logo']): ?>
                                <img src="../uploads/<?php echo $settings['receipt_logo']; ?>" style="height: 48px; width: 48px; object-fit: cover; border-radius: 8px; border: 2px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <?php else: ?>
                                <div style="height: 48px; width: 48px; border-radius: 8px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="receipt_logo" class="form-control" accept="image/*" style="padding: 0.5rem;">
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-primary" style="padding: 1rem 3rem;">
                    <i class="fas fa-save"></i> Save All Settings
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
