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
        
        // Redirect to avoid form resubmission
        header("Location: dashboard.php");
        exit;
    }
    
    // Get user info
    $userStmt = $conn->prepare("SELECT name, email FROM users WHERE email = ?");
    $userStmt->bind_param("s", $email);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    $user = $userResult->fetch_assoc();
    
    // Get pending orders count (cart items)
    $pendingStmt = $conn->prepare("SELECT COUNT(*) as pending_count FROM orders WHERE user_email = ? AND status = 'pending'");
    $pendingStmt->bind_param("s", $email);
    $pendingStmt->execute();
    $pendingResult = $pendingStmt->get_result();
    $pendingData = $pendingResult->fetch_assoc();
    $pendingCount = $pendingData['pending_count'] ?? 0;
    
    // Get total orders count
    $totalOrdersStmt = $conn->prepare("SELECT COUNT(*) as total_count FROM orders WHERE user_email = ?");
    $totalOrdersStmt->bind_param("s", $email);
    $totalOrdersStmt->execute();
    $totalOrdersResult = $totalOrdersStmt->get_result();
    $totalOrdersData = $totalOrdersResult->fetch_assoc();
    $totalOrders = $totalOrdersData['total_count'] ?? 0;
    
    // Get approved orders count
    $approvedOrdersStmt = $conn->prepare("SELECT COUNT(*) as approved_count FROM orders WHERE user_email = ? AND status = 'approved'");
    $approvedOrdersStmt->bind_param("s", $email);
    $approvedOrdersStmt->execute();
    $approvedOrdersResult = $approvedOrdersStmt->get_result();
    $approvedOrdersData = $approvedOrdersResult->fetch_assoc();
    $approvedOrders = $approvedOrdersData['approved_count'] ?? 0;
    
    // Get delivered orders count
    $deliveredOrdersStmt = $conn->prepare("SELECT COUNT(*) as delivered_count FROM orders WHERE user_email = ? AND status = 'delivered'");
    $deliveredOrdersStmt->bind_param("s", $email);
    $deliveredOrdersStmt->execute();
    $deliveredOrdersResult = $deliveredOrdersStmt->get_result();
    $deliveredOrdersData = $deliveredOrdersResult->fetch_assoc();
    $deliveredOrders = $deliveredOrdersData['delivered_count'] ?? 0;
    
    // Get recent orders (latest 10)
    $recentOrdersStmt = $conn->prepare("SELECT * FROM orders WHERE user_email = ? ORDER BY id DESC LIMIT 10");
    $recentOrdersStmt->bind_param("s", $email);
    $recentOrdersStmt->execute();
    $recentOrdersResult = $recentOrdersStmt->get_result();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stationary World</title>
    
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
            list-style: none;
        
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
        
        /* Dashboard Content */
        .dashboard-content {
            padding: 30px;
        }
        
        .welcome-section {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 188, 212, 0.3);
        }
        
        .welcome-section h2 {
            margin: 0 0 10px;
            font-size: 28px;
            font-weight: 700;
        }
        
        .welcome-section p {
            margin: 0;
            opacity: 0.9;
            font-size: 16px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
        
        /* Quick Actions */
        .quick-actions {
            margin-bottom: 30px;
        }
        
        .quick-actions h2 {
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--black);
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .action-card {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            text-decoration: none;
            color: var(--black);
            transition: all 0.3s;
            border: 2px solid transparent;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            border-color: var(--cyan);
            box-shadow: 0 10px 25px rgba(0, 188, 212, 0.15);
            color: var(--black);
        }
        
        .action-icon {
            width: 70px;
            height: 70px;
            background: rgba(0, 188, 212, 0.1);
            color: var(--cyan);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }
        
        .action-card h3 {
            margin: 0 0 10px;
            font-size: 18px;
        }
        
        .action-card p {
            margin: 0;
            color: var(--gray);
            font-size: 14px;
        }
        
        /* Orders Section */
        .orders-section {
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
        }
        
        @media (max-width: 768px) {
            .dashboard-content {
                padding: 20px;
            }
            
            .welcome-section {
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
            
            .table th, .table td {
                padding: 10px 8px;
                font-size: 14px;
            }
        }
        
        /* Recent Orders */
        .recent-orders {
            margin-bottom: 30px;
        }
        
        .recent-orders h2 {
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--black);
        }
        
        .orders-table-container {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th {
            background: var(--gray-light);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--black);
            border-bottom: 2px solid var(--cyan);
        }
        
        .orders-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .orders-table tr:last-child td {
            border-bottom: none;
        }
        
        .orders-table tr:hover {
            background: rgba(0, 188, 212, 0.05);
        }
        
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
        
        /* View All Orders Link */
        .view-all-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .view-all-link a {
            color: var(--cyan);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .view-all-link a:hover {
            color: var(--cyan-dark);
            gap: 12px;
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
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-home"></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="dashboard_product.php" class="menu-item">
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
            <h1 class="header-title">Dashboard</h1>
            <div class="cart-icon" id="cartIcon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount"><?php echo $pendingCount; ?></span>
            </div>
        </div>
        
        <div class="dashboard-content">
            <div class="welcome-section fade-in">
                <h2>Welcome back <span id="welcomeName"><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></span>!</h2>
                <p>Your one-stop destination for premium stationary items</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card fade-in">
                    <div class="stat-icon" style="background: rgba(0, 188, 212, 0.1); color: var(--cyan);">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="cartItemsCount"><?php echo $pendingCount; ?></h3>
                        <p>Pending Orders</p>
                    </div>
                </div>
                
                <div class="stat-card fade-in">
                    <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalOrders"><?php echo $totalOrders; ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>
                
                <div class="stat-card fade-in">
                    <div class="stat-icon" style="background: rgba(243, 156, 18, 0.1); color: #f39c12;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="approvedOrders"><?php echo $approvedOrders; ?></h3>
                        <p>Approved Orders</p>
                    </div>
                </div>
                
                <div class="stat-card fade-in">
                    <div class="stat-icon" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="deliveredOrders"><?php echo $deliveredOrders; ?></h3>
                        <p>Delivered Orders</p>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <a href="dashboard_product.php" class="action-card fade-in">
                        <div class="action-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <h3>Browse Products</h3>
                        <p>Explore our stationary collection</p>
                    </a>
                    
                    <a href="#pending-orders" class="action-card fade-in">
                        <div class="action-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3>Pending Orders</h3>
                        <p>View your pending orders</p>
                    </a>
                    
                    <a href="myorders.php" class="action-card fade-in">
                        <div class="action-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3>All Orders</h3>
                        <p>View complete order history</p>
                    </a>
                    
                    <a href="profile.php" class="action-card fade-in">
                        <div class="action-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h3>Update Profile</h3>
                        <p>Manage your account details</p>
                    </a>
                </div>
            </div>
            
            <!-- Recent Orders (Latest 10) -->
            <div class="recent-orders fade-in">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="mb-0">Recent Orders</h2>
                    <div class="view-all-link">
                        <a href="myorders.php">
                            View All Orders
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="orders-table-container">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody id="recentOrdersTable">
                            <?php if ($recentOrdersResult->num_rows > 0): ?>
                                <?php while ($recentRow = $recentOrdersResult->fetch_assoc()): 
                                    $price = getProductPrice($recentRow['product_id']);
                                    $total = $recentRow['quantity'] * $price;
                                ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($recentRow['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div style="background: rgba(0, 188, 212, 0.1); border-radius: 8px; padding: 8px; margin-right: 10px;">
                                                    <i class="fas fa-box" style="color: var(--cyan);"></i>
                                                </div>
                                                <span>Product <?php echo htmlspecialchars($recentRow['product_id']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 6px 12px; font-weight: 600;">
                                                <?php echo $recentRow['quantity']; ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 700; color: var(--cyan);">$<?php echo number_format($total); ?></td>
                                        <td>
                                            <span class="status-badge badge-<?php echo $recentRow['status']; ?>">
                                                <?php echo ucfirst($recentRow['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge badge-<?php echo $recentRow['payment_status']; ?>">
                                                <?php echo ucfirst($recentRow['payment_status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <p>No orders found</p>
                                        <a href="dashboard_product.php" class="btn btn-primary mt-3">
                                            <i class="fas fa-store me-2"></i>Start Shopping
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Pending Orders Section -->
            <div id="pending-orders" class="orders-section fade-in">
                <div class="orders-header">
                    <h2><i class="fas fa-clock me-2"></i>My Pending Orders</h2>
                </div>
                
                <div class="table-container">
                    <?php 
                    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_email=? AND status='pending' ORDER BY id DESC");
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Product ID</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Payment Method</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): 
                                    $price = getProductPrice($row['product_id']);
                                    $total = $row['quantity'] * $price;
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
                                        <td>
                                            <form method='POST' onsubmit="return confirmDeleteOrder(this)">
                                                <input type='hidden' name='delete_id' value='<?php echo $row['id']; ?>'>
                                                <button type='submit' class='btn-action btn-delete'>
                                                    <i class='fas fa-trash'></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state" style="padding: 50px 20px;">
                            <i class="fas fa-clipboard-list" style="font-size: 60px; color: #ddd; margin-bottom: 20px; display: block;"></i>
                            <h3 style="color: #666; margin-bottom: 10px;">No Pending Orders</h3>
                            <p style="color: #888;">You don't have any pending orders at the moment.</p>
                            <a href="dashboard_product.php" class="btn btn-primary mt-3">
                                <i class="fas fa-store me-2"></i>Browse Products
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="notification" id="notification"></div>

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
            if (confirm('Are you sure you want to delete this pending order? This action cannot be undone.')) {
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
        
        // Auto-refresh stats every 30 seconds
        setInterval(() => {
            // This would typically make an AJAX call to refresh stats
            console.log('Auto-refreshing stats...');
        }, 30000);
        
        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId !== '#') {
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
        
        // Show success notification if order was deleted
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 'true'): ?>
            document.addEventListener('DOMContentLoaded', function() {
                showNotification('Order deleted successfully!', 'success');
            });
        <?php endif; ?>
    </script>
</body>
</html>