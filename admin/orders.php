<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/admin_functions.php';

requireAdminLogin();

$admin = getCurrentAdmin();
$status = $_GET['status'] ?? null;
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$orders = getOrders($status, $limit, $offset);
$totalOrders = count(getOrders($status, 1000)); // Simplified total count
$totalPages = ceil($totalOrders / $limit);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = $_POST['status'];
    
    if (updateOrderStatus($orderId, $newStatus)) {
        $success = "Order status updated successfully!";
        // Refresh orders
        $orders = getOrders($status, $limit, $offset);
    } else {
        $error = "Failed to update order status";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orders - Admin Panel - Aurélia Thriftique</title>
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
                <li class="nav-item active">
                    <a href="orders.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li class="nav-item">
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
                <h1>Orders</h1>
            </div>
            <div class="header-right">
                <div class="admin-welcome">
                    <span>Manage your orders</span>
                </div>
            </div>
        </header>

        <!-- Orders Content -->
        <div class="dashboard-content">
            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Status Filter -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Order Management</h3>
                </div>
                <div class="card-body">
                    <div class="filter-tabs">
                        <a href="orders.php" class="<?php echo !$status ? 'active' : ''; ?>">All Orders</a>
                        <a href="orders.php?status=pending" class="<?php echo $status === 'pending' ? 'active' : ''; ?>">Pending</a>
                        <a href="orders.php?status=processing" class="<?php echo $status === 'processing' ? 'active' : ''; ?>">Processing</a>
                        <a href="orders.php?status=shipped" class="<?php echo $status === 'shipped' ? 'active' : ''; ?>">Shipped</a>
                        <a href="orders.php?status=delivered" class="<?php echo $status === 'delivered' ? 'active' : ''; ?>">Delivered</a>
                        <a href="orders.php?status=cancelled" class="<?php echo $status === 'cancelled' ? 'active' : ''; ?>">Cancelled</a>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Order List</h3>
                    <div class="order-count">
                        <?php echo count($orders); ?> orders
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)): ?>
                        <div class="no-data">
                            <i class="fas fa-inbox"></i>
                            <h3>No orders found</h3>
                            <p>There are no orders with the selected status</p>
                        </div>
                    <?php else: ?>
                        <div class="orders-table">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>
                                                <span class="order-number">#<?php echo htmlspecialchars($order['order_number']); ?></span>
                                            </td>
                                            <td>
                                                <div class="customer-info">
                                                    <div class="customer-name"><?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></div>
                                                    <div class="customer-email"><?php echo htmlspecialchars($order['email'] ?? ''); ?></div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                            </td>
                                            <td>
                                                <span class="order-total">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <form method="post" style="display: inline;">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <select name="status" class="status-select" onchange="this.form.submit()">
                                                        <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                        <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                        <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                        <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                    </select>
                                                    <input type="hidden" name="update_status" value="1">
                                                </form>
                                            </td>
                                            <td>
                                                <div class="order-actions">
                                                    <a href="../order_details.php?id=<?php echo $order['id']; ?>" class="action-btn view" target="_blank">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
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
                                    <a href="?page=<?php echo $page - 1; ?><?php echo $status ? '&status=' . $status : ''; ?>" class="page-link">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == $page): ?>
                                        <span class="page-link active"><?php echo $i; ?></span>
                                    <?php else: ?>
                                        <a href="?page=<?php echo $i; ?><?php echo $status ? '&status=' . $status : ''; ?>" class="page-link"><?php echo $i; ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <a href="?page=<?php echo $page + 1; ?><?php echo $status ? '&status=' . $status : ''; ?>" class="page-link">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Sidebar toggle
        document.querySelector('.sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Auto-submit status change
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                if (confirm('Are you sure you want to update this order status?')) {
                    this.form.submit();
                } else {
                    // Reset to original value
                    location.reload();
                }
            });
        });
    </script>
</body>
</html>
