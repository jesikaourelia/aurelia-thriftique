<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/admin_functions.php';

requireAdminLogin();

$admin = getCurrentAdmin();
$action = $_GET['action'] ?? 'list';
$productId = intval($_GET['id'] ?? 0);
$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $data = [
            'title' => $_POST['title'] ?? '',
            'slug' => $_POST['slug'] ?? '',
            'description' => $_POST['description'] ?? '',
            'price' => floatval($_POST['price'] ?? 0),
            'image' => $_POST['image'] ?? '',
            'category' => $_POST['category'] ?? 'all',
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        
        if (empty($data['title']) || empty($data['price'])) {
            $error = 'Title and price are required';
        } else {
            if (empty($data['slug'])) {
                $data['slug'] = strtolower(str_replace(' ', '-', $data['title']));
            }
            
            if (addProduct($data)) {
                $success = 'Product added successfully!';
                header('Location: products.php');
                exit;
            } else {
                $error = 'Failed to add product';
            }
        }
    } elseif (isset($_POST['update_product'])) {
        $data = [
            'title' => $_POST['title'] ?? '',
            'slug' => $_POST['slug'] ?? '',
            'description' => $_POST['description'] ?? '',
            'price' => floatval($_POST['price'] ?? 0),
            'image' => $_POST['image'] ?? '',
            'category' => $_POST['category'] ?? 'all',
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        
        if (empty($data['title']) || empty($data['price'])) {
            $error = 'Title and price are required';
        } else {
            if (updateProduct($productId, $data)) {
                $success = 'Product updated successfully!';
                header('Location: products.php');
                exit;
            } else {
                $error = 'Failed to update product';
            }
        }
    } elseif (isset($_POST['delete_product'])) {
        if (deleteProduct($productId)) {
            $success = 'Product deleted successfully!';
            header('Location: products.php');
            exit;
        } else {
            $error = 'Failed to delete product';
        }
    }
}

// Get products list
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}");
$stmt->execute();
$products = $stmt->fetchAll();

// Get total count for pagination
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products");
$stmt->execute();
$totalProducts = $stmt->fetch()['count'];
$totalPages = ceil($totalProducts / $limit);

// Get product for editing
$product = null;
if ($action === 'edit' && $productId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products - Admin Panel - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../public/assets/css/admin-styles.css">
</head>
<body class="admin-dashboard">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <img src="../public/assets/images/logo.png" alt="Aurélia Thriftique">
                <h2>Admin</h2>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="index.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="orders.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li class="nav-item active">
                    <a href="products.php">
                        <i class="fas fa-box"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="analytics.php">
                        <i class="fas fa-chart-line"></i>
                        <span>Analytics</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="sidebar-footer">
            <div class="admin-profile">
                <div class="admin-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="admin-info">
                    <div class="admin-name"><?php echo htmlspecialchars($admin['full_name']); ?></div>
                    <div class="admin-role"><?php echo ucfirst($admin['role']); ?></div>
                </div>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Header -->
        <header class="admin-header">
            <div class="header-left">
                <button class="sidebar-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Products</h1>
            </div>
            <div class="header-right">
                <?php if ($action === 'list'): ?>
                    <a href="products.php?action=add" class="btn-primary">
                        <i class="fas fa-plus"></i>
                        Add Product
                    </a>
                <?php endif; ?>
            </div>
        </header>

        <!-- Products Content -->
        <div class="dashboard-content">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($action === 'add' || $action === 'edit'): ?>
                <!-- Add/Edit Product Form -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><?php echo $action === 'add' ? 'Add New Product' : 'Edit Product'; ?></h3>
                        <a href="products.php" class="btn-secondary">
                            <i class="fas fa-times"></i>
                            Cancel
                        </a>
                    </div>
                    <div class="card-body">
                        <form method="post" class="product-form">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="title">Product Title *</label>
                                    <input type="text" id="title" name="title" required
                                           value="<?php echo htmlspecialchars($product['title'] ?? ''); ?>"
                                           placeholder="Enter product title">
                                </div>
                                
                                <div class="form-group">
                                    <label for="slug">URL Slug</label>
                                    <input type="text" id="slug" name="slug"
                                           value="<?php echo htmlspecialchars($product['slug'] ?? ''); ?>"
                                           placeholder="product-url-slug">
                                </div>
                                
                                <div class="form-group">
                                    <label for="price">Price (Rp) *</label>
                                    <input type="number" id="price" name="price" required
                                           value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>"
                                           placeholder="0" step="0.01">
                                </div>
                                
                                <div class="form-group">
                                    <label for="category">Category</label>
                                    <select id="category" name="category">
                                        <option value="all" <?php echo ($product['category'] ?? 'all') === 'all' ? 'selected' : ''; ?>>All</option>
                                        <option value="men" <?php echo ($product['category'] ?? '') === 'men' ? 'selected' : ''; ?>>Men</option>
                                        <option value="women" <?php echo ($product['category'] ?? '') === 'women' ? 'selected' : ''; ?>>Women</option>
                                        <option value="kids" <?php echo ($product['category'] ?? '') === 'kids' ? 'selected' : ''; ?>>Kids</option>
                                    </select>
                                </div>
                                
                                
                                <div class="form-group">
                                    <label for="image">Image Filename</label>
                                    <input type="text" id="image" name="image"
                                           value="<?php echo htmlspecialchars($product['image'] ?? ''); ?>"
                                           placeholder="product-image.jpg">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="4"
                                          placeholder="Enter product description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_active" 
                                           <?php echo ($product['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                    <span class="checkmark"></span>
                                    Product is active
                                </label>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" name="<?php echo $action === 'add' ? 'add_product' : 'update_product'; ?>" 
                                        class="btn-primary">
                                    <i class="fas fa-save"></i>
                                    <?php echo $action === 'add' ? 'Add Product' : 'Update Product'; ?>
                                </button>
                                <a href="products.php" class="btn-secondary">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <!-- Products List -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Product List</h3>
                        <div class="product-count">
                            <?php echo count($products); ?> products
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($products)): ?>
                            <div class="no-data">
                                <i class="fas fa-box"></i>
                                <h3>No products found</h3>
                                <p>Start by adding your first product</p>
                                <a href="products.php?action=add" class="btn-primary">
                                    <i class="fas fa-plus"></i>
                                    Add Product
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="products-table">
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($products as $product): ?>
                                            <tr>
                                                <td>
                                                    <div class="product-info">
                                                        <div class="product-image">
                                                            <?php if ($product['image']): ?>
                                                                <img src="../public/assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
                                                                     alt="<?php echo htmlspecialchars($product['title']); ?>">
                                                            <?php else: ?>
                                                                <div class="no-image">
                                                                    <i class="fas fa-image"></i>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="product-details">
                                                            <div class="product-title"><?php echo htmlspecialchars($product['title']); ?></div>
                                                            <div class="product-slug"><?php echo htmlspecialchars($product['slug']); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="category-badge category-<?php echo $product['category']; ?>">
                                                        <?php echo ucfirst($product['category']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="product-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></span>
                                                </td>
                                                <td>
                                                    <div class="product-actions">
                                                        <a href="products.php?action=edit&id=<?php echo $product['id']; ?>" 
                                                           class="action-btn edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form method="post" style="display: inline;" 
                                                              onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                            <input type="hidden" name="delete_product" value="1">
                                                            <button type="submit" class="action-btn delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            <?php if ($totalPages > 1): ?>
                                <div class="pagination">
                                    <?php if ($page > 1): ?>
                                        <a href="?page=<?php echo $page - 1; ?>" class="page-link">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                        <?php if ($i == $page): ?>
                                            <span class="page-link active"><?php echo $i; ?></span>
                                        <?php else: ?>
                                            <a href="?page=<?php echo $i; ?>" class="page-link"><?php echo $i; ?></a>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    
                                    <?php if ($page < $totalPages): ?>
                                        <a href="?page=<?php echo $page + 1; ?>" class="page-link">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Sidebar toggle
        document.querySelector('.sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Auto-generate slug from title
        document.getElementById('title').addEventListener('input', function() {
            if (!document.getElementById('slug').value) {
                const slug = this.value.toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-');
                document.getElementById('slug').value = slug;
            }
        });
    </script>
</body>
</html>
