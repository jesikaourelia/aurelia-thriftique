<?php
require_once __DIR__ . '/inc/functions.php';

// Get search query
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

// Get search results
$searchResults = [];
if (!empty($searchQuery)) {
    $searchResults = searchProducts($searchQuery);
}

// Get all products for suggestions
$allProducts = getProducts(20);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Results - Aurélia Thriftique</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <link rel="stylesheet" href="public/assets/css/search.css">
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="search-page">
        <div class="search-container">
            <!-- Search Header -->
            <section class="search-header">
                <div class="container">
                    <div class="search-title">
                        <h1>Search Results</h1>
                        <?php if (!empty($searchQuery)): ?>
                            <p class="search-query">
                                Showing results for: "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"
                            </p>
                            <p class="search-count">
                                Found <?php echo count($searchResults); ?> product<?php echo count($searchResults) != 1 ? 's' : ''; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Search Form -->
                    <div class="search-form-large">
                        <form action="search.php" method="GET" class="search-form-container">
                            <div class="search-input-group">
                                <input 
                                    type="text" 
                                    name="q" 
                                    placeholder="Search for products, brands, categories..." 
                                    value="<?php echo htmlspecialchars($searchQuery); ?>"
                                    class="search-input-large"
                                    autocomplete="off"
                                >
                                <button type="submit" class="search-submit-btn">
                                    <i class="fas fa-search"></i>
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Search Results -->
            <section class="search-results">
                <div class="container">
                    <?php if (!empty($searchQuery)): ?>
                        <?php if (!empty($searchResults)): ?>
                            <div class="results-grid">
                                <?php foreach($searchResults as $product): ?>
                                <div class="search-result-card">
                                    <a href="product.php?slug=<?php echo urlencode($product['slug']); ?>">
                                        <div class="result-img">
                                            <img src="public/assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>">
                                            <div class="result-overlay">
                                                <div class="result-actions">
                                                    <button class="btn-quick-view">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn-add-cart">
                                                        <i class="fas fa-shopping-bag"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="result-body">
                                            <h3><?php echo htmlspecialchars($product['title']); ?></h3>
                                            <div class="result-price">RP <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                                            <div class="result-category"><?php echo htmlspecialchars($product['category'] ?? 'Fashion'); ?></div>
                                        </div>
                                    </a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="no-results">
                                <div class="no-results-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <h2>No products found</h2>
                                <p>We couldn't find any products matching "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"</p>
                                <div class="search-suggestions">
                                    <h3>Try searching for:</h3>
                                    <div class="suggestion-tags">
                                        <a href="search.php?q=dress" class="suggestion-tag">Dress</a>
                                        <a href="search.php?q=shirt" class="suggestion-tag">Shirt</a>
                                        <a href="search.php?q=jeans" class="suggestion-tag">Jeans</a>
                                        <a href="search.php?q=jacket" class="suggestion-tag">Jacket</a>
                                        <a href="search.php?q=bag" class="suggestion-tag">Bag</a>
                                    </div>
                                </div>
                                <div class="browse-categories">
                                    <h3>Or browse our categories:</h3>
                                    <div class="category-links">
                                        <a href="collections.php" class="category-link">
                                            <i class="fas fa-th"></i>
                                            All Collections
                                        </a>
                                        <a href="catalog.php" class="category-link">
                                            <i class="fas fa-grid"></i>
                                            Full Catalog
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="search-welcome">
                            <div class="welcome-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h2>Search our products</h2>
                            <p>Find exactly what you're looking for from our curated collection</p>
                            
                            <!-- Popular Searches -->
                            <div class="popular-searches">
                                <h3>Popular Searches</h3>
                                <div class="popular-tags">
                                    <?php 
                                    $popularSearches = ['Summer Dress', 'Vintage Jacket', 'Casual Shirt', 'Designer Bag', 'Classic Jeans'];
                                    foreach ($popularSearches as $search): 
                                    ?>
                                    <a href="search.php?q=<?php echo urlencode($search); ?>" class="popular-tag">
                                        <?php echo htmlspecialchars($search); ?>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- Trending Products -->
                            <div class="trending-products">
                                <h3>Trending Products</h3>
                                <div class="trending-grid">
                                    <?php foreach(array_slice($allProducts, 0, 4) as $product): ?>
                                    <div class="trending-card">
                                        <a href="product.php?slug=<?php echo urlencode($product['slug']); ?>">
                                            <div class="trending-img">
                                                <img src="public/assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>">
                                            </div>
                                            <h4><?php echo htmlspecialchars($product['title']); ?></h4>
                                            <div class="trending-price">RP <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                                        </a>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="public/assets/js/app.js"></script>
    <script src="public/assets/js/search.js"></script>
</body>
</html>
