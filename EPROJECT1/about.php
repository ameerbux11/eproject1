<?php

include "db.php";
$isLoggedIn = isset($_SESSION['user_id']);
$userName  = $_SESSION['name'] ?? 'User';
$userEmail = $_SESSION['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Stationary World</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ============================================
   STATIONARY WORLD - ABOUT US PAGE CSS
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

.sidebar-menu li a[href="logout.php"] {
    color: #ff4444;
}

.sidebar-menu li a[href="logout.php"]:hover {
    color: #ff0000;
    background-color: #ffe6e6;
}

/* ===== MAIN CONTENT - ABOUT US ===== */
.about-container {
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

/* Hero About Section */
.about-hero {
    background: linear-gradient(135deg, #0d1a33 0%, #1a2b4d 100%);
    color: white;
    padding: 60px 40px;
    border-radius: 20px;
    margin-bottom: 60px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.about-hero h2 {
    font-size: 32px;
    margin-bottom: 20px;
    color: #00bfff;
}

.about-hero p {
    font-size: 18px;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.8;
    opacity: 0.9;
}

/* Mission & Vision Section */
.mission-vision {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 40px;
    margin-bottom: 60px;
}

.mission-card,
.vision-card {
    background: white;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    text-align: center;
    border-top: 5px solid #00bfff;
    transition: transform 0.3s ease;
}

.mission-card:hover,
.vision-card:hover {
    transform: translateY(-10px);
}

.mission-card i,
.vision-card i {
    font-size: 50px;
    color: #00bfff;
    margin-bottom: 20px;
}

.mission-card h3,
.vision-card h3 {
    color: #0d1a33;
    font-size: 24px;
    margin-bottom: 15px;
    font-weight: 600;
}

.mission-card p,
.vision-card p {
    color: #555;
    line-height: 1.7;
    font-size: 16px;
}

/* Values Grid */
.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin: 60px 0;
}

.value-card {
    background: white;
    padding: 35px 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.value-card:hover {
    transform: translateY(-10px);
    border-color: #00bfff;
    box-shadow: 0 15px 35px rgba(0, 191, 255, 0.2);
}

.value-card i {
    font-size: 48px;
    color: #00bfff;
    margin-bottom: 20px;
    background: rgba(0, 191, 255, 0.1);
    width: 80px;
    height: 80px;
    line-height: 80px;
    border-radius: 50%;
    display: inline-block;
}

.value-card h3 {
    color: #0d1a33;
    font-size: 22px;
    margin-bottom: 15px;
    font-weight: 600;
}

.value-card p {
    color: #555;
    font-size: 16px;
    line-height: 1.6;
}

/* Story Section */
.story-section {
    background: white;
    padding: 50px 40px;
    border-radius: 15px;
    margin: 60px 0;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.story-section h2 {
    color: #0d1a33;
    font-size: 28px;
    margin-bottom: 30px;
    text-align: center;
    position: relative;
}

.story-section h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 3px;
    background-color: #00bfff;
    margin: 15px auto;
    border-radius: 2px;
}

.story-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
}

.story-text p {
    color: #555;
    font-size: 17px;
    line-height: 1.8;
    margin-bottom: 20px;
}

.story-image {
    background: linear-gradient(135deg, #0d1a33 0%, #1a2b4d 100%);
    height: 300px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    font-weight: bold;
}

.story-image i {
    font-size: 80px;
    color: #00bfff;
}

/* Team Section */
.team-section {
    margin: 60px 0;
    text-align: center;
}

.team-section h2 {
    color: #0d1a33;
    font-size: 28px;
    margin-bottom: 40px;
    position: relative;
}

.team-section h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 3px;
    background-color: #00bfff;
    margin: 15px auto;
    border-radius: 2px;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.team-member {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.team-member:hover {
    transform: translateY(-10px);
}

.member-avatar {
    width: 100px;
    height: 100px;
    background: #00bfff;
    border-radius: 50%;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    color: #0d1a33;
}

.team-member h4 {
    color: #0d1a33;
    font-size: 20px;
    margin-bottom: 10px;
}

.team-member p {
    color: #00bfff;
    font-weight: 600;
    margin-bottom: 15px;
}

.team-member .desc {
    color: #555;
    font-size: 14px;
    line-height: 1.6;
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, #00bfff 0%, #0099cc 100%);
    color: #0d1a33;
    padding: 60px 40px;
    border-radius: 20px;
    text-align: center;
    margin: 60px 0;
    box-shadow: 0 10px 30px rgba(0, 191, 255, 0.3);
}

.cta-section h2 {
    font-size: 32px;
    margin-bottom: 20px;
    font-weight: 700;
}

.cta-section p {
    font-size: 18px;
    max-width: 700px;
    margin: 0 auto 30px;
    line-height: 1.7;
}

.cta-button {
    display: inline-block;
    background: #0d1a33;
    color: white;
    padding: 15px 40px;
    border-radius: 30px;
    font-size: 18px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cta-button:hover {
    background: white;
    color: #0d1a33;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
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
    .mission-vision {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .story-content {
        grid-template-columns: 1fr;
        gap: 30px;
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
    
    .about-hero {
        padding: 40px 20px;
    }
    
    .about-hero h2 {
        font-size: 26px;
    }
    
    .values-grid {
        grid-template-columns: 1fr;
    }
    
    .team-grid {
        grid-template-columns: 1fr;
    }
    
    .sidebar {
        width: 100%;
        right: -100%;
    }
    
    .cta-section {
        padding: 40px 20px;
    }
    
    .cta-section h2 {
        font-size: 26px;
    }
}

@media (max-width: 576px) {
    .logo {
        font-size: 20px;
    }
    
    .page-title {
        font-size: 28px;
    }
    
    .about-hero h2 {
        font-size: 22px;
    }
    
    .mission-card,
    .vision-card,
    .value-card {
        padding: 25px 20px;
    }
    
    .story-section {
        padding: 30px 20px;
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

.about-hero,
.mission-card,
.vision-card,
.value-card,
.story-section,
.team-member,
.cta-section {
    animation: fadeInUp 0.8s ease forwards;
    opacity: 0;
}

.mission-card { animation-delay: 0.1s; }
.vision-card { animation-delay: 0.2s; }
.value-card:nth-child(1) { animation-delay: 0.3s; }
.value-card:nth-child(2) { animation-delay: 0.4s; }
.value-card:nth-child(3) { animation-delay: 0.5s; }
.story-section { animation-delay: 0.6s; }
.team-member:nth-child(1) { animation-delay: 0.7s; }
.team-member:nth-child(2) { animation-delay: 0.8s; }
.team-member:nth-child(3) { animation-delay: 0.9s; }
.cta-section { animation-delay: 1s; }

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
            <li><a href="about.php" class="nav-link active">About Us</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li><a href="faq.php" class="nav-link">FAQ</a></li>
        </ul>

        <div style="display:flex;align-items:center;gap:15px;">
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </a>

            <?php if($isLoggedIn): ?>
                <div class="user-profile" id="userProfile">
                    <div class="user-icon"><i class="fas fa-user"></i></div>
                    <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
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
<div class="about-container">
    <h1 class="page-title">About Stationary World</h1>
    
    <!-- Hero Section -->
    <div class="about-hero">
        <h2>Your Trusted Partner in Premium Stationery</h2>
        <p>At Stationary World, we believe that great ideas deserve great tools. We are passionate about providing high-quality stationery products that inspire creativity, enhance productivity, and bring joy to everyday writing and drawing experiences.</p>
    </div>
    
    <!-- Mission & Vision -->
    <div class="mission-vision">
        <div class="mission-card">
            <i class="fas fa-bullseye"></i>
            <h3>Our Mission</h3>
            <p>To provide premium quality stationery products that inspire creativity and enhance productivity for students, professionals, and artists worldwide.</p>
        </div>
        
        <div class="vision-card">
            <i class="fas fa-eye"></i>
            <h3>Our Vision</h3>
            <p>To become the leading global destination for premium stationery, recognized for our quality, innovation, and commitment to customer satisfaction.</p>
        </div>
    </div>
    
    <!-- Core Values -->
    <div class="values-grid">
        <div class="value-card">
            <i class="fas fa-gem"></i>
            <h3>Quality Excellence</h3>
            <p>We source only the finest materials and products to ensure durability, performance, and exceptional user experience.</p>
        </div>
        <div class="value-card">
            <i class="fas fa-heart"></i>
            <h3>Customer First</h3>
            <p>Your satisfaction is our priority. We listen, understand, and deliver products that exceed your expectations.</p>
        </div>
        <div class="value-card">
            <i class="fas fa-leaf"></i>
            <h3>Sustainability</h3>
            <p>Committed to eco-friendly practices and products that minimize environmental impact while maximizing quality.</p>
        </div>
    </div>
    
    <!-- Our Story -->
    <div class="story-section">
        <h2>Our Story</h2>
        <div class="story-content">
            <div class="story-text">
                <p>Founded in 2020, Stationary World began as a small passion project by a group of stationery enthusiasts. What started as a simple online store has grown into a trusted destination for premium writing instruments, notebooks, art supplies, and office essentials.</p>
                <p>Our journey is driven by a simple belief: that the right tools can transform ordinary tasks into extraordinary experiences. We carefully curate our collection, testing each product for quality, functionality, and design.</p>
                <p>Today, we serve thousands of satisfied customers across Pakistan and continue to expand our product range while maintaining our commitment to quality and customer satisfaction.</p>
            </div>
            <div class="story-image">
                <i class="fas fa-pencil-alt"></i>
            </div>
        </div>
    </div>
    
    <!-- Team Section -->
    <div class="team-section">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <div class="member-avatar">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h4>Ameer Bux Jalbani</h4>
                <p>Founder & CEO</p>
                <p class="desc">Stationery enthusiast with 10+ years in retail industry</p>
            </div>
            
            <div class="team-member">
                <div class="member-avatar">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h4>Nayab qureshi</h4>
                <p>Product Manager</p>
                <p class="desc">Expert in product sourcing and quality assurance</p>
            </div>
            
            <div class="team-member">
                <div class="member-avatar">
                    <i class="fas fa-headset"></i>
                </div>
                <h4>Ashad Qureshi</h4>
                <p>Customer Support</p>
                <p class="desc">Dedicated to providing exceptional customer service</p>
            </div>
        </div>
    </div>
    
    <!-- CTA Section -->
    <div class="cta-section">
        <h2>Ready to Elevate Your Stationery Experience?</h2>
        <p>Join thousands of satisfied customers who have discovered the joy of premium stationery. Explore our curated collection and find the perfect tools for your creative journey.</p>
        <a href="products.php" class="cta-button">Explore Our Products</a>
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
</script>

</body>
</html>