<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['new_status'])) {
    $allowed = array('Completed', 'Cancelled', 'Refunded');
    $new_status = $_POST['new_status'];
    $order_id = (int) $_POST['order_id'];

    if (in_array($new_status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
        $stmt->execute(['status' => $new_status, 'id' => $order_id]);

        if ($new_status === 'Completed') {
            header("Location: sales.php?completed=" . $order_id);
        } else {
            header("Location: orders.php?msg=" . urlencode("Order #KP-{$order_id} marked as {$new_status}."));
        }
        exit();
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_order_id'])) {
    $remove_id = (int) $_POST['remove_order_id'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = :id AND status = 'Cancelled'");
    $stmt->execute(['id' => $remove_id]);

    header("Location: orders.php?msg=" . urlencode("Order #KP-{$remove_id} removed from history."));
    exit();
}


$start_date    = $_GET['start_date'] ?? '';
$end_date      = $_GET['end_date'] ?? '';
$status_filter = $_GET['status'] ?? '';

$conditions = array();
$params = array();

if (!empty($start_date)) { $conditions[] = "DATE(created_at) >= :sd"; $params['sd'] = $start_date; }
if (!empty($end_date))   { $conditions[] = "DATE(created_at) <= :ed"; $params['ed'] = $end_date; }
if (!empty($status_filter)) { $conditions[] = "status = :st"; $params['st'] = $status_filter; }

$sql = "SELECT * FROM orders" . (!empty($conditions) ? " WHERE " . implode(" AND ", $conditions) : "") . " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$active_total = 0;
foreach ($orders as $o) {
    if (!in_array($o['status'], array('Cancelled', 'Refunded'))) $active_total += (float) $o['total_amount'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | Kape at Pahinga</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-left"><a href="dashboard.php" class="brand"><span class="brand-icon">☕</span><span class="brand-name">KAPE AT PAHINGA</span></a></div>
        <nav class="nav-links">
            <a href="dashboard.php">Menu</a>
            <a href="orders.php" class="active">Order History</a>
            <a href="sales.php">Sales</a>
            <a href="locations.php">Locations</a>
            <a href="about.php">About Us</a>
        </nav>
        <div class="nav-right">
            <div class="user-menu"><span class="user-avatar">👤</span><span class="username-label"><?= htmlspecialchars($_SESSION['username']) ?></span></div>
            <a href="actions/logout.php" class="btn-logout-nav">Log Out</a>
        </div>
    </header>

    <main class="history-container">
        <div class="history-header">
            <div><h1>Order History</h1><p>Complete, cancel, or refund orders. Cancelled and refunded orders are excluded from Sales.</p></div>
            <a href="dashboard.php" class="btn-new-order">+ Place New Order</a>
        </div>

        <div class="filter-bar">
            <form method="GET" action="orders.php" class="filter-form">
                <div class="filter-field"><label>From Date</label><input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></div>
                <div class="filter-field"><label>To Date</label><input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></div>
                <div class="filter-field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Status</option>
                        <option value="Pending" <?= $status_filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Completed" <?= $status_filter === 'Completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="Cancelled" <?= $status_filter === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        <option value="Refunded" <?= $status_filter === 'Refunded' ? 'selected' : '' ?>>Refunded</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-filter">Filter</button>
                    <a href="orders.php?start_date=<?= date('Y-m-d') ?>&end_date=<?= date('Y-m-d') ?>" class="btn-quick">Today</a>
                    <a href="orders.php" class="btn-quick">Reset</a>
                </div>
            </form>
            <div class="summary-pill"><span>Showing <?= count($orders) ?> order(s)</span><strong>Active Total: ₱<?= number_format($active_total, 2) ?></strong></div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert-banner"><?= htmlspecialchars($_GET['msg']) ?> (Excluded from Sales)</div>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <div class="empty-state"><p style="margin-bottom: 1rem;">No orders found.</p><a href="orders.php" class="btn-new-order">Show All Orders</a></div>
        <?php else: ?>
            <div class="orders-stack">
                <?php foreach ($orders as $order):
                    $st = $order['status'];
                    $badge = $st === 'Completed' ? 'status-completed' : ($st === 'Cancelled' ? 'status-cancelled' : ($st === 'Refunded' ? 'status-refunded' : 'status-pending'));
                    $void = in_array($st, array('Cancelled', 'Refunded'));
                ?>
                    <div class="order-history-card" style="<?= $void ? 'opacity:0.72;' : '' ?>">
                        <div>
                            <div class="order-top-row">
                                <span class="ticket-id">#KP-<?= $order['id'] ?></span>
                                <span class="pill-badge <?= $badge ?>"><?= htmlspecialchars($st) ?></span>
                                <span class="pill-badge info-badge"><?= htmlspecialchars(ucfirst($order['fulfillment_type'])) ?> &bull; <?= htmlspecialchars($order['payment_method']) ?></span>
                            </div>
                            <p class="items-list-text" style="<?= $void ? 'text-decoration:line-through;color:#78695F;' : '' ?>"><?= htmlspecialchars($order['items_summary']) ?></p>
                            <span class="order-subtext">Ordered by <strong><?= htmlspecialchars($order['customer_username']) ?></strong> &bull; <?= date('M d, Y • h:i A', strtotime($order['created_at'])) ?></span>
                        </div>
                        <div class="order-right-box">
                            <span class="price-total" style="<?= $void ? 'text-decoration:line-through;color:#842029;' : '' ?>">₱<?= number_format($order['total_amount'], 2) ?></span>
                            <div class="action-btns">
                                <?php if ($st === 'Pending'): ?>
                                    <form method="POST"><input type="hidden" name="order_id" value="<?= $order['id'] ?>"><input type="hidden" name="new_status" value="Completed"><button type="submit" class="btn-mark-done">✓ Complete</button></form>
                                    <form method="POST" onsubmit="return confirm('Cancel Order #KP-<?= $order['id'] ?>?');"><input type="hidden" name="order_id" value="<?= $order['id'] ?>"><input type="hidden" name="new_status" value="Cancelled"><button type="submit" class="btn-cancel-order">✕ Cancel</button></form>
                                 <?php elseif ($st === 'Completed'): ?>
     <form method="POST" onsubmit="return confirm('Refund Order #KP-<?= $order['id'] ?>?')">...
 <?php elseif ($st === 'Cancelled'): ?>
    <form method="POST" onsubmit="return confirm('Remove Cancelled Order #KP-<?= $order['id'] ?>?')">
        <input type="hidden" name="remove_order_id" value="<?= $order['id'] ?>">
         <button type="submit" style="background: #7f8c8d; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
             🗑 Remove
         </button>
     </form>
 <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
