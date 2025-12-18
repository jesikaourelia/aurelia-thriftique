<?php
session_start();
require_once 'inc/config.php';
require_once 'inc/functions.php';

// Set page title
$page_title = 'Shopping Cart - Aurélia Thriftique';

// Check if user is logged in
$user_id = $_SESSION['user_id'] ?? null;

// Initialize cart items array
$cartItems = [];
$total = 0;
$itemCount = 0;

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update quantities
    if (isset($_POST['update'])) {
        if (isset($_POST['qty']) && is_array($_POST['qty'])) {
            foreach ($_POST['qty'] as $product_id => $quantity) {
                $product_id = (int)$product_id;
                $quantity = (int)$quantity;
                
                if ($quantity > 0) {
                    updateCartItemQuantity($user_id, $product_id, $quantity);
                } else {
                    removeFromCart($user_id, $product_id);
                }
            }
        }
        
        // Redirect to prevent form resubmission
        header('Location: cart.php');
        exit;
    }
    
    // Remove item
    if (isset($_POST['remove'])) {
        $product_id = (int)$_POST['remove'];
        removeFromCart($user_id, $product_id);
        
        // Redirect to prevent form resubmission
        header('Location: cart.php');
        exit;
    }
    
    // Clear cart
    if (isset($_POST['clear'])) {
        clearCart($user_id);
        
        // Redirect to prevent form resubmission
        header('Location: cart.php');
        exit;
    }
}

// Get cart items
if ($user_id) {
    // Get cart items from database for logged-in users
    $cartItems = getCartItems($user_id);
    
    // Calculate total and item count
    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
        $itemCount += $item['quantity'];
    }
} else {
    // For guests, you can implement session-based cart here if needed
    // This is a placeholder for guest cart functionality
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $product = getProductById($item['product_id']);
            if ($product) {
                $product['quantity'] = $item['quantity'];
                $product['product_size'] = $item['size'] ?? 'One Size';
                $product['subtotal'] = $product['price'] * $item['quantity'];
                $cartItems[] = $product;
                
                $total += $product['subtotal'];
                $itemCount += $item['quantity'];
            }
        }
    }
}

// Include the new header
include 'public/partials/header_new.php';
?>

<div class="cart-page">
    <?php if (empty($cartItems)): ?>
        <div class="empty-cart text-center py-5">
            <div class="empty-cart-icon mb-4">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h2>Your cart is empty</h2>
            <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="catalog.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                </a>
                <a href="collections.php" class="btn btn-outline-secondary">
                    <i class="fas fa-th-large me-2"></i> Browse Collections
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h1 class="h5 mb-0">Shopping Cart (<?php echo $itemCount; ?> <?php echo $itemCount === 1 ? 'item' : 'items'; ?>)</h1>
                        </div>
                        <div class="card-body p-0">
                            <form method="post" class="cart-form">
                                <div class="cart-items">
                                    <?php foreach ($cartItems as $item): ?>
                                        <div class="cart-item">
                                            <div class="item-image">
                                                <img src="public/assets/images/<?php echo htmlspecialchars($item['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['title']); ?>">
                                            </div>
                                            
                                            <div class="item-details">
                                                <h3 class="h6 mb-1">
                                                    <a href="product.php?slug=<?php echo $item['slug']; ?>" class="text-dark">
                                                        <?php echo htmlspecialchars($item['title']); ?>
                                                    </a>
                                                </h3>
                                                <p class="item-size text-muted small mb-2">
                                                    Size: <?php echo htmlspecialchars($item['size'] ?? $item['product_size'] ?? 'One Size'); ?>
                                                </p>
                                                <p class="item-price mb-0">
                                                    Rp <?php echo number_format($item['price'], 0, ',', '.'); ?>
                                                </p>
                                            </div>
                                            
                                            <div class="item-quantity">
                                                <input type="number" 
                                                       name="qty[<?php echo $item['product_id']; ?>]" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" 
                                                       max="99" 
                                                       class="form-control quantity-input"
                                                       onchange="this.form.submit()">
                                            </div>
                                            
                                            <div class="item-subtotal">
                                                <p class="mb-0 fw-bold">
                                                    Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                                                </p>
                                            </div>
                                            
                                            <div class="item-actions">
                                                <button type="submit" 
                                                        name="remove" 
                                                        value="<?php echo $item['product_id']; ?>" 
                                                        class="btn-remove" 
                                                        title="Remove item">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                    <a href="catalog.php" class="text-decoration-none">
                                        <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                                    </a>
                                    <div>
                                        <button type="submit" name="update" class="btn btn-outline-secondary btn-sm me-2">
                                            <i class="fas fa-sync-alt me-1"></i> Update Cart
                                        </button>
                                        <button type="submit" 
                                                name="clear" 
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to clear your cart?')">
                                            <i class="fas fa-trash-alt me-1"></i> Clear Cart
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h2 class="h5 mb-4">Order Summary</h2>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal (<?php echo $itemCount; ?> <?php echo $itemCount === 1 ? 'item' : 'items'; ?>)</span>
                                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Shipping</span>
                                <span class="text-success">Free</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total</strong>
                                <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                            </div>
                            <a href="checkout.php" class="btn btn-primary w-100 py-3">
                                Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h2 class="h5 mb-3">Secure Checkout</h2>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-lock text-success me-2"></i>
                                <span>Secure SSL Encryption</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-shield-alt text-primary me-2"></i>
                                <span>100% Secure Payment</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-undo text-info me-2"></i>
                                <span>Easy Returns & Exchanges</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h2 class="h5 mb-3">Need Help?</h2>
                            <p class="text-muted small mb-3">
                                Our customer service team is available to assist you with any questions about your order.
                            </p>
                            <a href="contact.php" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-headset me-2"></i> Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
// Include the new footer
include 'public/partials/footer_new.php';
?>
