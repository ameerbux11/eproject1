<?php
    include "db.php";

    /* ---------- AUTH ---------- */
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        exit;
    }

    $userEmail = $_SESSION['email'];

    /* ---------- PRICE FUNCTION ---------- */
function getProductPrice($productId) {
    switch ($productId) {

        // PENS
        case '1': return 450;
        case '2': return 350;
        case '3': return 150;
        case '4': return 280;
        case '5': return 600;

        // NOTEBOOKS
        case '6': return 250;
        case '7': return 650;
        case '8': return 400;
        case '9': return 550;
        case '10': return 180;

        // ART SUPPLIES
        case '11': return 1200;
        case '12': return 800;
        case '13': return 1500;
        case '14': return 600;
        case '15': return 450;

        // STATIONARY TOOLS
        case '16': return 200;
        case '17': return 350;
        case '18': return 450;
        case '19': return 300;
        case '20': return 250;

        // PENCILS
        case '21': return 120;
        case '22': return 900;
        case '23': return 150;
        case '24': return 100;
        case '25': return 550;

        // GIFT CARDS
        case '26': return 1000;
        case '27': return 2000;
        case '28': return 500;
        case '29': return 1500;
        case '30': return 3000;

        default: return 0;
    }
}


    /* ---------- FILTER ---------- */
    $filter = $_GET['filter'] ?? 'all';

    $sql = "SELECT id, product_id, quantity, status, payment_status 
            FROM orders 
            WHERE user_email = ?";

    if ($filter === 'paid') {
        $sql .= " AND payment_status = 'paid'";
    } elseif ($filter === 'pending') {
        $sql .= " AND payment_status = 'pending'";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Calculate payment statistics
    $pendingTotal = 0;
    $paidTotal = 0;
    $pendingCount = 0;
    $paidCount = 0;
    
    // Get user info for sidebar
    $userStmt = $conn->prepare("SELECT name, email FROM users WHERE email = ?");
    $userStmt->bind_param("s", $userEmail);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    $user = $userResult->fetch_assoc();
    
    // Get pending orders count for cart badge
    $cartStmt = $conn->prepare("SELECT COUNT(*) as pending_count FROM orders WHERE user_email = ? AND status = 'pending'");
    $cartStmt->bind_param("s", $userEmail);
    $cartStmt->execute();
    $cartResult = $cartStmt->get_result();
    $cartData = $cartResult->fetch_assoc();
    $pendingCountCart = $cartData['pending_count'] ?? 0;
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Payments - Stationary World</title>
    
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
        
        /* Payments Page Styles */
        .payments-page {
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
        
        /* Payments Stats */
        .payments-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            transition: transform 0.3s, box-shadow 0.3s;
            border-top: 4px solid var(--cyan);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-right: 20px;
        }
        
        .stat-info h3 {
            margin: 0 0 5px;
            font-size: 28px;
            font-weight: 700;
            color: var(--black);
        }
        
        .stat-info p {
            margin: 0;
            color: var(--gray);
            font-size: 14px;
        }
        
        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
            padding: 20px;
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
        
        .filter-tab {
            padding: 12px 24px;
            border: 2px solid var(--cyan);
            background: transparent;
            color: var(--cyan);
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-tab:hover {
            background: var(--cyan);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
        }
        
        .filter-tab.active {
            background: var(--cyan);
            color: var(--white);
            border-color: var(--cyan);
        }
        
        /* Payments Container */
        .payments-container {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .payments-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 20px 30px;
        }
        
        .payments-header h2 {
            margin: 0;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Payments Grid */
        .payments-grid {
            padding: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        
        @media (max-width: 768px) {
            .payments-grid {
                grid-template-columns: 1fr;
                padding: 20px;
            }
        }
        
        /* Payment Card */
        .payment-card {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 2px solid transparent;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .payment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            border-color: var(--cyan);
        }
        
        .payment-card.pending {
            border-left: 5px solid #ffc107;
        }
        
        .payment-card.paid {
            border-left: 5px solid #28a745;
        }
        
        .payment-status {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-paid {
            background-color: #d4edda;
            color: #155724;
        }
        
        .payment-id {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .payment-id strong {
            color: var(--black);
            font-weight: 700;
        }
        
        .payment-details {
            margin: 20px 0;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .detail-label {
            color: var(--gray);
            font-weight: 600;
        }
        
        .detail-value {
            color: var(--black);
            font-weight: 600;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding: 10px;
            background: var(--gray-light);
            border-radius: 8px;
        }
        
        .product-icon {
            width: 40px;
            height: 40px;
            background: var(--cyan);
            color: var(--white);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .product-name {
            font-weight: 600;
            color: var(--black);
        }
        
        .amount-section {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: linear-gradient(135deg, var(--cyan-light), var(--cyan));
            border-radius: 10px;
            color: var(--white);
        }
        
        .amount-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .amount-value {
            font-size: 28px;
            font-weight: 700;
        }
        
        .payment-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        
        .btn-pay {
            flex: 1;
            padding: 12px;
            background: linear-gradient(to right, #28a745, #20c997);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .btn-pay:hover {
            background: linear-gradient(to right, #218838, #1ea185);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-pay:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-details {
            flex: 1;
            padding: 12px;
            background: transparent;
            color: var(--cyan);
            border: 2px solid var(--cyan);
            border-radius: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
        }
        
        .btn-details:hover {
            background: var(--cyan);
            color: var(--white);
            transform: translateY(-2px);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--gray);
            grid-column: 1 / -1;
        }
        
        .empty-state i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        /* Payment Summary */
        .payment-summary {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-top: 30px;
        }
        
        .summary-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--cyan);
        }
        
        .summary-header i {
            font-size: 24px;
            color: var(--cyan);
        }
        
        .summary-header h3 {
            margin: 0;
            color: var(--black);
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px 0;
        }
        
        .summary-total {
            border-top: 2px solid var(--cyan);
            padding-top: 15px;
            margin-top: 15px;
            font-size: 18px;
            font-weight: 700;
            color: var(--cyan);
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
            
            .payments-page {
                padding: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .filter-tabs {
                justify-content: center;
            }
            
            .filter-tab {
                flex: 1;
                text-align: center;
                justify-content: center;
            }
            
            .payments-stats {
                grid-template-columns: 1fr;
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
        
        /* Shake animation for pending payments */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        /* Pulse animation for important alerts */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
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
            <div class="profile-name" id="userName"><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></div>
            <div class="profile-email" id="userEmail"><?php echo htmlspecialchars($userEmail); ?></div>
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
                <span class="cart-badge" id="sidebarCartCount"><?php echo $pendingCountCart; ?></span>
            </a>
            <a href="myorders.php" class="menu-item">
                <i class="fas fa-clipboard-list"></i>
                <span class="menu-text">All Orders</span>
            </a>
            <a href="payment.php" class="menu-item active">
                <i class="fas fa-credit-card"></i>
                <span class="menu-text">Payment</span>
            </a>
            <a href="profile.php" class="menu-item">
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
            <h1 class="header-title">Payment Center</h1>
            <div class="cart-icon" id="cartIcon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount"><?php echo $pendingCountCart; ?></span>
            </div>
        </div>
        
        <div class="payments-page">
            <h2 class="page-title fade-in">Payment Management</h2>
            <p class="page-subtitle fade-in">View and manage your payment transactions</p>
            
            <?php
            // Calculate statistics
            $tempResult = $conn->query("SELECT id, product_id, quantity, payment_status FROM orders WHERE user_email = '$userEmail'");
            while ($row = $tempResult->fetch_assoc()) {
                $price = getProductPrice($row['product_id']);
                $totalAmount = $price * (int)$row['quantity'];
                
                if ($row['payment_status'] === 'paid') {
                    $paidTotal += $totalAmount;
                    $paidCount++;
                } else {
                    $pendingTotal += $totalAmount;
                    $pendingCount++;
                }
            }
            ?>
            
            <!-- Payment Statistics -->
            <div class="payments-stats fade-in">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="pendingPayments"><?php echo $pendingCount; ?></h3>
                        <p>Pending Payments</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="paidPayments"><?php echo $paidCount; ?></h3>
                        <p>Paid Payments</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(0, 188, 212, 0.1); color: var(--cyan);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="pendingAmount">$<?php echo number_format($pendingTotal); ?></h3>
                        <p>Pending Amount</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(108, 117, 125, 0.1); color: var(--gray);">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalPayments"><?php echo $pendingCount + $paidCount; ?></h3>
                        <p>Total Payments</p>
                    </div>
                </div>
            </div>
            
            <!-- Filter Tabs -->
            <div class="filter-tabs fade-in">
                <a href="payment.php?filter=all" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">
                    <i class="fas fa-list"></i> All Payments
                </a>
                <a href="payment.php?filter=pending" class="filter-tab <?php echo $filter === 'pending' ? 'active' : ''; ?>">
                    <i class="fas fa-clock"></i> Pending
                </a>
                <a href="payment.php?filter=paid" class="filter-tab <?php echo $filter === 'paid' ? 'active' : ''; ?>">
                    <i class="fas fa-check-circle"></i> Paid
                </a>
            </div>
            
            <!-- Payments Container -->
            <div class="payments-container fade-in">
                <div class="payments-header">
                    <h2><i class="fas fa-credit-card"></i> Payment Transactions</h2>
                </div>
                
                <div class="payments-grid">
                    <?php
                    if ($result->num_rows === 0) {
                        echo '<div class="empty-state">';
                        echo '<i class="fas fa-credit-card"></i>';
                        echo '<h3 style="color: #666; margin-bottom: 10px;">No Payments Found</h3>';
                        echo '<p style="color: #888;">';
                        if ($filter === 'pending') {
                            echo 'You have no pending payments at the moment.';
                        } elseif ($filter === 'paid') {
                            echo 'You have no paid payments yet.';
                        } else {
                            echo 'You have no payment transactions yet.';
                        }
                        echo '</p>';
                        echo '<a href ="dashboard_product.php" class="btn btn-primary mt-3">';
                        echo '<i class="fas fa-store me-2"></i>Browse Products';
                        echo '</a>';
                        echo '</div>';
                    } else {
                        while ($row = $result->fetch_assoc()) {
                            $price = getProductPrice($row['product_id']);
                            $totalAmount = $price * (int)$row['quantity'];
                            $isPending = $row['payment_status'] === 'pending';
                    ?>
                            <div class="payment-card <?php echo $isPending ? 'pending' : 'paid'; ?>">
                                <div class="payment-status status-<?php echo $row['payment_status']; ?>">
                                    <?php echo ucfirst($row['payment_status']); ?>
                                </div>
                                
                                <div class="payment-id">
                                    <i class="fas fa-hashtag"></i>
                                    <strong>Order #<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong>
                                </div>
                                
                                <div class="product-info">
                                    <div class="product-icon">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="product-name">
                                        Product <?php echo htmlspecialchars($row['product_id']); ?>
                                    </div>
                                </div>
                                
                                <div class="payment-details">
                                    <div class="detail-row">
                                        <span class="detail-label">Order Status:</span>
                                        <span class="detail-value"><?php echo ucfirst($row['status']); ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Quantity:</span>
                                        <span class="detail-value"><?php echo $row['quantity']; ?> items</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Unit Price:</span>
                                        <span class="detail-value">$<?php echo number_format($price); ?></span>
                                    </div>
                                </div>
                                
                                <div class="amount-section">
                                    <div class="amount-label">Amount to Pay</div>
                                    <div class="amount-value">$<?php echo number_format($totalAmount); ?></div>
                                </div>
                                
                                <div class="payment-actions">
                                    <?php if ($isPending): ?>
                                        <button class="btn-pay" onclick="processPayment(<?php echo $row['id']; ?>, <?php echo $totalAmount; ?>)">
                                            <i class="fas fa-credit-card"></i>
                                            Pay Now
                                        </button>
                                        <a href="order-details.php?id=<?php echo $row['id']; ?>" class="btn-details">
                                            <i class="fas fa-info-circle"></i>
                                            Details
                                        </a>
                                    <?php else: ?>
                                        <button class="btn-pay" disabled>
                                            <i class="fas fa-check-circle"></i>
                                            Paid
                                        </button>
                                        <a href="receipt.php?id=<?php echo $row['id']; ?>" class="btn-details">
                                            <i class="fas fa-receipt"></i>
                                            Receipt
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
            
            <!-- Payment Summary -->
            <?php if ($result->num_rows > 0): ?>
                <div class="payment-summary fade-in">
                    <div class="summary-header">
                        <i class="fas fa-chart-pie"></i>
                        <h3>Payment Summary</h3>
                    </div>
                    
                    <div class="summary-row">
                        <span>Pending Payments:</span>
                        <span><?php echo $pendingCount; ?> orders</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Paid Payments:</span>
                        <span><?php echo $paidCount; ?> orders</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Total Pending Amount:</span>
                        <span style="color: #ffc107; font-weight: 700;">$<?php echo number_format($pendingTotal); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Total Paid Amount:</span>
                        <span style="color: #28a745; font-weight: 700;">$<?php echo number_format($paidTotal); ?></span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span>Overall Total:</span>
                        <span>$<?php echo number_format($pendingTotal + $paidTotal); ?></span>
                    </div>
                    
                    <?php if ($pendingTotal > 0): ?>
                        <button class="btn-pay" style="width: 100%; margin-top: 20px;" onclick="processAllPayments()">
                            <i class="fas fa-credit-card"></i>
                            Pay All Pending ($<?php echo number_format($pendingTotal); ?>)
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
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
        
        // Payment processing function
        function processPayment(orderId, amount) {
            if (confirm(`Process payment of $${amount.toLocaleString()} for Order #${orderId.toString().padStart(4, '0')}?`)) {
                // Show loading state
                const button = event.target;
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                button.disabled = true;
                
                // Simulate payment processing
                setTimeout(() => {
                    // In a real app, this would be an AJAX call to process payment
                    alert(`Payment of $${amount.toLocaleString()} processed successfully!`);
                    
                    // Refresh page to show updated status
                    window.location.reload();
                }, 1500);
            }
        }
        
        // Process all pending payments
        function processAllPayments() {
            const pendingAmount = <?php echo $pendingTotal; ?>;
            const pendingCount = <?php echo $pendingCount; ?>;
            
            if (pendingCount === 0) {
                alert('No pending payments to process!');
                return;
            }
            
            if (confirm(`Process all ${pendingCount} pending payments totaling $${pendingAmount.toLocaleString()}?`)) {
                // Show loading state
                const button = event.target;
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing All...';
                button.disabled = true;
                
                // Simulate bulk payment processing
                setTimeout(() => {
                    alert(`Successfully processed ${pendingCount} payments totaling $${pendingAmount.toLocaleString()}!`);
                    
                    // Refresh page to show updated status
                    window.location.reload();
                }, 2000);
            }
        }
        
        // Add shake animation to pending payment cards
        document.addEventListener('DOMContentLoaded', function() {
            const pendingCards = document.querySelectorAll('.payment-card.pending');
            pendingCards.forEach(card => {
                // Add occasional shake to draw attention to pending payments
                setInterval(() => {
                    card.classList.add('shake');
                    setTimeout(() => {
                        card.classList.remove('shake');
                    }, 500);
                }, 10000); // Shake every 10 seconds
            });
            
            // Add pulse animation to pending amount if it exists
            const pendingAmountElement = document.getElementById('pendingAmount');
            if (pendingAmountElement && <?php echo $pendingTotal; ?> > 0) {
                pendingAmountElement.classList.add('pulse');
            }
        });
        
        // Filter active state highlight
        const currentFilter = '<?php echo $filter; ?>';
        document.querySelectorAll('.filter-tab').forEach(tab => {
            if (tab.getAttribute('href').includes(currentFilter)) {
                tab.classList.add('active');
            }
        });
        
        // Auto-refresh pending payments count every 30 seconds
        setInterval(() => {
            // This would typically make an AJAX call to refresh counts
            console.log('Auto-refreshing payment stats...');
        }, 30000);
        
        // Print payment summary
        function printPaymentSummary() {
            const printContent = document.querySelector('.payment-summary').innerHTML;
            const originalContent = document.body.innerHTML;
            
            document.body.innerHTML = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Payment Summary - Stationary World</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { color: #333; }
                        .summary-row { display: flex; justify-content: space-between; margin: 10px 0; }
                        .summary-total { border-top: 2px solid #00BCD4; padding-top: 10px; margin-top: 15px; font-weight: bold; }
                    </style>
                </head>
                <body>
                    <h1>Payment Summary</h1>
                    ${printContent}
                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(function() {
                                window.history.back();
                            }, 500);
                        };
                    <\/script>
                </body>
                </html>
            `;
        }
        
        // Export payments to CSV
        function exportPaymentsToCSV() {
            alert('Export feature would generate a CSV file of your payment history.');
            // In a real app, this would trigger a server-side CSV export
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Alt + P to focus on pending filter
            if (e.altKey && e.key === 'p') {
                e.preventDefault();
                window.location.href = 'payment.php?filter=pending';
            }
            
            // Alt + A to focus on all filter
            if (e.altKey && e.key === 'a') {
                e.preventDefault();
                window.location.href = 'payment.php?filter=all';
            }
            
            // Alt + D to focus on paid filter
            if (e.altKey && e.key === 'd') {
                e.preventDefault();
                window.location.href = 'payment.php?filter=paid';
            }
        });
        
        // Show keyboard shortcut help
        function showShortcuts() {
            alert('Keyboard Shortcuts:\n\n' +
                  'Alt + P: View Pending Payments\n' +
                  'Alt + A: View All Payments\n' +
                  'Alt + D: View Paid Payments');
        }
    </script>
</body>
</html>