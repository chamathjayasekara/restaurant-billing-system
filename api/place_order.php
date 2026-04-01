<?php
// C:\xampp\htdocs\POS System\api\place_order.php
require_once '../includes/config.php';

header('Content-Type: application/json');

// Session check
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access. Please login.']);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['items'])) {
        echo json_encode(['status' => 'error', 'message' => 'No items provided']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $subtotal = $data['subtotal'];
        $tax = $data['tax'];
        $discount = $data['discount'];
        $total = $data['total'];
        $payment_method = 'Cash'; // Default for demo
        $user_id = $_SESSION['user_id']; // Use actual user_id from session

        // Insert Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, discount, tax, net_total, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $subtotal, $discount, $tax, $total, $payment_method]);
        $order_id = $pdo->lastInsertId();

        // Insert Order Items
        $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, item_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
        foreach($data['items'] as $item) {
            $item_stmt->execute([
                $order_id,
                $item['id'],
                $item['quantity'],
                $item['price'],
                $item['price'] * $item['quantity']
            ]);
        }

        $pdo->commit();
        echo json_encode(['status' => 'success', 'order_id' => $order_id]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>
