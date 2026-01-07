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
<title>Home - Stationary World</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ============================================
   STATIONARY WORLD - HOME PAGE CSS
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

/* Auth Buttons */
.auth-buttons {
    display: flex;
    gap: 10px;
}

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

/* ===== HERO SECTION ===== */
.hero-banner {
    background: linear-gradient(135deg, #0d1a33 0%, #1a2b4d 100%);
    color: white;
    text-align: center;
    padding: 80px 20px;
    margin-bottom: 60px;
}

.hero-banner h1 {
    font-size: 48px;
    margin-bottom: 20px;
    color: #00bfff;
}

.hero-banner p {
    font-size: 18px;
    max-width: 700px;
    margin: 0 auto 30px;
    opacity: 0.9;
    line-height: 1.6;
}

.hero-banner a {
    display: inline-block;
    background-color: #00bfff;
    color: #0d1a33;
    padding: 15px 35px;
    border-radius: 30px;
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-banner a:hover {
    background-color: #0099cc;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 191, 255, 0.3);
}

/* ===== FEATURED PRODUCTS & RECENT NEWS ===== */
.section-title {
    text-align: center;
    margin: 60px 0 40px;
    color: #0d1a33;
    font-size: 36px;
    position: relative;
}

.section-title::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background-color: #00bfff;
    margin: 10px auto;
    border-radius: 2px;
}

.cards-row {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    margin-bottom: 60px;
    padding: 0 20px;
}

.card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    width: 350px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #e2e8f0;
    text-align: center;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 20px;
}

.card h3 {
    color: #00bfff;
    font-size: 22px;
    margin-bottom: 15px;
}

.card p {
    color: #555;
    margin-bottom: 20px;
    line-height: 1.6;
    font-size: 16px;
}

.card a {
    display: inline-block;
    background-color: #0d1a33;
    color: white;
    padding: 10px 25px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 16px;
}

.card a:hover {
    background-color: #00bfff;
    color: #0d1a33;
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

/* ===== ANIMATIONS ===== */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-banner,
.cards-row .card {
    animation: fadeIn 0.8s ease forwards;
}

.cards-row .card:nth-child(2) {
    animation-delay: 0.2s;
}

.cards-row .card:nth-child(3) {
    animation-delay: 0.4s;
}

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

/* ============================================
   RESPONSIVE DESIGN ENHANCEMENTS (ADDED BELOW)
   ============================================ */

/* Mobile Toggle Button */
.mobile-toggle {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 5px;
    z-index: 1001;
}

/* Tablet (768px - 1024px) */
@media (max-width: 1024px) {
    .hero-banner h1 {
        font-size: 36px;
    }
    
    .cards-row {
        gap: 25px;
    }
    
    .card {
        width: calc(33.333% - 25px);
        min-width: 280px;
    }
    
    .footer-container {
        gap: 30px;
    }
}

/* Small Tablet (600px - 768px) */
@media (max-width: 768px) {
    .header-container {
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .mobile-toggle {
        display: block;
        order: 2;
    }
    
    .logo {
        order: 1;
        flex: 1;
    }
    
    .header > .header-container > div:last-child {
        order: 3;
    }
    
    .nav-menu {
        display: none;
        flex-direction: column;
        width: 100%;
        order: 4;
        background: rgba(13, 26, 51, 0.95);
        padding: 15px;
        border-radius: 8px;
        margin-top: 10px;
        animation: slideDown 0.3s ease;
    }
    
    .nav-menu.active {
        display: flex;
    }
    
    .nav-link {
        padding: 12px 15px;
        text-align: center;
        border-radius: 4px;
        margin: 2px 0;
    }
    
    .nav-link.active::after {
        display: none;
    }
    
    .hero-banner {
        padding: 60px 15px;
        margin-bottom: 40px;
    }
    
    .hero-banner h1 {
        font-size: 32px;
        line-height: 1.2;
    }
    
    .hero-banner p {
        font-size: 16px;
        padding: 0 10px;
    }
    
    .section-title {
        font-size: 30px;
        margin: 40px 0 30px;
        padding: 0 15px;
    }
    
    .cards-row {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        padding: 0 15px;
    }
    
    .card {
        width: calc(50% - 15px);
        max-width: none;
    }
    
    .footer-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        text-align: left;
    }
    
    .footer h3::after {
        left: 0;
        transform: none;
    }
    
    .sidebar {
        width: 85%;
        max-width: 300px;
    }
    
    .auth-buttons {
        flex-direction: row;
        gap: 8px;
    }
    
    .user-name {
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}

/* Mobile (480px - 600px) */
@media (max-width: 600px) {
    .header {
        padding: 12px 15px;
    }
    
    .logo {
        font-size: 20px;
    }
    
    .logo i {
        font-size: 22px;
    }
    
    .hero-banner {
        padding: 50px 15px;
    }
    
    .hero-banner h1 {
        font-size: 28px;
    }
    
    .hero-banner a {
        padding: 12px 30px;
        font-size: 16px;
    }
    
    .section-title {
        font-size: 26px;
        margin: 35px 0 25px;
    }
    
    .cards-row {
        flex-direction: column;
        align-items: center;
        padding: 0 15px;
    }
    
    .card {
        width: 100%;
        max-width: 400px;
        margin-bottom: 20px;
    }
    
    .card img {
        height: 180px;
    }
    
    .footer-container {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 25px;
    }
    
    .footer h3::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    .auth-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .btn-login,
    .btn-signup {
        padding: 6px 15px;
        font-size: 14px;
        text-align: center;
        min-width: 80px;
    }
    
    .user-profile {
        padding: 6px 10px;
    }
    
    .user-name {
        display: none;
    }
}

/* Small Mobile (under 480px) */
@media (max-width: 480px) {
    .hero-banner h1 {
        font-size: 24px;
    }
    
    .hero-banner p {
        font-size: 15px;
    }
    
    .hero-banner a {
        padding: 10px 25px;
        font-size: 15px;
    }
    
    .section-title {
        font-size: 24px;
    }
    
    .card {
        padding: 20px;
    }
    
    .card h3 {
        font-size: 20px;
    }
    
    .card p {
        font-size: 15px;
    }
    
    .card a {
        padding: 8px 20px;
        font-size: 14px;
    }
    
    .footer {
        padding: 40px 15px 20px;
    }
    
    .footer h3 {
        font-size: 18px;
    }
    
    .copyright {
        margin-top: 40px;
        padding-top: 20px;
    }
}

/* Extra Small Mobile (under 360px) */
@media (max-width: 360px) {
    .logo {
        font-size: 18px;
    }
    
    .hero-banner h1 {
        font-size: 22px;
    }
    
    .section-title {
        font-size: 22px;
    }
    
    .card {
        padding: 15px;
    }
    
    .sidebar {
        width: 90%;
    }
}

/* Landscape Mode for Mobile */
@media (max-height: 600px) and (orientation: landscape) {
    .hero-banner {
        padding: 40px 15px;
    }
    
    .hero-banner h1 {
        margin-bottom: 15px;
    }
    
    .hero-banner p {
        margin-bottom: 20px;
    }
    
    .sidebar {
        height: auto;
        max-height: 90vh;
    }
}

/* Touch Device Optimizations */
@media (hover: none) and (pointer: coarse) {
    .nav-link:hover {
        background-color: transparent;
    }
    
    .nav-link.active {
        background-color: rgba(255, 255, 255, 0.1);
    }
    
    .card:hover {
        transform: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .card a:active {
        background-color: #00bfff;
        color: #0d1a33;
    }
    
    .btn-login:active,
    .btn-signup:active {
        transform: scale(0.98);
    }
}

/* Animation for Mobile Menu */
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

/* Prevent Horizontal Scroll */
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

/* Better Touch Targets for Mobile */
@media (max-width: 768px) {
    .nav-link,
    .card a,
    .btn-login,
    .btn-signup,
    .cart-icon {
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .nav-link {
        min-height: 44px;
    }
}
</style>
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="header">
    <div class="header-container">
        <a href="home.php" class="logo">
            <i class="fas fa-pencil-alt"></i>
             <span> Stationary World</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="mobile-toggle" id="mobileToggle">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-menu" id="navMenu">
            <li><a href="home.php" class="nav-link active">Home</a></li>
            <li><a href="products.php" class="nav-link">Products</a></li>
            <li><a href="about.php" class="nav-link">About Us</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li><a href="faq.php" class="nav-link">FAQ</a></li>
        </ul>

        <div style="display:flex;align-items:center;gap:15px;">
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </a>

            <?php if($is_logged_in): ?>
                <div class="user-profile" id="userProfile">
                    <div class="user-icon">
                        <i class="fas fa-user"></i>
                    </div>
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

<!-- ================= HERO SECTION ================= -->
<section class="hero-banner">
    <h1>Premium Stationary for Creative Minds</h1>
    <p>Discover our exclusive collection of pens, notebooks, art supplies and more</p>
    <a href="products.php">Shop Now</a>
</section>

<!-- ================= FEATURED PRODUCTS ================= -->
<section>
    <h2 class="section-title">Featured Products</h2>
    <div class="cards-row">
        <div class="card">
            <img src="image/img.jpg" alt="Product 1">
            <h3>Luxury Pen Set</h3>
            <p>High-quality pens perfect for professionals and students.</p>
            <a href="products.php">Buy Now</a>
        </div>
        <div class="card">
            <img src="image/gernal collection.jpg" alt="Product 2">
            <h3>Notebook Collection</h3>
            <p>Stylish notebooks to capture your thoughts and ideas.</p>
            <a href="products.php">Buy Now</a>
        </div>
        <div class="card">
            <img src="image/colorset.jpg" alt="Product 3">
            <h3>Art Supplies Kit</h3>
            <p>Everything you need for painting and drawing projects.</p>
            <a href="products.php">Buy Now</a>
        </div>
    </div>
</section>

<!-- ================= RECENT NEWS ================= -->
<section>
<h2 class="section-title">Recent News</h2>
<div class="cards-row">
    <div class="card">
        <div class="card-image">
            <img src="https://images.unsplash.com/photo-1499209974431-9dddcece7f88?w=400&h=250&fit=crop&auto=format" 
                 alt="Stationary Items" loading="lazy">
        </div>
        <h3>Stationary Expo 2026</h3>
        <p>Join us at the annual stationary expo for the latest trends in writing instruments and art supplies.</p>
        <a href="news-details.php?type=expo" class="read-more-btn">
            <i class="fas fa-arrow-right"></i> View Details
        </a>
    </div>
    <div class="card">
        <div class="card-image">
            <img src="https://images.unsplash.com/photo-1583484963886-cfe2bff2945f?w=400&h=250&fit=crop&auto=format" 
                 alt="Pens Collection" loading="lazy">
        </div>
        <h3>Premium Pen Launch</h3>
        <p>New luxury pen collection with ergonomic design and smooth writing experience.</p>
        <a href="products.php?category=pens" class="read-more-btn">
            <i class="fas fa-shopping-cart"></i> Shop Collection
        </a>
    </div>
    <div class="card">
        <div class="card-image">
            <img src="https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?w=400&h=250&fit=crop&auto=format" 
                 alt="Art Workshop" loading="lazy">
        </div>
        <h3>Art Workshops 2025</h3>
        <p>Monthly workshops for calligraphy, painting, and creative writing techniques.</p>
        <a href="events.php?type=workshop" class="read-more-btn">
            <i class="fas fa-calendar-alt"></i> Schedule
        </a>
    </div>
</div>

</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="footer-container">
        <div>
            <h3>Stationary World</h3>
            <p>Your one-stop destination for premium stationary items</p>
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
            <a href="privacy.php">Privacy Policy</a>
            
            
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
const userProfile = document.getElementById("userProfile");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("sidebarOverlay");
const closeBtn = document.getElementById("closeSidebar");
const mobileToggle = document.getElementById("mobileToggle");
const navMenu = document.getElementById("navMenu");

// Open sidebar when user profile is clicked
if(userProfile){
    userProfile.onclick = () => {
        sidebar.classList.add("active");
        overlay.classList.add("active");
    };
}

// Close sidebar functions
const closeSidebar = () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
};

overlay.onclick = closeBtn.onclick = closeSidebar;

// Mobile menu toggle
if(mobileToggle){
    mobileToggle.onclick = (e) => {
        e.stopPropagation();
        navMenu.classList.toggle("active");
        mobileToggle.innerHTML = navMenu.classList.contains("active") 
            ? '<i class="fas fa-times"></i>' 
            : '<i class="fas fa-bars"></i>';
    };
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!navMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
            navMenu.classList.remove("active");
            mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
        }
    });
}

// Close everything with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
        if(navMenu) navMenu.classList.remove("active");
        if(mobileToggle) mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
    }
});

// Close mobile menu on window resize
window.addEventListener('resize', function() {
    if (window.innerWidth > 768 && navMenu) {
        navMenu.classList.remove("active");
        if(mobileToggle) mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
    }
});
</script>

</body>
</html>