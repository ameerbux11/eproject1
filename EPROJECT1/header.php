<?php
include "db.php";

$isLoggedIn = isset($_SESSION['user_id']);
$userName  = $_SESSION['name'] ?? 'User';
$userEmail = $_SESSION['email'] ?? '';
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- ================= HEADER ================= -->
<header class="header">
    <div class="header-container">

        <a href="home.php" class="logo">
            <i class="fas fa-pencil-alt"></i>
            Stationary World
        </a>

        <ul class="nav-menu">
            <li><a href="home.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact</a></li>
        </ul>

        <div class="header-right">

            <a href="cart.php" class="cart">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count">0</span>
            </a>

            <?php if($isLoggedIn): ?>
                <div class="user-profile" id="userProfile">
                    <i class="fas fa-user"></i>
                    <span><?php echo htmlspecialchars($userName); ?></span>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-signup">Sign Up</a>
            <?php endif; ?>

        </div>
    </div>
</header>

<!-- ================= SIDEBAR ================= -->
<?php if($isLoggedIn): ?>
<div class="sidebar-overlay" id="overlay"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3>My Account</h3>
        <span id="closeSidebar">&times;</span>
    </div>

    <div class="sidebar-profile">
        <i class="fas fa-user-circle"></i>
        <h4><?php echo htmlspecialchars($userName); ?></h4>
        <p><?php echo htmlspecialchars($userEmail); ?></p>
    </div>

    <ul>
        <li><a href="#">Orders</a></li>
        <li><a href="#">Wishlist</a></li>
        <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
</div>
<?php endif; ?>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Stationary World</p>
</footer>

<!-- ================= JS ================= -->
<script>
const userProfile = document.getElementById("userProfile");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const closeBtn = document.getElementById("closeSidebar");

if(userProfile){
    userProfile.onclick = () => {
        sidebar.classList.add("active");
        overlay.classList.add("active");
    };
}

if(closeBtn){
    closeBtn.onclick = () => {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    };
}

if(overlay){
    overlay.onclick = () => {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    };
}
</script>
