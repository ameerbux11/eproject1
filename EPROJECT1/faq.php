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
    <title>FAQ - Stationary World</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
/* ============================================
   STATIONARY WORLD - FAQ PAGE CSS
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

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    width: 100%;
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

/* ===== MAIN CONTENT - FAQ ===== */
.faq-container {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
    flex: 1;
}

.page-title {
    text-align: center;
    color: #0d1a33;
    font-size: 42px;
    margin-bottom: 40px;
    position: relative;
    font-weight: 700;
}

.page-title::after {
    content: '';
    display: block;
    width: 100px;
    height: 4px;
    background-color: #00bfff;
    margin: 20px auto 40px;
    border-radius: 2px;
}

/* FAQ Intro */
.faq-intro {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 60px;
    color: #555;
    font-size: 18px;
    line-height: 1.8;
}

/* FAQ Search */
.search-container {
    max-width: 800px;
    margin: 0 auto 50px;
    position: relative;
}

.search-input {
    width: 100%;
    padding: 18px 25px 18px 60px;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    font-size: 16px;
    background: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: #00bfff;
    box-shadow: 0 15px 40px rgba(0, 191, 255, 0.15);
}

.search-icon {
    position: absolute;
    left: 25px;
    top: 50%;
    transform: translateY(-50%);
    color: #00bfff;
    font-size: 20px;
}

/* FAQ Categories */
.faq-categories {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 50px;
}

.category-btn {
    background: white;
    border: 2px solid #e2e8f0;
    padding: 15px 30px;
    border-radius: 50px;
    font-weight: 600;
    color: #555;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}

.category-btn:hover {
    border-color: #00bfff;
    color: #00bfff;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 191, 255, 0.1);
}

.category-btn.active {
    background: #00bfff;
    color: #0d1a33;
    border-color: #00bfff;
    box-shadow: 0 5px 15px rgba(0, 191, 255, 0.2);
}

.category-btn i {
    font-size: 18px;
}

/* FAQ Grid */
.faq-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 80px;
}

.faq-item {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.faq-item:hover {
    border-color: #00bfff;
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 191, 255, 0.15);
}

.faq-question {
    padding: 25px 30px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
}

.faq-question h3 {
    color: #0d1a33;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 15px;
}

.faq-question i {
    color: #00bfff;
    font-size: 20px;
}

.faq-toggle {
    color: #00bfff;
    font-size: 20px;
    transition: transform 0.3s ease;
}

.faq-item.active .faq-toggle {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 30px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.4s ease;
}

.faq-item.active .faq-answer {
    padding: 0 30px 30px;
    max-height: 1000px;
}

.faq-answer p {
    color: #555;
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 15px;
}

.faq-answer ul {
    list-style: none;
    padding-left: 20px;
    margin-bottom: 15px;
}

.faq-answer ul li {
    color: #555;
    margin-bottom: 10px;
    position: relative;
    padding-left: 25px;
}

.faq-answer ul li:before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #00bfff;
    font-weight: bold;
}

/* Contact Info Sidebar */
.contact-sidebar {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border-top: 5px solid #00bfff;
    margin-bottom: 50px;
}

.contact-sidebar h2 {
    color: #0d1a33;
    font-size: 24px;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 15px;
}

.contact-sidebar h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background-color: #00bfff;
}

.contact-details {
    margin-bottom: 40px;
}

.contact-detail {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 25px;
}

.contact-detail i {
    font-size: 22px;
    color: #00bfff;
    background: rgba(0, 191, 255, 0.1);
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.detail-content h4 {
    color: #0d1a33;
    font-size: 16px;
    margin-bottom: 5px;
    font-weight: 600;
}

.detail-content p {
    color: #555;
    font-size: 15px;
    line-height: 1.6;
}

/* Business Hours */
.business-hours {
    margin-bottom: 40px;
    padding-top: 30px;
    border-top: 2px solid #f4f7fb;
}

.business-hours h3 {
    color: #0d1a33;
    font-size: 18px;
    margin-bottom: 20px;
    font-weight: 600;
}

.hours-list {
    list-style: none;
}

.hours-list li {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 1px dashed #e2e8f0;
}

.hours-list li:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.hours-list li span:first-child {
    color: #555;
}

.hours-list li span:last-child {
    color: #0d1a33;
    font-weight: 600;
}

/* Social Icons */
.social-section {
    padding-top: 30px;
    border-top: 2px solid #f4f7fb;
}

.social-section h3 {
    color: #0d1a33;
    font-size: 18px;
    margin-bottom: 25px;
    font-weight: 600;
}

.social-icons {
    display: flex;
    gap: 15px;
}

.social-icons a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    background: #0d1a33;
    color: white;
    border-radius: 50%;
    font-size: 18px;
    transition: all 0.3s ease;
}

.social-icons a:hover {
    background: #00bfff;
    color: #0d1a33;
    transform: translateY(-5px);
}

/* Still Need Help Section */
.help-section {
    background: linear-gradient(135deg, #0d1a33 0%, #1a2b4d 100%);
    color: white;
    padding: 60px 40px;
    border-radius: 20px;
    text-align: center;
    margin: 60px 0;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.help-section h2 {
    font-size: 32px;
    margin-bottom: 20px;
    color: #00bfff;
}

.help-section p {
    font-size: 18px;
    max-width: 700px;
    margin: 0 auto 30px;
    line-height: 1.7;
    opacity: 0.9;
}

.help-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.help-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #00bfff;
    color: #0d1a33;
    padding: 15px 30px;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.help-btn:hover {
    background: white;
    color: #0d1a33;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.help-btn i {
    font-size: 18px;
}

.help-btn.secondary {
    background: transparent;
    color: white;
    border: 2px solid #00bfff;
}

.help-btn.secondary:hover {
    background: #00bfff;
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

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 1024px) {
    .faq-content {
        grid-template-columns: 1fr;
    }
    
    .contact-sidebar {
        order: -1;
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
        font-size: 32px;
    }
    
    .faq-categories {
        justify-content: flex-start;
        overflow-x: auto;
        padding-bottom: 10px;
    }
    
    .category-btn {
        white-space: nowrap;
    }
    
    .faq-question h3 {
        font-size: 16px;
    }
    
    .faq-answer p {
        font-size: 15px;
    }
    
    .help-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .help-btn {
        width: 100%;
        max-width: 300px;
        justify-content: center;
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
        font-size: 28px;
    }
    
    .faq-intro {
        font-size: 16px;
    }
    
    .faq-question {
        padding: 20px;
    }
    
    .faq-answer {
        padding: 0 20px;
    }
    
    .faq-item.active .faq-answer {
        padding: 0 20px 20px;
    }
    
    .contact-sidebar {
        padding: 30px 20px;
    }
    
    .help-section {
        padding: 40px 20px;
    }
    
    .help-section h2 {
        font-size: 26px;
    }
    
    .footer-container {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .footer h3::after {
        left: 50%;
        transform: translateX(-50%);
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

.faq-item {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

.faq-item:nth-child(1) { animation-delay: 0.1s; }
.faq-item:nth-child(2) { animation-delay: 0.2s; }
.faq-item:nth-child(3) { animation-delay: 0.3s; }
.faq-item:nth-child(4) { animation-delay: 0.4s; }
.faq-item:nth-child(5) { animation-delay: 0.5s; }
.faq-item:nth-child(6) { animation-delay: 0.6s; }
.faq-item:nth-child(7) { animation-delay: 0.7s; }
.faq-item:nth-child(8) { animation-delay: 0.8s; }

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
            <li><a href="products.php" class="nav-link">Products</a></li>
            <li><a href="about.php" class="nav-link">About Us</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li><a href="faq.php" class="nav-link active">FAQ</a></li>
        </ul>

        <div style="display:flex;align-items:center;gap:15px;">
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount">0</span>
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

<!-- ================= MAIN CONTENT ================= -->
<div class="faq-container">
    <h1 class="page-title">Frequently Asked Questions</h1>
    
    <div class="faq-intro">
        <p>Find quick answers to common questions about our products, ordering process, delivery, returns, and more. Can't find what you're looking for? Contact our support team for personalized assistance.</p>
    </div>
    
    <!-- Search Bar -->
    <div class="search-container">
        <input type="text" class="search-input" placeholder="Search for answers...">
        <i class="fas fa-search search-icon"></i>
    </div>
    
    <!-- FAQ Categories -->
    <div class="faq-categories">
        <button class="category-btn active" data-category="all">
            <i class="fas fa-th-large"></i> All Questions
        </button>
        <button class="category-btn" data-category="ordering">
            <i class="fas fa-shopping-cart"></i> Ordering
        </button>
        <button class="category-btn" data-category="shipping">
            <i class="fas fa-shipping-fast"></i> Shipping
        </button>
        <button class="category-btn" data-category="returns">
            <i class="fas fa-exchange-alt"></i> Returns
        </button>
        <button class="category-btn" data-category="products">
            <i class="fas fa-box"></i> Products
        </button>
        <button class="category-btn" data-category="payment">
            <i class="fas fa-credit-card"></i> Payment
        </button>
    </div>
    
    <!-- FAQ Content -->
    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 50px;">
        <!-- FAQ Items -->
        <div class="faq-grid">
            <!-- Ordering FAQs -->
            <div class="faq-item active" data-category="ordering">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> How do I place an order?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>Placing an order is simple:</p>
                    <ul>
                        <li>Browse our products and add items to your cart</li>
                        <li>Review your cart and proceed to checkout</li>
                        <li>Enter your shipping and billing information</li>
                        <li>Select your preferred payment method</li>
                        <li>Review and confirm your order</li>
                    </ul>
                    <p>You'll receive an order confirmation email with all the details.</p>
                </div>
            </div>
            
            <div class="faq-item" data-category="ordering">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> Can I modify or cancel my order?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>You can modify or cancel your order within 1 hour of placing it. After that, the order enters processing and cannot be changed.</p>
                    <p>To modify or cancel:</p>
                    <ul>
                        <li>Go to "My Orders" in your account dashboard</li>
                        <li>Find the order you want to change</li>
                        <li>Click "Modify Order" or "Cancel Order"</li>
                    </ul>
                </div>
            </div>
            
            <!-- Shipping FAQs -->
            <div class="faq-item" data-category="shipping">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> What are your delivery times?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>Delivery times vary by location:</p>
                    <ul>
                        <li><strong>Karachi:</strong> 1-2 business days</li>
                        <li><strong>Other major cities:</strong> 2-3 business days</li>
                        <li><strong>Rest of Pakistan:</strong> 3-5 business days</li>
                    </ul>
                    <p>Orders placed before 2 PM are processed same day. You'll receive tracking information once your order ships.</p>
                </div>
            </div>
            
            <div class="faq-item" data-category="shipping">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> How much does shipping cost?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>We offer free shipping on all orders over Rs. 2,000. For orders below this amount:</p>
                    <ul>
                        <li><strong>Karachi:</strong> Rs. 150</li>
                        <li><strong>Other major cities:</strong> Rs. 250</li>
                        <li><strong>Rest of Pakistan:</strong> Rs. 350</li>
                    </ul>
                    <p>Shipping charges are calculated at checkout based on your location and order value.</p>
                </div>
            </div>
            
            <!-- Returns FAQs -->
            <div class="faq-item" data-category="returns">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> What is your return policy?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>We accept returns within 7 days of delivery under these conditions:</p>
                    <ul>
                        <li>Product is unused and in original packaging</li>
                        <li>All accessories and manuals are included</li>
                        <li>Original invoice is provided</li>
                        <li>Product is not damaged or altered</li>
                    </ul>
                    <p>Refunds are processed within 5-7 business days after we receive the returned items.</p>
                </div>
            </div>
            
            <!-- Products FAQs -->
            <div class="faq-item" data-category="products">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> Are your products original and authentic?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes! All products sold on Stationary World are 100% original and authentic. We source directly from manufacturers and authorized distributors.</p>
                    <p>We guarantee:</p>
                    <ul>
                        <li>Genuine products with original warranties</li>
                        <li>Manufacturer-sealed packaging</li>
                        <li>Complete accessories and documentation</li>
                        <li>Full manufacturer support and service</li>
                    </ul>
                </div>
            </div>
            
            <!-- Payment FAQs -->
            <div class="faq-item" data-category="payment">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> What payment methods do you accept?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>We accept multiple secure payment methods:</p>
                    <ul>
                        <li><strong>Credit/Debit Cards:</strong> Visa, MasterCard</li>
                        <li><strong>Mobile Wallets:</strong> JazzCash, EasyPaisa</li>
                        <li><strong>Bank Transfer:</strong> Direct bank transfer</li>
                        <li><strong>Cash on Delivery:</strong> Available for most areas</li>
                    </ul>
                    <p>All online payments are processed through secure SSL-encrypted gateways.</p>
                </div>
            </div>
            
            <div class="faq-item" data-category="payment">
                <div class="faq-question">
                    <h3><i class="fas fa-question-circle"></i> Is my payment information secure?</h3>
                    <i class="fas fa-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-answer">
                    <p>Absolutely! We take your security seriously:</p>
                    <ul>
                        <li>256-bit SSL encryption for all transactions</li>
                        <li>PCI-DSS compliant payment processing</li>
                        <li>We never store your complete card details</li>
                        <li>Secure tokenization for recurring payments</li>
                    </ul>
                    <p>Your payment information is protected by industry-leading security measures.</p>
                </div>
            </div>
        </div>
        
        <!-- Contact Info Sidebar -->
        <div class="contact-sidebar">
            <h2>Need More Help?</h2>
            <div class="contact-details">
                <div class="contact-detail">
                    <i class="fas fa-phone-alt"></i>
                    <div class="detail-content">
                        <h4>Call Us</h4>
                        <p>+92 300 123 4567<br>Mon-Fri, 9AM-6PM</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-envelope"></i>
                    <div class="detail-content">
                        <h4>Email Us</h4>
                        <p>support@stationaryworld.com<br>We reply within 24 hours</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="detail-content">
                        <h4>Visit Us</h4>
                        <p>123 Hyderabad Street<br>Hyderabad, Pakistan</p>
                    </div>
                </div>
            </div>
            
            <div class="business-hours">
                <h3>Business Hours</h3>
                <ul class="hours-list">
                    <li><span>Monday - Friday</span><span>9:00 AM - 6:00 PM</span></li>
                    <li><span>Saturday</span><span>10:00 AM - 4:00 PM</span></li>
                    <li><span>Sunday</span><span>Closed</span></li>
                </ul>
            </div>
            
            <div class="social-section">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Still Need Help Section -->
    <div class="help-section">
        <h2>Still Need Help?</h2>
        <p>Can't find the answer you're looking for? Our support team is here to help you with any questions or concerns.</p>
        <div class="help-buttons">
            <a href="contact.php" class="help-btn">
                <i class="fas fa-envelope"></i> Contact Support
            </a>
            <a href="tel:+923001234567" class="help-btn secondary">
                <i class="fas fa-phone-alt"></i> Call Now
            </a>
            <a href="products.php" class="help-btn secondary">
                <i class="fas fa-shopping-cart"></i> Browse Products
            </a>
        </div>
    </div>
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

// FAQ Accordion functionality
const faqQuestions = document.querySelectorAll('.faq-question');
const faqItems = document.querySelectorAll('.faq-item');

faqQuestions.forEach(question => {
    question.addEventListener('click', () => {
        const item = question.parentElement;
        
        // Close all other items
        faqItems.forEach(otherItem => {
            if(otherItem !== item && otherItem.classList.contains('active')) {
                otherItem.classList.remove('active');
            }
        });
        
        // Toggle current item
        item.classList.toggle('active');
    });
});

// FAQ Category filtering
const categoryBtns = document.querySelectorAll('.category-btn');
const searchInput = document.querySelector('.search-input');

categoryBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        // Remove active class from all buttons
        categoryBtns.forEach(b => b.classList.remove('active'));
        // Add active class to clicked button
        btn.classList.add('active');
        
        // Filter FAQs
        const category = btn.dataset.category;
        filterFAQs(category);
    });
});

// FAQ Search functionality
searchInput.addEventListener('input', (e) => {
    const searchTerm = e.target.value.toLowerCase();
    const activeCategory = document.querySelector('.category-btn.active').dataset.category;
    filterFAQs(activeCategory, searchTerm);
});

function filterFAQs(category, searchTerm = '') {
    let visibleCount = 0;
    
    faqItems.forEach(item => {
        const itemCategory = item.dataset.category;
        const question = item.querySelector('h3').textContent.toLowerCase();
        const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
        
        const categoryMatch = category === 'all' || itemCategory === category;
        const searchMatch = !searchTerm || question.includes(searchTerm) || answer.includes(searchTerm);
        
        if (categoryMatch && searchMatch) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show message if no results
    const faqGrid = document.querySelector('.faq-grid');
    let noResultsMsg = document.querySelector('.no-results');
    
    if (visibleCount === 0) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.className = 'no-results';
            noResultsMsg.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #777;">
                    <i class="fas fa-search fa-3x" style="margin-bottom: 20px; color: #e2e8f0;"></i>
                    <h3 style="color: #0d1a33; margin-bottom: 10px;">No results found</h3>
                    <p>Try different keywords or browse all categories</p>
                </div>
            `;
            faqGrid.appendChild(noResultsMsg);
        }
    } else {
        if (noResultsMsg) {
            noResultsMsg.remove();
        }
    }
}

// Initialize with first FAQ open
if(faqItems.length > 0) {
    faqItems[0].classList.add('active');
}

// Social icons hover effect
const socialIcons = document.querySelectorAll('.social-icons a');
socialIcons.forEach(icon => {
    icon.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
    });
    
    icon.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
</script>

</body>
</html>