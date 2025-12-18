<?php
require_once __DIR__ . '/inc/functions.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_message'] = 'Silakan login terlebih dahulu untuk melihat keranjang belanja.';
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update quantities
    if (isset($_POST['update'])) {
        foreach($_POST['qty'] as $product_id => $qty) {
            $product_id = (int)$product_id;
            $qty = (int)$qty;
            updateCartItemQuantity($user_id, $product_id, $qty);
        }
        header('Location: cart.php');
        exit;
    }
    
    // Remove item
    if (isset($_POST['remove'])) {
        $product_id = (int)$_POST['remove'];
        removeFromCart($user_id, $product_id);
        header('Location: cart.php');
        exit;
    }
    
    // Clear cart
    if (isset($_POST['clear'])) {
        clearCart($user_id);
        header('Location: cart.php');
        exit;
    }
}

// Get cart items from database
$cartItems = getCartItems($user_id);
$total = 0;
$itemCount = 0;

foreach($cartItems as $item) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    $itemCount += $item['quantity'];
    
    // Add subtotal to item array for display
    $item['subtotal'] = $subtotal;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <style>
        .cart-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        
        .empty-cart {
            text-align: center;
            max-width: 500px;
        }
        
        .empty-cart-icon {
            position: relative;
            margin-bottom: 30px;
            display: inline-block;
        }
        
        .empty-cart-icon i {
            font-size: 120px;
            color: #FF9E9E;
            animation: bounce 2s infinite;
            display: block;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(255, 158, 158, 0.3);
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        
        .empty-cart h2 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .empty-cart p {
            font-size: 16px;
            color: var(--text-light);
            margin-bottom: 30px;
        }
        
        .empty-cart-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-primary {
            background-color: var(--accent-pink);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-pink);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: transparent;
            color: var(--text-dark);
            border: 2px solid var(--accent-pink);
        }
        
        .btn-secondary:hover {
            background-color: var(--accent-pink);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }
        
        /* Cart Container Styles */
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .cart-header h1 {
            font-size: 36px;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .cart-header p {
            color: var(--text-light);
            font-size: 16px;
        }
        
        .cart-form {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .cart-items {
            padding: 20px;
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto auto;
            gap: 20px;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-image img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .item-details h3 {
            font-size: 18px;
            color: var(--text-dark);
            margin-bottom: 5px;
        }
        
        .item-size {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 5px;
        }
        
        .item-price {
            font-size: 16px;
            font-weight: 600;
            color: var(--accent-pink);
            margin: 0;
        }
        
        .item-quantity .qty-input {
            width: 60px;
            text-align: center;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
        
        .item-quantity .qty-input:focus {
            outline: none;
        }
        
        .item-subtotal p {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
            min-width: 120px;
            text-align: right;
        }
        
        .btn-remove {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            padding: 8px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-remove:hover {
            background-color: #dc3545;
            color: white;
        }
        
        .cart-summary {
            background: var(--primary-pink);
            padding: 30px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 16px;
        }
        
        .summary-row.total {
            border-top: 2px solid var(--accent-pink);
            margin-top: 10px;
            padding-top: 20px;
            font-size: 20px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .cart-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .cart-actions .btn {
            flex: 1;
            min-width: 150px;
            justify-content: center;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 80px 1fr;
                gap: 15px;
            }
            
            .item-quantity,
            .item-subtotal,
            .item-actions {
                grid-column: 2;
                margin-top: 10px;
            }
            
            .item-subtotal {
                text-align: left;
            }
            
            .cart-actions {
                flex-direction: column;
            }
            
            .cart-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="cart-page">
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h2>Keranjang anda kosong</h2>
                <p>Belum ada produk yang ditambahkan ke keranjang belanja Anda</p>
                <div class="empty-cart-actions">
                    <a href="catalog.php" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i>
                        Mulai Belanja
                    </a>
                    <a href="collections.php" class="btn btn-secondary">
                        <i class="fas fa-th"></i>
                        Lihat Koleksi
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-header">
                    <h1>Keranjang Belanja</h1>
                    <p><?php echo $itemCount; ?> item</p>
                </div>
                
                <form method="post" class="cart-form">
                    <div class="cart-items">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="cart-item">
                                <div class="item-image">
                                    <img src="public/assets/images/<?php echo htmlspecialchars($item['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['title']); ?>">
                                </div>
                                
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                    <p class="item-size">Ukuran: <?php echo htmlspecialchars($item['size'] ?? $item['product_size'] ?? 'One Size'); ?></p>
                                    <p class="item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                                </div>
                                
                                <div class="item-quantity">
                                    <input type="number" name="qty[<?php echo $item['product_id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" min="1" max="99" class="qty-input" readonly>
                                </div>
                                
                                <div class="item-subtotal">
                                    <p>Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
                                </div>
                                
                                <div class="item-actions">
                                    <button type="submit" name="remove" value="<?php echo $item['product_id']; ?>" 
                                            class="btn-remove" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <div class="summary-content">
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Ongkos Kirim:</span>
                                <span>Gratis</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                        
                        <div class="summary-actions">
                            <div class="checkout-button-wrapper">
                                <a href="checkout.php" class="btn btn-primary">
                                    <i class="fas fa-shopping-bag me-2"></i> Lanjut ke Pembayaran
                                </a>
                            </div>
                            
                            <div class="cart-actions">
                                <button type="submit" name="clear" class="btn btn-danger" onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
                                    <i class="fas fa-trash"></i>
                                    Kosongkan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
