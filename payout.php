<?php
session_start();

// Kiểm tra xem giỏ hàng có trống không
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Lấy dữ liệu từ cart.php
$fullname = isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
$address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
$province = isset($_POST['province']) ? htmlspecialchars($_POST['province']) : '';
$district = isset($_POST['district']) ? htmlspecialchars($_POST['district']) : '';
$ward = isset($_POST['ward']) ? htmlspecialchars($_POST['ward']) : '';
$note = isset($_POST['note']) ? htmlspecialchars($_POST['note']) : '';
$payment_method = isset($_POST['payment_method']) ? htmlspecialchars($_POST['payment_method']) : 'qr';

// Tính tổng tiền
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$total_with_shipping = $total + 5000;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thanh toán - Eyewear Shop</title>
<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Inter', Arial, sans-serif;
    margin: 0;
    background: #eaf9f2;
    color: #123c30;
}

/* HEADER */
.site-header {
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 16px 40px 0;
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
    gap: 12px;
}

.brand-link {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #144f3f;
}

.brand-mark {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: #13d3f5;
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.brand-name {
    font-size: 30px;
    font-weight: 800;
    letter-spacing: 0.04em;
}

.site-nav {
    display: flex;
    gap: 22px;
    justify-content: center;
    flex: 1;
    flex-wrap: wrap;
}

.site-nav a {
    color: #2d4f4a;
    text-decoration: none;
    font-size: 15px;
    font-weight: 700;
    padding: 10px 0;
}

.site-nav a:hover {
    color: #13d3f5;
}

.site-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}

.action-link {
    width: 44px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: #ecf8f7;
    color: #134b42;
    text-decoration: none;
    font-size: 18px;
}

.user-menu-trigger {
    padding: 11px 16px;
    border-radius: 999px;
    background: #f2fbfe;
    color: #134b42;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
}

.page-shell {
    min-height: 100vh;
    background: #eaf9f2;
    padding: 40px 0;
}

.page-container {
    width: 1180px;
    max-width: 100%;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.35fr 0.9fr;
    gap: 24px;
    padding: 0 20px;
}

.panel {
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

.panel h1, .panel h2 {
    margin: 0;
    font-size: 32px;
    color: #144f3f;
    line-height: 1.1;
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

.form-row input:focus,
.form-row textarea:focus,
.form-row select:focus {
    border-color: #35d29a;
    background: #ffffff;
}

.form-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-group.full {
    grid-template-columns: 1fr;
}

/* QR DISPLAY */
.qr-container {
    display: none;
    text-align: center;
    padding: 32px;
    background: #f7fff7;
    border-radius: 24px;
    margin-bottom: 20px;
}

.qr-container.active {
    display: block;
}

.qr-title {
    font-size: 20px;
    font-weight: 800;
    color: #124f3f;
    margin-bottom: 16px;
}

.qr-code {
    width: 220px;
    height: 220px;
    margin: 0 auto 16px;
    padding: 12px;
    background: #ffffff;
    border-radius: 12px;
    border: 2px solid #d4e8e0;
}

.qr-code img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.qr-note {
    font-size: 14px;
    color: #5a7d71;
    margin-top: 12px;
}

/* VISA/PAYPAL FORM */
.payment-form {
    display: none;
}

.payment-form.active {
    display: block;
}

.payment-form-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
}

.payment-form-group.full {
    grid-template-columns: 1fr;
}

/* SUMMARY */
.order-summary {
    margin-bottom: 24px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 12px;
    border-bottom: 1px solid #e9f3ed;
    font-size: 14px;
    color: #5a7d71;
    margin-bottom: 12px;
}

.summary-item.total {
    border-bottom: none;
    padding-top: 12px;
    padding-bottom: 0;
    font-size: 18px;
    font-weight: 800;
    color: #124f3f;
}

.summary-value {
    font-weight: 700;
    color: #1f6a4a;
}

/* BUTTON */
.submit-btn {
    width: 100%;
    padding: 16px 0;
    border: none;
    border-radius: 20px;
    background: #35d29a;
    color: #ffffff;
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 18px 24px rgba(53, 210, 154, 0.22);
    transition: all 0.2s ease;
}

.submit-btn:hover {
    background: #2f9e7d;
}

.back-link {
    display: inline-block;
    margin-top: 20px;
    color: #1f6a4a;
    text-decoration: none;
    font-weight: 700;
}

.back-link:hover {
    text-decoration: underline;
}

@media (max-width: 1120px) {
    .page-container {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 760px) {
    .page-shell { padding: 20px 12px 30px; }
    .panel { padding: 22px; }
    .page-container { padding: 0 12px; }
    .payment-form-group { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- HEADER -->
<div class="site-header">
    <div class="site-brand">
        <a href="index.php" class="brand-link">
            <span class="brand-mark">👓</span>
            <span class="brand-name">Eyewear</span>
        </a>
    </div>

    <!--<nav class="site-nav">
        <a href="index.php">Home</a>
        <a href="index.php?category=eyeglasses">Eyeglasses</a>
        <a href="index.php?category=sunglasses">Sunglasses</a>
        <a href="index.php?category=lenses">Lenses</a>
    </nav> -->

    <div class="site-actions">
        <a href="#" class="action-link" title="Favorites">♡</a>
        <a href="cart.php" class="action-link" title="Cart">🛒</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="page-shell">
    <div class="page-container">
        <!-- LEFT PANEL - PAYMENT METHOD -->
        <div class="panel">
            <div class="panel-heading">
                <div class="panel-tag">Payment</div>
                <h1>Phương thức thanh toán</h1>
            </div>

            <form method="post" action="Order.php" id="paymentForm">
                <!-- Hidden fields from cart -->
                <input type="hidden" name="fullname" value="<?php echo $fullname; ?>">
                <input type="hidden" name="phone" value="<?php echo $phone; ?>">
                <input type="hidden" name="address" value="<?php echo $address; ?>">
                <input type="hidden" name="province" value="<?php echo $province; ?>">
                <input type="hidden" name="district" value="<?php echo $district; ?>">
                <input type="hidden" name="ward" value="<?php echo $ward; ?>">
                <input type="hidden" name="note" value="<?php echo $note; ?>">
                <input type="hidden" name="payment_method" value="<?php echo $payment_method; ?>">

                <!-- QR PAYMENT -->
                <div class="qr-container <?php echo ($payment_method === 'qr') ? 'active' : ''; ?>">
                    <div class="qr-title">💳 Thanh toán bằng Mã QR</div>
                    <div class="qr-code">
                        <img src="QR.jpg" alt="QR Payment">
                    </div>
                    <p class="qr-note">Vui lòng quét mã QR bằng điện thoại để thanh toán</p>
                </div>

                <!-- VISA/PAYPAL PAYMENT FORM -->
                <div class="payment-form <?php echo ($payment_method === 'visa_paypal') ? 'active' : ''; ?>">
                    <div style="margin-bottom: 20px;">
                        <h3 style="color: #124f3f; margin-top: 0;">💳 Thông tin thẻ Visa/PayPal</h3>
                    </div>

                    <div class="payment-form-group full">
                        <div class="form-row">
                            <label>Tên chủ thẻ *</label>
                            <input type="text" name="card_holder" placeholder="Nguyễn Văn A" required>
                        </div>
                    </div>

                    <div class="payment-form-group full">
                        <div class="form-row">
                            <label>Số thẻ *</label>
                            <input type="text" name="card_number" placeholder="1234 5678 9012 3456" required>
                        </div>
                    </div>

                    <div class="payment-form-group">
                        <div class="form-row">
                            <label>Ngày hết hạn (MM/YY) *</label>
                            <input type="text" name="card_expiry" placeholder="12/25" required>
                        </div>
                        <div class="form-row">
                            <label>CVV *</label>
                            <input type="text" name="card_cvv" placeholder="123" required>
                        </div>
                    </div>
                </div>

                <!-- COD NOTIFICATION -->
                <?php if ($payment_method === 'cod'): ?>
                <div style="background: #d4f8f0; border-radius: 16px; padding: 16px; margin-bottom: 20px;">
                    <div style="color: #1f6a4a; font-weight: 700; font-size: 15px; margin-bottom: 8px;">📦 Thanh toán khi nhận hàng</div>
                    <div style="color: #5a7d71; font-size: 14px;">Bạn sẽ thanh toán khi nhận được hàng. Vui lòng chuẩn bị tiền mặt hoặc có khả năng thanh toán khi giao hàng.</div>
                </div>
                <?php endif; ?>

                <!-- ORDER SUMMARY -->
                <div class="order-summary">
                    <div class="summary-item">
                        <span>Tạm tính:</span>
                        <span class="summary-value"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                    </div>
                    <div class="summary-item">
                        <span>Phí vận chuyển:</span>
                        <span class="summary-value">5.000₫</span>
                    </div>
                    <div class="summary-item total">
                        <span>Tổng cộng:</span>
                        <span><?php echo number_format($total_with_shipping, 0, ',', '.'); ?>₫</span>
                    </div>
                </div>

                <!-- SUBMIT BUTTON -->
                <button type="submit" class="submit-btn">✓ Xác nhận thanh toán</button>

                <a href="cart.php" class="back-link">← Quay lại giỏ hàng</a>
            </form>
        </div>

        <!-- RIGHT PANEL - ORDER DETAILS -->
        <div class="panel">
            <div class="panel-heading">
                <div class="panel-tag">Order Review</div>
                <h2>Chi tiết đơn hàng</h2>
            </div>

            <?php if (!empty($_SESSION['cart'])): ?>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                <div style="padding: 20px; background: #f7fff7; border-radius: 16px; margin-bottom: 16px;">
                    <div style="display: flex; gap: 12px; margin-bottom: 12px;">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                        <div>
                            <div style="font-weight: 800; color: #124f3f; margin-bottom: 4px;"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div style="font-size: 13px; color: #5a7d71; margin-bottom: 8px;">SL: <?php echo $item['quantity']; ?></div>
                            <div style="font-weight: 700; color: #1f6a4a;"><?php echo number_format($item['price'], 0, ',', '.'); ?>₫</div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- CUSTOMER INFO -->
            <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e9f3ed;">
                <div style="font-size: 12px; font-weight: 700; color: #5a7d71; text-transform: uppercase; margin-bottom: 12px;">Thông tin giao hàng</div>
                <div style="font-size: 14px; color: #1c3d31; line-height: 1.6;">
                    <div><strong><?php echo $fullname; ?></strong></div>
                    <div><?php echo $phone; ?></div>
                    <div><?php echo $address; ?><br><?php echo $ward; ?>, <?php echo $district; ?><br><?php echo $province; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Có thể thêm JavaScript xử lý form validation ở đây nếu cần
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const paymentMethod = document.querySelector('input[name="payment_method"]').value;
    
    if (paymentMethod === 'visa_paypal') {
        // Validate card information
        const cardHolder = document.querySelector('input[name="card_holder"]');
        const cardNumber = document.querySelector('input[name="card_number"]');
        const cardExpiry = document.querySelector('input[name="card_expiry"]');
        const cardCvv = document.querySelector('input[name="card_cvv"]');
        
        if (!cardHolder.value || !cardNumber.value || !cardExpiry.value || !cardCvv.value) {
            e.preventDefault();
            alert('Vui lòng điền đầy đủ thông tin thẻ');
            return false;
        }
    }
});
</script>

</body>
</html>