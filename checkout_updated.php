<?php
session_start();
require_once 'inc/config.php';
require_once 'inc/functions.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Dapatkan alamat pengguna
$addresses = getUserAddresses($user_id);

// Dapatkan item keranjang
$cartItems = getCartItems($user_id);

// Hitung total belanja
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Proses form checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi alamat
    if (empty($_POST['address_id'])) {
        $error = 'Please select a shipping address.';
    } else {
        // Simpan data checkout ke session
        $_SESSION['checkout_data'] = [
            'address_id' => $_POST['address_id'],
            'payment_method' => $_POST['payment_method'],
            'notes' => $_POST['notes'] ?? ''
        ];
        
        // Redirect ke halaman konfirmasi pembayaran
        header('Location: process_order.php');
        exit;
    }
}

// Set page title
$page_title = 'Checkout - Aurélia Thriftique';

// Include the new header
include 'public/partials/header_new.php';
?>

<div class="checkout-page py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h1 class="h4 mb-0">Checkout</h1>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="post" id="checkout-form">
                            <div class="mb-4">
                                <h2 class="h5 mb-3">Shipping Address</h2>
                                <?php if (empty($addresses)): ?>
                                    <div class="alert alert-warning">
                                        You don't have any saved addresses. Please add a shipping address to continue.
                                    </div>
                                    <a href="addresses.php?from=checkout" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i> Add New Address
                                    </a>
                                <?php else: ?>
                                    <div class="address-list">
                                        <?php foreach ($addresses as $address): ?>
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="radio" 
                                                       name="address_id" 
                                                       id="address-<?php echo $address['id']; ?>" 
                                                       value="<?php echo $address['id']; ?>" 
                                                       <?php echo (count($addresses) === 1) ? 'checked' : ''; ?>>
                                                <label class="form-check-label w-100" for="address-<?php echo $address['id']; ?>">
                                                    <div class="card border-0 shadow-sm">
                                                        <div class="card-body">
                                                            <h5 class="card-title"><?php echo htmlspecialchars($address['recipient_name']); ?></h5>
                                                            <p class="card-text mb-1"><?php echo nl2br(htmlspecialchars($address['address_line1'])); ?></p>
                                                            <?php if (!empty($address['address_line2'])): ?>
                                                                <p class="card-text mb-1"><?php echo htmlspecialchars($address['address_line2']); ?></p>
                                                            <?php endif; ?>
                                                            <p class="card-text mb-1">
                                                                <?php 
                                                                echo htmlspecialchars($address['city']) . ', ' . 
                                                                     htmlspecialchars($address['state']) . ' ' . 
                                                                     htmlspecialchars($address['postal_code']); 
                                                                ?>
                                                            </p>
                                                            <p class="card-text">
                                                                <i class="fas fa-phone-alt me-2"></i> 
                                                                <?php echo htmlspecialchars($address['phone']); ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                        <div class="text-end mb-4">
                                            <a href="addresses.php?from=checkout" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-plus"></i> Add New Address
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-4">
                                <h2 class="h5 mb-3">Payment Method</h2>
                                <div class="payment-methods">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                               id="bank_transfer" value="bank_transfer" checked>
                                        <label class="form-check-label w-100" for="bank_transfer">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-university fa-2x text-primary me-3"></i>
                                                        <div>
                                                            <h5 class="mb-1">Bank Transfer</h5>
                                                            <p class="mb-0 text-muted small">Transfer to one of our bank accounts</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                               id="credit_card" value="credit_card">
                                        <label class="form-check-label w-100" for="credit_card">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <i class="far fa-credit-card fa-2x text-primary me-3"></i>
                                                        <div>
                                                            <h5 class="mb-1">Credit/Debit Card</h5>
                                                            <p class="mb-0 text-muted small">Pay with your credit or debit card</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" 
                                               id="cod" value="cod">
                                        <label class="form-check-label w-100" for="cod">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-money-bill-wave fa-2x text-primary me-3"></i>
                                                        <div>
                                                            <h5 class="mb-1">Cash on Delivery</h5>
                                                            <p class="mb-0 text-muted small">Pay when you receive your order</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h2 class="h5 mb-3">Order Notes</h2>
                                <div class="form-floating">
                                    <textarea class="form-control" id="notes" name="notes" 
                                              placeholder="Notes about your order, e.g., special delivery instructions" 
                                              style="height: 100px"></textarea>
                                    <label for="notes">Notes about your order (optional)</label>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                <a href="cart.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Back to Cart
                                </a>
                                <button type="submit" class="btn btn-primary px-4" 
                                        <?php echo empty($addresses) ? 'disabled' : ''; ?>>
                                    Place Order <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 mb-0">Order Summary</h2>
                    </div>
                    <div class="card-body">
                        <div class="order-items mb-3">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3" style="width: 60px; height: 60px; overflow: hidden; border-radius: 8px;">
                                            <img src="public/assets/images/<?php echo htmlspecialchars($item['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
                                            <p class="text-muted small mb-0">
                                                <?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?>
                                            </p>
                                            <?php if (!empty($item['size'])): ?>
                                                <p class="text-muted small mb-0">Size: <?php echo htmlspecialchars($item['size']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="mb-0 fw-bold">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span class="text-success">Free</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold fs-5 mt-3 pt-2 border-top">
                                <span>Total</span>
                                <span>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="h6 mb-3">Secure Checkout</h3>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-lock text-success me-2"></i>
                            <span>Your information is secure</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-shield-alt text-primary me-2"></i>
                            <span>SSL encrypted connection</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-credit-card text-info me-2"></i>
                            <span>We don't store your payment details</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include the new footer
include 'public/partials/footer_new.php';
?>
