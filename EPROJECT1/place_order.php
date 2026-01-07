<?php

include "db.php";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

// Check if product ID is provided
if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit;
}

$product_id = $_GET['id'];

// Product details function - Updated with more products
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

$product = getProductDetails($product_id);
$user_email = $_SESSION['email'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['email'];
    $quantity = (int)$_POST['quantity'];
    $payment_method = $_POST['payment_method'];

    if ($quantity < 1) $quantity = 1;

    $status = 'pending';
    $payment_status = 'pending';
    $total_amount = $product['price'] * $quantity;

    // Apply 5% discount for advance payment
    if ($payment_method === 'advance') {
        $total_amount = $total_amount * 0.95; // 5% discount
    }

    $stmt = $conn->prepare(
        "INSERT INTO orders 
        (product_id, user_email, quantity, status, payment_method, payment_status)
        VALUES (?, ?, ?, ?, ?, ?)"
    );
    
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }
    
    $stmt->bind_param(
        "isiiss",
        $product_id,
        $email,
        $quantity,
        $status,
        $payment_method,
        $payment_status
    );
    
    if ($stmt->execute()) {
        $_SESSION['order_success'] = "Order placed successfully! Order ID: " . $conn->insert_id;
        header("Location: myorders.php");
        exit;
    } else {
        $error = "Failed to place order. Please try again.";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - <?php echo htmlspecialchars($product['name']); ?> | Stationary World</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --navy: #0d1a33;
            --skyblue: #00bfff;
            --skyblue-dark: #0099cc;
            --white: #FFFFFF;
            --black: #212121;
            --gray-light: #F5F5F5;
            --gray-medium: #E0E0E0;
            --gray-dark: #757575;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --radius: 10px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: var(--black);
            min-height: 100vh;
            display: flex;
        }

        /* ===== HEADER ===== */
        .header {
            background-color: var(--navy);
            padding: 15px 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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
            color: var(--skyblue);
            font-size: 26px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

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

        .user-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--skyblue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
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
        }

        .sidebar.active {
            right: 0;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: var(--navy);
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
        }

        .sidebar-profile {
            text-align: center;
            padding: 30px 20px;
            border-bottom: 1px solid var(--gray-medium);
        }

        .sidebar-profile i {
            font-size: 60px;
            color: var(--skyblue);
            margin-bottom: 15px;
        }

        .sidebar-profile h3 {
            font-size: 18px;
            color: var(--navy);
            margin-bottom: 5px;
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
            background-color: var(--gray-light);
            color: var(--skyblue);
            border-left-color: var(--skyblue);
        }

        .sidebar-menu li form button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            color: #ff4444;
            font-weight: 500;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-top: 80px;
            padding: 30px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            width: 100%;
        }

        .page-title {
            color: var(--navy);
            font-size: 32px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            color: var(--skyblue);
        }

        /* Navigation Buttons */
        .nav-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background-color: var(--skyblue);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--skyblue-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            background-color: transparent;
            color: var(--skyblue);
            border: 2px solid var(--skyblue);
        }

        .btn-outline:hover {
            background-color: rgba(0, 191, 255, 0.1);
        }

        /* Error Message */
        .error-message {
            background-color: rgba(220, 53, 69, 0.1);
            border-left: 4px solid #dc3545;
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .error-message i {
            color: #dc3545;
            font-size: 20px;
        }

        /* Order Container */
        .order-container {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .order-header {
            background: linear-gradient(to right, var(--navy), var(--skyblue));
            color: white;
            padding: 25px 30px;
        }

        .order-header h3 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .order-body {
            padding: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        @media (max-width: 768px) {
            .order-body {
                grid-template-columns: 1fr;
            }
        }

        .product-info {
            display: flex;
            flex-direction: column;
        }

        .product-image {
            width: 100%;
            height: 280px;
            border-radius: var(--radius);
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid var(--gray-medium);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--gray-light);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 15px;
        }

        .product-details h4 {
            font-size: 24px;
            margin-bottom: 10px;
            color: var(--navy);
        }

        .product-id {
            background-color: var(--gray-light);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 15px;
            font-weight: 600;
            color: var(--navy);
        }

        .price {
            font-size: 32px;
            font-weight: 700;
            color: var(--skyblue);
            margin: 15px 0;
        }

        .product-description {
            color: var(--gray-dark);
            line-height: 1.6;
            margin-top: 10px;
        }

        /* Order Form */
        .order-form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid var(--gray-medium);
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--skyblue);
            box-shadow: 0 0 0 3px rgba(0, 191, 255, 0.2);
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 10px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 1px solid var(--gray-medium);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-option:hover {
            border-color: var(--skyblue);
            background-color: rgba(0, 191, 255, 0.05);
        }

        .payment-option.selected {
            border-color: var(--skyblue);
            background-color: rgba(0, 191, 255, 0.08);
        }

        .payment-option input {
            margin-right: 12px;
        }

        .payment-icon {
            margin-right: 12px;
            color: var(--skyblue);
            font-size: 20px;
        }

        .order-summary {
            background-color: var(--gray-light);
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed var(--gray-medium);
        }

        .summary-row.total {
            font-weight: 700;
            font-size: 18px;
            border-bottom: none;
            color: var(--skyblue);
            margin-top: 10px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-medium);
        }

        .btn-submit {
            background: linear-gradient(to right, var(--navy), var(--skyblue));
            color: white;
            border: none;
            padding: 16px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 191, 255, 0.3);
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-medium);
            color: var(--gray-dark);
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .page-title {
                font-size: 24px;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .header {
                padding: 10px;
            }
            
            .logo {
                font-size: 18px;
            }
            
            .main-content {
                margin-top: 70px;
            }
        }
    </style>
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="header">
    <a href="home.php" class="logo">
        <i class="fas fa-pencil-alt"></i>
        <span>Stationary World</span>
    </a>

    <div class="header-right">
        <div class="user-profile" id="userProfile">
            <div class="user-icon">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-name"><?php echo htmlspecialchars(explode('@', $user_email)[0]); ?></div>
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
        <h3><?php echo htmlspecialchars(explode('@', $user_email)[0]); ?></h3>
        <p><?php echo htmlspecialchars($user_email); ?></p>
    </div>

    <ul class="sidebar-menu">
        <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href ="dashboard_product.php"><i class="fas fa-box"></i> Products</a></li>
        <li><a href="my_orders.php"><i class="fas fa-clipboard-list"></i> My Orders</a></li>
        <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li>
            <form method="POST" action="logout.php">
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </li>
    </ul>
</div>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">
    <h1 class="page-title">
        <i class="fas fa-cart-plus"></i> Place Order
    </h1>
    
    <!-- Navigation Buttons -->
    <div class="nav-buttons">
        <a href="home.php" class="btn btn-outline">
            <i class="fas fa-home"></i> Back to Home
        </a>
        <a href ="dashboard_product.php" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
        <a href="my_orders.php" class="btn btn-primary">
            <i class="fas fa-clipboard-list"></i> View My Orders
        </a>
    </div>

    <?php if (isset($error)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <div><?php echo htmlspecialchars($error); ?></div>
        </div>
    <?php endif; ?>

    <div class="order-container">
        <div class="order-header">
            <h3><i class="fas fa-shopping-bag"></i> Order Details</h3>
            <p>Complete your purchase by filling the form below</p>
        </div>
        
        <form action="place_order.php?id=<?php echo htmlspecialchars($product_id); ?>" method="POST" id="orderForm">
            <div class="order-body">
                <div class="product-info">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['img']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             id="productImage"
                             onerror="this.src='images/default.jpg'">
                    </div>
                    
                    <div class="product-details">
                        <div class="product-id">
                            Product ID: <strong><?php echo htmlspecialchars($product_id); ?></strong>
                        </div>
                        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                        <div class="price">Rs. <?php echo number_format($product['price']); ?></div>
                    </div>
                </div>
                
                <div class="order-form">
                    <div class="form-group">
                        <label for="quantity">
                            <i class="fas fa-boxes"></i> Quantity
                        </label>
                        <input type="number" 
                               id="quantity" 
                               name="quantity" 
                               min="1" 
                               value="1" 
                               class="form-control" 
                               required>
                        <small style="color: var(--gray-dark); display: block; margin-top: 5px;">
                            Enter the number of items you want to order
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <i class="fas fa-credit-card"></i> Payment Method
                        </label>
                        <div class="payment-methods">
                            <div class="payment-option" id="codOption">
                                <input type="radio" id="cod" name="payment_method" value="cod" checked>
                                <i class="fas fa-money-bill-wave payment-icon"></i>
                                <div>
                                    <strong>Cash on Delivery</strong>
                                    <p style="font-size: 14px; color: var(--gray-dark); margin-top: 5px;">
                                        Pay when you receive the product
                                    </p>
                                </div>
                            </div>
                            
                            <div class="payment-option" id="advanceOption">
                                <input type="radio" id="advance" name="payment_method" value="advance">
                                <i class="fas fa-credit-card payment-icon"></i>
                                <div>
                                    <strong>Advance Payment</strong>
                                    <p style="font-size: 14px; color: var(--gray-dark); margin-top: 5px;">
                                        Pay now and get 5% discount
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-summary">
                        <h4><i class="fas fa-receipt"></i> Order Summary</h4>
                        <div class="summary-row">
                            <span>Unit Price:</span>
                            <span id="unitPrice">Rs. <?php echo number_format($product['price']); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Quantity:</span>
                            <span id="quantityDisplay">1</span>
                        </div>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span id="subtotal">Rs. <?php echo number_format($product['price']); ?></span>
                        </div>
                        <div class="summary-row" id="discountRow" style="display: none;">
                            <span>Discount (5%):</span>
                            <span id="discount">Rs. 0</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total Amount:</span>
                            <span id="totalAmount">Rs. <?php echo number_format($product['price']); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check-circle"></i> Confirm Order
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <div class="footer">
        <p><i class="fas fa-shield-alt"></i> Your payment information is secure and encrypted</p>
    </div>
</div>

<!-- ================= JAVASCRIPT ================= -->
<script>
// Sidebar functionality
const userProfile = document.getElementById("userProfile");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("sidebarOverlay");
const closeBtn = document.getElementById("closeSidebar");

if(userProfile){
    userProfile.onclick = () => {
        sidebar.classList.add("active");
        overlay.style.display = "block";
    };
}

overlay.onclick = closeBtn.onclick = () => {
    sidebar.classList.remove("active");
    overlay.style.display = "none";
};

// Close sidebar with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        sidebar.classList.remove("active");
        overlay.style.display = "none";
    }
});

// Calculate order summary
const unitPrice = <?php echo $product['price']; ?>;
const quantityInput = document.getElementById('quantity');
const quantityDisplay = document.getElementById('quantityDisplay');
const subtotalElement = document.getElementById('subtotal');
const discountRow = document.getElementById('discountRow');
const discountElement = document.getElementById('discount');
const totalAmountElement = document.getElementById('totalAmount');
const codOption = document.getElementById('codOption');
const advanceOption = document.getElementById('advanceOption');
const codRadio = document.getElementById('cod');
const advanceRadio = document.getElementById('advance');

function calculateOrder() {
    const quantity = parseInt(quantityInput.value) || 1;
    if (quantity < 1) {
        quantityInput.value = 1;
        return calculateOrder();
    }
    
    quantityDisplay.textContent = quantity;
    
    const subtotal = unitPrice * quantity;
    subtotalElement.textContent = 'Rs. ' + subtotal.toLocaleString();
    
    let discount = 0;
    let total = subtotal;
    
    // Apply 5% discount for advance payment
    if (advanceRadio.checked) {
        discount = subtotal * 0.05;
        discountRow.style.display = 'flex';
        discountElement.textContent = 'Rs. ' + Math.round(discount).toLocaleString();
        total = subtotal - discount;
    } else {
        discountRow.style.display = 'none';
    }
    
    totalAmountElement.textContent = 'Rs. ' + Math.round(total).toLocaleString();
}

// Update order summary when quantity changes
quantityInput.addEventListener('input', calculateOrder);
quantityInput.addEventListener('change', calculateOrder);

// Payment method selection
codOption.addEventListener('click', function() {
    codRadio.checked = true;
    codOption.classList.add('selected');
    advanceOption.classList.remove('selected');
    calculateOrder();
});

advanceOption.addEventListener('click', function() {
    advanceRadio.checked = true;
    advanceOption.classList.add('selected');
    codOption.classList.remove('selected');
    calculateOrder();
});

// Initialize selection
codOption.classList.add('selected');

// Form submission validation
document.getElementById('orderForm').addEventListener('submit', function(e) {
    const quantity = parseInt(quantityInput.value);
    
    if (quantity < 1) {
        e.preventDefault();
        alert('Quantity must be at least 1');
        quantityInput.focus();
        return;
    }
    
    // Show loading state
    const submitBtn = document.querySelector('.btn-submit');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Order...';
    submitBtn.disabled = true;
});

// Initialize calculation
calculateOrder();
</script>

</body>
</html>