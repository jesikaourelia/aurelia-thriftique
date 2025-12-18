<!-- public/partials/header.php -->
<header class="site-header">
    <div class="container">
        <div class="header-content">
            <a href="index.php" class="logo">
                <img src="public/assets/images/logo.png" alt="Aurélia Thriftique Logo" class="logo-img">
                Aurélia Thriftique
            </a>
            
            <nav class="main-nav">
                <a href="catalog.php">CATALOG</a>
                <a href="about.php">ABOUT</a>
                <a href="collections.php">COLLECTIONS</a>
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
                    <a href="cart.php" title="Cart">
                        <i class="fas fa-shopping-bag"></i>
                    </a>
                    <a href="account.php" title="Account">
                        <i class="far fa-user"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>