<?php
require_once __DIR__ . '/inc/functions.php';
$slug = $_GET['slug'] ?? null;
$product = $slug ? getProductBySlug($slug) : null;
if (!$product) {
    header('Location: catalog.php');
    exit;
}


// Tambah ke keranjang dengan validasi login dan database
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        // Jika belum login, redirect ke halaman login dengan pesan
        $_SESSION['login_message'] = 'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang.';
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
    
    // User sudah login, lanjutkan proses add to cart ke database
    $user_id = $_SESSION['user_id'];
    $product_id = (int)$product['id'];
    $size = $_POST['size'] ?? 'One Size';
    
    if (addToCart($user_id, $product_id, 1, $size)) {
        header('Location: cart.php');
    } else {
        // Handle error - bisa redirect back dengan pesan error
        header('Location: ' . $_SERVER['REQUEST_URI'] . '?error=cart_failed');
    }
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo htmlspecialchars($product['title']); ?> - Aurélia</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="public/assets/css/styles.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="public/assets/css/header-styles.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="public/assets/css/product-detail-pink.css?v=<?php echo time(); ?>">
</head>
<body>
<?php include __DIR__.'/public/partials/header.php'; ?>


<main class="product-detail-page">
<div class="container">
    <div class="product-detail-container">
        <div class="product-image-section">
            <div class="main-image">
                <img src="public/assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>">
            </div>
        </div>
        
        <div class="product-info-section">
            <div class="product-breadcrumb">
                <a href="index.php">Beranda</a> / <a href="catalog.php">Katalog</a> / <span><?php echo htmlspecialchars($product['title']); ?></span>
            </div>
            
            <h1 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h1>
            
            <div class="product-price">
                <span class="current-price">Rp <?php echo number_format($product['price'],0,',','.'); ?></span>
            </div>
            
            <div class="product-description">
                <h3>Deskripsi Produk</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <form method="post" class="add-to-cart-form">
                <div class="product-options">
                    <div class="option-group">
                        <label for="size">Ukuran</label>
                        <div class="size-display">
                            <span class="size-value"><?php echo htmlspecialchars($product['size'] ?: 'One Size'); ?></span>
                        </div>
                        <input type="hidden" name="size" value="<?php echo htmlspecialchars($product['size'] ?: 'One Size'); ?>">
                    </div>
                </div>
                
                <div class="product-actions">
                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-cart">
                        <i class="fas fa-shopping-cart"></i>
                        Masukkan Keranjang
                    </button>
                </div>
            </form>
            
            <div class="product-meta">
                <div class="meta-item">
                    <i class="fas fa-truck"></i>
                    <span>Pengiriman 1-3 hari</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Garansi 7 hari</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-undo"></i>
                    <span>Gratis retur</span>
                </div>
            </div>
        </div>
    </div>
</div>
</main>


<?php include __DIR__.'/public/partials/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
<script src="public/assets/js/app.js"></script>
</body>
</html>