<?php
include "db.php";

$isLoggedIn = isset($_SESSION['user_id']);
$userName  = $_SESSION['name']  ?? 'User';
$userEmail = $_SESSION['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Stationary World</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ============================================
   STATIONARY WORLD - CONTACT US PAGE CSS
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
.header-right {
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

.sidebar-menu li a[href="logout.php"] {
    color: #ff4444;
}

.sidebar-menu li a[href="logout.php"]:hover {
    color: #ff0000;
    background-color: #ffe6e6;
}

/* ===== MAIN CONTENT - CONTACT US ===== */
.contact-container {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
    flex: 1;
}

.page-title {
    text-align: center;
    color: #0d1a33;
    font-size: 42px;
    margin-bottom: 50px;
    position: relative;
    font-weight: 700;
}

.page-title::after {
    content: '';
    display: block;
    width: 100px;
    height: 4px;
    background-color: #00bfff;
    margin: 20px auto;
    border-radius: 2px;
}

/* Contact Intro */
.contact-intro {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 60px;
    color: #555;
    font-size: 18px;
    line-height: 1.8;
}

/* Contact Grid */
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    margin-bottom: 80px;
}

/* Contact Form */
.contact-form {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border-top: 5px solid #00bfff;
}

.contact-form h2 {
    color: #0d1a33;
    font-size: 28px;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 15px;
}

.contact-form h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background-color: #00bfff;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #0d1a33;
    font-weight: 600;
    font-size: 15px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: #f8fafc;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #00bfff;
    background: white;
    box-shadow: 0 0 0 3px rgba(0, 191, 255, 0.1);
}

.form-group textarea {
    min-height: 150px;
    resize: vertical;
}

.btn-primary {
    width: 100%;
    background-color: #00bfff;
    color: #0d1a33;
    padding: 16px;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #0099cc;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 191, 255, 0.3);
}

/* Contact Info */
.contact-info {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border-top: 5px solid #00bfff;
}

.contact-info h2 {
    color: #0d1a33;
    font-size: 28px;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 15px;
}

.contact-info h2::after {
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
    padding-bottom: 25px;
    border-bottom: 1px solid #f0f0f0;
}

.contact-detail:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.contact-detail i {
    font-size: 24px;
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
    font-size: 18px;
    margin-bottom: 5px;
    font-weight: 600;
}

.detail-content p {
    color: #555;
    font-size: 16px;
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
    font-size: 20px;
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
    font-size: 20px;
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
    width: 50px;
    height: 50px;
    background: #0d1a33;
    color: white;
    border-radius: 50%;
    font-size: 20px;
    transition: all 0.3s ease;
}

.social-icons a:hover {
    background: #00bfff;
    color: #0d1a33;
    transform: translateY(-5px) rotate(360deg);
}

/* Map Section */
.map-section {
    margin: 60px 0;
    text-align: center;
}

.map-section h2 {
    color: #0d1a33;
    font-size: 28px;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 15px;
}

.map-section h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 3px;
    background-color: #00bfff;
    margin: 15px auto;
    border-radius: 2px;
}

.map-container {
    background: linear-gradient(135deg, #0d1a33 0%, #1a2b4d 100%);
    height: 400px;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.map-container i {
    font-size: 80px;
    color: #00bfff;
    margin-bottom: 20px;
}

.map-container h3 {
    font-size: 24px;
    margin-bottom: 10px;
}

.map-container p {
    font-size: 16px;
    opacity: 0.9;
}

/* FAQ Preview */
.faq-preview {
    margin: 60px 0;
    text-align: center;
}

.faq-preview h2 {
    color: #0d1a33;
    font-size: 28px;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 15px;
}

.faq-preview h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 3px;
    background-color: #00bfff;
    margin: 15px auto;
    border-radius: 2px;
}

.faq-items {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
}

.faq-item {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    text-align: left;
    border-left: 4px solid #00bfff;
    transition: transform 0.3s ease;
}

.faq-item:hover {
    transform: translateY(-5px);
}

.faq-item h4 {
    color: #0d1a33;
    font-size: 18px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.faq-item h4 i {
    color: #00bfff;
}

.faq-item p {
    color: #555;
    font-size: 15px;
    line-height: 1.6;
}

.faq-link {
    display: inline-block;
    margin-top: 30px;
    background: #00bfff;
    color: #0d1a33;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 16px;
}

.faq-link:hover {
    background: #0099cc;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 191, 255, 0.3);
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
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .faq-items {
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
    
    .contact-form,
    .contact-info {
        padding: 30px 20px;
    }
    
    .faq-items {
        grid-template-columns: 1fr;
    }
    
    .sidebar {
        width: 100%;
        right: -100%;
    }
    
    .map-container {
        height: 300px;
    }
}

@media (max-width: 576px) {
    .logo {
        font-size: 20px;
    }
    
    .page-title {
        font-size: 28px;
    }
    
    .contact-intro {
        font-size: 16px;
        padding: 0 15px;
    }
    
    .contact-form h2,
    .contact-info h2 {
        font-size: 24px;
    }
    
    .social-icons a {
        width: 45px;
        height: 45px;
        font-size: 18px;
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

.contact-form,
.contact-info,
.map-section,
.faq-preview {
    animation: fadeInUp 0.8s ease forwards;
    opacity: 0;
}

.contact-info { animation-delay: 0.2s; }
.map-section { animation-delay: 0.4s; }
.faq-preview { animation-delay: 0.6s; }

/* ===== FORM VALIDATION STYLES ===== */
.form-group input:invalid,
.form-group textarea:invalid {
    border-color: #ff4444;
}

.form-group input:valid,
.form-group textarea:valid {
    border-color: #00b993;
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
            <li><a href="contact.php" class="nav-link active">Contact</a></li>
            <li><a href="faq.php" class="nav-link">FAQ</a></li>
        </ul>

        <div class="header-right">
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </a>

            <?php if($isLoggedIn): ?>
                <div class="user-profile" id="userProfile">
                    <div class="user-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-name">
                        <?php echo htmlspecialchars($userName); ?>
                    </div>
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
        <button id="closeSidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="sidebar-profile">
        <i class="fas fa-user-circle fa-3x"></i>
        <h3><?php echo htmlspecialchars($userName); ?></h3>
        <p><?php echo htmlspecialchars($userEmail); ?></p>
    </div>

    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
        <li><a href="myorders.php"><i class="fas fa-box"></i> Orders</a></li>
        <li><a href="dashboard.php"><i class="fas fa-heart"></i> Wishlist</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- ================= MAIN CONTENT ================= -->
<div class="contact-container">
    <h1 class="page-title">Contact Us</h1>
    
    <div class="contact-intro">
        <p>We're here to help! Whether you have questions about our products, need assistance with an order, or just want to share your feedback, our team is ready to assist you. Reach out to us through any of the following channels.</p>
    </div>

    <div class="contact-grid">
        <!-- Contact Form -->
        <div class="contact-form">
            <h2>Send Us a Message</h2>
            <form method="post" action="#">
                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" required placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" required placeholder="Enter your email address">
                </div>

                <div class="form-group">
                    <label>Phone Number (Optional)</label>
                    <input type="tel" placeholder="Enter your phone number">
                </div>
                
                <div class="form-group">
                    <label>Subject *</label>
                    <select required>
                        <option value="">Select a subject</option>
                        <option value="general">General Inquiry</option>
                        <option value="order">Order Related</option>
                        <option value="product">Product Information</option>
                        <option value="support">Technical Support</option>
                        <option value="feedback">Feedback/Suggestion</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Your Message *</label>
                    <textarea rows="6" required placeholder="Please describe your inquiry in detail..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="contact-info">
            <h2>Contact Information</h2>
            
            <div class="contact-details">
                <div class="contact-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="detail-content">
                        <h4>Our Location</h4>
                        <p>123 Hyderabad street, Downtown<br>Hyderabad, Pakistan</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-phone"></i>
                    <div class="detail-content">
                        <h4>Phone Number</h4>
                        <p>+92 300 123 4567<br>+92 21 123 4567</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-envelope"></i>
                    <div class="detail-content">
                        <h4>Email Address</h4>
                        <p>support@stationaryworld.com<br>sales@stationaryworld.com</p>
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
                    <a href="https://www.facebook.com/" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="www.twitter.com" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="www.intagram.com" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="www.linkdein.com" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="www.youtube.com" title="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Map Section -->
    <div class="map-section">
        <h2>Find Us on Map</h2>
        <div class="map-container">
            <i class="fas fa-map-marked-alt"></i>
            <h3>Visit Our Store</h3>
            <p>123 Hyderabad, Downtown, Hyderabad</p>
            <p style="margin-top: 10px; font-size: 14px;">Click below to open in Google Maps</p>
            <a href="https://maps.google.com" style="margin-top: 20px; color: #00bfff; text-decoration: underline;">Open Location</a>
        </div>
    </div>
    
    <!-- FAQ Preview -->
    <div class="faq-preview">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-items">
            <div class="faq-item">
                <h4><i class="fas fa-question-circle"></i> What are your delivery charges?</h4>
                <p>We offer free delivery on orders above Rs. 2000. For orders below Rs. 2000, delivery charges are Rs. 150 within Hyderbad.</p>
            </div>
            <div class="faq-item">
                <h4><i class="fas fa-question-circle"></i> How long does delivery take?</h4>
                <p>Delivery within Hyderabad takes 1-2 business days. For other cities in Pakistan, delivery takes 3-5 business days.</p>
            </div>
            <div class="faq-item">
                <h4><i class="fas fa-question-circle"></i> What is your return policy?</h4>
                <p>We accept returns within 7 days of delivery if the product is unused and in original packaging. Certain conditions apply.</p>
            </div>
        </div>
        <a href="faq.php" class="faq-link">View All FAQ <i class="fas fa-arrow-right"></i></a>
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
    <p class="copyright">&copy; 2025 Stationary World. All Rights Reserved.</p>
</footer>

<!-- ================= JS ================= -->
<script>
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

// Form submission handler
const contactForm = document.querySelector('.contact-form form');
if(contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const name = this.querySelector('input[type="text"]').value;
        const email = this.querySelector('input[type="email"]').value;
        const message = this.querySelector('textarea').value;
        
        // Simple validation
        if(name && email && message) {
            // Show success message
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
        }
    });
}

// Social media hover effects
const socialIcons = document.querySelectorAll('.social-icons a');
socialIcons.forEach(icon => {
    icon.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px) rotate(360deg)';
    });
    
    icon.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) rotate(0)';
    });
});
</script>

</body>
</html>