<?php
    include "db.php";

    /* ---------- ADMIN ONLY ---------- */
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: home.php");
        exit;
    }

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


    /* ---------- MARK AS PAID ---------- */
    if (isset($_GET['mark_paid'])) {
        $id = (int) $_GET['mark_paid'];

        $conn->query("
            UPDATE orders 
            SET payment_status = 'paid' 
            WHERE id = $id AND payment_method = 'advance'
        ");
        
        $_SESSION['success'] = "Payment marked as paid successfully!";
        header("Location: admin_payments.php?payment_status=" . ($_GET['payment_status'] ?? 'all') . 
               "&payment_method=" . ($_GET['payment_method'] ?? 'all'));
        exit;
    }

    /* ---------- FILTERS ---------- */
    $paymentStatus = $_GET['payment_status'] ?? 'all';
    $paymentMethod = $_GET['payment_method'] ?? 'all';

    $sql = "SELECT id, user_email, product_id, quantity, payment_status, payment_method 
            FROM orders WHERE 1=1";

    $params = [];
    $types = "";

    if ($paymentStatus !== 'all') {
        $sql .= " AND payment_status = ?";
        $params[] = $paymentStatus;
        $types .= "s";
    }

    if ($paymentMethod !== 'all') {
        $sql .= " AND payment_method = ?";
        $params[] = $paymentMethod;
        $types .= "s";
    }

    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    
    // Calculate statistics
    $totalPending = 0;
    $totalPaid = 0;
    $pendingCount = 0;
    $paidCount = 0;
    $advancePendingCount = 0;
    $codPendingCount = 0;
    
    // Get all orders for stats
    $statsSql = "SELECT payment_status, payment_method, product_id, quantity FROM orders";
    $statsResult = $conn->query($statsSql);
    
    while ($row = $statsResult->fetch_assoc()) {
        $price = getProductPrice($row['product_id']);
        $amount = $price * $row['quantity'];
        
        if ($row['payment_status'] === 'pending') {
            $totalPending += $amount;
            $pendingCount++;
            
            if ($row['payment_method'] === 'advance') {
                $advancePendingCount++;
            } else {
                $codPendingCount++;
            }
        } else {
            $totalPaid += $amount;
            $paidCount++;
        }
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Payments - Stationary World</title>
    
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
            background: linear-gradient(135deg, var(--gray-light) 0%, var(--white) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--black);
            padding: 20px;
        }
        
        /* Admin Header */
        .admin-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .admin-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none" opacity="0.1"><path d="M0,0 L100,0 L100,100 Z" fill="white"/></svg>');
            background-size: cover;
        }
        
        .admin-header h1 {
            margin: 0;
            font-weight: 700;
            font-size: 28px;
            position: relative;
            z-index: 1;
        }
        
        .admin-header p {
            margin: 10px 0 0;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1;
        }
        
        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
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
            font-size: 40px;
            color: var(--cyan);
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 32px;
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
        
        /* Filter Section */
        .filter-section {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .filter-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--cyan);
        }
        
        .filter-header i {
            font-size: 24px;
            color: var(--cyan);
        }
        
        .filter-header h3 {
            margin: 0;
            color: var(--black);
        }
        
        .filter-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }
        
        .filter-group {
            flex: 1;
            min-width: 250px;
        }
        
        .filter-group h4 {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 10px;
        }
        
        .filter-btn {
            padding: 10px 20px;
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
            margin-bottom: 10px;
            margin-right: 10px;
        }
        
        .filter-btn:hover {
            background: var(--cyan);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
        }
        
        .filter-btn.active {
            background: var(--cyan);
            color: var(--white);
            border-color: var(--cyan);
        }
        
        /* Payments Table */
        .payments-table {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .table-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 20px 30px;
        }
        
        .table-header h2 {
            margin: 0;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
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
        
        .badge-paid {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .badge-advance {
            background-color: #cce5ff;
            color: #004085;
            border: 1px solid #b8daff;
        }
        
        .badge-cod {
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
        
        .btn-mark-paid {
            background-color: #28a745;
            color: white;
        }
        
        .btn-mark-paid:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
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
        
        /* Responsive */
        @media (max-width: 768px) {
            .filter-buttons {
                flex-direction: column;
            }
            
            .filter-group {
                min-width: 100%;
            }
            
            .table th, .table td {
                padding: 10px 8px;
                font-size: 14px;
            }
            
            .admin-header {
                padding: 20px 15px;
            }
            
            .logout-btn {
                position: relative;
                top: 0;
                right: 0;
                margin-top: 15px;
            }
        }
        
        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .summary-card {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .summary-card h4 {
            color: var(--gray);
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .summary-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .summary-list li {
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .summary-list li:last-child {
            border-bottom: none;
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
   

    <div class="container-fluid">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1><i class="fas fa-credit-card me-3"></i>Admin Payment Management</h1>
                    <p>Manage and monitor all payment transactions</p>
                </div>
                <div class="logout-btn">
                    <a href="logout.php" class="btn btn-light btn-sm">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                    <a href="admin.php" class="btn btn-outline-light btn-sm ms-2">
                        <i class="fas fa-arrow-left me-2"></i>Back to Orders
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card fade-in">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-number">$<?php echo number_format($totalPending + $totalPaid); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            
            <div class="stat-card fade-in">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number"><?php echo $pendingCount; ?></div>
                <div class="stat-label">Pending Payments</div>
            </div>
            
            <div class="stat-card fade-in">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?php echo $paidCount; ?></div>
                <div class="stat-label">Completed Payments</div>
            </div>
            
            <div class="stat-card fade-in">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-number">$<?php echo number_format($totalPending); ?></div>
                <div class="stat-label">Pending Amount</div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-section fade-in">
            <div class="filter-header">
                <i class="fas fa-filter"></i>
                <h3>Filter Payments</h3>
            </div>
            
            <div class="filter-buttons">
                <div class="filter-group">
                    <h4>Payment Status</h4>
                    <div>
                        <a href="?payment_status=all&payment_method=<?php echo $paymentMethod; ?>" 
                           class="filter-btn <?php echo $paymentStatus === 'all' ? 'active' : ''; ?>">
                            <i class="fas fa-list"></i> All Status
                        </a>
                        <a href="?payment_status=pending&payment_method=<?php echo $paymentMethod; ?>" 
                           class="filter-btn <?php echo $paymentStatus === 'pending' ? 'active' : ''; ?>">
                            <i class="fas fa-clock"></i> Pending
                        </a>
                        <a href="?payment_status=paid&payment_method=<?php echo $paymentMethod; ?>" 
                           class="filter-btn <?php echo $paymentStatus === 'paid' ? 'active' : ''; ?>">
                            <i class="fas fa-check-circle"></i> Paid
                        </a>
                    </div>
                </div>
                
                <div class="filter-group">
                    <h4>Payment Method</h4>
                    <div>
                        <a href="?payment_method=all&payment_status=<?php echo $paymentStatus; ?>" 
                           class="filter-btn <?php echo $paymentMethod === 'all' ? 'active' : ''; ?>">
                            <i class="fas fa-list"></i> All Methods
                        </a>
                        <a href="?payment_method=advance&payment_status=<?php echo $paymentStatus; ?>" 
                           class="filter-btn <?php echo $paymentMethod === 'advance' ? 'active' : ''; ?>">
                            <i class="fas fa-credit-card"></i> Advance
                        </a>
                        <a href="?payment_method=cod&payment_status=<?php echo $paymentStatus; ?>" 
                           class="filter-btn <?php echo $paymentMethod === 'cod' ? 'active' : ''; ?>">
                            <i class="fas fa-truck"></i> COD
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="export-buttons">
                <button class="btn-export" onclick="printPayments()">
                    <i class="fas fa-print"></i> Print Report
                </button>
                <button class="btn-export" onclick="exportPaymentsToCSV()">
                    <i class="fas fa-file-export"></i> Export CSV
                </button>
            </div>
        </div>
        
        <!-- Payments Table -->
        <div class="payments-table fade-in">
            <div class="table-header">
                <h2><i class="fas fa-table me-2"></i>Payment Transactions</h2>
            </div>
            
            <div class="table-container">
                <?php if ($result->num_rows > 0): ?>
                    <table class="table" id="paymentsTable">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Email</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                                <th>Payment Status</th>
                                <th>Payment Method</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): 
                                $price = getProductPrice($row['product_id']);
                                $amount = $price * $row['quantity'];
                            ?>
                                <tr>
                                    <td><strong>#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope text-muted me-2"></i>
                                            <?php echo htmlspecialchars($row['user_email']); ?>
                                        </div>
                                    </td>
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
                                    <td style="font-weight: 700; color: var(--cyan);">$<?php echo number_format($amount); ?></td>
                                    <td>
                                        <span class="status-badge badge-<?php echo $row['payment_status']; ?>">
                                            <?php echo ucfirst($row['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge badge-<?php echo $row['payment_method']; ?>">
                                            <?php echo strtoupper($row['payment_method']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['payment_method'] === 'advance' && $row['payment_status'] === 'pending'): ?>
                                            <a href="?mark_paid=<?php echo $row['id']; ?>&payment_status=<?php echo $paymentStatus; ?>&payment_method=<?php echo $paymentMethod; ?>" 
                                               class="btn-action btn-mark-paid"
                                               onclick="return confirmMarkPaid(this)">
                                                <i class="fas fa-check-circle"></i> Mark Paid
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--gray); font-size: 12px;">
                                                <?php echo $row['payment_status'] === 'paid' ? 'Completed' : 'COD - Pay on Delivery'; ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-credit-card"></i>
                        <h3 style="color: #666; margin-bottom: 10px;">No Payment Records Found</h3>
                        <p style="color: #888;">No payments match your current filter criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Summary Section -->
        <?php if ($result->num_rows > 0): ?>
            <div class="summary-cards fade-in">
                <div class="summary-card">
                    <h4><i class="fas fa-info-circle me-2"></i>Payment Summary</h4>
                    <ul class="summary-list">
                        <li>
                            <span>Total Orders:</span>
                            <span><strong><?php echo $pendingCount + $paidCount; ?></strong></span>
                        </li>
                        <li>
                            <span>Pending Orders:</span>
                            <span><strong><?php echo $pendingCount; ?></strong></span>
                        </li>
                        <li>
                            <span>Paid Orders:</span>
                            <span><strong><?php echo $paidCount; ?></strong></span>
                        </li>
                        <li>
                            <span>Total Revenue:</span>
                            <span><strong style="color: var(--cyan);">$<?php echo number_format($totalPending + $totalPaid); ?></strong></span>
                        </li>
                    </ul>
                </div>
                
                <div class="summary-card">
                    <h4><i class="fas fa-clock me-2"></i>Pending Breakdown</h4>
                    <ul class="summary-list">
                        <li>
                            <span>Advance Pending:</span>
                            <span><strong><?php echo $advancePendingCount; ?> orders</strong></span>
                        </li>
                        <li>
                            <span>COD Pending:</span>
                            <span><strong><?php echo $codPendingCount; ?> orders</strong></span>
                        </li>
                        <li>
                            <span>Pending Amount:</span>
                            <span><strong style="color: #ffc107;">$<?php echo number_format($totalPending); ?></strong></span>
                        </li>
                        <li>
                            <span>Collected Amount:</span>
                            <span><strong style="color: #28a745;">$<?php echo number_format($totalPaid); ?></strong></span>
                        </li>
                    </ul>
                </div>
                
                <div class="summary-card">
                    <h4><i class="fas fa-lightbulb me-2"></i>Quick Actions</h4>
                    <ul class="summary-list">
                        <li>
                            <span>View All Pending:</span>
                            <a href="?payment_status=pending&payment_method=all" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </li>
                        <li>
                            <span>View Advance Payments:</span>
                            <a href="?payment_method=advance&payment_status=all" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-credit-card"></i> View
                            </a>
                        </li>
                        <li>
                            <span>View COD Orders:</span>
                            <a href="?payment_method=cod&payment_status=all" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-truck"></i> View
                            </a>
                        </li>
                        <li>
                            <span>Refresh Data:</span>
                            <button onclick="window.location.reload()" class="btn btn-sm btn-outline-cyan">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Admin Notes -->
            <div class="alert alert-info fade-in mt-4">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Admin Notes:</strong> 
                • Only advance payments can be marked as paid from this panel. 
                • COD payments are automatically marked as paid upon delivery. 
                • Use filters to manage specific payment types and statuses.
            </div>
        <?php endif; ?>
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
            $('#paymentsTable').DataTable({
                "pageLength": 10,
                "order": [[0, 'desc']],
                "responsive": true,
                "language": {
                    "search": "<i class='fas fa-search'></i> Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ payments",
                    "paginate": {
                        "previous": "<i class='fas fa-chevron-left'></i>",
                        "next": "<i class='fas fa-chevron-right'></i>"
                    }
                }
            });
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
        
        // Confirm mark as paid
        function confirmMarkPaid(link) {
            const orderId = link.href.split('mark_paid=')[1].split('&')[0];
            if (confirm(`Mark payment for Order #${orderId} as paid?\n\nThis action will update the payment status to "Paid".`)) {
                // Add loading state to button
                const originalHTML = link.innerHTML;
                link.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                link.style.pointerEvents = 'none';
                
                // Show notification after delay
                setTimeout(() => {
                    showNotification('Payment marked as paid successfully!', 'success');
                }, 1000);
                
                return true;
            }
            return false;
        }
        
        // Print payments report
        function printPayments() {
            const printContent = `
                <html>
                <head>
                    <title>Payment Report - Stationary World</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { color: #333; border-bottom: 2px solid #00BCD4; padding-bottom: 10px; }
                        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                        th { background-color: #f5f5f5; }
                        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
                        .badge-pending { background: #fff3cd; color: #856404; }
                        .badge-paid { background: #d4edda; color: #155724; }
                        .summary { margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px; }
                    </style>
                </head>
                <body>
                    <h1><i class="fas fa-credit-card"></i> Payment Management Report</h1>
                    <p>Generated on: ${new Date().toLocaleString()}</p>
                    <p>Filter: ${document.querySelector('.filter-btn.active').textContent.trim()}</p>
                    ${document.querySelector('.table').outerHTML}
                    <div class="summary">
                        <h3>Summary</h3>
                        <p>Total Payments: ${<?php echo $pendingCount + $paidCount; ?>}</p>
                        <p>Pending: ${<?php echo $pendingCount; ?>} | Paid: ${<?php echo $paidCount; ?>}</p>
                        <p>Total Revenue: $${<?php echo number_format($totalPending + $totalPaid); ?>}</p>
                    </div>
                </body>
                </html>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 500);
        }
        
        // Export to CSV
        function exportPaymentsToCSV() {
            const table = document.querySelector('.table');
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
            a.setAttribute('download', 'payments_report_' + new Date().toISOString().slice(0,10) + '.csv');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            
            showNotification('Payments report exported to CSV successfully!', 'success');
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
        
        // Auto-refresh data every 60 seconds
        setInterval(() => {
            console.log('Auto-refreshing payment data...');
        }, 60000);
        
        // Highlight pending payments
        document.querySelectorAll('.badge-pending').forEach(badge => {
            badge.parentElement.parentElement.style.backgroundColor = 'rgba(255, 193, 7, 0.1)';
        });
    </script>
</body>
</html>