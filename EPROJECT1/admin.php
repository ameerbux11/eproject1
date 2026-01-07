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

/* Admin-only access */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

/* Approve order */
if (isset($_GET['approve'])) {
    $id = (int) $_GET['approve'];
    $conn->query("UPDATE orders SET status='approved' WHERE id=$id AND (payment_method='cod' OR payment_status='paid')");
}
/* Mark payment as paid */
if (isset($_GET['paid'])) {
    $id = (int) $_GET['paid'];

    // Only allow paid if payment method is advance
    $conn->query("
        UPDATE orders 
        SET payment_status='paid' 
        WHERE id=$id AND payment_method='advance'
    ");
}

/* Delete order */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $conn->query("DELETE FROM orders WHERE id=$id");
}

/* Filter logic */
$status = $_GET['status'] ?? 'all';

if ($status === 'all') {
    $stmt = $conn->prepare("SELECT * FROM orders");
} else {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE status=?");
    $stmt->bind_param("s", $status);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Orders</title>
    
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
        
        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
            padding: 20px;
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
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
            display: inline-block;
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
        
        .data-table {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .table-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 15px 20px;
        }
        
        .table-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .table-container {
            padding: 20px;
            overflow-x: auto;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            background-color: var(--gray-light);
            color: var(--black);
            font-weight: 700;
            border-bottom: 2px solid var(--cyan);
            padding: 15px;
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
        
        .btn-approve {
            background-color: #28a745;
            color: white;
        }
        
        .btn-approve:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
        }
        
        .btn-paid {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-paid:hover {
            background-color: #138496;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(23, 162, 184, 0.3);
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
        
        .no-orders {
            text-align: center;
            padding: 50px 20px;
            color: var(--gray);
        }
        
        .no-orders i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .modal-confirm {
            color: #636363;
        }
        
        .modal-confirm .modal-content {
            border-radius: 12px;
            border: none;
        }
        
        .modal-confirm .modal-header {
            border-bottom: none;
            position: relative;
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: white;
            border-radius: 12px 12px 0 0;
        }
        
        .modal-confirm .modal-footer {
            border: none;
            text-align: center;
            border-radius: 0 0 12px 12px;
        }
        
        .modal-confirm .icon-box {
            color: #fff;
            position: absolute;
            margin: 0 auto;
            left: 0;
            right: 0;
            top: -50px;
            width: 95px;
            height: 95px;
            border-radius: 50%;
            z-index: 9;
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            padding: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
        }
        
        .modal-confirm .icon-box i {
            font-size: 46px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .filter-buttons {
                justify-content: center;
            }
            
            .action-buttons {
                flex-direction: column;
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1><i class="fas fa-shield-alt me-3"></i>Admin Panel</h1>
                    <p>Manage and monitor all orders from this dashboard</p>
                </div>
                <div class="logout-btn d-flex gap-2">
    <a href="admin-payments.php" class="btn btn-light btn-sm">
        <i class="fas fa-credit-card me-2"></i>Payments
    </a>

    <a href="logout.php" class="btn btn-light btn-sm">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
    </a>
</div>

            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-container">
            <?php
            // Calculate stats
            $total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
            $pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='pending'")->fetch_assoc()['count'];
            $approved_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='approved'")->fetch_assoc()['count'];
            $revenue_result = $conn->query("
                SELECT SUM(o.quantity * 
                    CASE o.product_id 
                        WHEN '008' THEN 10000 
                        WHEN '009' THEN 5000 
                        WHEN '010' THEN 2000 
                        ELSE 0 
                    END) as revenue 
                FROM orders o 
                WHERE o.status='approved'
            ");
            $revenue = $revenue_result->fetch_assoc()['revenue'] ?? 0;
            ?>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-number"><?php echo $total_orders; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number"><?php echo $pending_orders; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?php echo $approved_orders; ?></div>
                <div class="stat-label">Approved Orders</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-number">$<?php echo number_format($revenue); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
        
        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <a href="?status=all" class="filter-btn <?php echo ($status === 'all') ? 'active' : ''; ?>">
                <i class="fas fa-list me-2"></i>All Orders
            </a>
            <a href="?status=pending" class="filter-btn <?php echo ($status === 'pending') ? 'active' : ''; ?>">
                <i class="fas fa-clock me-2"></i>Pending
            </a>
            <a href="?status=approved" class="filter-btn <?php echo ($status === 'approved') ? 'active' : ''; ?>">
                <i class="fas fa-check-circle me-2"></i>Approved
            </a>
            <a href="?status=delivered" class="filter-btn <?php echo ($status === 'delivered') ? 'active' : ''; ?>">
                <i class="fas fa-truck me-2"></i>Delivered
            </a>
        </div>
        
        <!-- Orders Table -->
        <div class="data-table">
            <div class="table-header">
                <h3><i class="fas fa-table me-2"></i>Orders Management</h3>
            </div>
            
            <div class="table-container">
                <?php if ($result->num_rows > 0): ?>
                    <table class="table table-hover" id="ordersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total Amount</th>
                                <th>User Email</th>
                                <th>Status</th>
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Actions</th>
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
                                            <div class="bg-light rounded p-2 me-2">
                                                <i class="fas fa-box text-cyan"></i>
                                            </div>
                                            <span>Product <?php echo htmlspecialchars($row['product_id']); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2">
                                            <?php echo $row['quantity']; ?>
                                        </span>
                                    </td>
                                    <td>$<?php echo number_format($price); ?></td>
                                    <td><strong>$<?php echo number_format($total); ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope text-muted me-2"></i>
                                            <?php echo htmlspecialchars($row['user_email']); ?>
                                        </div>
                                    </td>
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
                                        <div class="action-buttons">
                                            <?php if ($row['status'] === 'pending'): ?>
                                                <a href="?approve=<?php echo $row['id']; ?>" 
                                                   class="btn-action btn-approve"
                                                   onclick="return confirmAction('approve', this)">
                                                    <i class="fas fa-check"></i> Approve
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if ($row['payment_method'] === 'advance' && $row['payment_status'] === 'pending'): ?>
                                                <a href="?paid=<?php echo $row['id']; ?>" 
                                                   class="btn-action btn-paid"
                                                   onclick="return confirmAction('mark as paid', this)">
                                                    <i class="fas fa-dollar-sign"></i> Mark Paid
                                                </a>
                                            <?php endif; ?>
                                            
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirmDelete(this)">
                                                <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn-action btn-delete">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-orders">
                        <i class="fas fa-clipboard-list"></i>
                        <h3>No Orders Found</h3>
                        <p>There are no orders matching your current filter.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Summary Footer -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Quick Guide:</strong> 
                    • Approve orders only after payment confirmation. 
                    • Mark as "Paid" only for advance payment method. 
                    • Delete orders cautiously as this action cannot be undone.
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery for DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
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
        
        // Confirmation functions
        function confirmAction(action, link) {
            return confirm(`Are you sure you want to ${action} this order?`);
        }
        
        function confirmDelete(form) {
            if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
                // Show loading state
                const button = form.querySelector('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                button.disabled = true;
                
                return true;
            }
            return false;
        }
        
        // Add active class to current filter button
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = new URL(window.location.href);
            const currentStatus = currentUrl.searchParams.get('status') || 'all';
            
            // Highlight active status badge
            document.querySelectorAll('.status-badge').forEach(badge => {
                if (badge.textContent.toLowerCase() === currentStatus) {
                    badge.style.boxShadow = '0 0 0 2px rgba(0, 188, 212, 0.3)';
                }
            });
        });
        
        // Auto-refresh page every 30 seconds to get new orders
        setTimeout(function() {
            window.location.reload();
        }, 30000); // 30 seconds
    </script>
</body>
</html>