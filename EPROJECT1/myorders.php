<?php
    include "db.php";
  
    // set product prices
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

   
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        exit;
    }

    $email = $_SESSION['email'];

    /* Handle delete */
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {
        $orderId = $_POST['delete_id'];

        $stmt = $conn->prepare(
            "DELETE FROM orders 
            WHERE id=? AND user_email=? AND status='pending'"
        );
        
        $stmt->bind_param("is", $orderId, $email);
        $stmt->execute();
        
        $_SESSION['success'] = "Order deleted successfully!";
        header("Location: myorders.php");
        exit;
    }
    
    // Get user info
    $userStmt = $conn->prepare("SELECT name, email FROM users WHERE email = ?");
    $userStmt->bind_param("s", $email);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    $user = $userResult->fetch_assoc();
    
    // Get pending orders count
    $pendingStmt = $conn->prepare("SELECT COUNT(*) as pending_count FROM orders WHERE user_email = ? AND status = 'pending'");
    $pendingStmt->bind_param("s", $email);
    $pendingStmt->execute();
    $pendingResult = $pendingStmt->get_result();
    $pendingData = $pendingResult->fetch_assoc();
    $pendingCount = $pendingData['pending_count'] ?? 0;
    
    // Get order statistics
    $totalOrdersStmt = $conn->prepare("SELECT COUNT(*) as total_count FROM orders WHERE user_email = ?");
    $totalOrdersStmt->bind_param("s", $email);
    $totalOrdersStmt->execute();
    $totalOrdersResult = $totalOrdersStmt->get_result();
    $totalOrdersData = $totalOrdersResult->fetch_assoc();
    $totalOrders = $totalOrdersData['total_count'] ?? 0;
    
    $approvedOrdersStmt = $conn->prepare("SELECT COUNT(*) as approved_count FROM orders WHERE user_email = ? AND status = 'approved'");
    $approvedOrdersStmt->bind_param("s", $email);
    $approvedOrdersStmt->execute();
    $approvedOrdersResult = $approvedOrdersStmt->get_result();
    $approvedOrdersData = $approvedOrdersResult->fetch_assoc();
    $approvedOrders = $approvedOrdersData['approved_count'] ?? 0;
    
    $deliveredOrdersStmt = $conn->prepare("SELECT COUNT(*) as delivered_count FROM orders WHERE user_email = ? AND status = 'delivered'");
    $deliveredOrdersStmt->bind_param("s", $email);
    $deliveredOrdersStmt->execute();
    $deliveredOrdersResult = $deliveredOrdersStmt->get_result();
    $deliveredOrdersData = $deliveredOrdersResult->fetch_assoc();
    $deliveredOrders = $deliveredOrdersData['delivered_count'] ?? 0;
    
    // Get total spent
    $totalSpentStmt = $conn->prepare("
        SELECT SUM(o.quantity * 
            CASE o.product_id 
                WHEN '008' THEN 10000 
                WHEN '009' THEN 5000 
                WHEN '010' THEN 2000 
                ELSE 0 
            END) as total_spent 
        FROM orders o 
        WHERE o.user_email = ?
    ");
    $totalSpentStmt->bind_param("s", $email);
    $totalSpentStmt->execute();
    $totalSpentResult = $totalSpentStmt->get_result();
    $totalSpentData = $totalSpentResult->fetch_assoc();
    $totalSpent = $totalSpentData['total_spent'] ?? 0;
    
    // Get all orders (filtered by status if specified)
    $status = $_GET['status'] ?? 'all';
    
    if ($status === 'all') {
        $stmt = $conn->prepare("SELECT * FROM orders WHERE user_email=? ORDER BY id DESC");
        $stmt->bind_param("s", $email);
    } else {
        $stmt = $conn->prepare("SELECT * FROM orders WHERE user_email=? AND status=? ORDER BY id DESC");
        $stmt->bind_param("ss", $email, $status);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Orders - Stationary World</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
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
        
        /* Orders Page Styles */
        .orders-page {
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
        
        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.3s;
            border-top: 4px solid var(--cyan);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }
        
        .stat-icon {
            font-size: 32px;
            color: var(--cyan);
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: var(--black);
            margin: 10px 0;
        }
        
        .stat-label {
            color: var(--gray);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
            padding: 20px;
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
        
        .filter-tab {
            padding: 10px 20px;
            border: 2px solid var(--cyan);
            background: transparent;
            color: var(--cyan);
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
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
        
        /* Orders Table */
        .orders-container {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .orders-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .orders-header h2 {
            margin: 0;
            font-size: 22px;
        }
        
        .table-container {
            padding: 0;
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            margin-bottom: 0;
        }
        
        .table th {
            background-color: var(--gray-light);
            color: var(--black);
            font-weight: 700;
            padding: 15px;
            border-bottom: 2px solid var(--cyan);
            white-space: nowrap;
        }
        
        .table td {
            padding: 15px;
            vertical-align: middle;
            border-color: #eee;
        }
        
        .table tr:hover {
            background-color: rgba(0, 188, 212, 0.05);
        }
        
        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .badge-approved {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .badge-delivered {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .badge-cod {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .badge-advance {
            background-color: #cce5ff;
            color: #004085;
            border: 1px solid #b8daff;
        }
        
        .badge-paid {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .badge-unpaid {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(220, 53, 69, 0.3);
        }
        
        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            background: var(--cyan);
            color: var(--white);
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            display: none;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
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
            
            .orders-page {
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .filter-tabs {
                justify-content: center;
            }
            
            .table th, .table td {
                padding: 10px 8px;
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        @media (max-width: 576px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .orders-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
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
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--gray);
        }
        
        .empty-state i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        /* DataTables Customization */
        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.3s;
        }
        
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--cyan);
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }
        
        .dataTables_wrapper .dataTables_length select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 6px 12px;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: 1px solid #dee2e6 !important;
            border-radius: 6px !important;
            margin-left: 2px;
            transition: all 0.3s !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--cyan) !important;
            border-color: var(--cyan) !important;
            color: white !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--cyan) !important;
            border-color: var(--cyan) !important;
            color: white !important;
        }
        
        /* Export Buttons */
        .export-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-export {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-export:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
            color: white;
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
            <div class="profile-email" id="userEmail"><?php echo htmlspecialchars($email); ?></div>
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
            <a href="myorders.php" class="menu-item active">
                <i class="fas fa-clipboard-list"></i>
                <span class="menu-text">All Orders</span>
            </a>
            <a href="payment.php" class="menu-item">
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
            <h1 class="header-title">All Orders</h1>
            <div class="cart-icon" id="cartIcon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount"><?php echo $pendingCount; ?></span>
            </div>
        </div>
        
        <div class="orders-page">
            <h2 class="page-title">Order History</h2>
            <p class="page-subtitle">View and manage all your orders</p>
            
            <!-- Stats Cards -->
            <div class="stats-container fade-in">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-number"><?php echo $totalOrders; ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number"><?php echo $pendingCount; ?></div>
                    <div class="stat-label">Pending Orders</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number"><?php echo $approvedOrders; ?></div>
                    <div class="stat-label">Approved Orders</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-number">$<?php echo number_format($totalSpent); ?></div>
                    <div class="stat-label">Total Spent</div>
                </div>
            </div>
            
            <!-- Filter Tabs -->
            <div class="filter-tabs fade-in">
                <a href="?status=all" class="filter-tab <?php echo $status === 'all' ? 'active' : ''; ?>">
                    <i class="fas fa-list me-2"></i>All Orders
                </a>
                <a href="?status=pending" class="filter-tab <?php echo $status === 'pending' ? 'active' : ''; ?>">
                    <i class="fas fa-clock me-2"></i>Pending
                </a>
                <a href="?status=approved" class="filter-tab <?php echo $status === 'approved' ? 'active' : ''; ?>">
                    <i class="fas fa-check-circle me-2"></i>Approved
                </a>
                <a href="?status=delivered" class="filter-tab <?php echo $status === 'delivered' ? 'active' : ''; ?>">
                    <i class="fas fa-truck me-2"></i>Delivered
                </a>
            </div>
            
            <!-- Orders Table -->
            <div class="orders-container fade-in">
                <div class="orders-header">
                    <h2><i class="fas fa-table me-2"></i>Order Details</h2>
                    <div class="export-buttons">
                        <button class="btn-export" onclick="printOrders()">
                            <i class="fas fa-print"></i> Print
                        </button>
                        <button class="btn-export" onclick="exportToCSV()">
                            <i class="fas fa-file-export"></i> Export CSV
                        </button>
                    </div>
                </div>
                
                <div class="table-container">
                    <?php if ($result->num_rows > 0): ?>
                        <table class="table" id="ordersTable">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Payment Method</th>
                                    <th>Payment Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): 
                                    $price = getProductPrice($row['product_id']);
                                    $total = $row['quantity'] * $price;
                                    $orderDate = date('M d, Y', strtotime($row['created_at'] ?? 'now'));
                                ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div style="background: rgba(0, 188, 212, 0.1); border-radius: 8px; padding: 8px; margin-right: 10px;">
                                                    <i class="fas fa-box" style="color: var(--cyan);"></i>
                                                </div>
                                                <span>Product <?php echo htmlspecialchars($row['product_id']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 6px 12px; font-weight: 600;">
                                                <?php echo $row['quantity']; ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600;">$<?php echo number_format($price); ?></td>
                                        <td style="font-weight: 700; color: var(--cyan);">$<?php echo number_format($total); ?></td>
                                        <td>
                                            <span class="status-badge badge-<?php echo $row['status']; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge badge-<?php echo $row['payment_method']; ?>">
                                                <?php echo strtoupper($row['payment_method']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge badge-<?php echo $row['payment_status']; ?>">
                                                <?php echo ucfirst($row['payment_status']); ?>
                                            </span>
                                        </td>
                                        <td style="font-size: 13px; color: var(--gray);"><?php echo $orderDate; ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if ($row['status'] === 'pending'): ?>
                                                    <form method='POST' onsubmit="return confirmDeleteOrder(this)">
                                                        <input type='hidden' name='delete_id' value='<?php echo $row['id']; ?>'>
                                                        <button type='submit' class='btn-action btn-delete'>
                                                            <i class='fas fa-trash'></i> Delete
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span style="color: var(--gray); font-size: 12px;">Completed</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state" style="padding: 50px 20px;">
                            <i class="fas fa-clipboard-list"></i>
                            <h3 style="color: #666; margin-bottom: 10px;">No Orders Found</h3>
                            <p style="color: #888;">You haven't placed any orders yet.</p>
                            <a href ="dashboard_product.php" class="btn btn-primary mt-3">
                                <i class="fas fa-store me-2"></i>Start Shopping
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Summary Section -->
            <?php if ($result->num_rows > 0): ?>
                <div class="alert alert-info fade-in">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Note:</strong> 
                    • You can only delete pending orders. 
                    • Approved and delivered orders cannot be deleted. 
                    • Contact support for any order-related issues.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="notification" id="notification">
        <?php if (isset($_SESSION['success'])): ?>
            <i class="fas fa-check-circle"></i>
            <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
        <?php endif; ?>
    </div>

    <!-- jQuery for DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#ordersTable').DataTable({
                "pageLength": 10,
                "order": [[0, 'desc']],
                "responsive": true,
                "language": {
                    "search": "<i class='fas fa-search'></i> Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ orders",
                    "paginate": {
                        "previous": "<i class='fas fa-chevron-left'></i>",
                        "next": "<i class='fas fa-chevron-right'></i>"
                    }
                }
            });
        });
        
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
        
        // Notification function
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            notification.style.background = type === 'success' ? 'var(--cyan)' : '#dc3545';
            notification.style.display = 'flex';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }
        
        // Confirm delete order
        function confirmDeleteOrder(form) {
            if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
                // Show loading state
                const button = form.querySelector('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                button.disabled = true;
                
                // Show notification
                setTimeout(() => {
                    showNotification('Order deleted successfully!', 'success');
                }, 1000);
                
                return true;
            }
            return false;
        }
        
        // Export functions
        function printOrders() {
            window.print();
        }
        
        function exportToCSV() {
            const table = document.getElementById('ordersTable');
            let csv = [];
            const rows = table.querySelectorAll('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const row = [], cols = rows[i].querySelectorAll('td, th');
                
                for (let j = 0; j < cols.length - 1; j++) { // Skip actions column
                    let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s)/gm, ' ');
                    data = data.replace(/"/g, '""');
                    row.push('"' + data + '"');
                }
                
                csv.push(row.join(','));
            }
            
            const csvString = csv.join('\n');
            const blob = new Blob([csvString], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', 'orders_export.csv');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            
            showNotification('Orders exported to CSV successfully!', 'success');
        }
        
        // Auto-show notification if exists
        document.addEventListener('DOMContentLoaded', function() {
            const notification = document.getElementById('notification');
            if (notification.textContent.trim()) {
                showNotification(notification.textContent.trim(), 'success');
            }
        });
        
        // Auto-hide notification after 5 seconds
        setTimeout(() => {
            const notification = document.getElementById('notification');
            if (notification.style.display === 'flex') {
                notification.style.display = 'none';
            }
        }, 5000);
    </script>
</body>
</html>