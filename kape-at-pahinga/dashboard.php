<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Online | Kape at Pahinga</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .custom-options { display: flex; flex-direction: column; gap: 0.45rem; margin-bottom: 0.85rem; }
        .opt-row { display: flex; align-items: center; justify-content: space-between; gap: 0.4rem; }
        .opt-label { font-size: 0.72rem; font-weight: 600; color: #6E5D53; }
        .pill-group { display: inline-flex; background: #F0E8DF; border-radius: 50px; padding: 2px; }
        .opt-btn { border: none; background: transparent; padding: 3px 9px; border-radius: 50px; font-size: 0.7rem; font-weight: 600; color: #6E5D53; cursor: pointer; }
        .opt-btn.active { background: #2B1B12; color: #FFFFFF; }
        .payment-section { margin-bottom: 1.1rem; }
        .payment-section label { display: block; font-size: 0.78rem; font-weight: 700; color: #2B1B12; margin-bottom: 0.45rem; }
        .payment-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.45rem; }
        .pay-btn { padding: 0.52rem 0.4rem; border: 1.5px solid #E6DDD3; background: #FFFFFF; border-radius: 8px; font-family: inherit; font-size: 0.78rem; font-weight: 600; color: #2B1B12; cursor: pointer; }
        .pay-btn.active { border-color: #B86B43; background: #FDF6F0; color: #B86B43; }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="nav-left">
            <a href="dashboard.php" class="brand">
                <span class="brand-icon">☕</span>
                <span class="brand-name">KAPE AT PAHINGA</span>
            </a>
        </div>

        <nav class="nav-links">
            <a href="dashboard.php" class="active">Menu</a>
            <a href="orders.php">Order History</a>
            <a href="sales.php">Sales</a>
            <a href="locations.php">Locations</a>
            <a href="about.php">About Us</a>
        </nav>

        <div class="nav-right">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Search drinks..." oninput="renderMenu()">
            </div>
            <div class="user-menu">
                <span class="user-avatar">👤</span>
                <span class="username-label"><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
            <a href="actions/logout.php" class="btn-logout-nav">Log Out</a>
        </div>
    </header>

    <main class="page-container">
        <section class="menu-column">
            <div class="page-title">
                <h1>Order Online</h1>
                <p>Customize your temperature, cup size, and sweetness level.</p>
            </div>

            <div class="category-pills">
                <button type="button" class="pill active" onclick="filterCategory('all', this)">All</button>
                <button type="button" class="pill" onclick="filterCategory('coffee', this)">Hot &amp; Iced Coffee</button>
                <button type="button" class="pill" onclick="filterCategory('matcha-tea', this)">Matcha &amp; Tea</button>
            </div>

            <div class="menu-grid" id="menuGrid"></div>
        </section>

        <aside class="order-column">
            <div class="order-card">
                <h2>Your Order</h2>

                <div class="fulfillment-toggle">
                    <button type="button" id="btnPickup" class="toggle-opt active" onclick="setFulfillment('pickup')">Pickup (15-20 mins)</button>
                    <button type="button" id="btnDelivery" class="toggle-opt" onclick="setFulfillment('delivery')">Delivery</button>
                </div>

                <div class="cart-list" id="cartList"></div>

                <div class="payment-section">
                    <label>Payment Method</label>
                    <div class="payment-grid">
                        <button type="button" class="pay-btn active" onclick="setPayment('Cash', this)">💵 Cash</button>
                        <button type="button" class="pay-btn" onclick="setPayment('GCash', this)">📱 GCash</button>
                        <button type="button" class="pay-btn" onclick="setPayment('Maribank', this)">💳 Maribank</button>
                    </div>
                </div>

                <div class="promo-row">
                    <input type="text" id="promoInput" placeholder="Promo code (kylerastig)">
                    <button type="button" onclick="applyPromo()">Apply</button>
                </div>

                <div class="totals-box">
                    <div class="total-line"><span>Subtotal:</span><span id="subtotalText">₱0.00</span></div>
                    <div class="total-line" id="feeRow" style="display: none;"><span>Delivery Fee:</span><span id="feeText">₱0.00</span></div>
                    <div class="total-line" id="discountRow" style="display: none; color: #2E7D32;"><span>Promo Discount (10%):</span><span id="discountText">-₱0.00</span></div>
                    <div class="total-line grand-total"><span>Total:</span><span id="grandTotalText">₱0.00</span></div>
                </div>

                <button type="button" class="btn-place-order" id="placeOrderBtn" onclick="placeOrder()">Place Order &bull; ₱0.00</button>
                <p class="branch-note" id="branchNote">Estimated pickup ready in 15 mins &bull; Kape at Pahinga - Cabanatuan Branch</p>
            </div>
        </aside>
    </main>

    <!-- Order Confirmation Receipt Modal -->
    <div id="receiptModal" class="modal-backdrop" style="display: none;">
        <div class="receipt-modal">
            <div class="receipt-check">✓</div>
            <h2>Salamat, <span id="recCustomer"></span>!</h2>
            <p class="receipt-sub">Your order has been sent to the Kape at Pahinga bar.</p>

            <div class="receipt-ticket">
                <div class="ticket-header">
                    <span id="recOrderId">#KP-00</span>
                    <span id="recDate"></span>
                </div>
                <div class="ticket-meta">
                    <span><strong>Type:</strong> <span id="recType"></span></span>
                    <span><strong>Payment:</strong> <span id="recPayment"></span></span>
                </div>
                <div class="ticket-items" id="recItems"></div>
                <div class="ticket-totals">
                    <div class="t-row"><span>Subtotal</span><span id="recSub">₱0.00</span></div>
                    <div class="t-row" id="recFeeRow" style="display: none;"><span>Delivery Fee</span><span id="recFee">₱0.00</span></div>
                    <div class="t-row" id="recDiscRow" style="display: none; color: #2E7D32;"><span>Discount</span><span id="recDisc">-₱0.00</span></div>
                    <div class="t-row t-grand"><span>Total Paid</span><span id="recTotal">₱0.00</span></div>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-modal-secondary" onclick="document.getElementById('receiptModal').style.display='none'">Order More</button>
                <a href="orders.php" class="btn-modal-primary">View Order History</a>
            </div>
        </div>
    </div>

    <script>
        const CURRENT_USER = <?= json_encode($_SESSION['username']) ?>;
    </script>
    <script src="assets/js/dashboard.js"></script>
    <script>
        async function placeOrder() {
            if (!cart.length) return alert('Please add at least one drink first.');
            const btn = document.getElementById('placeOrderBtn');
            const orig = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Placing Order...';

            const subtotal = cart.reduce((s, i) => s + (i.price * i.qty), 0);
            const fee = fulfillment === 'delivery' ? 50 : 0;
            const discount = subtotal * discountRate;
            const total = subtotal + fee - discount;

            try {
                const res = await fetch('actions/place_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ items: cart, fulfillment, payment_method: paymentMethod, subtotal, fee, discount, total })
                });
                const data = await res.json();

                if (data.success) {
                    document.getElementById('recCustomer').textContent = CURRENT_USER;
                    document.getElementById('recOrderId').textContent = `#KP-${data.order_id}`;
                    document.getElementById('recDate').textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    document.getElementById('recType').textContent = fulfillment.toUpperCase();
                    document.getElementById('recPayment').textContent = paymentMethod;
                    document.getElementById('recItems').innerHTML = cart.map(i => `<div class="t-item"><div><strong>${i.qty}x ${i.name}</strong><small>${i.spec}</small></div><span>₱${(i.price * i.qty).toFixed(2)}</span></div>`).join('');
                    document.getElementById('recSub').textContent = `₱${subtotal.toFixed(2)}`;
                    document.getElementById('recFeeRow').style.display = fee > 0 ? 'flex' : 'none';
