<?php
require_once __DIR__ . '/inc/functions.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_items = getCartItems($user_id);
$total = 0;

// Calculate total
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get user addresses
$addresses = [];
try {
    $stmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = :user_id ORDER BY is_default DESC, id DESC');
    $stmt->execute([':user_id' => $user_id]);
    $addresses = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error loading addresses: " . $e->getMessage();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($cart_items)) {
        $error = "Your cart is empty. Please add items before checking out.";
    } else if (empty($_POST['address_id'])) {
        $error = "Please select a shipping address.";
    } else if (empty($_POST['payment_method'])) {
        $error = "Please select a payment method.";
    } else {
        // All validations passed, redirect to process order
        $_SESSION['checkout_data'] = [
            'address_id' => $_POST['address_id'],
            'payment_method' => $_POST['payment_method'],
            'notes' => $_POST['notes'] ?? ''
        ];
        header('Location: process_order.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <link rel="stylesheet" href="public/assets/css/checkout.css">
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="checkout-page">
        <div class="checkout-container">
            <div class="checkout-header">
                <h1>Checkout</h1>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (empty($cart_items)): ?>
                <div class="alert alert-info">
                    Your cart is empty. <a href="catalog.php">Continue shopping</a>
                </div>
            <?php else: ?>
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Shipping Address</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="checkout.php">
                                    <?php if (empty($addresses)): ?>
                                        <div class="alert alert-warning">
                                            No addresses found. <a href="addresses.php">Add an address</a>
                                        </div>
                                    <?php else: ?>
                                        <div class="address-selection-container">
                                            <div class="list-group mb-3" style="max-height: 300px; overflow-y: auto;">
                                                <?php foreach ($addresses as $address): ?>
                                                    <label class="list-group-item">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="address_id" 
                                                                   value="<?php echo $address['id']; ?>" 
                                                                   <?php echo $address['is_default'] ? 'checked' : ''; ?>>
                                                            <div class="ms-2">
                                                                <h6 class="mb-1"><?php echo htmlspecialchars($address['label']); ?></h6>
                                                                <p class="mb-1"><?php echo htmlspecialchars($address['recipient_name']); ?></p>
                                                                <p class="mb-1"><?php echo htmlspecialchars($address['phone']); ?></p>
                                                                <p class="mb-1"><?php echo nl2br(htmlspecialchars($address['address'])); ?></p>
                                                                <p class="mb-0">
                                                                    <?php echo htmlspecialchars($address['city'] . ', ' . $address['province'] . ' ' . $address['postal_code']); ?>
                                                                    <?php if ($address['is_default']): ?>
                                                                        <span class="badge bg-primary">Default</span>
                                                                    <?php endif; ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <a href="checkout_address.php" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-plus"></i> Add New Address
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <label for="payment_method" class="form-label">Payment Method</label>
                                        <select class="form-select" id="payment_method" name="payment_method" required>
                                            <option value="">Select Payment Method</option>
                                            <option value="bank_transfer">Bank Transfer</option>
                                            <option value="credit_card">Credit/Debit Card</option>
                                            <option value="cod">Cash on Delivery</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="notes" class="form-label">Order Notes (Optional)</label>
                                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                                  placeholder="Notes about your order, e.g., special delivery instructions"></textarea>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <a href="cart.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left"></i> Back to Cart
                                        </a>
                                        <button type="submit" class="btn btn-primary" <?php echo empty($addresses) ? 'disabled' : ''; ?>>
                                            Place Order <i class="fas fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    <?php foreach ($cart_items as $item): ?>
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img src="public/assets/images/<?php echo htmlspecialchars($item['image']); ?>" 
                                                             alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                                             class="img-thumbnail me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                    <?php endif; ?>
                                                    <div>
                                                        <h6 class="mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
                                                        <small class="text-muted">
                                                            <?php echo $item['quantity']; ?> × Rp <?php echo number_format($item['price'], 0, ',', '.'); ?>
                                                            <?php if (!empty($item['size'])): ?>
                                                                | Size: <?php echo htmlspecialchars($item['size']); ?>
                                                            <?php endif; ?>
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="text-end">
                                                    Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <div class="list-group-item px-0">
                                        <div class="d-flex justify-content-between">
                                            <span>Subtotal</span>
                                            <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Shipping</span>
                                            <span>Free</span>
                                        </div>
                                        <div class="d-flex justify-content-between fw-bold mt-2">
                                            <span>Total</span>
                                            <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
