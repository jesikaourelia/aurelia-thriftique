<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/admin_functions.php';

requireAdminLogin();

$admin = getCurrentAdmin();
$success = '';
$error = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user_status'])) {
    $userId = intval($_POST['user_id']);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    if (updateUserStatus($userId, $isActive)) {
        $success = "User status updated successfully!";
    } else {
        $error = "Failed to update user status";
    }
}

// Get users list
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$users = getAllUsers($limit, $offset);

// Get total count for pagination
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$totalUsers = $stmt->fetch()['count'];
$totalPages = ceil($totalUsers / $limit);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users - Admin Panel - Aurélia Thriftique</title>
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
                <li class="nav-item">
                    <a href="products.php">
                        <i class="fas fa-box"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li class="nav-item active">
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
                <h1>Users</h1>
            </div>
            <div class="header-right">
                <div class="admin-welcome">
                    <span>Manage your customers</span>
                </div>
            </div>
        </header>

        <!-- Users Content -->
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

            <!-- Users List -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>User Management</h3>
                    <div class="user-count">
                        <?php echo count($users); ?> users
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($users)): ?>
                        <div class="no-data">
                            <i class="fas fa-users"></i>
                            <h3>No users found</h3>
                            <p>There are no registered users yet</p>
                        </div>
                    <?php else: ?>
                        <div class="users-table">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Orders</th>
                                        <th>Total Spent</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td>
                                                <div class="user-info">
                                                    <div class="user-avatar">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div class="user-details">
                                                        <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                                        <div class="user-joined">Joined <?php echo date('M j, Y', strtotime($user['created_at'])); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="user-email"><?php echo htmlspecialchars($user['email']); ?></span>
                                            </td>
                                            <td>
                                                <span class="user-phone"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></span>
                                            </td>
                                            <td>
                                                <span class="order-count"><?php echo $user['order_count']; ?></span>
                                            </td>
                                            <td>
                                                <span class="total-spent">Rp <?php echo number_format($user['total_spent'] ?? 0, 0, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <form method="post" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <label class="switch">
                                                        <input type="checkbox" name="is_active" 
                                                               <?php echo $user['is_active'] ? 'checked' : ''; ?>
                                                               onchange="this.form.submit()">
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <input type="hidden" name="update_user_status" value="1">
                                                </form>
                                            </td>
                                            <td>
                                                <div class="user-actions">
                                                    <a href="#" class="action-btn view" title="View Details">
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

            <!-- User Statistics -->
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>User Statistics</h3>
                    </div>
                    <div class="card-body">
                        <div class="stats-list">
                            <div class="stat-item">
                                <div class="stat-label">Total Users</div>
                                <div class="stat-value"><?php echo $totalUsers; ?></div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Active Users</div>
                                <div class="stat-value">
                                    <?php 
                                    $activeCount = array_filter($users, fn($u) => $u['is_active']);
                                    echo count($activeCount); 
                                    ?>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">New This Month</div>
                                <div class="stat-value">
                                    <?php 
                                    $thisMonth = date('Y-m');
                                    $newUsers = array_filter($users, fn($u) => 
                                        date('Y-m', strtotime($u['created_at'])) === $thisMonth
                                    );
                                    echo count($newUsers); 
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Top Customers</h3>
                    </div>
                    <div class="card-body">
                        <div class="top-customers">
                            <?php 
                            $topCustomers = array_filter($users, fn($u) => $u['total_spent'] > 0);
                            usort($topCustomers, fn($a, $b) => $b['total_spent'] <=> $a['total_spent']);
                            $topCustomers = array_slice($topCustomers, 0, 5);
                            ?>
                            
                            <?php if (empty($topCustomers)): ?>
                                <p class="no-data">No customer data available</p>
                            <?php else: ?>
                                <?php foreach ($topCustomers as $customer): ?>
                                    <div class="customer-item">
                                        <div class="customer-info">
                                            <div class="customer-name"><?php echo htmlspecialchars($customer['name']); ?></div>
                                            <div class="customer-orders"><?php echo $customer['order_count']; ?> orders</div>
                                        </div>
                                        <div class="customer-spent">
                                            Rp <?php echo number_format($customer['total_spent'], 0, ',', '.'); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Sidebar toggle
        document.querySelector('.sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Confirm status change
        document.querySelectorAll('.switch input').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const message = this.checked ? 
                    'Are you sure you want to activate this user?' : 
                    'Are you sure you want to deactivate this user?';
                
                if (!confirm(message)) {
                    this.checked = !this.checked;
                }
            });
        });
    </script>
</body>
</html>
