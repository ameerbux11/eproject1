<?php
include "db.php";

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['name'] ?? 'User';
$user_email = $_SESSION['email'] ?? '';

// Handle logout
if(isset($_POST['logout'])){
    session_destroy();
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products - Stationary World</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ============================================
   STATIONARY WORLD - PRODUCTS PAGE CSS
   Color Theme: Navy Blue (#0d1a33) & Sky Blue (#00bfff)
   ============================================ */

/* ===== GLOBAL STYLES ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background-color: #f4f7fb;
    color: #333;
    line-height: 1.6;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

a {
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
}

button {
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    outline: none;
}

/* ===== HEADER ===== */
.header {
    background-color: #0d1a33;
    padding: 15px 20px;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.header-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    color: white;
    font-size: 24px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo i {
    color: #00bfff;
    font-size: 26px;
}

/* Navigation Menu */
.nav-menu {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.nav-link {
    color: white;
    font-weight: 500;
    padding: 8px 15px;
    border-radius: 6px;
    position: relative;
}

.nav-link:hover,
.nav-link.active {
    color: #00bfff;
    background-color: rgba(255, 255, 255, 0.1);
}

.nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 30px;
    height: 3px;
    background-color: #00bfff;
    border-radius: 2px;
}

/* Header Right Section */
.header > .header-container > div:last-child {
    display: flex;
    align-items: center;
    gap: 20px;
}

.cart-icon {
    color: white;
    font-size: 20px;
    position: relative;
}

.cart-count {
    background-color: #00bfff;
    color: #0d1a33;
    font-size: 12px;
    font-weight: bold;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    top: -8px;
    right: -8px;
}

/* Auth Buttons */
.btn-login,
.btn-signup {
    padding: 8px 20px;
    border-radius: 6px;
    font-weight: 600;
    border: 2px solid transparent;
}

.btn-login {
    background-color: transparent;
    color: white;
    border-color: #00bfff;
}

.btn-login:hover {
    background-color: #00bfff;
    color: #0d1a33;
}

.btn-signup {
    background-color: #00bfff;
    color: #0d1a33;
}

.btn-signup:hover {
    background-color: #0099cc;
    color: #0d1a33;
}

/* User Profile */
.user-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    cursor: pointer;
    padding: 8px 15px;
    border-radius: 6px;
    background-color: rgba(255, 255, 255, 0.1);
}

.user-profile:hover {
    background-color: rgba(255, 255, 255, 0.2);
}

.user-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #00bfff;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d1a33;
    font-weight: bold;
}

/* ===== SIDEBAR ===== */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1999;
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.sidebar-overlay.active {
    display: block;
    opacity: 1;
}

.sidebar {
    position: fixed;
    top: 0;
    right: -350px;
    width: 320px;
    height: 100%;
    background-color: white;
    z-index: 2000;
    box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
    transition: right 0.4s ease;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}

.sidebar.active {
    right: 0;
}

.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background-color: #0d1a33;
    color: white;
}

.sidebar-header h2 {
    font-size: 20px;
    font-weight: 600;
}

.sidebar-header button {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 5px;
}

.sidebar-profile {
    text-align: center;
    padding: 30px 20px;
    border-bottom: 1px solid #e2e8f0;
}

.sidebar-profile i {
    font-size: 60px;
    color: #00bfff;
    margin-bottom: 15px;
}

.sidebar-profile h3 {
    font-size: 18px;
    color: #0d1a33;
    margin-bottom: 5px;
}

.sidebar-profile p {
    color: #777;
    font-size: 14px;
}

.sidebar-menu {
    list-style: none;
    padding: 20px 0;
    flex: 1;
}

.sidebar-menu li {
    margin: 5px 0;
}

.sidebar-menu li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px 20px;
    color: #333;
    font-weight: 500;
    border-left: 4px solid transparent;
}

.sidebar-menu li a:hover {
    background-color: #f4f7fb;
    color: #00bfff;
    border-left-color: #00bfff;
}

.sidebar-menu li a i {
    width: 20px;
    text-align: center;
    font-size: 18px;
}

.sidebar-menu li form {
    width: 100%;
}

.sidebar-menu li button {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px 20px;
    color: #ff4444;
    font-weight: 500;
    background: none;
    border: none;
    width: 100%;
    text-align: left;
    border-left: 4px solid transparent;
    cursor: pointer;
}

.sidebar-menu li button:hover {
    background-color: #ffe6e6;
    color: #ff0000;
    border-left-color: #ff4444;
}

/* ===== PRODUCTS CONTAINER ===== */
.products-container {
    max-width: 1200px;
    margin: 20px auto 60px;
    padding: 0 20px;
    flex: 1;
}

.page-title {
    text-align: center;
    color: #0d1a33;
    font-size: 36px;
    margin: 40px 0 30px;
    position: relative;
}

.page-title::after {
    content: '';
    display: block;
    width: 100px;
    height: 4px;
    background-color: #00bfff;
    margin: 15px auto;
    border-radius: 2px;
}

/* ===== FILTER AND SEARCH SECTION ===== */
.filter-section {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin: 30px auto 40px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    max-width: 1200px;
}

.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.search-box {
    flex: 1;
    min-width: 300px;
    position: relative;
}

.search-input {
    width: 100%;
    padding: 12px 50px 12px 15px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 16px;
    outline: none;
    transition: all 0.3s ease;
}

.search-input:focus {
    border-color: #00bfff;
    box-shadow: 0 0 0 3px rgba(0, 191, 255, 0.1);
}

.search-button {
    position: absolute;
    right: 0;
    top: 0;
    height: 100%;
    background: #00bfff;
    color: #0d1a33;
    border: none;
    border-radius: 0 8px 8px 0;
    padding: 0 20px;
    cursor: pointer;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.filter-toggle {
    background-color: #0d1a33;
    color: white;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.filter-toggle:hover {
    background-color: #00bfff;
    color: #0d1a33;
}

/* ===== CATEGORIES FILTER ===== */
.categories-filter {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-top: 25px;
    padding-top: 25px;
    border-top: 2px solid #f4f7fb;
    display: none;
}

.categories-filter.active {
    display: grid;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.category-filter-btn {
    background: #f4f7fb;
    border: 2px solid #e2e8f0;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.category-filter-btn:hover {
    border-color: #00bfff;
    background: rgba(0, 191, 255, 0.1);
    transform: translateY(-3px);
}

.category-filter-btn.active {
    background: #00bfff;
    color: #0d1a33;
    border-color: #00bfff;
    box-shadow: 0 5px 15px rgba(0, 191, 255, 0.2);
}

.category-filter-btn i {
    font-size: 24px;
    color: #00bfff;
}

.category-filter-btn.active i,
.category-filter-btn:hover i {
    color: #0d1a33;
}

.category-filter-btn span {
    font-weight: 600;
    font-size: 16px;
}

/* ===== PRODUCTS GRID ===== */
.products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin: 40px 0;
}

.product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
    text-align: center;
    padding: 20px;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    border-color: #00bfff;
}

.product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 20px;
    transition: transform 0.5s ease;
}

.product-card:hover img {
    transform: scale(1.05);
}

.product-card h3 {
    color: #0d1a33;
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 10px;
    flex: 1;
}

.product-card .price {
    color: #00bfff;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 20px;
}

.product-card button {
    width: 100%;
    padding: 12px;
    background-color: #0d1a33;
    color: white;
    border-radius: 6px;
    font-weight: 600;
    font-size: 16px;
    border: 2px solid transparent;
}

.product-card button:hover {
    background-color: #00bfff;
    color: #0d1a33;
    border-color: #00bfff;
    transform: translateY(-2px);
}

/* ===== SEE MORE SECTION ===== */
.see-more-section {
    text-align: center;
    margin: 50px 0 30px;
    padding-top: 30px;
    border-top: 2px solid #e2e8f0;
}

.see-more-btn {
    background-color: #00bfff;
    color: #0d1a33;
    padding: 15px 40px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 18px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.see-more-btn:hover {
    background-color: #0d1a33;
    color: #00bfff;
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 191, 255, 0.3);
}

/* ===== PRODUCT COUNTER ===== */
.product-counter {
    text-align: center;
    color: #777;
    margin-bottom: 20px;
    font-size: 16px;
}

.product-counter span {
    color: #00bfff;
    font-weight: 600;
}

/* ===== NO PRODUCTS MESSAGE ===== */
.no-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #777;
}

.no-products i {
    font-size: 60px;
    color: #e2e8f0;
    margin-bottom: 20px;
}

.no-products h3 {
    color: #0d1a33;
    margin-bottom: 10px;
}

/* ===== FOOTER ===== */
.footer {
    background-color: #0d1a33;
    color: white;
    padding: 60px 20px 30px;
    margin-top: auto;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
}

.footer h3 {
    color: #00bfff;
    font-size: 20px;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 10px;
}

.footer h3::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 3px;
    background-color: #00bfff;
}

.footer p {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.7;
    margin-bottom: 20px;
}

.footer a {
    color: rgba(255, 255, 255, 0.8);
    display: block;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.footer a:hover {
    color: #00bfff;
    transform: translateX(5px);
}

.copyright {
    text-align: center;
    margin-top: 60px;
    padding-top: 30px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    color: rgba(255, 255, 255, 0.6);
    font-size: 14px;
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 1100px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 1024px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
}

@media (max-width: 768px) {
    .header-container {
        flex-direction: column;
        gap: 15px;
        padding: 0 15px;
    }
    
    .nav-menu {
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .page-title {
        font-size: 30px;
        margin: 30px 0 40px;
    }
    
    .filter-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box {
        min-width: 100%;
    }
    
    .categories-filter {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .products-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .sidebar {
        width: 100%;
        right: -100%;
    }
    
    .footer {
        flex-direction: column;
        text-align: center;
    }
    
    .footer h3::after {
        left: 50%;
        transform: translateX(-50%);
    }
}

@media (max-width: 576px) {
    .logo {
        font-size: 20px;
    }
    
    .page-title {
        font-size: 26px;
    }
    
    .product-card {
        padding: 15px;
    }
    
    .categories-filter {
        grid-template-columns: 1fr;
    }
    
    .btn-login,
    .btn-signup {
        padding: 6px 15px;
        font-size: 14px;
    }
}

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

.product-card:nth-child(1) { animation-delay: 0.1s; }
.product-card:nth-child(2) { animation-delay: 0.2s; }
.product-card:nth-child(3) { animation-delay: 0.3s; }
.product-card:nth-child(4) { animation-delay: 0.4s; }
.product-card:nth-child(5) { animation-delay: 0.5s; }
.product-card:nth-child(6) { animation-delay: 0.6s; }

/* ===== SCROLLBAR STYLING ===== */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #00bfff;
    border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
    background: #0099cc;
}
</style>
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="header">
    <div class="header-container">
        <a href="home.php" class="logo">
            <i class="fas fa-pencil-alt"></i>
            <span>Stationary World</span>
        </a>

        <ul class="nav-menu">
            <li><a href="home.php" class="nav-link">Home</a></li>
            <li><a href="products.php" class="nav-link active">Products</a></li>
            <li><a href="about.php" class="nav-link">About Us</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li><a href="faq.php" class="nav-link">FAQ</a></li>
        </ul>

        <div style="display:flex;align-items:center;gap:15px;">
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count">0</span>
            </a>

            <?php if($is_logged_in): ?>
                <div class="user-profile" id="userProfile">
                    <div class="user-icon"><i class="fas fa-user"></i></div>
                    <div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php" class="btn-login">Login</a>
                    <a href="register.php" class="btn-signup">Sign Up</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>My Account</h2>
        <button id="closeSidebar"><i class="fas fa-times"></i></button>
    </div>

    <div class="sidebar-profile">
        <i class="fas fa-user-circle fa-3x"></i>
        <h3><?php echo htmlspecialchars($user_name); ?></h3>
        <p><?php echo htmlspecialchars($user_email); ?></p>
    </div>

    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
        <li><a href="myorders.php"><i class="fas fa-box"></i> Orders</a></li>
        <li><a href="dashboard.php"><i class="fas fa-heart"></i> Wishlist</a></li>
        <li><a href="payment.php"><i class="fas fa-credit-card"></i> Payment Methods</a></li>
        <li><a href=""><i class="fas fa-map-marker-alt"></i> Track Order</a></li>
        <li><a href=""><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="contact.php"><i class="fas fa-headset"></i> Support</a></li>
        <li><a href="home.php"><i class="fas fa-bell"></i> Notifications</a></li>
        <li>
            <form method="POST">
                <button type="submit" name="logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </li>
    </ul>
</div>

<!-- ================= PRODUCTS CONTAINER ================= -->
<div class="products-container">
    <h1 class="page-title">All Products</h1>
    
    <!-- Filter and Search Section -->
    <div class="filter-section">
        <div class="filter-header">
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Search products...">
                <button class="search-button"><i class="fas fa-search"></i></button>
            </div>
            <button class="filter-toggle" id="filterToggle">
                <i class="fas fa-filter"></i> Filter Categories
            </button>
        </div>
        
        <div class="categories-filter" id="categoriesFilter">
            <div class="category-filter-btn active" data-category="all">
                <i class="fas fa-th-large"></i>
                <span>All Products</span>
            </div>
            <div class="category-filter-btn" data-category="pens">
                <i class="fas fa-pen"></i>
                <span>Pens</span>
            </div>
            <div class="category-filter-btn" data-category="notebooks">
                <i class="fas fa-book"></i>
                <span>Notebooks</span>
            </div>
            <div class="category-filter-btn" data-category="art-supplies">
                <i class="fas fa-paint-brush"></i>
                <span>Art Supplies</span>
            </div>
            <div class="category-filter-btn" data-category="stationary-tools">
                <i class="fas fa-ruler"></i>
                <span>Stationary Tools</span>
            </div>
            <div class="category-filter-btn" data-category="pencils">
                <i class="fas fa-pencil-alt"></i>
                <span>Pencils</span>
            </div>
                <div class="category-filter-btn" data-category="gift-cards">
        <i class="fas fa-gift"></i>
        <span>Gift Cards</span>
    </div>

        </div>
    </div>
    
    <!-- Product Counter -->
    <div class="product-counter">Showing <span id="productCount">25</span> products</div>
    
    <!-- Products Grid -->
    <div class="products-grid" id="productsGrid">
        <!-- PENS (5 Products) -->
        <div class="product-card" data-id="1" data-category="pens" data-name="premium fountain pen">
            <img src="image/img1.jpg" alt="Premium Fountain Pen">
            <h3>Premium Fountain Pen</h3>
            <p class="price">Rs. 450</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="2" data-category="pens" data-name="gel pen set">
            <img src="image/img7.jpg" alt="Gel Pen Set">
            <h3>Gel Pen Set</h3>
            <p class="price">Rs. 350</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="3" data-category="pens" data-name="ball point pen">
            <img src="image/ball pen.jpg" alt="Ball Point Pen">
            <h3>Ball Point Pen</h3>
            <p class="price">Rs. 150</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="4" data-category="pens" data-name="rollerball pen">
            <img src="image/roller ball pen.jpg" alt="Rollerball Pen">
            <h3>Rollerball Pen</h3>
            <p class="price">Rs. 280</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="5" data-category="pens" data-name="calligraphy pen">
            <img src="image/calligraphy pen.jpg" alt="Calligraphy Pen">
            <h3>Calligraphy Pen</h3>
            <p class="price">Rs. 600</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <!-- NOTEBOOKS (5 Products) -->
        <div class="product-card"data-id="6" data-category="notebooks" data-name="spiral notebook">
            <img src="image/spiral notebook.jpg" alt="Spiral Notebook">
            <h3>Spiral Notebook</h3>
            <p class="price">Rs. 250</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="7" data-category="notebooks" data-name="premium journal">
            <img src="image/img2.jpg" alt="Premium Journal">
            <h3>Premium Journal</h3>
            <p class="price">Rs. 650</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="8" data-category="notebooks" data-name="hardcover notebook">
          <img src="image/Hardcover Notebook.jpg" alt="Hardcover">
            <h3>Hardcover Notebook</h3>
            <p class="price">Rs. 400</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="9" data-category="notebooks" data-name="sketchbook">
            <img src="image/sketchbook.jpg" alt="Sketchbook">
            <h3>Sketchbook</h3>
            <p class="price">Rs. 550</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="10" data-category="notebooks" data-name="college ruled notebook">
            <img src="image/collage book.jpg" alt="College Ruled Notebook">
            <h3>College Ruled Notebook</h3>
            <p class="price">Rs. 180</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <!-- ART SUPPLIES (5 Products) -->
        <div class="product-card"  data-id="11"  data-category="art-supplies" data-name="watercolor set">
            <img src="image/img9.jpg" alt="Watercolor Set">
            <h3>Watercolor Set</h3>
            <p class="price">Rs. 1200</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="12"  data-category="art-supplies" data-name="oil pastels">
            <img src="image/oilpastel.jpg" alt="Oil Pastels">
            <h3>Oil Pastels Set</h3>
            <p class="price">Rs. 800</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="13"  data-category="art-supplies" data-name="acrylic paint">
            <img src="image/Acrylic Paint Set.jpg" alt="Acrylic Paint">
            <h3>Acrylic Paint Set</h3>
            <p class="price">Rs. 1500</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="14"  data-category="art-supplies" data-name="paint brushes">
            <img src="image/Paint Brush Set.jpg" alt="Paint Brushes">
            <h3>Paint Brush Set</h3>
            <p class="price">Rs. 600</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="15"  data-category="art-supplies" data-name="drawing pencils">
            <img src="image/Drawing Pencils.jpg" alt="Drawing Pencils">
            <h3>Drawing Pencil Set</h3>
            <p class="price">Rs. 450</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <!-- STATIONARY TOOLS (5 Products) -->
        <div class="product-card"   data-id="16" data-category="stationary-tools" data-name="metal ruler">
            <img src="image/Metal Ruler (30cm).jpg" alt="Metal Ruler">
            <h3>Metal Ruler (30cm)</h3>
            <p class="price">Rs. 200</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="17"  data-category="stationary-tools" data-name="geometry set">
            <img src="image/Geometry Set.jpg" alt="Geometry Set">
            <h3>Geometry Set</h3>
            <p class="price">Rs. 350</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="18" data-category="stationary-tools" data-name="stapler">
            <img src="image/Office Stapler.jpg" alt="Stapler">
            <h3>Office Stapler</h3>
            <p class="price">Rs. 450</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="19"  data-category="stationary-tools" data-name="paper punch">
            <img src="image/Paper Punch.jpg" alt="Paper Punch">
            <h3>Paper Punch</h3>
            <p class="price">Rs. 300</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="20"  data-category="stationary-tools" data-name="scissors">
            <img src="image/Office Scissors.jpg" alt="Scissors">
            <h3>Office Scissors</h3>
            <p class="price">Rs. 250</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <!-- PENCILS (5 Products) -->
        <div class="product-card"  data-id="21"  data-category="pencils" data-name="mechanical pencil">
            <img src="image/Mechanical Pencil.jpg" alt="Mechanical Pencil">
            <h3>Mechanical Pencil</h3>
            <p class="price">Rs. 120</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="22" data-category="pencils" data-name="colored pencils">
            <img src="image/colorset.jpg" alt="Colored Pencils">
            <h3>Colored Pencil Set</h3>
            <p class="price">Rs. 900</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card" data-id="23" data-category="pencils" data-name="graphite pencils">
            <img src="image/graphite pencil set.jpg" alt="Graphite Pencils">
            <h3>Graphite Pencil Set</h3>
            <p class="price">Rs. 150</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="24" data-category="pencils" data-name="carpenter pencil">
            <img src="image/Carpenter Pencil.jpg" alt="Carpenter Pencil">
            <h3>Carpenter Pencil</h3>
            <p class="price">Rs. 100</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        
        <div class="product-card"  data-id="25" data-category="pencils" data-name="charcoal pencils">
            <img src="image/Charcoal Pencil Set.jpg" alt="Charcoal Pencils">
            <h3>Charcoal Pencil Set</h3>
            <p class="price">Rs. 550</p>
            <button class="add-to-cart" >Add to Cart</button>
        </div>
        <!-- GIFT CARDS (5 Products) -->
<div class="product-card"  data-id="26" data-category="gift-cards" data-name="stationary world gift card">
    <img src="image/Stationary World Gift Card.jpg" alt="Stationary World Gift Card">
    <h3>Stationary World Gift Card</h3>
    <p class="price">Rs. 1000</p>
    <button class="add-to-cart" >Add to Cart</button>
</div>

<div class="product-card"  data-id="27" data-category="gift-cards" data-name="premium gift card">
    <img src="image/premium gift card.jpg" alt="Premium Gift Card">
    <h3>Premium Gift Card</h3>
    <p class="price">Rs. 2000</p>
    <button class="add-to-cart" >Add to Cart</button>
</div>

<div class="product-card"  data-id="28" data-category="gift-cards" data-name="customizable gift card">
    <img src="image/Customizable Gift Card.jpg" alt="Customizable Gift Card">
    <h3>Customizable Gift Card</h3>
    <p class="price">Rs. 500</p>
    <button class="add-to-cart" >Add to Cart</button>
</div>

<div class="product-card"  data-id="29" data-category="gift-cards" data-name="digital gift card">
    <img src="image/Digital Gift Card.jpg" alt="Digital Gift Card">
    <h3>Digital Gift Card</h3>
    <p class="price">Rs. 1500</p>
    <button class="add-to-cart" >Add to Cart</button>
</div>

<div class="product-card"  data-id="30" data-category="gift-cards" data-name="holiday gift card">
    <img src="image/Holiday Gift Card.jpg" alt="Holiday Gift Card">
    <h3>Holiday Gift Card</h3>
    <p class="price">Rs. 3000</p>
    <button class="add-to-cart" >Add to Cart</button>
</div>
    </div>
    
    <!-- See More Button -->
    
</div>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="footer-container">
        <div>
            <h3>Stationary World</h3>
            <p>Your trusted partner for premium stationery products that inspire creativity and enhance productivity.</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <a href="home.php">Home</a>
            <a href="products.php">Products</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
            <a href="faq.php">FAQ</a>
        </div>
        <div>
            <h3>Support</h3>
            <a href="contact.php">Contact Us</a>
            <a href="faq.php">FAQ</a>
            <a href="home.php">Privacy Policy</a>
            <a href="home.php">Terms & Conditions</a>
            <a href="home.php">Shipping Policy</a>
        </div>
        <div>
            <h3>Contact Info</h3>
            <p><i class="fas fa-map-marker-alt"></i> Hyderabad, Pakistan</p>
            <p><i class="fas fa-phone"></i> +92 300 1234567</p>
            <p><i class="fas fa-envelope"></i> info@stationaryworld.com</p>
        </div>
    </div>
    <p class="copyright">&copy; <?php echo date('Y'); ?> Stationary World. All Rights Reserved.</p>
</footer>

<!-- ================= JAVASCRIPT ================= -->
<script>
// Sidebar functionality
const userProfile = document.getElementById("userProfile");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("sidebarOverlay");
const closeBtn = document.getElementById("closeSidebar");

if(userProfile){
    userProfile.onclick = () => {
        sidebar.classList.add("active");
        overlay.classList.add("active");
    };
}

overlay.onclick = closeBtn.onclick = () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
};

// Close sidebar with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    }
});

// Filter functionality
const filterToggle = document.getElementById("filterToggle");
const categoriesFilter = document.getElementById("categoriesFilter");
const categoryFilterBtns = document.querySelectorAll(".category-filter-btn");
const productCards = document.querySelectorAll(".product-card");
const searchInput = document.querySelector(".search-input");
const productCount = document.getElementById("productCount");
const productsGrid = document.getElementById("productsGrid");

// Toggle filter section
filterToggle.addEventListener("click", () => {
    categoriesFilter.classList.toggle("active");
    filterToggle.innerHTML = categoriesFilter.classList.contains("active") 
        ? '<i class="fas fa-times"></i> Close Filter' 
        : '<i class="fas fa-filter"></i> Filter Categories';
});

// Category filter
categoryFilterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        // Remove active class from all buttons
        categoryFilterBtns.forEach(b => b.classList.remove("active"));
        // Add active class to clicked button
        btn.classList.add("active");
        
        // Filter products
        const category = btn.dataset.category;
        filterProducts(category);
    });
});

// Search functionality
searchInput.addEventListener("input", (e) => {
    const searchTerm = e.target.value.toLowerCase();
    const activeCategory = document.querySelector(".category-filter-btn.active").dataset.category;
    filterProducts(activeCategory, searchTerm);
});

// Filter products function
function filterProducts(category, searchTerm = "") {
    let visibleCount = 0;
    
    productCards.forEach(card => {
        const cardCategory = card.dataset.category;
        const cardName = card.dataset.name.toLowerCase();
        
        const categoryMatch = category === "all" || cardCategory === category;
        const searchMatch = !searchTerm || cardName.includes(searchTerm);
        
        if (categoryMatch && searchMatch) {
            card.style.display = "flex";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });
    
    // Update product count
    productCount.textContent = visibleCount;
    
    // Show no products message
    const noProductsMsg = document.querySelector(".no-products");
    if (visibleCount === 0) {
        if (!noProductsMsg) {
            const msgDiv = document.createElement("div");
            msgDiv.className = "no-products";
            msgDiv.innerHTML = `
                <i class="fas fa-box-open"></i>
                <h3>No products found</h3>
                <p>Try changing your filter or search term</p>
            `;
            productsGrid.appendChild(msgDiv);
        }
    } else {
        if (noProductsMsg) {
            noProductsMsg.remove();
        }
    }
}

// Add to cart functionality
const addToCartButtons = document.querySelectorAll(".product-card button");
const cartCountElement = document.querySelector(".cart-count");

addToCartButtons.forEach(button => {
    button.addEventListener("click", (e) => {
        e.preventDefault();
        const productCard = button.closest(".product-card");
        const productName = productCard.querySelector("h3").textContent;
        const productPrice = productCard.querySelector(".price").textContent;
        
        // Update cart count
        let currentCount = parseInt(cartCountElement.textContent) || 0;
        cartCountElement.textContent = currentCount + 1;
        
        // Show notification
        showNotification(`${productName} added to cart!`);
        
        // Animation effect
        button.style.backgroundColor = "#00bfff";
        button.style.color = "#0d1a33";
        setTimeout(() => {
            button.style.backgroundColor = "";
            button.style.color = "";
        }, 300);
    });
});

// Notification function
function showNotification(message) {
    const notification = document.createElement("div");
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #00bfff;
        color: #0d1a33;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        z-index: 3000;
        font-weight: 600;
        transform: translateX(120%);
        transition: transform 0.3s ease;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.transform = "translateX(0)";
    }, 100);
    
    setTimeout(() => {
        notification.style.transform = "translateX(120%)";
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function () {
        const productCard = this.closest('.product-card');
        const productId = productCard.getAttribute('data-id');

        window.location.href = `place_order.php?id=${productId}`;
    });
});


</script>

</body>
</html>