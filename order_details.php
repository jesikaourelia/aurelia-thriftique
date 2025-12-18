<?php
session_start();
require_once 'inc/config.php';
require_once 'inc/functions.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'my_orders.php';
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get order details
$stmt = $pdo->prepare('
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o
    WHERE o.id = :order_id AND o.user_id = :user_id
    LIMIT 1
');

$stmt->execute([
    ':order_id' => $order_id,
    ':user_id' => $user_id
]);

$order = $stmt->fetch();

// If order not found or doesn't belong to user, redirect
if (!$order) {
    header('Location: my_orders.php');
    exit;
}

// Get order items
$stmt = $pdo->prepare('
    SELECT oi.*, p.slug, p.image 
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = :order_id
');
$stmt->execute([':order_id' => $order_id]);
$order_items = $stmt->fetchAll();

// Parse shipping address
$shipping_lines = explode("\n", $order['shipping_address']);
$recipient_name = isset($shipping_lines[0]) ? $shipping_lines[0] : '';
$phone = isset($shipping_lines[1]) ? $shipping_lines[1] : '';
$address = isset($shipping_lines[2]) ? $shipping_lines[2] : '';
$city_province_postal = isset($shipping_lines[3]) ? $shipping_lines[3] : '';

// Status badge class
$status_class = '';
$status_icon = '';
$status_message = '';
switch (strtolower($order['status'])) {
    case 'pending':
        $status_class = 'bg-warning';
        $status_icon = 'clock';
        $status_message = 'Your order is being processed.';
        break;
    case 'processing':
        $status_class = 'bg-info';
        $status_icon = 'sync-alt';
        $status_message = 'Your order is being prepared for shipment.';
        break;
    case 'shipped':
        $status_class = 'bg-primary';
        $status_icon = 'shipping-fast';
        $status_message = 'Your order is on the way!';
        break;
    case 'delivered':
        $status_class = 'bg-success';
        $status_icon = 'check-circle';
        $status_message = 'Your order has been delivered.';
        break;
    case 'cancelled':
        $status_class = 'bg-danger';
        $status_icon = 'times-circle';
        $status_message = 'Your order has been cancelled.';
        break;
    default:
        $status_class = 'bg-secondary';
        $status_icon = 'info-circle';
        $status_message = 'We\'ve received your order.';
}

$page_title = "Order #" . htmlspecialchars($order['order_number']) . " - Aurelia Thriftique";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Details - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <style>
        .order-details-page {
            min-height: 100vh;
            padding: 40px 20px 120px;
            background-color: #f8f9fa;
        }
        
        .details-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .success-section {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .success-icon {
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        /* Scoped button styles */
        .order-details-page .btn-primary {
            background-color: var(--accent-pink);
            border-color: var(--accent-pink);
            color: white;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .order-details-page .btn-primary:hover {
            background-color: var(--secondary-pink);
            border-color: var(--secondary-pink);
            transform: translateY(-2px);
        }
        
        .order-details-page .btn-outline-primary {
            color: var(--accent-pink);
            border-color: var(--accent-pink);
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .order-details-page .btn-outline-primary:hover {
            background-color: var(--accent-pink);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Scoped card styles */
        .order-details-page .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: visible;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 100%;
            min-height: fit-content;
            height: auto;
        }
        
        .order-details-page .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .order-details-page .card-header {
            background: var(--primary-pink);
            border: none;
            border-radius: 15px 15px 0 0;
            padding: 20px;
            min-height: fit-content;
            height: auto;
        }
        
        .order-details-page .card-header h5 {
            color: var(--text-dark);
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }
        
        .order-details-page .card-body {
            padding: 20px;
            padding-bottom: 20px;
            min-height: fit-content;
            overflow: visible;
            height: auto;
            display: flex;
            flex-direction: column;
        }
        
        .order-details-page .card-body address {
            margin-top: 0;
        }
        
        .order-details-page .card-body ul {
            margin-top: 0;
            padding-top: 0;
        }
        
        .order-details-page .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .order-details-page .card h5 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .order-details-page .card p {
            margin-bottom: 10px;
            font-size: 15px;
            line-height: 1.5;
        }
        
        .order-details-page .card address {
            font-size: 15px;
            margin-bottom: 0;
            line-height: 1.5;
            color: var(--text-dark);
        }
        
        .order-details-page .card .badge {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 12px;
        }
        
        .order-details-page .card ul {
            font-size: 14px;
            padding-left: 0;
            list-style: none;
        }
        
        .order-details-page .card ul li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
        }
        
        .order-details-page .card ul li i {
            color: var(--accent-pink);
            margin-right: 12px;
            margin-top: 2px;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .order-details-page .card ul li span {
            flex: 1;
            line-height: 1.5;
        }
        
        .order-details-page .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 15px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .order-details-page .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .order-details-page .info-label {
            color: var(--text-light);
            font-weight: 400;
            display: flex;
            align-items: center;
            font-size: 15px;
        }
        
        .order-details-page .info-value {
            color: var(--text-dark);
            font-weight: 500;
            text-align: right;
            font-size: 15px;
        }
        
        .order-details-page .table {
            margin-bottom: 0;
        }
        
        .order-details-page .table th {
            border-top: none;
            font-weight: 600;
            color: var(--text-dark);
            background-color: #f8f9fa;
            font-size: 15px;
        }
        
        .order-details-page .table td {
            font-size: 15px;
        }
        
        .order-details-page .h3 {
            font-size: 24px;
        }
        
        .order-details-page .alert-heading {
            font-size: 18px;
        }
        
        .order-details-page .lead {
            font-size: 18px;
        }
        
        .order-details-page .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .order-details-page .img-thumbnail {
            border: none;
            border-radius: 10px;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .order-details-page {
                padding: 20px 10px 60px;
            }
            
            .order-details-page .card-body {
                padding: 15px;
            }
            
            .order-details-page .info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .order-details-page .info-value {
                text-align: left;
            }
        }
        
        @media (max-width: 768px) {
            .order-details-page {
                padding: 20px 10px 60px;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="order-details-page">
        <div class="details-container">
    <?php 
    // Show success section only if this is a newly placed order (check if coming from checkout)
    $is_new_order = isset($_SESSION['order_confirmation']['order_id']) && $_SESSION['order_confirmation']['order_id'] == $order_id;
    
    if ($is_new_order): 
        // Clear the session after showing
        unset($_SESSION['order_confirmation']);
    ?>
        <div class="success-section">
            <div class="mb-4">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                    <path d="M8 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 class="mb-3">Order Placed Successfully!</h2>
            <p class="lead text-muted mb-4">Your order has been placed successfully.</p>
            <p class="text-muted mb-4">Order #<?php echo htmlspecialchars($order['order_number']); ?></p>
            <p class="text-muted mb-4">Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="catalog.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                </a>
                <a href="account.php" class="btn btn-outline-primary">
                    <i class="fas fa-user me-2"></i> Back to Account
                </a>
            </div>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-12">
            <?php if (!$is_new_order): ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Order #<?php echo htmlspecialchars($order['order_number']); ?></h1>
                <a href="account.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Account
                </a>
            </div>
            <?php endif; ?>
            
            <div class="card mb-4">
                <div class="card-body">
                    <div class="alert alert-<?php echo str_replace('bg-', 'alert-', $status_class); ?> d-flex align-items-center" role="alert">
                        <i class="fas fa-<?php echo $status_icon; ?> fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading">Order <?php echo ucfirst($order['status']); ?></h5>
                            <p class="mb-0"><?php echo $status_message; ?></p>
                        </div>
                    </div>
                    
                    <div class="row mb-5">
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Order Summary</h5>
                                    <div class="info-row">
                                        <span class="info-label">Status:</span>
                                        <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($order['status']); ?></span>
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
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Order Items (<?php echo count($order_items); ?>)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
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
                                                                <a href="product.php?slug=<?php echo $item['slug']; ?>" class="text-dark">
                                                                    <?php echo htmlspecialchars($item['product_title']); ?>
                                                                </a>
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td class="text-end">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Subtotal</td>
                                            <td class="text-end fw-bold">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Shipping</td>
                                            <td class="text-end fw-bold">Free</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Total</td>
                                            <td class="text-end fw-bold">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($order['notes'])): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Order Notes</h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Shipping Address</h5>
                        </div>
                        <div class="card-body">
                            <h6><?php echo htmlspecialchars($recipient_name); ?></h6>
                            <p class="mb-2">
                                <?php echo nl2br(htmlspecialchars($address)); ?><br>
                                <?php echo htmlspecialchars($city_province_postal); ?><br>
                                <i class="fas fa-phone me-2"></i> <?php echo htmlspecialchars($phone); ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if ($order['status'] === 'pending' || $order['status'] === 'processing'): ?>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Cancel Order</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="cancel_order.php" onsubmit="return confirm('Are you sure you want to cancel this order?')">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="fas fa-times-circle me-2"></i> Cancel Order
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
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
