<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['refund_order_id'])) {
    $oid = (int) $_POST['refund_order_id'];
    $stmt = $pdo->prepare("UPDATE orders SET status = 'Refunded' WHERE id = :id");
    $stmt->execute(['id' => $oid]);
    header("Location: sales.php?refunded=" . $oid);
    exit();
}

$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';
$pay_filter = $_GET['payment'] ?? '';

$conditions = array("status = 'Completed'");
$params = array();

if (!empty($start_date)) { $conditions[] = "DATE(created_at) >= :sd"; $params['sd'] = $start_date; }
if (!empty($end_date))   { $conditions[] = "DATE(created_at) <= :ed"; $params['ed'] = $end_date; }
if (!empty($pay_filter)) { $conditions[] = "payment_method = :pm"; $params['pm'] = $pay_filter; }

$sql = "SELECT * FROM orders WHERE " . implode(" AND ", $conditions) . " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$completed_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_revenue = 0; $cash_sales = 0; $digital_sales = 0;
foreach ($completed_orders as $sale) {
    $amt = (float) $sale['total_amount'];
    $total_revenue += $amt;
    if (strtolower($sale['payment_method']) === 'cash') $cash_sales += $amt;
    else $digital_sales += $amt;
}

$total_refunded = (float) $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'Refunded'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report | Kape at Pahinga</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-left"><a href="dashboard.php" class="brand"><span class="brand-icon">☕</span><span class="brand-name">KAPE AT PAHINGA</span></a></div>
        <nav class="nav-links">
            <a href="dashboard.php">Menu</a>
            <a href="orders.php">Order History</a>
            <a href="sales.php" class="active">Sales</a>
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
            <div><h1>Completed Sales</h1><p>Only completed transactions are counted. Cancelled and refunded orders are excluded.</p></div>
            <a href="orders.php" class="btn-new-order">&larr; Back to Order History</a>
        </div>

        <?php if (isset($_GET['completed'])): ?>
            <div class="alert-banner">✅ Order #KP-<?= (int) $_GET['completed'] ?> is now Completed and added to Sales!</div>
        <?php endif; ?>
        <?php if (isset($_GET['refunded'])): ?>
            <div class="alert-banner" style="background:#F8D7DA;color:#842029;border-color:#F5C2C7;">↩ Order #KP-<?= (int) $_GET['refunded'] ?> has been Refunded and deducted from Sales.</div>
        <?php endif; ?>

        <div class="sales-cards">
            <div class="sale-stat-box highlight"><span>Net Completed Sales</span><h2>₱<?= number_format($total_revenue, 2) ?></h2></div>
            <div class="sale-stat-box"><span>Cash Sales</span><h2>₱<?= number_format($cash_sales, 2) ?></h2></div>
            <div class="sale-stat-box"><span>GCash &amp; Maya</span><h2>₱<?= number_format($digital_sales, 2) ?></h2></div>
            <div class="sale-stat-box refunded"><span>Total Refunded</span><h2>₱<?= number_format($total_refunded, 2) ?></h2></div>
        </div>

        <div class="filter-bar">
            <form method="GET" action="sales.php" class="filter-form">
                <div class="filter-field"><label>From Date</label><input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></div>
                <div class="filter-field"><label>To Date</label><input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></div>
                <div class="filter-field">
                    <label>Payment</label>
                    <select name="payment">
                        <option value="">All Payments</option>
                        <option value="Cash" <?= $pay_filter === 'Cash' ? 'selected' : '' ?>>Cash</option>
                        <option value="GCash" <?= $pay_filter === 'GCash' ? 'selected' : '' ?>>GCash</option>
                        <option value="Maya" <?= $pay_filter === 'Maya' ? 'selected' : '' ?>>Maya</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-filter">Filter</button>
                    <a href="sales.php?start_date=<?= date('Y-m-d') ?>&end_date=<?= date('Y-m-d') ?>" class="btn-quick">Today</a>
                    <a href="sales.php" class="btn-quick">Reset</a>
                </div>
            </form>
            <div class="summary-pill"><span>Completed Orders</span><strong><?= count($completed_orders) ?> transaction(s)</strong></div>
        </div>

        <?php if (empty($completed_orders)): ?>
            <div class="empty-state"><p style="margin-bottom: 1rem;">No completed orders yet.</p><a href="orders.php" class="btn-new-order">Go to Order History</a></div>
        <?php else: ?>
            <div class="orders-stack">
                <?php foreach ($completed_orders as $sale): ?>
                    <div class="order-history-card">
                        <div>
                            <div class="order-top-row">
                                <span class="ticket-id">#KP-<?= $sale['id'] ?></span>
                                <span class="pill-badge status-completed">Completed</span>
                                <span class="pill-badge info-badge"><?= htmlspecialchars(ucfirst($sale['fulfillment_type'])) ?> &bull; <?= htmlspecialchars($sale['payment_method']) ?></span>
                            </div>
                            <p class="items-list-text"><?= htmlspecialchars($sale['items_summary']) ?></p>
                            <span class="order-subtext">Served by <strong><?= htmlspecialchars($sale['customer_username']) ?></strong> &bull; <?= date('M d, Y • h:i A', strtotime($sale['created_at'])) ?></span>
                        </div>
                        <div class="order-right-box">
                            <span class="price-total" style="color:#2E7D32;">₱<?= number_format($sale['total_amount'], 2) ?></span>
                            <form method="POST" onsubmit="return confirm('Refund Order #KP-<?= $sale['id'] ?>? This will deduct from Sales.');"><input type="hidden" name="refund_order_id" value="<?= $sale['id'] ?>"><button type="submit" class="btn-refund-order">↩ Refund</button></form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
