<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$tab = $_GET['tab'] ?? 'settings';
$valid_tabs = ['settings', 'orders', 'addresses', 'prescriptions', 'favorites'];
if (!in_array($tab, $valid_tabs)) {
    $tab = 'settings';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account - Eyewear</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0faf8;
    color: #134b42;
}

/* HEADER STYLES */
.site-header {
    width: 100%;
    max-width: 100%;
    margin: 0 auto 24px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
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

.dropdown-divider {
    height: 1px;
    background: #f0f0f0;
    margin: 4px 0;
}

/* PAGE LAYOUT */
.page-wrapper {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto 40px;
    padding: 0 20px;
}

.page-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 24px;
}

.sidebar {
    background: white;
    border-radius: 20px;
    padding: 24px;
    height: fit-content;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
}

.sidebar-title {
    font-size: 12px;
    font-weight: 700;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 16px;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.sidebar-item {
    padding: 12px 16px;
    border-radius: 12px;
    color: #4f7f72;
    text-decoration: none;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s;
    cursor: pointer;
    background: transparent;
    border: none;
    width: 100%;
    text-align: left;
}

.sidebar-item:hover {
    background: #f5faf9;
    color: #13a895;
}

.sidebar-item.active {
    background: #d4f8f0;
    color: #13a895;
    font-weight: 700;
}

.sidebar-item-sub {
    font-size: 13px;
    color: #999;
    display: block;
}

.sidebar-divider {
    height: 1px;
    background: #f0f0f0;
    margin: 12px 0;
}

.sidebar-item.danger {
    color: #d32f2f;
    margin-top: 8px;
}

.sidebar-item.danger:hover {
    background: #ffebee;
}

/* CONTENT AREA */
.content-panel {
    background: white;
    border-radius: 20px;
    padding: 32px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.panel-header {
    margin-bottom: 24px;
}

.panel-subtitle {
    font-size: 13px;
    color: #999;
    margin-bottom: 8px;
}

.panel-title {
    font-size: 32px;
    font-weight: 800;
    color: #134b42;
}

/* PERSONAL INFO FORM */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #134b42;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d4e8e0;
    border-radius: 12px;
    font-size: 14px;
    background: #f9fffe;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #13d3f5;
    background: #ffffff;
}

.form-required::after {
    content: '*';
    color: #d32f2f;
    margin-left: 4px;
}

.form-hint {
    font-size: 12px;
    color: #999;
    margin-top: 4px;
}

.button-group {
    display: flex;
    gap: 12px;
    margin-top: 28px;
}

.btn {
    padding: 14px 32px;
    border-radius: 16px;
    border: none;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary {
    background: #35d29a;
    color: white;
}

.btn-primary:hover {
    background: #2f9e7d;
    box-shadow: 0 6px 16px rgba(53, 210, 154, 0.24);
}

.btn-secondary {
    background: #f0f0f0;
    color: #134b42;
}

.btn-secondary:hover {
    background: #e0e0e0;
}

/* EMPTY STATES */
.empty-state {
    text-align: center;
    padding: 48px 24px;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 16px;
}

.empty-title {
    font-size: 20px;
    font-weight: 700;
    color: #134b42;
    margin-bottom: 8px;
}

.empty-text {
    font-size: 14px;
    color: #4f7f72;
    line-height: 1.6;
    margin-bottom: 24px;
}

.btn-continue {
    display: inline-block;
    padding: 12px 32px;
    background: #1d6648;
    color: white;
    text-decoration: none;
    border-radius: 14px;
    font-weight: 700;
}

/* GENDER SELECTION */
.gender-options {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 12px;
}

.gender-btn {
    padding: 14px;
    border: 2px solid #d4e8e0;
    border-radius: 12px;
    background: #f9fffe;
    color: #4f7f72;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
}

.gender-btn:hover {
    border-color: #13d3f5;
    background: #e8f7f5;
}

.gender-btn.active {
    border-color: #35d29a;
    background: #d4f8f0;
    color: #13a895;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .site-header { flex-direction: column; }
    .site-nav { justify-content: center; gap: 14px; }
    .site-actions { justify-content: center; }
    .page-container {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 640px) {
    .page-wrapper { padding: 0 12px; }
    .content-panel { padding: 20px; }
    .panel-title { font-size: 24px; }
    .button-group { flex-direction: column; }
    .gender-options { grid-template-columns: 1fr; }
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

    <!--<nav class="site-nav">
        <a href="index.php">Home</a>
        <a href="index.php?category=eyeglasses">Eyeglasses</a>
        <a href="index.php?category=sunglasses">Sunglasses</a>
        <a href="index.php?category=lenses">Lenses</a>
    </nav> -->

    <div class="site-actions">
        <a href="#" class="action-link" title="Favorites">♡</a>
        <a href="cart.php" class="action-link" title="Cart">🛒</a>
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
    </div>
</div>

<!-- PAGE CONTENT -->
<div class="page-wrapper">
    <div class="page-container">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-title">ACCOUNT</div>
            <div class="sidebar-menu">
                <a href="?tab=settings" class="sidebar-item <?php echo $tab === 'settings' ? 'active' : ''; ?>" onclick="switchTab(event, 'settings')">
                    <span>⚙️</span>
                    <div>
                        <div>My Settings</div>
                        <div class="sidebar-item-sub">Personal info & passwords</div>
                    </div>
                </a>
                <a href="?tab=orders" class="sidebar-item <?php echo $tab === 'orders' ? 'active' : ''; ?>" onclick="switchTab(event, 'orders')">
                    <span>📦</span>
                    <div>
                        <div>My Orders</div>
                        <div class="sidebar-item-sub">Track & view history</div>
                    </div>
                </a>
                <a href="?tab=addresses" class="sidebar-item <?php echo $tab === 'addresses' ? 'active' : ''; ?>" onclick="switchTab(event, 'addresses')">
                    <span>📍</span>
                    <div>
                        <div>My Addresses</div>
                        <div class="sidebar-item-sub">Shipping destinations</div>
                    </div>
                </a>
                <a href="?tab=prescriptions" class="sidebar-item <?php echo $tab === 'prescriptions' ? 'active' : ''; ?>" onclick="switchTab(event, 'prescriptions')">
                    <span>📋</span>
                    <div>
                        <div>My Prescriptions</div>
                        <div class="sidebar-item-sub">Manage vision details</div>
                    </div>
                </a>
                <a href="?tab=favorites" class="sidebar-item <?php echo $tab === 'favorites' ? 'active' : ''; ?>" onclick="switchTab(event, 'favorites')">
                    <span>❤️</span>
                    <div>
                        <div>My Favorites</div>
                        <div class="sidebar-item-sub">Saved frames & lenses</div>
                    </div>
                </a>
                <div class="sidebar-divider"></div>
                <form method="post" action="logout.php" style="width: 100%;">
                    <button type="submit" class="sidebar-item danger">
                        <span>➜</span> SIGN OUT
                    </button>
                </form>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content-panel">
            <!-- MY SETTINGS TAB -->
            <div id="settings" class="tab-content" style="<?php echo $tab !== 'settings' ? 'display:none;' : ''; ?>">
                <div class="panel-header">
                    <div class="panel-subtitle">Personal Information</div>
                    <div class="panel-title">My Settings</div>
                </div>

                <form method="post" action="update-profile.php">
                    <div class="form-group">
                        <label class="form-required">Full name</label>
                        <input type="text" name="fullname" value="<?php echo htmlspecialchars($_SESSION['user']); ?>" required>
                        <div class="form-hint">✓</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label>E-mail address</label>
                            <input type="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? 'user@email.com'); ?>" disabled>
                            <div class="form-hint">Email cannot be changed for security reasons.</div>
                        </div>
                        <div class="form-group">
                            <label>Phone number</label>
                            <input type="tel" name="phone" placeholder="Enter your phone number">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Gender</label>
                        <div class="gender-options">
                            <button type="button" class="gender-btn" data-gender="male">Male</button>
                            <button type="button" class="gender-btn" data-gender="female">Female</button>
                            <button type="button" class="gender-btn active" data-gender="other">Other ✓</button>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">SAVE CHANGES</button>
                    </div>
                </form>
            </div>

            <!-- MY ORDERS TAB -->
            <div id="orders" class="tab-content" style="<?php echo $tab !== 'orders' ? 'display:none;' : ''; ?>">
                <div class="panel-header">
                    <div class="panel-subtitle">Track your latest eyewear and view your order history.</div>
                    <div class="panel-title">My Orders</div>
                </div>
                <div class="empty-state">
                    <div class="empty-icon">📦</div>
                    <div class="empty-title">No orders yet</div>
                    <div class="empty-text">Once you place your first order, it will appear here. Start shopping for premium eyewear today!</div>
                    <a href="index.php" class="btn-continue">CONTINUE SHOPPING</a>
                </div>
            </div>

            <!-- MY ADDRESSES TAB -->
            <div id="addresses" class="tab-content" style="<?php echo $tab !== 'addresses' ? 'display:none;' : ''; ?>">
                <div class="panel-header">
                    <div class="panel-subtitle">Manage your delivery addresses for speedier checkout.</div>
                    <div class="panel-title">My Addresses</div>
                </div>
                <div class="empty-state">
                    <div class="empty-icon">📍</div>
                    <div class="empty-title">No addresses saved</div>
                    <div class="empty-text">Looks like you have no addresses saved yet. Add your first address below for speedier checkout.</div>
                    <button class="btn-continue" onclick="alert('Add address form would appear here')">ADD YOUR FIRST ADDRESS</button>
                </div>
            </div>

            <!-- MY PRESCRIPTIONS TAB -->
            <div id="prescriptions" class="tab-content" style="<?php echo $tab !== 'prescriptions' ? 'display:none;' : ''; ?>">
                <div class="panel-header">
                    <div class="panel-subtitle">Keep your vision details up to date for effortless shopping.</div>
                    <div class="panel-title">My Prescriptions</div>
                </div>
                <div class="empty-state">
                    <div class="empty-icon">📋</div>
                    <div class="empty-title">No prescriptions saved</div>
                    <div class="empty-text">Looks like you have no prescriptions saved. Click "Add new prescription" below for speedier shopping.</div>
                    <button class="btn-continue" onclick="alert('Add prescription form would appear here')">ADD NEW PRESCRIPTION</button>
                </div>
            </div>

            <!-- MY FAVORITES TAB -->
            <div id="favorites" class="tab-content" style="<?php echo $tab !== 'favorites' ? 'display:none;' : ''; ?>">
                <div class="panel-header">
                    <div class="panel-subtitle">All your favorite items in one place.</div>
                    <div class="panel-title">Favorites Items</div>
                </div>
                <div class="empty-state">
                    <div class="empty-icon">❤️</div>
                    <div class="empty-title">Your wishlist is empty</div>
                    <div class="empty-text">Explore our collection and save your favorite frames here to shop later.</div>
                    <a href="index.php" class="btn-continue">CONTINUE SHOPPING</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(event, tabName) {
    event.preventDefault();
    
    // Hide all tabs
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(t => {
        t.style.display = 'none';
    });
    
    // Show selected tab
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.style.display = 'block';
    }
    
    // Update sidebar active state
    const sidebarItems = document.querySelectorAll('.sidebar-item');
    sidebarItems.forEach(item => {
        if (item.getAttribute('href') === '?tab=' + tabName) {
            item.classList.add('active');
        } else {
            item.classList.remove('active');
        }
    });
    
    // Update URL without reload
    window.history.pushState({tab: tabName}, '', '?tab=' + tabName);
}

// Gender button selection
document.querySelectorAll('.gender-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.gender-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

</body>
</html>
