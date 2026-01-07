<?php
    
include "db.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}



$email = $_SESSION['email'];

// Get filter from URL, default to 'all'
$status_filter = $_GET['status'] ?? 'all';

// Function to map product_id to image, name, and price
function getProductDetails($productId) {
    $products = [

        // PENS
        '1' => ['name' => 'Premium Fountain Pen', 'price' => 450, 'img' => 'image/img1.jpg'],
        '2' => ['name' => 'Gel Pen Set', 'price' => 350, 'img' => 'image/img7.jpg'],
        '3' => ['name' => 'Ball Point Pen', 'price' => 150, 'img' => 'image/ball pen.jpg'],
        '4' => ['name' => 'Rollerball Pen', 'price' => 280, 'img' => 'image/roller ball pen.jpg'],
        '5' => ['name' => 'Calligraphy Pen', 'price' => 600, 'img' => 'image/calligraphy pen.jpg'],

        // NOTEBOOKS
        '6' => ['name' => 'Spiral Notebook', 'price' => 250, 'img' => 'image/spiral notebook.jpg'],
        '7' => ['name' => 'Premium Journal', 'price' => 650, 'img' => 'image/img2.jpg'],
        '8' => ['name' => 'Hardcover Notebook', 'price' => 400, 'img' => 'image/Hardcover Notebook.jpg'],
        '9' => ['name' => 'Sketchbook', 'price' => 550, 'img' => 'image/sketchbook.jpg'],
        '10' => ['name' => 'College Ruled Notebook', 'price' => 180, 'img' => 'image/collage book.jpg'],

        // ART SUPPLIES
        '11' => ['name' => 'Watercolor Set', 'price' => 1200, 'img' => 'image/img9.jpg'],
        '12' => ['name' => 'Oil Pastels Set', 'price' => 800, 'img' => 'image/oilpastel.jpg'],
        '13' => ['name' => 'Acrylic Paint Set', 'price' => 1500, 'img' => 'image/Acrylic Paint Set.jpg'],
        '14' => ['name' => 'Paint Brush Set', 'price' => 600, 'img' => 'image/Paint Brush Set.jpg'],
        '15' => ['name' => 'Drawing Pencil Set', 'price' => 450, 'img' => 'image/Drawing Pencils.jpg'],

        // STATIONARY TOOLS
        '16' => ['name' => 'Metal Ruler (30cm)', 'price' => 200, 'img' => 'image/Metal Ruler (30cm).jpg'],
        '17' => ['name' => 'Geometry Set', 'price' => 350, 'img' => 'image/Geometry Set.jpg'],
        '18' => ['name' => 'Office Stapler', 'price' => 450, 'img' => 'image/tool3.jpg'],
        '19' => ['name' => 'Paper Punch', 'price' => 300, 'img' => 'image/Paper Punch.jpg'],
        '20' => ['name' => 'Office Scissors', 'price' => 250, 'img' => 'image/Office Scissors.jpg'],

        // PENCILS
        '21' => ['name' => 'Mechanical Pencil', 'price' => 120, 'img' => 'image/Mechanical Pencil.jpg'],
        '22' => ['name' => 'Colored Pencil Set', 'price' => 900, 'img' => 'image/colorset.jpg'],
        '23' => ['name' => 'Graphite Pencil Set', 'price' => 150, 'img' => 'image/graphite pencil set.jpg'],
        '24' => ['name' => 'Carpenter Pencil', 'price' => 100, 'img' => 'image/Carpenter Pencil.jpg'],
        '25' => ['name' => 'Charcoal Pencil Set', 'price' => 550, 'img' => 'image/Charcoal Pencil Set.jpg'],

        // GIFT CARDS
        '26' => ['name' => 'Stationary World Gift Card', 'price' => 1000, 'img' => 'image/Stationary World Gift Card.jpg'],
        '27' => ['name' => 'Premium Gift Card', 'price' => 2000, 'img' => 'image/premium gift card.jpg'],
        '28' => ['name' => 'Customizable Gift Card', 'price' => 500, 'img' => 'image/Customizable Gift Card.jpg'],
        '29' => ['name' => 'Digital Gift Card', 'price' => 1500, 'img' => 'image/Digital Gift Card.jpg'],
        '30' => ['name' => 'Holiday Gift Card', 'price' => 3000, 'img' => 'image/Holiday Gift Card.jpg'],
    ];
    
    if (isset($products[$productId])) {
        return $products[$productId];
    } else {
        return ['name' => 'Unknown Product', 'price' => 0, 'img' => 'images/default.jpg', 'description' => 'Product details not available.'];
    }
}

// Fetch user's orders
if ($status_filter === 'all') {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_email=? ORDER BY id DESC");
    $stmt->bind_param("s", $email);
} else {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_email=? AND status=? ORDER BY id DESC");
    $stmt->bind_param("ss", $email, $status_filter);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #f8f9fa;
            --dark: #2b2d42;
            --light: #f8f9fa;
            --success: #4cc9f0;
            --warning: #f72585;
            --info: #7209b7;
            --pending: #ff9e00;
            --approved: #4361ee;
            --delivered: #4cc9f0;
            --border-radius: 12px;
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 30px;
            color: var(--dark);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding: 20px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .header h2 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(90deg, var(--primary), var(--info));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header h2 i {
            font-size: 32px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--secondary);
            padding: 12px 20px;
            border-radius: 50px;
        }

        .user-info i {
            color: var(--primary);
            font-size: 20px;
        }

        .filter-section {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }

        .filter-section h3 {
            margin-bottom: 20px;
            color: var(--dark);
            font-weight: 600;
        }

        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-btn {
            padding: 12px 24px;
            background: white;
            color: var(--dark);
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            color: var(--primary);
        }

        .filter-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .orders-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .order-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .order-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-overlay {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-content {
            padding: 25px;
        }

        .product-name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .order-details {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-label {
            color: #666;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-value {
            font-weight: 600;
            color: var(--dark);
        }

        .total-price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            text-align: right;
            margin-top: 10px;
        }

        .status-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
        }

        .status {
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status.pending {
            background: linear-gradient(135deg, #ff9e00, #ffaa33);
            color: white;
        }

        .status.approved {
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            color: white;
        }

        .status.delivered {
            background: linear-gradient(135deg, #4cc9f0, #3aabd4);
            color: white;
        }

        .order-date {
            font-size: 12px;
            color: #888;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .no-orders {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .no-orders i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .no-orders h3 {
            color: #666;
            margin-bottom: 10px;
        }

        .no-orders p {
            color: #999;
        }

        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-card:nth-child(1) .stat-icon { background: var(--pending); }
        .stat-card:nth-child(2) .stat-icon { background: var(--approved); }
        .stat-card:nth-child(3) .stat-icon { background: var(--delivered); }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        .back-to-shop {
            text-align: center;
            margin-top: 40px;
        }

        .shop-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 40px;
            background: linear-gradient(135deg, var(--primary), var(--info));
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
        }

        .shop-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .orders-container {
                grid-template-columns: 1fr;
            }
            
            .filter-buttons {
                justify-content: center;
            }
            
            .stats-bar {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .filter-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            .order-card {
                margin: 0 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>
                <i class="fas fa-shopping-bag"></i>
                My Orders
            </h2>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo htmlspecialchars($email); ?></span>
            </div>
        </div>

        <?php
        // Calculate statistics
        $total_orders = 0;
        $pending_orders = 0;
        $approved_orders = 0;
        $delivered_orders = 0;
        
        if ($result->num_rows > 0) {
            $orders = $result->fetch_all(MYSQLI_ASSOC);
            $total_orders = count($orders);
            foreach ($orders as $order) {
                switch ($order['status']) {
                    case 'pending': $pending_orders++; break;
                    case 'approved': $approved_orders++; break;
                    case 'delivered': $delivered_orders++; break;
                }
            }
        }
        ?>

        <div class="stats-bar">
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
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <div class="stat-number"><?php echo $delivered_orders; ?></div>
                <div class="stat-label">Delivered Orders</div>
            </div>
        </div>

        <div class="filter-section">
            <h3>Filter by Status</h3>
            <div class="filter-buttons">
                <a href="?status=all" class="filter-btn <?php if($status_filter==='all') echo 'active'; ?>">
                    <i class="fas fa-layer-group"></i>
                    All Orders
                </a>
                <a href="?status=pending" class="filter-btn <?php if($status_filter==='pending') echo 'active'; ?>">
                    <i class="fas fa-clock"></i>
                    Pending
                </a>
                <a href="?status=approved" class="filter-btn <?php if($status_filter==='approved') echo 'active'; ?>">
                    <i class="fas fa-check-circle"></i>
                    Approved
                </a>
                <a href="?status=delivered" class="filter-btn <?php if($status_filter==='delivered') echo 'active'; ?>">
                    <i class="fas fa-shipping-fast"></i>
                    Delivered
                </a>
            </div>
        </div>

        <div class="orders-container">
            <?php if($result->num_rows > 0): ?>
                <?php 
                // Reset pointer for second iteration
                $result->data_seek(0);
                while($row = $result->fetch_assoc()): 
                    $product = getProductDetails($row['product_id']);
                ?>
                <div class="order-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['img']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-overlay">
                            #ORD<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        
                        <div class="order-details">
                            <div class="detail-item">
                                <span class="detail-label">
                                    <i class="fas fa-cube"></i>
                                    Quantity
                                </span>
                                <span class="detail-value"><?php echo $row['quantity']; ?> items</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">
                                    <i class="fas fa-tag"></i>
                                    Unit Price
                                </span>
                                <span class="detail-value">$<?php echo number_format($product['price']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">
                                    <i class="fas fa-calendar"></i>
                                    Ordered On
                                </span>
                                <span class="detail-value"><?php echo date('M d, Y', strtotime($row['order_date'] ?? 'now')); ?></span>
                            </div>
                        </div>
                        
                        <div class="total-price">
                            $<?php echo number_format($product['price'] * $row['quantity']); ?>
                        </div>
                        
                        <div class="status-container">
                            <span class="status <?php echo $row['status']; ?>">
                                <i class="fas fa-<?php 
                                    switch($row['status']) {
                                        case 'pending': echo 'clock'; break;
                                        case 'approved': echo 'check-circle'; break;
                                        case 'delivered': echo 'shipping-fast'; break;
                                        default: echo 'circle';
                                    }
                                ?>"></i>
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                            <span class="order-date">
                                <i class="far fa-calendar"></i>
                                <?php echo date('Y-m-d', strtotime($row['order_date'] ?? 'now')); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-orders">
                    <i class="fas fa-box-open"></i>
                    <h3>No Orders Found</h3>
                    <p><?php echo $status_filter === 'all' ? 'You haven\'t placed any orders yet.' : 'No ' . $status_filter . ' orders found.'; ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="back-to-shop">
            <a href="Dashboard.php" class="shop-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>
    </div>

    <script>
        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.order-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });

            // Add active state to filter buttons
            const filterButtons = document.querySelectorAll('.filter-btn');
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });

        // Add CSS for fade-in animation
        const style = document.createElement('style');
        style.textContent = `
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
            .order-card {
                animation: fadeIn 0.5s ease forwards;
                opacity: 0;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>