<?php
require_once __DIR__ . '/inc/functions.php';
$products = getProducts(12); // Get 12 products for the catalog
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalog - Aurélia Thriftique</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="catalog-page">
        <section class="catalog-hero">
            <h1>CATALOG</h1>
        </section>

        <section class="catalog-grid">
            <?php foreach($products as $p): ?>
            <div class="card">
                <a href="product.php?slug=<?php echo urlencode($p['slug']); ?>">
                    <div class="card-img">
                        <img src="public/assets/images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
                    </div>
                    <div class="card-body">
                        <h3><?php echo htmlspecialchars($p['title']); ?></h3>
                        <div class="price">RP <?php echo number_format($p['price'], 0, ',', '.'); ?></div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </section>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="public/assets/js/app.js"></script>
</body>
</html>