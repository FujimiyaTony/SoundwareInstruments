<?php
session_start();
require_once 'data.php';

// ====== ADD TO CART ======
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_POST['add_to_cart']) || isset($_POST['buy_now'])) {

    $productId = (int)$_POST['product_id'];
    $qty = (int)$_POST['quantity'];

    foreach ($products as $product) {
        if ($product['id'] === $productId) {

            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] += $qty;
            } else {
                $_SESSION['cart'][$productId] = array(
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $qty
                );
            }

            $_SESSION['last_added'] = $_SESSION['cart'][$productId];
            
            // If "Buy It Now" is clicked, redirect to cart page
            if (isset($_POST['buy_now'])) {
                header("Location: cart.php");
                exit();
            }
            
            break;
        }
    }
}


if (!isset($_GET['id'])) die("Sản phẩm không tồn tại!");

$id = (int)$_GET['id'];
$selectedProduct = null;

foreach ($products as $p) {
    if ($p['id'] === $id) {
        $selectedProduct = $p;
        break;
    }
}

if (!$selectedProduct) die("Không tìm thấy sản phẩm!");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $selectedProduct['name']; ?></title>

<style>
body {
    font-family: 'Inter', Arial, sans-serif;
    margin: 0;
    background: #ecf8f2;
    color: #123c30;
}

* {
    box-sizing: border-box;
}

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

.user-name {
    padding: 12px 16px;
    border-radius: 999px;
    background: #ecf8f7;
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
    .site-header {
        flex-direction: column;
        align-items: stretch;
    }
    .site-nav {
        justify-content: center;
        gap: 14px;
    }
    .site-actions {
        justify-content: center;
    }
}

.product-container {
    padding: 12px 16px;
    cursor: pointer;
    margin-top: 30px;
}

.cart-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 46px;
    padding: 12px 14px;
    background: #1d6648;
    color: #ffffff;
    border-radius: 999px;
    font-size: 14px;
}

.product-container {
    max-width: 1180px;
    margin: 0 auto 40px;
    padding: 0 20px 40px;
}

.product-card {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 38px;
    background: #ffffff;
    border-radius: 32px;
    padding: 36px;
    box-shadow: 0 26px 80px rgba(34, 81, 61, 0.08);
}

.product-gallery {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.main-image {
    width: 100%;
    border-radius: 28px;
    object-fit: contain;
    background: #f6fdf7;
    box-shadow: inset 0 0 0 1px rgba(17, 66, 51, 0.06);
}

.thumbnail-row {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.thumb {
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 20px;
    border: 1px solid rgba(27, 77, 57, 0.12);
    background: #fbfffc;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.2s ease, border-color 0.2s ease;
}



.thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumb.active {
    border-color: #43d2a1;
    box-shadow: 0 0 0 4px rgba(67, 210, 161, 0.16);
}

.product-meta {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}

.product-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 999px;
    background: rgba(41, 173, 118, 0.12);
    color: #1f6a4a;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.wishlist-btn {
    color: #1a5f47;
    font-size: 13px;
    text-decoration: none;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.product-title {
    font-size: clamp(32px, 4vw, 52px);
    line-height: 1.05;
    margin: 18px 0 10px;
    font-weight: 800;
}

.price-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 18px;
}

.price-current {
    font-size: 42px;
    font-weight: 800;
    color: #144f3f;
}

.price-old {
    font-size: 18px;
    color: #7c8e81;
    text-decoration: line-through;
}

.discount-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 14px;
    border-radius: 999px;
    background: #ffe5ea;
    color: #d43f4f;
    font-size: 13px;
    font-weight: 700;
}

.product-note {
    font-size: 14px;
    color: #5c7f76;
    margin-bottom: 24px;
}

.meta-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.meta-card {
    background: #f7fff7;
    border-radius: 22px;
    padding: 18px 20px;
    box-shadow: inset 0 0 0 1px rgba(20, 120, 75, 0.06);
}

.meta-card span:first-child {
    display: block;
    color: #5a7d71;
    font-size: 13px;
    margin-bottom: 8px;
}

.meta-card strong {
    display: block;
    font-size: 16px;
    color: #164d3c;
    font-weight: 700;
}

.options {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 18px;
}

.option-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}

.option-title {
    color: #5c7f76;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-size: 12px;
    font-weight: 700;
    min-width: 90px;
}

.color-list {
    display: flex;
    gap: 12px;
}

.color-swatch {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 2px solid transparent;
    cursor: pointer;
    transition: border-color 0.2s ease, transform 0.2s ease;
}

.color-swatch.active {
    border-color: #44d29e;
    transform: scale(1.05);
}

.product-actions {
    display: grid;
    grid-template-columns: 1.05fr 0.9fr;
    gap: 16px;
    margin-top: 10px;
}

.btn-primary,
.btn-secondary {
    width: 100%;
    min-height: 58px;
    border-radius: 18px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-primary {
    background: #35d29a;
    color: white;
    box-shadow: 0 22px 42px rgba(53, 210, 154, 0.24);
}

.btn-primary:hover,
.btn-secondary:hover {
    transform: translateY(-1px);
}

.btn-secondary {
    background: transparent;
    color: #1a5f47;
    border: 2px solid rgba(53, 210, 154, 0.45);
}

.chat-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 22px;
    color: #1f6f53;
    text-decoration: none;
    font-weight: 700;
}

.description-box {
    background: #ffffff;
    border-radius: 28px;
    padding: 32px;
    margin-top: 28px;
    box-shadow: 0 22px 58px rgba(28, 80, 46, 0.08);
}

.description-title {
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 18px;
    color: #124534;
}

.description-content {
    color: #405a50;
    line-height: 1.78;
    white-space: pre-line;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 28px;
    font-size: 14px;
    color: #5a7d71;
    flex-wrap: wrap;
}

.breadcrumb a {
    color: #1f6a4a;
    text-decoration: none;
    font-weight: 600;
    margin-top: 30px;
}

.breadcrumb a:hover {
    color: #13d3f5;
    text-decoration: underline;
}


.breadcrumb span {
    color: #8fa59d;
    margin: 0 4px;
}

.breadcrumb-current {
    color: #1f6a4a;
    font-weight: 700;
}

@media (max-width: 1000px) {
    .product-card {
        grid-template-columns: 1fr;
    }

    .product-actions {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 680px) {
    .header,
    .product-container {
        padding: 0 16px;
    }

    .thumbnail-row {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
</style>
</head>

<body>

<!-- Header -->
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

<!-- Sản phẩm -->
<div class="product-container">
    <nav class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <a href="index.php">Products</a>
        <span>/</span>
        <span class="breadcrumb-current"><?php echo $selectedProduct['name']; ?></span>
    </nav>

    <div class="product-card">
        <div class="product-gallery">
            <img id="mainImage" class="main-image" src="<?php echo $selectedProduct['image']; ?>" alt="<?php echo $selectedProduct['name']; ?>">

            <div class="thumbnail-row">
                <button class="thumb active" type="button" onclick="setImage('<?php echo $selectedProduct['image']; ?>', this)">
                    <img src="<?php echo $selectedProduct['image']; ?>" alt="">
                </button>
                <button class="thumb" type="button" onclick="setImage('<?php echo $selectedProduct['image']; ?>', this)">
                    <img src="<?php echo $selectedProduct['image']; ?>" alt="">
                </button>
                <button class="thumb" type="button" onclick="setImage('<?php echo $selectedProduct['image']; ?>', this)">
                    <img src="<?php echo $selectedProduct['image']; ?>" alt="">
                </button>
                <button class="thumb" type="button" onclick="setImage('<?php echo $selectedProduct['image']; ?>', this)">
                    <img src="<?php echo $selectedProduct['image']; ?>" alt="">
                </button>
            </div>
        </div>

        <div class="product-details">
            <div class="product-meta">
                <span class="product-label">New Arrival</span>
                <a class="wishlist-btn" href="#">❤ Wishlist</a>
            </div>

            <h1 class="product-title"><?php echo $selectedProduct['name']; ?></h1>

            <div class="price-row">
                <span class="price-current"><?php echo number_format($selectedProduct['price'],0,',','.'); ?>đ</span>
                <?php if (!empty($selectedProduct['original_price'])): ?>
                <span class="price-old"><?php echo number_format($selectedProduct['original_price'],0,',','.'); ?>đ</span>
                <?php endif; ?>
                <?php if (!empty($selectedProduct['discount'])): ?>
                <span class="discount-pill">-<?php echo $selectedProduct['discount']; ?>%</span>
                <?php endif; ?>
            </div>

            <div class="product-note">Pre-order item • Available until 4/27/2026</div>

            <div class="meta-row">
                <div class="meta-card">
                    <span>Rating</span>
                    <strong><?php echo $selectedProduct['rating']; ?> / 5 • <?php echo $selectedProduct['reviews']; ?> reviews</strong>
                </div>
                <div class="meta-card">
                    <span>Stock</span>
                    <strong><?php echo $selectedProduct['stock']; ?> items available</strong>
                </div>
            </div>

            <div class="options">
                <div class="option-group">
                    <span class="option-title">Color</span>
                    <div class="color-list">
                        <button class="color-swatch active" type="button" style="background: #9ad7f5;"></button>
                        <button class="color-swatch" type="button" style="background: #f7c8d0;"></button>
                        <button class="color-swatch" type="button" style="background: #f4f1c2;"></button>
                    </div>
                    <span style="font-size:14px;color:#336a55;font-weight:700;">BLUE SKY</span>
                </div>

                <div class="option-group">
                    <span class="option-title">Quantity</span>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <button type="button" onclick="decrease()" style="width:44px;height:44px;border-radius:14px;border:1px solid rgba(20,87,57,0.15);background:#ffffff;font-size:20px;color:#20593e;">-</button>
                        <input type="text" id="qty" value="1" style="width:58px;height:44px;border-radius:14px;border:1px solid rgba(20,87,57,0.15);text-align:center;font-weight:700;color:#163f2f;">
                        <button type="button" onclick="increase()" style="width:44px;height:44px;border-radius:14px;border:1px solid rgba(20,87,57,0.15);background:#ffffff;font-size:20px;color:#20593e;">+</button>
                    </div>
                </div>
            </div>

            <form method="POST" style="margin-top:10px;">
                <input type="hidden" name="product_id" value="<?php echo $selectedProduct['id']; ?>">
                <input type="hidden" name="quantity" id="hiddenQty" value="1">
                <div class="product-actions">
                    <!-- <button type="submit" name="add_to_cart" class="btn-primary">🛒 Select Lenses</button> -->
                    <button type="submit" name="buy_now" class="btn-secondary">⚡ Buy It Now</button>
                </div>
            </form>

            <a href="#" class="chat-link">💬 Chat with an Expert about this frame</a>
        </div>
    </div>
</div>

<div class="description-box">
    <div class="description-title">Mô tả sản phẩm</div>
    <div class="description-content">
        <?php echo $selectedProduct['description']; ?>
    </div>
</div>

<script>
function increase(){
    let q = document.getElementById("qty");
    q.value = parseInt(q.value || 1) + 1;
    document.getElementById("hiddenQty").value = q.value;
}

function decrease(){
    let q = document.getElementById("qty");
    const value = parseInt(q.value || 1);
    if(value > 1){
        q.value = value - 1;
        document.getElementById("hiddenQty").value = q.value;
    }
}

function setImage(imageSrc, button) {
    document.getElementById('mainImage').src = imageSrc;
    document.querySelectorAll('.thumb').forEach(function(btn) {
        btn.classList.remove('active');
    });
    if (button) {
        button.classList.add('active');
    }
}

document.getElementById("qty").addEventListener("input", function(){
    const value = parseInt(this.value, 10);
    if (!isNaN(value) && value > 0) {
        document.getElementById("hiddenQty").value = value;
    } else {
        document.getElementById("hiddenQty").value = 1;
    }
});
</script>


<?php if (isset($_SESSION['last_added'])): ?>
<div class="cart-popup">
    <div class="popup-title">Sản phẩm đã thêm</div>
    <div class="popup-item">
        <img src="<?php echo $_SESSION['last_added']['image']; ?>" width="40">
        <div>
            <?php echo $_SESSION['last_added']['name']; ?><br>
            <?php echo number_format($_SESSION['last_added']['price'],0,',','.'); ?>đ
            x <?php echo $_SESSION['last_added']['quantity']; ?>
        </div>
    </div>
    <a href="cart.php" class="popup-btn">Xem giỏ hàng</a>
</div>
<?php unset($_SESSION['last_added']); endif; ?>

</body>
</html>