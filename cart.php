<?php
// cart.php — Fixed: removed hardcoded test item, clean cart logic
session_start();

// Initialize empty cart (do NOT pre-seed with test data)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if (isset($_POST['action'])) {
    $id = intval($_POST['id']);

    if ($_POST['action'] === 'increase' && isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    }

    if ($_POST['action'] === 'decrease' && isset($_SESSION['cart'][$id])) {
        if ($_SESSION['cart'][$id]['quantity'] > 1) {
            $_SESSION['cart'][$id]['quantity']--;
        }
    }

    if ($_POST['action'] === 'remove' && isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

// Calculate totals
$subtotal = 0;
$totalQty = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $totalQty += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Giỏ hàng - NEW MUSIC</title>
<style>
body { margin: 0; font-family: Arial; background: #f3f3f3; }

.logo-link { text-decoration: none; color: white; }
.logo-link:hover { opacity: 0.8; }

.site-header {
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 18px 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 24px;
    background: #ffffff;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
    border-radius: 18px;
}

.site-brand {
    display: flex;
    align-items: center;
    gap: 14px;
}

.brand-link {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #134b42;
}

.brand-mark {
    width: 44px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: #13d3f5;
    color: white;
    font-size: 20px;
}

.brand-name {
    font-size: 24px;
    font-weight: 900;
    letter-spacing: 0.02em;
}

.site-nav {
    display: flex;
    gap: 28px;
    justify-content: center;
    flex: 1;
    flex-wrap: wrap;
}

.site-nav a {
    color: #2c4f4b;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    padding: 10px 0;
}

.site-nav a:hover {
    color: #13d3f5;
}

.site-actions {
    display: flex;
    align-items: center;
    gap: 16px;
}

.action-link {
    width: 44px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: #f2fbfe;
    color: #134b42;
    text-decoration: none;
    font-size: 18px;
}

.user-name {
    padding: 12px 16px;
    border-radius: 999px;
    background: #f2fbfe;
    color: #134b42;
    font-weight: 700;
    font-size: 14px;
}

.user-menu-trigger {
    padding: 11px 16px;
    border-radius: 999px;
    background: #f2fbfe;
    color: #134b42;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    position: relative;
    display: flex;
    align-items: center;
    gap: 6px;
}
.user-menu-trigger::after {
    content: '▼';
    font-size: 10px;
}

.user-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border-radius: 12px;
    min-width: 220px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    display: none;
    flex-direction: column;
    margin-top: 8px;
    z-index: 999;
    overflow: hidden;
}

.user-menu-trigger:hover .user-dropdown {
    display: flex;
}

.user-profile-header {
    padding: 16px;
    border-bottom: 1px solid #f0f0f0;
    background: #fafafa;
}

.user-profile-name {
    font-size: 15px;
    font-weight: 800;
    color: #134b42;
    margin-bottom: 4px;
}

.user-profile-email {
    font-size: 12px;
    color: #888;
}

.user-profile-badge {
    display: inline-block;
    margin-top: 8px;
    padding: 4px 10px;
    background: #d4f8f0;
    color: #13a895;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.dropdown-menu-item {
    padding: 12px 16px;
    color: #134b42;
    text-decoration: none;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background 0.2s;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.dropdown-menu-item:hover {
    background: #f2fbfe;
}

.dropdown-menu-item.danger {
    color: #d32f2f;
}

.dropdown-menu-item.danger:hover {
    background: #ffebee;
}

.dropdown-divider {
    height: 1px;
    background: #f0f0f0;
    margin: 4px 0;
}

@media (max-width: 900px) {
    .site-header { flex-direction: column; align-items: stretch; }
    .site-nav { justify-content: center; gap: 14px; }
    .site-actions { justify-content: center; }
}

.container { width: 1200px; margin: 40px auto; display: flex; gap: 20px; }
.cart-left  { width: 70%; background: white; padding: 25px; border-radius: 6px; }
.cart-right { width: 30%; background: white; padding: 25px; border-radius: 6px; }

h2 { margin-top: 0; }

table { width: 100%; border-collapse: collapse; }
th { text-align: left; border-bottom: 1px solid #ddd; padding-bottom: 12px; }
td { padding: 15px 0; border-bottom: 1px solid #eee; }

.product-info { display: flex; align-items: center; gap: 15px; }
.product-info img { width: 80px; border-radius: 6px; object-fit: cover; }

.qty-box { display: flex; align-items: center; }
.qty-box button {
    width: 32px; height: 32px;
    border: none; background: #c89b6d;
    color: white; font-weight: bold; cursor: pointer;
}
.qty-box span { padding: 0 12px; }

.remove-btn { border: none; background: none; color: red; font-size: 18px; cursor: pointer; }

.empty-cart { text-align: center; padding: 40px; color: #888; }
.empty-cart a {
    display: inline-block; margin-top: 15px;
    padding: 10px 20px; background: #13d3f5;
    color: white; text-decoration: none; border-radius: 4px;
}

.summary-row { display: flex; justify-content: space-between; margin: 12px 0; }

.checkout-btn {
    display: block; text-align: center;
    width: 100%; padding: 14px;
    background: #28a745; border: none;
    color: white; font-size: 16px;
    cursor: pointer; border-radius: 4px;
    text-decoration: none; font-weight: bold;
}
.checkout-btn:hover { background: #218838; }

.page-shell {
    min-height: 100vh;
    background: #eaf9f2;
    padding: 30px 0 40px;
}

.page-grid {
    width: 1180px;
    max-width: 100%;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.35fr 0.9fr;
    gap: 24px;
}

.review-panel,
.checkout-panel {
    background: #ffffff;
    border-radius: 32px;
    padding: 32px;
    box-shadow: 0 26px 60px rgba(24, 85, 57, 0.08);
}

.panel-heading {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 28px;
}

.panel-tag {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(41, 173, 118, 0.12);
    color: #1f6a4a;
    font-size: 12px;
    font-weight: 700;
    border-radius: 999px;
    padding: 10px 14px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.review-panel h1,
.checkout-panel h2 {
    margin: 0;
    font-size: 32px;
    color: #144f3f;
    line-height: 1.1;
}

.empty-state {
    text-align: center;
    padding: 52px 0;
    color: #4f6f62;
}

.empty-state a {
    display: inline-block;
    margin-top: 16px;
    padding: 12px 24px;
    background: #35d29a;
    color: #ffffff;
    border-radius: 16px;
    text-decoration: none;
}

.order-item {
    display: grid;
    grid-template-columns: 160px 1fr 140px;
    gap: 22px;
    padding: 26px;
    background: #f7fff7;
    border-radius: 28px;
    margin-bottom: 18px;
    align-items: center;
}

.item-media img {
    width: 100%;
    height: auto;
    border-radius: 24px;
    object-fit: cover;
}

.item-title {
    font-size: 20px;
    color: #124f3f;
    font-weight: 800;
    margin-bottom: 10px;
}

.item-subtitle,
.item-meta {
    font-size: 14px;
    color: #5f7f72;
}

.item-meta {
    margin: 8px 0 14px;
    color: #397c5d;
    font-weight: 600;
}

.item-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-form {
    display: inline-block;
}

.qty-btn {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    border: 1px solid rgba(20, 87, 57, 0.15);
    background: #ffffff;
    color: #20593e;
    font-size: 20px;
    cursor: pointer;
}

.qty-value {
    min-width: 50px;
    text-align: center;
    font-weight: 700;
    color: #123a30;
}

.item-price {
    text-align: right;
    font-size: 16px;
    color: #144f3f;
    font-weight: 700;
}

.item-total {
    margin-top: 8px;
    font-size: 15px;
    color: #4f7f6d;
    font-weight: 600;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid #e9f3ed;
    font-size: 16px;
    color: #345c50;
}

.summary-footer {
    margin-top: 22px;
    font-size: 18px;
    font-weight: 700;
}

.panel-block {
    margin-bottom: 24px;
}

.form-row {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 16px;
}

.form-row label {
    color: #4f7f72;
    font-size: 13px;
    font-weight: 700;
}

.form-row input,
.form-row textarea,
.form-row select {
    width: 100%;
    border-radius: 18px;
    border: 1px solid #dbe8e0;
    background: #f7fff7;
    padding: 14px 16px;
    font-size: 14px;
    color: #1c3d31;
    outline: none;
}

.textarea-row textarea {
    min-height: 110px;
    resize: none;
}

.payment-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-top: 12px;
}

.payment-chip {
    border-radius: 16px;
    border: 1px solid #cee8db;
    background: #f6fffa;
    padding: 14px 10px;
    color: #18563a;
    font-weight: 700;
    cursor: pointer;
}

.payment-chip.active {
    background: #35d29a;
    color: #ffffff;
    border-color: #2f9f6f;
}

.payment-option {
    display: block;
    cursor: pointer;
}

.payment-option input[type="radio"] {
    display: none;
}

.payment-option-box {
    border-radius: 16px;
    border: 2px solid #dbe8e0;
    background: #f6fffa;
    padding: 16px;
    text-align: center;
    transition: all 0.2s ease;
}

.payment-option-title {
    font-size: 16px;
    font-weight: 700;
    color: #1f6a4a;
    margin-bottom: 6px;
}

.payment-option-desc {
    font-size: 12px;
    color: #5a7d71;
    font-weight: 500;
}

.payment-option input[type="radio"]:checked + .payment-option-box {
    background: #35d29a;
    color: #ffffff;
    border-color: #2f9f6f;
}

.payment-option input[type="radio"]:checked + .payment-option-box .payment-option-title {
    color: #ffffff;
}

.payment-option input[type="radio"]:checked + .payment-option-box .payment-option-desc {
    color: rgba(255, 255, 255, 0.8);
}

.voucher-box {
    border-radius: 22px;
    border: 1px dashed #9fd5ba;
    padding: 20px;
    background: #f5fff7;
}

.voucher-title {
    font-weight: 700;
    color: #1f6f4d;
    margin-bottom: 8px;
}

.voucher-subtitle {
    font-size: 13px;
    color: #4d7c6d;
}

.total-box {
    background: #f7fff7;
    border-radius: 24px;
    padding: 24px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 15px;
    color: #38674d;
    margin-bottom: 12px;
}

.total-highlight {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #dcefe3;
    font-size: 18px;
    font-weight: 800;
    color: #124233;
}

.checkout-submit {
    width: 100%;
    margin-top: 20px;
    border: none;
    border-radius: 20px;
    background: #35d29a;
    color: #ffffff;
    padding: 16px 0;
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 18px 24px rgba(53, 210, 154, 0.22);
}

.checkout-submit:hover {
    background: #2f9e7d;
}

@media (max-width: 1120px) {
    .page-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 760px) {
    .page-shell { padding: 20px 12px 30px; }
    .review-panel,
    .checkout-panel { padding: 22px; }
    .order-item { grid-template-columns: 1fr; }
    .item-price { text-align: left; }
    .payment-grid { grid-template-columns: 1fr; }
}

/* MODAL STYLES */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background-color: #ffffff;
    margin: auto;
    padding: 32px;
    border-radius: 24px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    min-width: 320px;
    max-width: 420px;
    box-shadow: 0 26px 80px rgba(34, 81, 61, 0.24);
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from { transform: translate(-50%, -40%); opacity: 0; }
    to { transform: translate(-50%, -50%); opacity: 1; }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.modal-title {
    font-size: 20px;
    font-weight: 800;
    color: #124f3f;
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    font-size: 28px;
    color: #8fa59d;
    cursor: pointer;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-close:hover {
    color: #d32f2f;
}

.modal-body {
    margin-bottom: 24px;
    color: #5a7d71;
    font-size: 15px;
    line-height: 1.6;
}

.modal-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.modal-btn {
    padding: 12px 20px;
    border-radius: 14px;
    border: none;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.modal-btn-cancel {
    background: #f2fbfe;
    color: #1f6a4a;
    border: 1px solid #d4e8e0;
}

.modal-btn-cancel:hover {
    background: #e8f5f2;
}

.modal-btn-confirm {
    background: #d32f2f;
    color: white;
}

.modal-btn-confirm:hover {
    background: #b71c1c;
}

</style>
</head>
<body>

<!-- HEADER -->
<div class="site-header">
    <div class="site-brand">
        <a href="index.php" class="brand-link">
            <span class="brand-mark">🎸</span>
            <span class="brand-name">Tony Soundware</span>
        </a>
    </div>

    <!-- <nav class="site-nav">
        <a href="index.php">Home</a>
        <a href="index.php?category=eyeglasses">Eyeglasses</a>
        <a href="index.php?category=sunglasses">Sunglasses</a>
        <a href="index.php?category=lenses">Lenses</a>
    </nav> -->

    <div class="site-actions">
        <a href="#" class="action-link" title="Favorites">♡</a>
        <a href="cart.php" class="action-link" title="Cart">🛒</a>
        <?php if (isset($_SESSION['user'])): ?>
            <div class="user-menu-trigger">
                👤 <?php echo htmlspecialchars(substr($_SESSION['user'], 0, 12)); ?>
                <div class="user-dropdown">
                    <div class="user-profile-header">
                        <div class="user-profile-name"><?php echo htmlspecialchars($_SESSION['user']); ?></div>
                        <div class="user-profile-email"><?php echo htmlspecialchars($_SESSION['email'] ?? 'user@email.com'); ?></div>
                        <div class="user-profile-badge">CUSTOMER</div>
                    </div>
                    <a href="account.php?tab=settings" class="dropdown-menu-item">
                        <span>⚙️</span> My Settings
                    </a>
                    <a href="account.php?tab=orders" class="dropdown-menu-item">
                        <span>📦</span> My Orders
                    </a>
                    <a href="account.php?tab=addresses" class="dropdown-menu-item">
                        <span>📍</span> My Addresses
                    </a>
                    <a href="account.php?tab=prescriptions" class="dropdown-menu-item">
                        <span>📋</span> My Prescriptions
                    </a>
                    <a href="account.php?tab=favorites" class="dropdown-menu-item">
                        <span>❤️</span> My Favorites
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="post" action="logout.php" style="width: 100%;">
                        <button type="submit" class="dropdown-menu-item danger">
                            <span>➜</span> SIGN OUT
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php" class="user-menu-trigger">
                👤 Đăng nhập
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="page-shell">
    <div class="page-grid">
        <div class="review-panel">
            <div class="panel-heading">
                <div>
                    <div class="panel-tag">Review your order</div>
                    <h1>Chi tiết đơn hàng</h1>
                </div>
            </div>

            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-state">
                    <p>🛒 Giỏ hàng của bạn đang trống.</p>
                    <a href="index.php">Tiếp tục mua sắm</a>
                </div>
            <?php else: ?>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="order-item">
                        <div class="item-media">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" onerror="this.src='https://via.placeholder.com/140x140?text=No+Image'">
                        </div>
                        <div class="item-info">
                            <div class="item-title"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-subtitle">Mã SP: #<?php echo $item['id']; ?> • Màu: Blue</div>
                            <div class="item-meta">Standard Lenses: Radiant Glow Optics - Amber</div>
                            <div class="item-actions">
                                <form method="POST" class="qty-form" onsubmit="handleDecreaseClick(event, <?php echo $item['id']; ?>)">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" class="qty-btn">−</button>
                                </form>
                                <div class="qty-value"><?php echo $item['quantity']; ?></div>
                                <form method="POST" class="qty-form">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" class="qty-btn">+</button>
                                </form>
                            </div>
                        </div>
                        <div class="item-price">
                            <div><?php echo number_format($item['price'], 0, ',', '.'); ?>₫</div>
                            <div class="item-total"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>₫</div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="summary-row summary-footer">
                    <span>Subtotal</span>
                    <strong><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</strong>
                </div>
            <?php endif; ?>
        </div>

        <div class="checkout-panel">
            <form method="post" action="payout.php" class="checkout-form">
                <div class="panel-block">
                    <div class="panel-heading small">
                        <div class="panel-tag">Customer Information</div>
                        <h2>Thông tin khách hàng</h2>
                    </div>

                    <div class="form-row">
                        <label>Full name</label>
                        <input type="text" name="fullname" placeholder="Nguyễn Văn A" required>
                    </div>

                    <div class="form-row">
                        <label>Phone number</label>
                        <input type="text" name="phone" placeholder="0982716283" required>
                    </div>
                </div>

                <div class="panel-block">
                    <div class="panel-heading small">
                        <div class="panel-tag">Shipping Address</div>
                        <h2>Địa chỉ giao hàng</h2>
                    </div>

                    <div class="form-row">
                        <label>Tỉnh/Thành phố</label>
                        <select id="province" name="province" required onchange="loadDistricts(this.value)">
                            <option value="">Chọn Tỉnh/Thành phố</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <label>Quận/Huyện</label>
                        <select id="district" name="district" required onchange="loadWards(this.value)">
                            <option value="">Chọn Quận/Huyện</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <label>Phường/Xã</label>
                        <select id="ward" name="ward" required>
                            <option value="">Chọn Phường/Xã</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <label>Street</label>
                        <input type="text" name="address" placeholder="Số nhà, tên đường" required>
                    </div>
                </div>

                <div class="panel-block">
                    <div class="form-row textarea-row">
                        <label>Order Note</label>
                        <textarea name="note" placeholder="e.g. Special delivery instructions, gift message, etc."></textarea>
                    </div>
                </div>

                <div class="panel-block">
                    <div class="panel-heading small">
                        <div class="panel-tag">Payment Method</div>
                        <h2>Phương thức thanh toán</h2>
                    </div>
                    <div class="payment-grid">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="qr" checked>
                            <div class="payment-option-box">
                                <div class="payment-option-title">💳 Mã QR</div>
                                <div class="payment-option-desc">Quét mã QR để thanh toán</div>
                            </div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="visa_paypal">
                            <div class="payment-option-box">
                                <div class="payment-option-title">💰 Visa/PayPal</div>
                                <div class="payment-option-desc">Thanh toán bằng thẻ tín dụng</div>
                            </div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod">
                            <div class="payment-option-box">
                                <div class="payment-option-title">📦 Thanh toán sau</div>
                                <div class="payment-option-desc">Thanh toán khi nhận hàng</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="panel-block voucher-block">
                    <div class="voucher-box">
                        <div class="voucher-title">Select promotion</div>
                        <div class="voucher-subtitle">Have a code? Check eligibility here</div>
                    </div>
                </div>

                <div class="panel-block total-box">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</span>
                    </div>
                    <div class="total-row">
                        <span>Shipping</span>
                        <span>5.000₫</span>
                    </div>
                    <div class="total-row total-highlight">
                        <span>TOTAL (Excl. Tax)</span>
                        <strong><?php echo number_format($subtotal + 5000, 0, ',', '.'); ?>₫</strong>
                    </div>
                    <button type="submit" class="checkout-submit">SECURE CHECKOUT</button>
                </div>
            </form>
        </div>
    </div>
</div>

        <script>
// Dùng API provinces.open-api.vn — miễn phí, không cần tải file
const API = 'https://provinces.open-api.vn/api';

// Tải tỉnh khi load trang
async function loadProvinces() {
    const res  = await fetch(`${API}/p/`);
    const data = await res.json();
    const sel  = document.getElementById('province');
    sel.innerHTML = '<option value="">Chọn Tỉnh/Thành phố</option>';
    data.forEach(p => {
        const opt = document.createElement('option');
        opt.value       = p.code;       // dùng code để tra quận
        opt.textContent = p.name;
        sel.appendChild(opt);
    });
}

// Tải quận/huyện khi chọn tỉnh
async function loadDistricts(provinceCode) {
    const distSel  = document.getElementById('district');
    const wardSel  = document.getElementById('ward');
    distSel.innerHTML  = '<option value="">Chọn Quận/Huyện</option>';
    wardSel.innerHTML  = '<option value="">Chọn Phường/Xã</option>';
    if (!provinceCode) return;

    const res  = await fetch(`${API}/p/${provinceCode}?depth=2`);
    const data = await res.json();
    data.districts.forEach(d => {
        const opt = document.createElement('option');
        opt.value       = d.code;
        opt.textContent = d.name;
        distSel.appendChild(opt);
    });
}

// Tải phường/xã khi chọn quận
async function loadWards(districtCode) {
    const wardSel = document.getElementById('ward');
    wardSel.innerHTML = '<option value="">Chọn Phường/Xã</option>';
    if (!districtCode) return;

    const res  = await fetch(`${API}/d/${districtCode}?depth=2`);
    const data = await res.json();
    data.wards.forEach(w => {
        const opt = document.createElement('option');
        opt.value       = w.name;   // lưu tên để gửi lên server
        opt.textContent = w.name;
        wardSel.appendChild(opt);
    });
}

// Chạy ngay khi load trang
loadProvinces();
</script>

<!-- DELETE CONFIRMATION MODAL -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Xác nhận xóa sản phẩm</h2>
            <button type="button" class="modal-close" onclick="closeDeleteModal()">×</button>
        </div>
        <div class="modal-body">
            Bạn có chắc chắn muốn xóa sản phẩm này ra khỏi giỏ hàng?
        </div>
        <div class="modal-actions">
            <button type="button" class="modal-btn modal-btn-cancel" onclick="closeDeleteModal()">Không</button>
            <button type="button" class="modal-btn modal-btn-confirm" onclick="confirmDelete()">Có, xóa ngay</button>
        </div>
    </div>
</div>

<script>
let pendingDeleteId = null;

function handleDecreaseClick(event, productId) {
    event.preventDefault();
    const currentQty = event.target.closest('.item-actions').querySelector('.qty-value').textContent.trim();
    
    if (parseInt(currentQty) === 1) {
        openDeleteModal(productId);
    } else {
        const form = event.target.closest('form');
        form.submit();
    }
}

function openDeleteModal(productId) {
    pendingDeleteId = productId;
    document.getElementById('deleteModal').style.display = 'block';
}

function closeDeleteModal() {
    pendingDeleteId = null;
    document.getElementById('deleteModal').style.display = 'none';
}

function confirmDelete() {
    if (pendingDeleteId) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="id" value="${pendingDeleteId}">
            <input type="hidden" name="action" value="remove">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeDeleteModal();
    }
}
</script>

</body>
</html>