<?php
session_start();
require_once __DIR__ . '/data.php';   // <-- single source of truth for products

if (!isset($_SESSION['visited_landing'])) {
    $_SESSION['visited_landing'] = true;
    header("Location: landing.php");
    exit();
}

$selectedCategory  = $_GET['category'] ?? 'all';
$selectedPriceRange = $_GET['price']   ?? 'all';
$searchQuery       = trim($_GET['q']   ?? '');
$current_page      = max(1, (int)($_GET['page'] ?? 1));
$items_per_page    = 6;

$filteredProducts = $products;

// Filter by category
if ($selectedCategory !== 'all') {
    $filteredProducts = array_values(array_filter(
        $filteredProducts,
        fn($p) => ($p['category'] ?? '') === $selectedCategory
    ));
}

// Filter by price
if ($selectedPriceRange !== 'all') {
    $filteredProducts = array_values(array_filter($filteredProducts, function($p) use ($selectedPriceRange) {
        $price = $p['price'] ?? 0;
        return match($selectedPriceRange) {
            'under-5m'  => $price < 5000000,
            '5m-10m'    => $price >= 5000000  && $price < 10000000,
            '10m-20m'   => $price >= 10000000 && $price < 20000000,
            '20m-50m'   => $price >= 20000000 && $price < 50000000,
            'over-50m'  => $price >= 50000000,
            default     => true,
        };
    }));
}

// Filter by search
if ($searchQuery !== '') {
    $q = mb_strtolower($searchQuery, 'UTF-8');
    $filteredProducts = array_values(array_filter($filteredProducts, function($p) use ($q) {
        return mb_stripos($p['name']  ?? '', $q, 0, 'UTF-8') !== false
            || mb_stripos($p['brand'] ?? '', $q, 0, 'UTF-8') !== false;
    }));
}

// Pagination (calculated AFTER filtering)
$total_products = count($filteredProducts);
$total_pages    = max(1, ceil($total_products / $items_per_page));
if ($current_page > $total_pages) $current_page = $total_pages;

$start_index  = ($current_page - 1) * $items_per_page;
$pageProducts = array_slice($filteredProducts, $start_index, $items_per_page);

// Search autocomplete suggestions (built once)
$allSuggestions = array_values(array_unique(array_merge(
    array_column($products, 'name'),
    array_column($products, 'brand')
)));

// Cart item count for header badge
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Music - Nhạc cụ Chính Hãng</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; color: #333; }

        .logo-link { text-decoration: none; color: white; }
        .logo-link:hover { opacity: 0.8; }

        /* Account dropdown */
        .account-dropdown { position: relative; display: inline-block; }
        .account-name { font-size: 13px; padding: 5px 0; cursor: pointer; }
        .account-menu {
            position: absolute; top: 100%; right: 0;
            background: white; color: #333; min-width: 170px;
            border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: none; flex-direction: column; z-index: 999;
        }
        .account-menu a, .account-menu button {
            padding: 10px 15px; text-align: left; border: none;
            background: none; font-size: 13px; cursor: pointer;
            width: 100%; text-decoration: none; color: #333;
        }
        .account-menu a:hover, .account-menu button:hover { background: #f5f5f5; }
        .account-dropdown:hover .account-menu { display: flex; }

        /* Header */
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
            font-size: 22px;
        }
        .brand-name {
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 0.02em;
        }
        .site-nav {
            display: flex;
            gap: 28px;
            align-items: center;
            justify-content: center;
            flex: 1;
            flex-wrap: wrap;
        }
        .site-nav a {
            text-decoration: none;
            color: #2c4f4b;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: #f2fbfe;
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

        /* Main layout */
        .main-container { display: flex; max-width: 1400px; margin: 0 auto; gap: 20px; padding: 20px; }

        /* Sidebar */
        .sidebar { width: 250px; background: white; padding: 20px; border-radius: 5px; height: fit-content; }
        .sidebar h3 { font-size: 14px; margin-bottom: 15px; color: #666; text-transform: uppercase; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .category-list { list-style: none; font-size: 13px; }
        .category-list li { padding: 8px 0; }
        .category-list li a { text-decoration: none; color: #666; display: block; }
        .category-list li a:hover { color: #13d3f5; font-weight: 500; }
        .category-list li.active a { color: #13d3f5; font-weight: 600; border-left: 3px solid #13d3f5; padding-left: 10px; margin-left: -10px; }

        .price-filter { margin-top: 30px; }
        .filter-option { margin: 10px 0; font-size: 13px; }
        .filter-option a { text-decoration: none; color: #666; }
        .filter-option a:hover { color: #13d3f5; }

        /* Content */
        .content { flex: 1; }
        .filter-bar { background: white; padding: 15px 20px; border-radius: 3px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .filter-tabs { display: flex; gap: 10px; }
        .filter-tabs button { padding: 8px 15px; border: none; background: #e0e0e0; color: #666; cursor: pointer; border-radius: 3px; font-size: 13px; }
        .filter-tabs button.active { background: #13d3f5; color: white; }

        /* Product grid */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .product-card { background: white; border-radius: 5px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        .product-image-container { position: relative; height: 200px; background: #f9f9f9; overflow: hidden; }
        .product-image { width: 100%; height: 100%; object-fit: cover; }

        .product-badges { position: absolute; top: 10px; left: 10px; display: flex; flex-direction: column; gap: 5px; }
        .badge { background: #27ae60; color: white; padding: 3px 8px; border-radius: 2px; font-size: 11px; font-weight: bold; }
        .badge.discount { background: #ffc107; color: #333; }

        .wishlist-btn { position: absolute; top: 10px; right: 10px; background: white; border: none; font-size: 18px; cursor: pointer; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        .wishlist-btn:hover { color: #d32f2f; }

        .product-info { padding: 15px; }
        .product-brand { font-size: 11px; color: #999; margin-bottom: 4px; }
        .product-name { font-size: 13px; color: #333; margin-bottom: 8px; line-height: 1.4; height: 40px; overflow: hidden; }
        .product-price { font-size: 14px; color: #d32f2f; font-weight: bold; margin-bottom: 5px; }
        .product-original-price { font-size: 11px; color: #999; text-decoration: line-through; margin-bottom: 8px; }
        .product-rating { display: flex; align-items: center; gap: 5px; font-size: 11px; color: #666; margin-bottom: 8px; }
        .stars { color: #ffc107; font-size: 12px; }
        .product-stock { font-size: 11px; color: #999; }

        /* Fixed: Add to cart button is now a proper link to product page */
        .add-to-cart-btn {
            display: block; width: 100%; padding: 10px;
            background: #13d3f5; color: white; border: none;
            border-radius: 3px; cursor: pointer; font-size: 13px;
            font-weight: 600; margin-top: 8px; text-align: center;
            text-decoration: none;
        }
        .add-to-cart-btn:hover { background: #0fb8db; }

        /* Search dropdown */
        .search-dropdown { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-radius: 5px; max-height: 400px; overflow-y: auto; display: none; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .search-result-item { padding: 12px 20px; border-bottom: 1px solid #eee; cursor: pointer; display: flex; align-items: center; gap: 10px; }
        .search-result-item:hover { background: #f5f5f5; }
        .search-result-item img { width: 48px; height: 48px; object-fit: cover; border-radius: 6px; }
        .search-result-name { font-size: 13px; color: #333; font-weight: 500; }
        .search-result-brand { font-size: 11px; color: #999; }
        .search-no-results { padding: 20px; text-align: center; color: #999; font-size: 13px; }

        /* Pagination */
        .pagination-container { display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 40px; padding: 20px; }
        .pagination-btn { background: white; border: 1px solid #ddd; color: #666; padding: 10px 14px; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: 600; transition: all 0.3s ease; text-decoration: none; display: inline-block; }
        .pagination-btn:hover { border-color: #13d3f5; color: #13d3f5; }
        .pagination-btn.active { background: #13d3f5; color: white; border-color: #13d3f5; }

        /* Success toast */
        .success-toast { position: fixed; bottom: 30px; left: 30px; background: #4CAF50; color: white; padding: 18px 35px; border-radius: 6px; font-size: 16px; box-shadow: 0 6px 15px rgba(0,0,0,0.25); z-index: 99999; animation: slideIn 0.4s ease forwards; }
        @keyframes slideIn { from { transform: translateX(-120%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        /* Page entrance animation */
        body {
            animation: pageEnter 0.8s ease forwards;
        }

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Product card stagger animation */
        .product-card {
            animation: cardEnter 0.6s ease forwards;
        }

        .products-grid .product-card:nth-child(1) { animation-delay: 0s; }
        .products-grid .product-card:nth-child(2) { animation-delay: 0.1s; }
        .products-grid .product-card:nth-child(3) { animation-delay: 0.2s; }
        .products-grid .product-card:nth-child(4) { animation-delay: 0.3s; }
        .products-grid .product-card:nth-child(5) { animation-delay: 0.4s; }
        .products-grid .product-card:nth-child(6) { animation-delay: 0.5s; }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1024px) { .main-container { flex-direction: column; } .sidebar { width: 100%; } }
        @media (max-width: 768px) { .header { flex-direction: column; gap: 10px; } .search-box { margin: 0; } }
    </style>
</head>
<body>

<?php if (isset($_SESSION['success_message'])): ?>
<div class="success-toast">
    ✔ <?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
</div>
<script>
    setTimeout(function(){
        let t = document.querySelector('.success-toast');
        if(t){ t.style.opacity='0'; t.style.transform='translateX(-120%)'; t.style.transition='0.5s'; setTimeout(()=>t.remove(),500); }
    }, 3000);
</script>
<?php endif; ?>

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

<!-- Main Container -->
<div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Danh mục sản phẩm</h3>
        <?php
        $cats = [
            'all'              => 'Tất cả',
            'electronic-guitar'=> 'Electronic Guitar',
            'acoustic-guitar'  => 'Acoustic Guitar',
            'electronic-piano' => 'Electronic Piano',
            'acoustic-piano'   => 'Acoustic Piano',
        ];
        ?>
        <ul class="category-list">
            <?php foreach ($cats as $catKey => $catLabel): ?>
                <li class="<?php echo $selectedCategory === $catKey ? 'active' : ''; ?>">
                    <a href="?category=<?php echo $catKey; ?>&price=<?php echo urlencode($selectedPriceRange); ?>&q=<?php echo urlencode($searchQuery); ?>">
                        <?php echo $catLabel; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="price-filter">
            <h3>Mức giá</h3>
            <?php
            $priceRanges = [
                'all'       => 'Tất cả',
                'under-5m'  => 'Dưới 5 triệu',
                '5m-10m'    => 'Từ 5 - 10 triệu',
                '10m-20m'   => 'Từ 10 - 20 triệu',
                '20m-50m'   => 'Từ 20 - 50 triệu',
                'over-50m'  => 'Trên 50 triệu',
            ];
            foreach ($priceRanges as $rangeKey => $rangeLabel): ?>
                <div class="filter-option">
                    <a href="?price=<?php echo $rangeKey; ?>&category=<?php echo urlencode($selectedCategory); ?>&q=<?php echo urlencode($searchQuery); ?>"
                       style="<?php echo $selectedPriceRange === $rangeKey ? 'color:#13d3f5;font-weight:600;' : ''; ?>">
                        <?php echo $rangeLabel; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="filter-bar">
            <div class="filter-tabs">
                <button class="active">Sắp xếp theo</button>
                <button>Phổ biến</button>
                <button>Mới nhất</button>
                <button>Bán chạy</button>
                <button>Giá</button>
            </div>
            <span style="font-size:13px;color:#666;">
                Hiển thị <?php echo count($pageProducts); ?>/<?php echo $total_products; ?> sản phẩm
            </span>
        </div>

        <!-- Products Grid -->
        <div class="products-grid" id="productsGrid">
            <?php foreach ($pageProducts as $product): ?>
                <div class="product-card">
                    <a href="product.php?id=<?php echo $product['id']; ?>" style="text-decoration:none;color:inherit;">
                        <div class="product-image-container">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 class="product-image"
                                 onerror="this.src='https://via.placeholder.com/200x200?text=Musical+Instrument'">
                            <div class="product-badges">
                                <span class="badge">✓ Yêu thích</span>
                                <?php if ($product['discount'] > 0): ?>
                                    <span class="badge discount"><?php echo $product['discount']; ?>% GIẢM</span>
                                <?php endif; ?>
                            </div>
                            <button class="wishlist-btn" onclick="event.preventDefault();">♡</button>
                        </div>
                        <div class="product-info">
                            <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-price">₫<?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                            <?php if ($product['original_price'] > $product['price']): ?>
                                <div class="product-original-price">₫<?php echo number_format($product['original_price'], 0, ',', '.'); ?></div>
                            <?php endif; ?>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <!-- Fixed: show stock count with correct label -->
                                <span class="product-stock">Còn <?php echo $product['stock']; ?> sản phẩm</span>
                            </div>
                        </div>
                    </a>
                    <!-- Fixed: button now navigates to product page where user can add to cart -->
                    <div style="padding: 0 15px 15px;">
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="add-to-cart-btn">Xem & Thêm vào giỏ</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            <?php $prevPage = max(1, $current_page - 1); ?>
            <a class="pagination-btn" href="?page=<?php echo $prevPage; ?>&category=<?php echo urlencode($selectedCategory); ?>&price=<?php echo urlencode($selectedPriceRange); ?>&q=<?php echo urlencode($searchQuery); ?>">‹</a>

            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <a class="pagination-btn <?php echo $p === $current_page ? 'active' : ''; ?>"
                   href="?page=<?php echo $p; ?>&category=<?php echo urlencode($selectedCategory); ?>&price=<?php echo urlencode($selectedPriceRange); ?>&q=<?php echo urlencode($searchQuery); ?>">
                    <?php echo $p; ?>
                </a>
            <?php endfor; ?>

            <?php $nextPage = min($total_pages, $current_page + 1); ?>
            <a class="pagination-btn" href="?page=<?php echo $nextPage; ?>&category=<?php echo urlencode($selectedCategory); ?>&price=<?php echo urlencode($selectedPriceRange); ?>&q=<?php echo urlencode($searchQuery); ?>">›</a>
        </div>
    </div>
</div>

<script>
const products = <?php echo json_encode($products); ?>;
const input    = document.getElementById('searchInput');
const dropdown = document.getElementById('searchDropdown');

input.addEventListener('input', function () {
    const kw = this.value.toLowerCase().trim();
    if (!kw) { dropdown.style.display = 'none'; return; }

    const results = products.filter(p =>
        p.name.toLowerCase().includes(kw) || p.brand.toLowerCase().includes(kw)
    );

    if (!results.length) {
        dropdown.innerHTML = "<div class='search-no-results'>Không tìm thấy sản phẩm</div>";
        dropdown.style.display = 'block';
        return;
    }

    dropdown.innerHTML = results.slice(0, 6).map(p => `
        <div class="search-result-item" data-id="${p.id}">
            <img src="${p.image}" onerror="this.src='https://via.placeholder.com/48x48?text=?'">
            <div>
                <div class="search-result-name">${p.name}</div>
                <div class="search-result-brand">${p.brand}</div>
                <div style="color:#d32f2f;font-weight:bold;">₫${Number(p.price).toLocaleString('vi-VN')}</div>
            </div>
        </div>
    `).join('');
    dropdown.style.display = 'block';
});

dropdown.addEventListener('click', function (e) {
    const item = e.target.closest('.search-result-item');
    if (item) window.location.href = 'product.php?id=' + item.dataset.id;
});

document.addEventListener('click', function (e) {
    if (!input.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});
</script>

</body>
</html>