<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Aurélia Thriftique</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="public/assets/images/favicon.png">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="public/assets/css/styles.css">
    
    <!-- Enhanced Styles -->
    <link rel="stylesheet" href="public/assets/css/enhancements.css">
    
    <!-- Page-specific CSS -->
    <?php if (basename($_SERVER['PHP_SELF']) == 'cart.php'): ?>
        <link rel="stylesheet" href="public/assets/css/cart.css">
    <?php elseif (basename($_SERVER['PHP_SELF']) == 'product.php'): ?>
        <link rel="stylesheet" href="public/assets/css/product-detail-pink.css">
    <?php endif; ?>
    
    <!-- Custom CSS for this page -->
    <?php if (isset($custom_css)): ?>
        <style><?php echo $custom_css; ?></style>
    <?php endif; ?>
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <img src="public/assets/images/logo.png" alt="Aurélia Thriftique Logo" class="logo-img">
                    Aurélia Thriftique
                </a>
                
                <nav class="main-nav">
                    <a href="catalog.php" <?php echo basename($_SERVER['PHP_SELF']) == 'catalog.php' ? 'class="active"' : ''; ?>>CATALOG</a>
                    <a href="about.php" <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'class="active"' : ''; ?>>ABOUT</a>
                    <a href="collections.php" <?php echo basename($_SERVER['PHP_SELF']) == 'collections.php' ? 'class="active"' : ''; ?>>COLLECTIONS</a>
                </nav>
                
                <div class="header-actions">
                    <div class="search-bar">
                        <form action="search.php" method="GET" class="search-form">
                            <input type="text" name="q" placeholder="Search" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                            <button type="submit" class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="header-icons">
                        <a href="cart.php" title="Cart" class="position-relative">
                            <i class="fas fa-shopping-bag"></i>
                            <?php 
                            $cart_count = 0;
                            if (isset($_SESSION['user_id'])) {
                                $cart_count = getCartCount($_SESSION['user_id']);
                            } elseif (isset($_SESSION['cart'])) {
                                $cart_count = count($_SESSION['cart']);
                            }
                            if ($cart_count > 0): ?>
                                <span class="cart-count"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="account.php" title="Account">
                            <i class="far fa-user"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
