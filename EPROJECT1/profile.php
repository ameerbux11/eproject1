 <?php
    include "db.php";

    // PROTECT PAGE
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        exit;
    }

    $userEmail = $_SESSION['email'];

    /* ---------- GET USER INFO ---------- */
    $userSql = "SELECT name, email FROM users WHERE email = ?";
    $userStmt = $conn->prepare($userSql);
    $userStmt->bind_param("s", $userEmail);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    $user = $userResult->fetch_assoc();

    /* ---------- GET ORDERS INFO ---------- */
    $orderSql = "
        SELECT 
            COUNT(*) AS total_orders,
            COALESCE(SUM(quantity), 0) AS total_quantity
        FROM orders
        WHERE user_email = ?
    ";
    $orderStmt = $conn->prepare($orderSql);
    $orderStmt->bind_param("s", $userEmail);
    $orderStmt->execute();
    $orderResult = $orderStmt->get_result();
    $orderData = $orderResult->fetch_assoc();

    $totalOrders = (int)$orderData['total_orders'];
    $totalQuantity = (int)$orderData['total_quantity'];

    /* ---------- DETERMINE LEVEL ---------- */
    if ($totalOrders <= 5) {
        $level = "Newbie Customer";
        $levelClass = "newbie";
        $levelIcon = "fas fa-seedling";
        $nextLevelOrders = 6;
        $progressPercentage = min(100, ($totalOrders / 5) * 100);
    } elseif ($totalOrders <= 15) {
        $level = "Experienced Shopper";
        $levelClass = "experienced";
        $levelIcon = "fas fa-star";
        $nextLevelOrders = 16;
        $progressPercentage = min(100, (($totalOrders - 5) / 10) * 100);
    } else {
        $level = "Veteran Shopper";
        $levelClass = "veteran";
        $levelIcon = "fas fa-crown";
        $nextLevelOrders = "MAX";
        $progressPercentage = 100;
    }
    
    // Get pending orders count for cart badge
    $pendingStmt = $conn->prepare("SELECT COUNT(*) as pending_count FROM orders WHERE user_email = ? AND status = 'pending'");
    $pendingStmt->bind_param("s", $userEmail);
    $pendingStmt->execute();
    $pendingResult = $pendingStmt->get_result();
    $pendingData = $pendingResult->fetch_assoc();
    $pendingCount = $pendingData['pending_count'] ?? 0;
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Stationary World</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --cyan: #00BCD4;
            --cyan-light: #4DD0E1;
            --cyan-dark: #00838F;
            --black: #212121;
            --white: #FFFFFF;
            --gray-light: #F5F5F5;
            --gray: #6c757d;
            --newbie: #6c757d;
            --experienced: #17a2b8;
            --veteran: #dc3545;
        }
        
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--gray-light) 0%, var(--white) 100%);
            min-height: 100vh;
            color: var(--black);
            display: flex;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--black) 0%, #2c2c2c 100%);
            color: var(--white);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            transition: transform 0.3s ease;
            z-index: 1000;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.2);
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 20px;
            font-weight: 700;
        }
        
        .sidebar-logo i {
            color: var(--cyan);
            font-size: 24px;
        }
        
        .profile {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .profile-img {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--cyan), var(--cyan-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 30px;
        }
        
        .profile-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .profile-email {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 15px;
        }
        
        .profile-level-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }
        
        .level-newbie {
            background: linear-gradient(135deg, var(--newbie), #5a6268);
            color: white;
        }
        
        .level-experienced {
            background: linear-gradient(135deg, var(--experienced), #138496);
            color: white;
        }
        
        .level-veteran {
            background: linear-gradient(135deg, var(--veteran), #c82333);
            color: white;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--white);
            border-left-color: var(--cyan);
        }
        
        .menu-item.active {
            background: rgba(0, 188, 212, 0.1);
            color: var(--cyan);
            border-left-color: var(--cyan);
        }
        
        .menu-item i {
            width: 25px;
            font-size: 18px;
            margin-right: 15px;
        }
        
        .menu-text {
            flex: 1;
        }
        
        .cart-badge {
            background: var(--cyan);
            color: var(--white);
            border-radius: 10px;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 600;
            min-width: 25px;
            text-align: center;
        }
        
        .logout-btn {
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            color: #ff6b6b;
        }
        
        .logout-btn:hover {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 280px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
            padding-bottom: 50px;
        }
        
        .header {
            background: var(--white);
            padding: 20px 30px;
            display: flex;
            align-items: center;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .menu-toggle {
            background: transparent;
            border: none;
            color: var(--black);
            font-size: 20px;
            margin-right: 20px;
            cursor: pointer;
            display: none;
        }
        
        .header-title {
            flex: 1;
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: var(--black);
        }
        
        .cart-icon {
            position: relative;
            cursor: pointer;
            font-size: 22px;
            color: var(--cyan);
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--cyan);
            color: var(--white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        /* Profile Page Styles */
        .profile-page {
            padding: 30px;
            animation: fadeIn 0.5s ease;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 10px;
        }
        
        .page-subtitle {
            color: var(--gray);
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        /* Profile Container */
        .profile-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        @media (max-width: 992px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
        }
        
        /* Profile Card */
        .profile-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .profile-card-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .profile-card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none" opacity="0.1"><path d="M0,0 L100,0 L100,100 Z" fill="white"/></svg>');
            background-size: cover;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            color: var(--cyan);
            border: 4px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 1;
        }
        
        .profile-card-header h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }
        
        .profile-card-header p {
            opacity: 0.9;
            margin: 0 0 15px;
            position: relative;
            z-index: 1;
        }
        
        /* Level Badge in Profile Card */
        .profile-level-large {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .level-icon {
            font-size: 16px;
        }
        
        /* Profile Info Card */
        .profile-info-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        .info-card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--cyan);
        }
        
        .info-card-header i {
            font-size: 24px;
            color: var(--cyan);
            width: 40px;
            height: 40px;
            background: rgba(0, 188, 212, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .info-card-header h3 {
            margin: 0;
            font-size: 20px;
            color: var(--black);
        }
        
        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            background: var(--gray-light);
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .info-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .info-icon {
            width: 50px;
            height: 50px;
            background: var(--cyan);
            color: var(--white);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .info-content h4 {
            margin: 0 0 5px;
            font-size: 16px;
            color: var(--gray);
            font-weight: 600;
        }
        
        .info-content p {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: var(--black);
        }
        
        /* Progress Bar for Level */
        .level-progress {
            margin-top: 30px;
            padding: 25px;
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .progress-header h3 {
            margin: 0;
            font-size: 18px;
            color: var(--black);
        }
        
        .progress-text {
            font-size: 14px;
            color: var(--gray);
            font-weight: 600;
        }
        
        .progress-container {
            height: 12px;
            background: var(--gray-light);
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        
        .progress-bar {
            height: 100%;
            border-radius: 6px;
            transition: width 1s ease-in-out;
        }
        
        .progress-newbie {
            background: linear-gradient(to right, var(--newbie), #5a6268);
        }
        
        .progress-experienced {
            background: linear-gradient(to right, var(--experienced), #138496);
        }
        
        .progress-veteran {
            background: linear-gradient(to right, var(--veteran), #c82333);
        }
        
        .progress-labels {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--gray);
            margin-top: 5px;
        }
        
        /* Level Milestones */
        .milestones {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 25px;
        }
        
        .milestone {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            background: var(--gray-light);
            transition: all 0.3s;
            position: relative;
        }
        
        .milestone.active {
            background: var(--cyan);
            color: var(--white);
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
        }
        
        .milestone.reached {
            background: var(--cyan-light);
            color: var(--white);
        }
        
        .milestone-number {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .milestone-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .milestone-check {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            background: var(--cyan);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .profile-page {
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .milestones {
                grid-template-columns: 1fr;
            }
            
            .profile-level-large {
                font-size: 12px;
                padding: 8px 16px;
            }
        }
        
        /* Animation */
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
        
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        /* Level-specific animations */
        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 5px currentColor;
            }
            50% {
                box-shadow: 0 0 20px currentColor;
            }
        }
        
        .level-newbie-glow {
            animation: glow 2s infinite;
        }
        
        .level-experienced-glow {
            animation: glow 1.5s infinite;
        }
        
        .level-veteran-glow {
            animation: glow 1s infinite;
        }
    </style>
</head>
<body>
   

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-pencil-alt"></i>
                <a href = "home.php"<span>Stationary World</span></a>
            </div>
        </div>
        
        <div class="profile">
            <div class="profile-img">
                <i class="fas fa-user"></i>
            </div>
            <div class="profile-name" id="userName"><?php echo htmlspecialchars($user['name']); ?></div>
            <div class="profile-email" id="userEmail"><?php echo htmlspecialchars($user['email']); ?></div>
            <div class="profile-level-badge level-<?php echo $levelClass; ?> <?php echo $levelClass === 'veteran' ? 'level-veteran-glow' : ($levelClass === 'experienced' ? 'level-experienced-glow' : 'level-newbie-glow'); ?>">
                <?php echo $level; ?>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href ="dashboard_product.php" class="menu-item">
                <i class="fas fa-store"></i>
                <span class="menu-text">Products</span>
            </a>
            <a href="cart.php" class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                <span class="menu-text">My Cart</span>
                <span class="cart-badge" id="sidebarCartCount"><?php echo $pendingCount; ?></span>
            </a>
            <a href="myorders.php" class="menu-item">
                <i class="fas fa-clipboard-list"></i>
                <span class="menu-text">All Orders</span>
            </a>
            <a href="payment.php" class="menu-item">
                <i class="fas fa-credit-card"></i>
                <span class="menu-text">Payment</span>
            </a>
            <a href="profile.php" class="menu-item active">
                <i class="fas fa-user-cog"></i>
                <span class="menu-text">Profile</span>
            </a>
        </div>
        
        <a href="logout.php" class="menu-item logout-btn" id="logoutBtn">
            <i class="fas fa-sign-out-alt"></i>
            <span class="menu-text">Logout</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="header-title">My Profile</h1>
            <div class="cart-icon" id="cartIcon">
                <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                <span class="cart-count" id="cartCount"><?php echo $pendingCount; ?></span>
            </div>
        </div>
        
        <div class="profile-page">
            <h2 class="page-title fade-in">Profile Overview</h2>
            <p class="page-subtitle fade-in">View your account details and shopping achievements</p>
            
            <div class="profile-container fade-in">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-card-header">
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                        
                        <div class="profile-level-large level-<?php echo $levelClass; ?> <?php echo $levelClass === 'veteran' ? 'level-veteran-glow' : ($levelClass === 'experienced' ? 'level-experienced-glow' : 'level-newbie-glow'); ?>">
                            <i class="<?php echo $levelIcon; ?> level-icon"></i>
                            <?php echo $level; ?>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Account Details</h4>
                            <a href="edit-profile.php" class="btn btn-sm btn-outline-cyan">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Member Since</span>
                                <span class="fw-semibold"><?php echo date('F Y'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Account Status</span>
                                <span class="badge bg-success">Active</span>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Last Login</span>
                                <span class="fw-semibold">Today</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Card -->
                <div class="profile-info-card">
                    <div class="info-card-header">
                        <i class="fas fa-chart-line"></i>
                        <h3>Shopping Statistics</h3>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="info-content">
                                <h4>Total Orders</h4>
                                <p><?php echo $totalOrders; ?></p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="info-content">
                                <h4>Items Ordered</h4>
                                <p><?php echo $totalQuantity; ?></p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-medal"></i>
                            </div>
                            <div class="info-content">
                                <h4>Customer Level</h4>
                                <p><?php echo $level; ?></p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div class="info-content">
                                <h4>Next Level</h4>
                                <p><?php echo $nextLevelOrders === "MAX" ? "Maximum" : $nextLevelOrders . " orders"; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Level Progress -->
            <div class="level-progress fade-in">
                <div class="progress-header">
                    <h3><i class="fas fa-chart-bar me-2"></i>Level Progress</h3>
                    <span class="progress-text"><?php echo $totalOrders; ?> / <?php echo $nextLevelOrders === "MAX" ? "∞" : $nextLevelOrders; ?> orders</span>
                </div>
                
                <div class="progress-container">
                    <div class="progress-bar progress-<?php echo $levelClass; ?>" 
                         style="width: <?php echo $progressPercentage; ?>%"></div>
                </div>
                
                <div class="progress-labels">
                    <span>Newbie (0-5)</span>
                    <span>Experienced (6-15)</span>
                    <span>Veteran (16+)</span>
                </div>
                
                <!-- Milestones -->
                <div class="milestones">
                    <div class="milestone <?php echo $totalOrders >= 0 ? 'reached' : ''; ?> <?php echo $levelClass === 'newbie' ? 'active' : ''; ?>">
                        <?php if ($totalOrders >= 0): ?>
                            <div class="milestone-check">
                                <i class="fas fa-check"></i>
                            </div>
                        <?php endif; ?>
                        <div class="milestone-number">5</div>
                        <div class="milestone-label">Newbie</div>
                    </div>
                    
                    <div class="milestone <?php echo $totalOrders >= 6 ? 'reached' : ''; ?> <?php echo $levelClass === 'experienced' ? 'active' : ''; ?>">
                        <?php if ($totalOrders >= 6): ?>
                            <div class="milestone-check">
                                <i class="fas fa-check"></i>
                            </div>
                        <?php endif; ?>
                        <div class="milestone-number">15</div>
                        <div class="milestone-label">Experienced</div>
                    </div>
                    
                    <div class="milestone <?php echo $totalOrders >= 16 ? 'reached' : ''; ?> <?php echo $levelClass === 'veteran' ? 'active' : ''; ?>">
                        <?php if ($totalOrders >= 16): ?>
                            <div class="milestone-check">
                                <i class="fas fa-check"></i>
                            </div>
                        <?php endif; ?>
                        <div class="milestone-number">16+</div>
                        <div class="milestone-label">Veteran</div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-muted mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <?php if ($levelClass === 'newbie'): ?>
                            Need <?php echo 6 - $totalOrders; ?> more orders to reach <strong>Experienced Shopper</strong> level!
                        <?php elseif ($levelClass === 'experienced'): ?>
                            Need <?php echo 16 - $totalOrders; ?> more orders to reach <strong>Veteran Shopper</strong> level!
                        <?php else: ?>
                            You've reached the highest level! Thank you for being a loyal customer!
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            
            <!-- Level Benefits -->
            <div class="profile-info-card fade-in mt-4">
                <div class="info-card-header">
                    <i class="fas fa-gift"></i>
                    <h3>Level Benefits</h3>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3">
                            <div class="info-icon mb-3 mx-auto" style="background: <?php echo $levelClass === 'newbie' ? 'var(--newbie)' : '#e0e0e0'; ?>">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <h5 class="mb-2">Newbie Customer</h5>
                            <p class="text-muted small mb-0">Basic shopping experience</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="text-center p-3">
                            <div class="info-icon mb-3 mx-auto" style="background: <?php echo $levelClass === 'experienced' ? 'var(--experienced)' : '#e0e0e0'; ?>">
                                <i class="fas fa-star"></i>
                            </div>
                            <h5 class="mb-2">Experienced Shopper</h5>
                            <p class="text-muted small mb-0">Priority support & faster processing</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="text-center p-3">
                            <div class="info-icon mb-3 mx-auto" style="background: <?php echo $levelClass === 'veteran' ? 'var(--veteran)' : '#e0e0e0'; ?>">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h5 class="mb-2">Veteran Shopper</h5>
                            <p class="text-muted small mb-0">Exclusive discounts & early access</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 992 && 
                !sidebar.contains(event.target) && 
                !menuToggle.contains(event.target) && 
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
        
        // Animate progress bar on load
        document.addEventListener('DOMContentLoaded', function() {
            const progressBar = document.querySelector('.progress-bar');
            if (progressBar) {
                const width = progressBar.style.width;
                progressBar.style.width = '0%';
                setTimeout(() => {
                    progressBar.style.width = width;
                }, 300);
            }
        });
    </script>
</body>
</html>