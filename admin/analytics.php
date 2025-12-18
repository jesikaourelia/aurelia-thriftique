<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/admin_functions.php';

requireAdminLogin();

$admin = getCurrentAdmin();

// Get analytics data
$stats = getDashboardStats();

// Sales data for the last 7 days
$salesData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $pdo->prepare("SELECT COUNT(*) as orders, SUM(total_amount) as revenue FROM orders WHERE DATE(created_at) = ? AND status != 'cancelled'");
    $stmt->execute([$date]);
    $data = $stmt->fetch();
    
    $salesData[] = [
        'date' => date('M j', strtotime($date)),
        'orders' => intval($data['orders']),
        'revenue' => floatval($data['revenue'] ?? 0)
    ];
}

// Top selling products
$stmt = $pdo->prepare("
    SELECT p.title, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelled'
    GROUP BY p.id, p.title
    ORDER BY total_sold DESC
    LIMIT 10
");
$stmt->execute();
$topProducts = $stmt->fetchAll();

// Monthly revenue trend
$monthlyRevenue = [];
for ($i = 11; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $stmt = $pdo->prepare("SELECT SUM(total_amount) as revenue FROM orders WHERE DATE_FORMAT(created_at, '%Y-%m') = ? AND status != 'cancelled'");
    $stmt->execute([$month]);
    $data = $stmt->fetch();
    
    $monthlyRevenue[] = [
        'month' => date('M Y', strtotime($month)),
        'revenue' => floatval($data['revenue'] ?? 0)
    ];
}

// Category performance
$stmt = $pdo->prepare("
    SELECT p.category, COUNT(DISTINCT o.id) as orders, SUM(oi.quantity * oi.price) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelled'
    GROUP BY p.category
    ORDER BY revenue DESC
");
$stmt->execute();
$categoryPerformance = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Analytics - Admin Panel - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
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
                <li class="nav-item">
                    <a href="users.php">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li class="nav-item active">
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
                <h1>Analytics</h1>
            </div>
            <div class="header-right">
                <div class="date-range">
                    <select id="dateRange" class="date-select">
                        <option value="7">Last 7 days</option>
                        <option value="30">Last 30 days</option>
                        <option value="90">Last 90 days</option>
                        <option value="365">Last year</option>
                    </select>
                </div>
            </div>
        </header>

        <!-- Analytics Content -->
        <div class="dashboard-content">
            <!-- Overview Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">Rp <?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo number_format($stats['total_orders']); ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">Rp <?php echo number_format($stats['total_orders'] > 0 ? $stats['total_revenue'] / $stats['total_orders'] : 0, 0, ',', '.'); ?></div>
                        <div class="stat-label">Avg Order Value</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo number_format($stats['total_users']); ?></div>
                        <div class="stat-label">Total Customers</div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="dashboard-grid">
                <!-- Revenue Chart -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Revenue Trend (Last 7 Days)</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="300"></canvas>
                    </div>
                </div>

                <!-- Orders Chart -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Orders Trend (Last 7 Days)</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="ordersChart" height="300"></canvas>
                    </div>
                </div>

                <!-- Category Performance -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Category Performance</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="categoryChart" height="300"></canvas>
                    </div>
                </div>

                <!-- Monthly Revenue -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Monthly Revenue (12 Months)</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Products Table -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Top Selling Products</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($topProducts)): ?>
                        <div class="no-data">
                            <i class="fas fa-box"></i>
                            <h3>No sales data available</h3>
                            <p>Start making sales to see product performance</p>
                        </div>
                    <?php else: ?>
                        <div class="top-products-table">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Units Sold</th>
                                        <th>Revenue</th>
                                        <th>Performance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topProducts as $index => $product): ?>
                                        <tr>
                                            <td>
                                                <div class="product-name"><?php echo htmlspecialchars($product['title']); ?></div>
                                            </td>
                                            <td>
                                                <span class="units-sold"><?php echo number_format($product['total_sold']); ?></span>
                                            </td>
                                            <td>
                                                <span class="product-revenue">Rp <?php echo number_format($product['total_revenue'], 0, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <div class="performance-bar">
                                                    <div class="performance-fill" style="width: <?php echo ($product['total_sold'] / $topProducts[0]['total_sold']) * 100; ?>%;"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        // Sidebar toggle
        document.querySelector('.sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Chart data from PHP
        const salesData = <?php echo json_encode($salesData); ?>;
        const monthlyRevenue = <?php echo json_encode($monthlyRevenue); ?>;
        const categoryPerformance = <?php echo json_encode($categoryPerformance); ?>;

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: salesData.map(d => d.date),
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: salesData.map(d => d.revenue),
                    borderColor: 'var(--accent-pink)',
                    backgroundColor: 'rgba(255, 158, 158, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Orders Chart
        const ordersCtx = document.getElementById('ordersChart').getContext('2d');
        new Chart(ordersCtx, {
            type: 'bar',
            data: {
                labels: salesData.map(d => d.date),
                datasets: [{
                    label: 'Orders',
                    data: salesData.map(d => d.orders),
                    backgroundColor: 'var(--accent-pink)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryPerformance.map(c => c.category.charAt(0).toUpperCase() + c.category.slice(1)),
                datasets: [{
                    data: categoryPerformance.map(c => c.revenue),
                    backgroundColor: [
                        '#FF9E9E',
                        '#FFC7C7',
                        '#FFE2E2',
                        '#2D2D2D',
                        '#666666'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Monthly Revenue Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyRevenue.map(m => m.month),
                datasets: [{
                    label: 'Monthly Revenue (Rp)',
                    data: monthlyRevenue.map(m => m.revenue),
                    borderColor: 'var(--accent-pink)',
                    backgroundColor: 'rgba(255, 158, 158, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
