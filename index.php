<?php
// C:\xampp\htdocs\POS System\index.php
require_once 'includes/config.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) { redirect('login.php'); }

// Fetch Categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

// Fetch Menu Items (Default: All or first category)
$items_stmt = $pdo->query("SELECT m.*, c.name as cat_name FROM menu_items m JOIN categories c ON m.category_id = c.id WHERE m.status = 'Available' ORDER BY m.name ASC");
$items = $items_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System | Star Restaurant</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar no-print">
            <div class="brand">
                <i class="fas fa-utensils"></i>
                <span>STAR POS</span>
            </div>
            <nav class="nav-links">
                <li class="nav-item"><a href="index.php" class="nav-link active"><i class="fas fa-cash-register"></i> POS</a></li>
                <li class="nav-item"><a href="admin/orders.php" class="nav-link"><i class="fas fa-history"></i> History</a></li>
                <li class="nav-item"><a href="admin/index.php" class="nav-link"><i class="fas fa-chart-line"></i> Admin</a></li>
                <li class="nav-item"><a href="admin/settings.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a></li>
            </nav>
            
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <span class="user-role"><?php echo $_SESSION['role']; ?></span>
                </div>
                <a href="logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-power-off"></i>
                </a>
            </div>
        </aside>

        <!-- Main POS Area -->
        <main class="main-content">
            <header class="top-nav no-print">
                <div class="greeting">
                    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
                    <p class="text-muted"><?php echo date('l, d M Y'); ?></p>
                </div>
                <div class="header-actions">
                    <button class="btn-outline" onclick="window.location.reload()"><i class="fas fa-sync"></i> Refresh Menu</button>
                </div>
            </header>

            <div class="pos-grid">
                <!-- Menu / Items Section -->
                <section class="menu-section glass">
                    <div class="categories-scroll no-print">
                        <div class="category-tag active" data-id="all">All Items</div>
                        <?php foreach($categories as $cat): ?>
                            <div class="category-tag" data-id="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></div>
                        <?php endforeach; ?>
                    </div>

                    <div class="items-grid" id="items-container">
                        <?php if(empty($items)): ?>
                            <div style="grid-column: 1/-1; text-align: center; padding: 2rem;">
                                <p class="text-muted">No items found. Please add categories and items in Admin Panel.</p>
                                <a href="admin/items.php" class="btn-primary" style="margin-top: 1rem; display: inline-block;">Go to Admin</a>
                            </div>
                        <?php else: ?>
                            <?php foreach($items as $item): ?>
                                <div class="menu-item-card" data-category="<?php echo $item['category_id']; ?>" onclick="addToCart(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                    <img src="<?php echo $item['image'] ? 'uploads/'.$item['image'] : 'https://placehold.co/200x150/f8fafc/4f46e5?text=Food'; ?>" class="menu-item-image" alt="<?php echo $item['name']; ?>">
                                    <div class="menu-item-info">
                                        <span class="item-name"><?php echo $item['name']; ?></span>
                                        <span class="item-price"><?php echo $settings['currency_symbol']; ?><?php echo number_format($item['price'], 2); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Cart / Order Section -->
                <section class="cart-panel glass">
                    <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0;">
                        <h3>Current Order</h3>
                    </div>
                    
                    <div class="cart-items" id="cart-items">
                        <!-- Items will be injected here via JS -->
                        <div class="empty-cart-msg">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Select items to start an order</p>
                        </div>
                    </div>

                    <div class="cart-summary">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="subtotal"><?php echo $settings['currency_symbol']; ?>0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax (<?php echo $settings['tax_percent']; ?>%)</span>
                            <span id="tax-amount"><?php echo $settings['currency_symbol']; ?>0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Discount</span>
                            <input type="number" id="discount-input" placeholder="0" style="width: 60px; text-align: right; border: 1px solid #e2e8f0; border-radius: 4px;" onchange="updateCartUI()">
                        </div>
                        <div class="summary-row total-row">
                            <span>Total</span>
                            <span id="total-amount"><?php echo $settings['currency_symbol']; ?>0.00</span>
                        </div>
                        
                        <div style="margin-top: 1.5rem; display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                            <button class="btn-outline" onclick="clearCart()"><i class="fas fa-trash"></i> Cancel</button>
                            <button class="btn-checkout" id="btn-checkout" onclick="handleCheckout()"><i class="fas fa-check"></i> Place Order</button>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <!-- Bill/Receipt Modal -->
    <div class="modal" id="receipt-modal">
        <div class="modal-content glass">
            <button class="no-print" style="position: absolute; top: 1rem; right: 1rem; border: none; background: none; cursor: pointer; font-size: 1.5rem;" onclick="closeModal()">×</button>
            <div id="receipt-print" class="receipt-preview">
                <!-- JS will inject content here -->
            </div>
            <div style="margin-top: 2rem; display: flex; gap: 1rem;" class="no-print">
                <button class="btn-outline" onclick="window.print()" style="flex: 1;"><i class="fas fa-print"></i> Print Receipt</button>
                <button class="btn-primary" onclick="downloadPDF()" style="flex: 1;"><i class="fas fa-file-pdf"></i> Save PDF</button>
            </div>
        </div>
    </div>

    <!-- JS Libs -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        // Global variables
        const currencySymbol = '<?php echo $settings['currency_symbol']; ?>';
        const taxPercent = <?php echo (float)$settings['tax_percent']; ?>;
        let cart = [];

        // Add to cart
        function addToCart(item) {
            const existing = cart.find(i => i.id === item.id);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({...item, quantity: 1});
            }
            updateCartUI();
            
            // Subtle feedback animation
            const cards = document.querySelectorAll('.menu-item-card');
            cards.forEach(card => {
                if(card.textContent.includes(item.name)) {
                    card.style.transform = 'scale(0.95)';
                    setTimeout(() => card.style.transform = '', 100);
                }
            });
        }

        // Update Cart UI
        function updateCartUI() {
            const container = document.getElementById('cart-items');
            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="empty-cart-msg">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Select items to start an order</p>
                    </div>`;
                updateSummary(0, 0, 0);
                return;
            }

            let html = '';
            let subtotal = 0;

            cart.forEach((item, index) => {
                const itemSub = item.price * item.quantity;
                subtotal += itemSub;
                html += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <span class="item-name">${item.name}</span>
                            <span class="text-muted" style="font-size: 0.8rem;">${currencySymbol}${Number(item.price).toFixed(2)}</span>
                        </div>
                        <div class="cart-qty-controls">
                            <button class="btn-qty" onclick="changeQty(${index}, -1)">-</button>
                            <span style="font-weight: 600; min-width: 20px; text-align: center;">${item.quantity}</span>
                            <button class="btn-qty" onclick="changeQty(${index}, 1)">+</button>
                        </div>
                        <div style="font-weight: 600; width: 80px; text-align: right;">
                            ${currencySymbol}${itemSub.toFixed(2)}
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            
            // Calculate Total
            const taxAmount = (subtotal * taxPercent) / 100;
            const discount = parseFloat(document.getElementById('discount-input').value) || 0;
            const total = subtotal + taxAmount - discount;

            updateSummary(subtotal, taxAmount, total);
        }

        function changeQty(index, delta) {
            cart[index].quantity += delta;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            updateCartUI();
        }

        function updateSummary(sub, tax, total) {
            document.getElementById('subtotal').textContent = currencySymbol + sub.toFixed(2);
            document.getElementById('tax-amount').textContent = currencySymbol + tax.toFixed(2);
            document.getElementById('total-amount').textContent = currencySymbol + total.toFixed(2);
        }

        function clearCart() {
            if (confirm('Discard current order?')) {
                cart = [];
                document.getElementById('discount-input').value = 0;
                updateCartUI();
            }
        }

        // Securely pass PHP settings to JS
        const businessLogo = <?php echo json_encode($settings['receipt_logo'] ?? ''); ?>;
        const businessName = <?php echo json_encode($settings['business_name']); ?>;
        const businessAddress = <?php echo json_encode($settings['business_address']); ?>;
        const businessPhone = <?php echo json_encode($settings['business_phone']); ?>;
        const receiptFooter = <?php echo json_encode($settings['receipt_footer'] ?? 'Thank you!'); ?>;

        // Checkout & Receipt Generation
        async function handleCheckout() {
            if (cart.length === 0) return alert('Add items to order first');
            
            const subtotal = cart.reduce((acc, i) => acc + (i.price * i.quantity), 0);
            const taxAmountCalc = (subtotal * taxPercent) / 100;
            const discount = parseFloat(document.getElementById('discount-input').value) || 0;
            const total = subtotal + taxAmountCalc - discount;

            // Send data to server
            const checkoutData = {
                items: cart,
                subtotal: subtotal,
                tax: taxAmountCalc,
                discount: discount,
                total: total
            };

            try {
                const response = await fetch('api/place_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(checkoutData)
                });
                const result = await response.json();

                if (result.status === 'success') {
                    // Beautiful Receipt Design
                    let receiptHTML = `
                        <div class="receipt-header">
                            ${businessLogo ? `<img src="uploads/${businessLogo}" style="height: 60px; margin-bottom: 10px;">` : ''}
                            <h2>${businessName}</h2>
                            <p>${businessAddress}</p>
                            <p>Contact: ${businessPhone}</p>
                        </div>
                        <div class="receipt-divider"></div>
                        <div style="font-size: 0.85rem; margin-bottom: 10px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span>Order ID: #${result.order_id}</span>
                                <span>Date: ${new Date().toLocaleDateString()}</span>
                            </div>
                            <div>Time: ${new Date().toLocaleTimeString()}</div>
                        </div>
                        <div class="receipt-divider"></div>
                        <table class="receipt-table">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">Item</th>
                                    <th style="text-align: center; width: 15%;">Qty</th>
                                    <th style="text-align: right; width: 35%;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${cart.map(i => `
                                    <tr>
                                        <td>${i.name}</td>
                                        <td style="text-align: center;">${i.quantity}</td>
                                        <td style="text-align: right;">${currencySymbol}${(i.price * i.quantity).toFixed(2)}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                        <div class="receipt-divider"></div>
                        <table class="receipt-summary">
                            <tr>
                                <td>Subtotal:</td>
                                <td style="text-align: right;">${currencySymbol}${subtotal.toFixed(2)}</td>
                            </tr>
                            <tr>
                                <td>Tax (${taxPercent}%):</td>
                                <td style="text-align: right;">${currencySymbol}${taxAmountCalc.toFixed(2)}</td>
                            </tr>
                            ${discount > 0 ? `
                            <tr>
                                <td>Discount:</td>
                                <td style="text-align: right; color: var(--danger);">- ${currencySymbol}${discount.toFixed(2)}</td>
                            </tr>` : ''}
                            <tr>
                                <td class="total-label">NET TOTAL:</td>
                                <td class="total-value">${currencySymbol}${total.toFixed(2)}</td>
                            </tr>
                        </table>
                        <div class="receipt-footer">
                            <p>${receiptFooter}</p>
                            <p>Powered by STAR POS</p>
                        </div>
                    `;

                    document.getElementById('receipt-print').innerHTML = receiptHTML;
                    document.getElementById('receipt-modal').classList.add('show');
                } else {
                    alert('Order failed: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Checkout failed. Please try again.');
            }
        }

        function closeModal() {
            document.getElementById('receipt-modal').classList.remove('show');
            cart = [];
            document.getElementById('discount-input').value = 0;
            updateCartUI();
        }

        function downloadPDF() {
            const element = document.getElementById('receipt-print');
            const opt = {
                margin: 10,
                filename: `Receipt_${Date.now()}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().from(element).set(opt).save();
        }

        // Category filtering
        document.querySelectorAll('.category-tag').forEach(tag => {
            tag.addEventListener('click', () => {
                document.querySelectorAll('.category-tag').forEach(t => t.classList.remove('active'));
                tag.classList.add('active');
                
                const catId = tag.dataset.id;
                const items = document.querySelectorAll('.menu-item-card');
                
                items.forEach(item => {
                    if (catId === 'all' || item.dataset.category === catId) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
