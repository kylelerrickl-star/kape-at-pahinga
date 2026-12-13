const menuData = [
    { id: 1, name: "Spanish Latte", desc: "Rich espresso, sweetened condensed milk, and fresh milk.", basePrice: 145, category: "coffee", allowHot: true, selectedTemp: "Iced", selectedSize: "16oz", selectedSweet: "100%", img: "assets/images/spanish-latte.jpg" },
    { id: 2, name: "Hazelnut Latte", desc: "Smooth espresso blended with roasted hazelnut syrup and creamy milk.", basePrice: 145, category: "coffee", allowHot: true, selectedTemp: "Iced", selectedSize: "16oz", selectedSweet: "100%", img: "assets/images/hazelnut.jpg" },
    { id: 3, name: "Caramel Macchiato", desc: "Layers of espresso, velvety milk, vanilla, and rich caramel drizzle.", basePrice: 150, category: "coffee", allowHot: true, selectedTemp: "Iced", selectedSize: "16oz", selectedSweet: "100%", img: "assets/images/caramel-macchiato.jpg" },
    { id: 4, name: "Matcha Strawberry Latte", desc: "Ceremonial grade matcha layered with house strawberry puree and milk.", basePrice: 160, category: "matcha-tea", allowHot: false, selectedTemp: "Iced", selectedSize: "16oz", selectedSweet: "100%", img: "assets/images/matcha-strawberry.jpg" },
    { id: 5, name: "Sakura Iced Tea", desc: "Refreshing floral cherry blossom tea infusion served chilled over ice.", basePrice: 130, category: "matcha-tea", allowHot: false, selectedTemp: "Iced", selectedSize: "16oz", selectedSweet: "100%", img: "assets/images/sakura-iced-tea.jpg" }
];

let cart = new Array(), activeCategory = 'all', fulfillment = 'pickup', paymentMethod = 'Cash', discountRate = 0;
const getPrice = (i) => i.selectedSize === '16oz' ? i.basePrice + 20 : i.basePrice;

function setOption(id, field, val) {
    const item = menuData.find(m => m.id === id);
    if (item) { item[field] = val; renderMenu(); }
}

function renderMenu() {
    const grid = document.getElementById('menuGrid');
    const q = document.getElementById('searchInput').value.toLowerCase();
    const list = menuData.filter(i => (activeCategory === 'all' || i.category === activeCategory) && (i.name.toLowerCase().includes(q) || i.desc.toLowerCase().includes(q)));
    grid.innerHTML = list.length ? list.map(i => `
        <div class="menu-card">
            <div class="card-img" style="background-image: url('${i.img}')"></div>
            <div class="card-body">
                <h3>${i.name}</h3>
                <p class="card-desc">${i.desc}</p>
                <div class="custom-options">
                    ${i.allowHot ? `<div class="opt-row"><span class="opt-label">Temp:</span><div class="pill-group">
                        <button type="button" class="opt-btn ${i.selectedTemp === 'Iced' ? 'active' : ''}" onclick="setOption(${i.id}, 'selectedTemp', 'Iced')">Iced</button>
                        <button type="button" class="opt-btn ${i.selectedTemp === 'Hot' ? 'active' : ''}" onclick="setOption(${i.id}, 'selectedTemp', 'Hot')">Hot</button>
                    </div></div>` : ''}
                    <div class="opt-row"><span class="opt-label">Size:</span><div class="pill-group">
                        <button type="button" class="opt-btn ${i.selectedSize === '12oz' ? 'active' : ''}" onclick="setOption(${i.id}, 'selectedSize', '12oz')">12oz</button>
                        <button type="button" class="opt-btn ${i.selectedSize === '16oz' ? 'active' : ''}" onclick="setOption(${i.id}, 'selectedSize', '16oz')">16oz (+₱20)</button>
                    </div></div>
                    <div class="opt-row"><span class="opt-label">Sweet:</span><div class="pill-group">
                        <button type="button" class="opt-btn ${i.selectedSweet === '100%' ? 'active' : ''}" onclick="setOption(${i.id}, 'selectedSweet', '100%')">100%</button>
                        <button type="button" class="opt-btn ${i.selectedSweet === '75%' ? 'active' : ''}" onclick="setOption(${i.id}, 'selectedSweet', '75%')">75%</button>
                        <button type="button" class="opt-btn ${i.selectedSweet === '50%' ? 'active' : ''}" onclick="setOption(${i.id}, 'selectedSweet', '50%')">50%</button>
                    </div></div>
                </div>
                <div class="card-footer"><span class="price">₱${getPrice(i)}</span><button type="button" class="btn-add" onclick="addToCart(${i.id})">+ Add</button></div>
            </div>
        </div>`).join('') : '<p style="color:#7A6B63;">No drinks match your search.</p>';
}

function filterCategory(cat, btn) {
    activeCategory = cat;
    document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    renderMenu();
}

function setPayment(method, btn) {
    paymentMethod = method;
    document.querySelectorAll('.pay-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
}

function addToCart(id) {
    const i = menuData.find(m => m.id === id);
    const key = `${id}-${i.selectedSize}-${i.selectedTemp}-${i.selectedSweet}`;
    const ex = cart.find(c => c.cartKey === key);
    if (ex) ex.qty++;
    else cart.push({ cartKey: key, id: i.id, name: i.name, spec: `${i.selectedSize}, ${i.selectedTemp}, ${i.selectedSweet} Sweet`, price: getPrice(i), img: i.img, qty: 1 });
    renderCart();
}

function updateQty(key, delta) {
    const idx = cart.findIndex(c => c.cartKey === key);
    if (idx === -1) return;
    cart[idx].qty += delta;
    if (cart[idx].qty <= 0) cart.splice(idx, 1);
    renderCart();
}

function setFulfillment(mode) {
    fulfillment = mode;
    document.getElementById('btnPickup').classList.toggle('active', mode === 'pickup');
    document.getElementById('btnDelivery').classList.toggle('active', mode === 'delivery');
    document.getElementById('branchNote').textContent = mode === 'delivery' ? 'Estimated delivery in 35-45 mins • Cabanatuan City Area' : 'Estimated pickup ready in 15 mins • Kape at Pahinga - Cabanatuan Branch';
    renderCart();
}



function applyPromo() {
    const code = document.getElementById('promoInput').value.trim().toUpperCase();
    if (code === 'KAPE10') { discountRate = 0.10; alert('Promo KAPE10 applied! (10% off)'); }
    else if (!code) discountRate = 0;
    else { alert('Invalid code. Try KAPE10'); return; }
    renderCart();
}

function renderCart() {
    const list = document.getElementById('cartList');
    const feeRow = document.getElementById('feeRow');
    if (!cart.length) {
        list.innerHTML = '<p class="empty-msg">Your cart is empty. Click "+ Add" on any drink.</p>';
        document.getElementById('subtotalText').textContent = '₱0.00';
        feeRow.style.display = 'none';
        document.getElementById('discountRow').style.display = 'none';
        document.getElementById('grandTotalText').textContent = '₱0.00';
        document.getElementById('placeOrderBtn').textContent = 'Place Order • ₱0.00';
        return;
    }
    let sub = 0;
    list.innerHTML = cart.map(c => {
        sub += c.price * c.qty;
        return `<div class="cart-item"><img src="${c.img}" alt="${c.name}"><div class="cart-details"><h4>${c.name}</h4><span>${c.spec}</span></div><div class="cart-actions"><div class="qty-pill"><button type="button" onclick="updateQty('${c.cartKey}', -1)">−</button><span>${c.qty}</span><button type="button" onclick="updateQty('${c.cartKey}', 1)">+</button></div><strong class="item-subtotal">₱${c.price * c.qty}</strong></div></div>`;
    }).join('');
    const fee = fulfillment === 'delivery' ? 50 : 0, disc = sub * discountRate, tot = sub + fee - disc;
    document.getElementById('subtotalText').textContent = `₱${sub.toFixed(2)}`;
    feeRow.style.display = fee > 0 ? 'flex' : 'none';
    if (fee > 0) document.getElementById('feeText').textContent = `₱${fee.toFixed(2)}`;
    document.getElementById('discountRow').style.display = discountRate > 0 ? 'flex' : 'none';
    if (discountRate > 0) document.getElementById('discountText').textContent = `-₱${disc.toFixed(2)}`;
    document.getElementById('grandTotalText').textContent = `₱${tot.toFixed(2)}`;
    document.getElementById('placeOrderBtn').textContent = `Place Order • ₱${tot.toFixed(2)}`;
}


function closeReceiptModal() { document.getElementById('receiptModal').style.display = 'none'; }

async function placeOrder() {
    if (!cart.length) return alert('Please add at least one drink first.');
    const btn = document.getElementById('placeOrderBtn'), orig = btn.textContent;
    btn.disabled = true; btn.textContent = 'Placing Order...';
    const subtotal = cart.reduce((s, i) => s + (i.price * i.qty), 0), fee = fulfillment === 'delivery' ? 50 : 0, discount = subtotal * discountRate, total = subtotal + fee - discount;

    try {
        const res = await fetch('actions/place_order.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ items: cart, fulfillment, payment_method: paymentMethod, subtotal, fee, discount, total }) });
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
            if (fee > 0) document.getElementById('recFee').textContent = `₱${fee.toFixed(2)}`;
            document.getElementById('recDiscRow').style.display = discount > 0 ? 'flex' : 'none';
            if (discount > 0) document.getElementById('recDisc').textContent = `-₱${discount.toFixed(2)}`;
            document.getElementById('recTotal').textContent = `₱${total.toFixed(2)}`;
            document.getElementById('receiptModal').style.display = 'flex';
            cart = new Array();
            discountRate = 0;
            document.getElementById('promoInput').value = '';
            renderCart();
        } else {
            alert(data.message);
            btn.textContent = orig;
        }
    } catch (e) {
        alert('Server error. Check Laragon and actions/place_order.php.');
        btn.textContent = orig;
    } finally {
        btn.disabled = false;
    }
}

renderMenu();
renderCart();
