<?php
require_once __DIR__ . '/inc/functions.php';
$products = getProducts(12); // Get products for collections
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Collections - Aurélia Thriftique</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <link rel="stylesheet" href="public/assets/css/collections.css">
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="collections-page">
        <div class="collections-container">
            <!-- Sidebar Menu -->
            <aside class="collections-sidebar">
                <nav class="sidebar-nav">
                    <h3 class="sidebar-title">CATEGORIES</h3>
                    <ul class="category-list">
                        <li class="category-item active">
                            <a href="#" data-category="men">
                                <i class="fas fa-male"></i>
                                <span>MEN</span>
                            </a>
                        </li>
                        <li class="category-item">
                            <a href="#" data-category="women">
                                <i class="fas fa-female"></i>
                                <span>WOMEN</span>
                            </a>
                        </li>
                        <li class="category-item">
                            <a href="#" data-category="kids">
                                <i class="fas fa-child"></i>
                                <span>KIDS</span>
                            </a>
                        </li>
                        <li class="category-item view-all">
                            <a href="#" data-category="all">
                                <i class="fas fa-th"></i>
                                <span>VIEW ALL</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Main Content Area -->
            <section class="collections-content">
                <div class="collections-header">
                    <h1 class="collections-title">COLLECTIONS</h1>
                    <div class="collections-subtitle">Discover our curated fashion pieces</div>
                </div>

                <!-- Products Grid -->
                <div class="collections-grid">
                    <?php foreach($products as $p): ?>
                    <div class="collection-card" data-category="<?php echo htmlspecialchars($p['category'] ?? 'all'); ?>">
                        <a href="product.php?slug=<?php echo urlencode($p['slug']); ?>">
                            <div class="collection-card-img">
                                <img src="public/assets/images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
                            </div>
                            <div class="collection-card-body">
                                <h3><?php echo htmlspecialchars($p['title']); ?></h3>
                                <div class="price">RP <?php echo number_format($p['price'], 0, ',', '.'); ?></div>
                                <div class="collection-badge"><?php echo htmlspecialchars($p['category'] ?? 'New'); ?></div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Load More Button -->
                <div class="load-more-container">
                    <button class="btn-load-more">
                        <i class="fas fa-plus"></i>
                        Load More Products
                    </button>
                </div>
            </section>
        </div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="public/assets/js/app.js"></script>
    <script src="public/assets/js/collections.js"></script>
</body>
</html>
