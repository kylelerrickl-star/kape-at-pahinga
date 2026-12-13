<?php
session_start();
header('Content-Type: application/json');
require '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Session expired. Please log in again.']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['items'])) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty.']);
    exit();
}

$itemLines = array();
foreach ($data['items'] as $item) {
    $qty = (int) $item['qty'];
    $itemLines[] = "{$qty}x {$item['name']} ({$item['spec']})";
}
$items_summary = implode(', ', $itemLines);

try {
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, customer_username, fulfillment_type, payment_method, items_summary, subtotal, fee, discount, total_amount)
        VALUES (:user_id, :username, :fulfillment, :payment_method, :items_summary, :subtotal, :fee, :discount, :total)
    ");

    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'fulfillment' => $data['fulfillment'] ?? 'pickup',
        'payment_method' => $data['payment_method'] ?? 'Cash',
        'items_summary' => $items_summary,
        'subtotal' => (float) ($data['subtotal'] ?? 0),
        'fee' => (float) ($data['fee'] ?? 0),
        'discount' => (float) ($data['discount'] ?? 0),
        'total' => (float) ($data['total'] ?? 0)
    ]);

    echo json_encode([
        'success' => true,
        'order_id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
