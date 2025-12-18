<?php
session_start();
require_once 'inc/config.php';
require_once 'inc/functions.php';

// Get order ID from either session or URL parameter
$order_id = null;
if (isset($_GET['order_id']) && is_numeric($_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
} elseif (isset($_SESSION['order_confirmation']['order_id'])) {
    $order_id = (int)$_SESSION['order_confirmation']['order_id'];
}

// Redirect if no order ID
if (!$order_id) {
    header('Location: index.php');
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'order_confirmation.php?order_id=' . $order_id;
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get order details
$stmt = $pdo->prepare('
    SELECT o.*, 
           a.recipient_name, a.phone, a.address, a.city, a.province, a.postal_code,
           COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN addresses a ON a.user_id = o.user_id 
    WHERE o.id = :order_id AND o.user_id = :user_id
    GROUP BY o.id
');

$stmt->execute([
    ':order_id' => $order_id,
    ':user_id' => $user_id
]);

$order = $stmt->fetch();

if (!$order) {
    // If order not found, redirect
    header('Location: account.php');
    exit;
}

// Get order items
$stmt = $pdo->prepare('
    SELECT oi.*, p.slug, p.image 
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = :order_id
');
$stmt->execute([':order_id' => $order['id']]);
$order_items = $stmt->fetchAll();

$page_title = "Order Confirmation - Aurelia Thriftique";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmation - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .order-confirmation-page {
            min-height: 100vh;
            padding: 40px 20px 120px;
            background-color: #f8f9fa;
        }
        
        .confirmation-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .success-icon {
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: visible;
        }
        
        .card-header {
            background: var(--primary-pink);
            border: none;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
        
        .card-header h5 {
            color: var(--text-dark);
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }
        
        .card-body {
            padding: 20px;
            padding-bottom: 20px;
            min-height: auto;
            overflow: visible;
            height: auto;
        }
        
        .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .card h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .card p {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .card address {
            font-size: 14px;
            margin-bottom: 0;
            line-height: 1.5;
            color: var(--text-dark);
        }
        
        .card .badge {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 12px;
        }
        
        .card ul {
            font-size: 13px;
            padding-left: 0;
            list-style: none;
        }
        
        .card ul li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
        }
        
        .card ul li i {
            color: var(--accent-pink);
            margin-right: 12px;
            margin-top: 2px;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .card ul li span {
            flex: 1;
            line-height: 1.5;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .info-label {
            color: var(--text-light);
            font-weight: 400;
            display: flex;
            align-items: center;
        }
        
        .info-value {
            color: var(--text-dark);
            font-weight: 500;
            text-align: right;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: visible;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card-body {
            padding: 20px;
            padding-bottom: 20px;
            min-height: auto;
            overflow: visible;
            height: auto;
        }
        
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .bg-info {
            background-color: var(--accent-pink) !important;
        }
        
        .btn-primary {
            background-color: var(--accent-pink);
            border-color: var(--accent-pink);
            color: white;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-pink);
            border-color: var(--secondary-pink);
            transform: translateY(-2px);
        }
        
        .btn-outline-primary {
            color: var(--accent-pink);
            border-color: var(--accent-pink);
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--accent-pink);
            color: white;
            transform: translateY(-2px);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .img-thumbnail {
            border: none;
            border-radius: 10px;
        }
        
        @media (max-width: 768px) {
            .order-confirmation-page {
                padding: 20px 10px 60px;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="order-confirmation-page">
        <div class="confirmation-container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="mb-4">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999" stroke="#4CAF50" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M22 4L12 14.01L9 11.01" stroke="#4CAF50" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h1 class="mb-3">Thank You for Your Order!</h1>
                        <p class="lead text-muted">Your order has been placed successfully.</p>
                        <p class="text-muted mb-0">Order #<?php echo htmlspecialchars($order['order_number']); ?></p>
                        <p class="text-muted">Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                    </div>
                    
                    <div class="row mb-5">
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Order Summary</h5>
                                    <div class="info-row">
                                        <span class="info-label">Status:</span>
                                        <span class="badge bg-info"><?php echo ucfirst($order['status']); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Items:</span>
                                        <span class="info-value"><?php echo count($order_items); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Total Amount:</span>
                                        <span class="info-value">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Payment Method:</span>
                                        <span class="info-value">
                                            <?php 
                                            $payment_methods = [
                                                'bank_transfer' => 'Bank Transfer',
                                                'credit_card' => 'Credit/Debit Card',
                                                'cod' => 'Cash on Delivery'
                                            ];
                                            echo $payment_methods[$order['payment_method']] ?? ucfirst(str_replace('_', ' ', $order['payment_method']));
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Shipping Address</h5>
                                    <address class="mb-0">
                                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                                    </address>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">What's Next?</h5>
                                    <ul>
                                        <li>
                                            <i class="fas fa-envelope"></i>
                                            <span>You'll receive an order confirmation email shortly.</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-box"></i>
                                            <span>Your order will be processed and shipped within 1-2 business days.</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-question-circle"></i>
                                            <span>Need help? <a href="contact.php">Contact us</a></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Order Items (<?php echo count($order_items); ?>)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($order_items as $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php if (!empty($item['image'])): ?>
                                                            <img src="public/assets/images/<?php echo htmlspecialchars($item['image']); ?>" 
                                                                 alt="<?php echo htmlspecialchars($item['product_title']); ?>" 
                                                                 class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                        <?php endif; ?>
                                                        <div>
                                                            <h6 class="mb-1">
                                                                <?php echo htmlspecialchars($item['product_title']); ?>
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td class="text-end">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        
                                        <tr class="table-light">
                                            <td colspan="3" class="text-end fw-bold">Subtotal</td>
                                            <td class="text-end fw-bold">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <tr class="table-light">
                                            <td colspan="3" class="text-end fw-bold">Shipping</td>
                                            <td class="text-end fw-bold">Free</td>
                                        </tr>
                                        <tr class="table-light">
                                            <td colspan="3" class="text-end fw-bold">Total</td>
                                            <td class="text-end fw-bold">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="catalog.php" class="btn btn-outline-primary">
                            <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                        </a>
                        <a href="my_orders.php" class="btn btn-primary">
                            View All Orders <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
