<?php
require_once __DIR__ . '/inc/functions.php';

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']) ? true : false;
$user_data = null;
$orders = [];

if ($logged_in) {
    // Get real user data from database
    $user_data = getUserById($_SESSION['user_id']);
    
    // Get user's order history
    $orders = getUserOrders($_SESSION['user_id']);
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <style>
        .account-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffeef8 0%, #fff5f8 100%);
            padding: 40px 20px;
        }
        
        .account-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .account-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .account-header h1 {
            font-size: 48px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .account-header p {
            font-size: 18px;
            color: var(--text-light);
        }
        
        .account-content {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 40px;
            align-items: start;
        }
        
        .account-sidebar {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: sticky;
            top: 100px;
        }
        
        .user-profile {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .user-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-pink), var(--secondary-pink));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 36px;
            color: white;
            font-weight: 600;
        }
        
        .user-name {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }
        
        .user-email {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .user-info {
            margin-bottom: 30px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background: #fafafa;
            border-radius: 10px;
        }
        
        .info-item i {
            width: 20px;
            color: var(--accent-pink);
            margin-right: 15px;
        }
        
        .info-text {
            flex: 1;
        }
        
        .info-label {
            font-size: 12px;
            color: var(--text-light);
            margin-bottom: 2px;
        }
        
        .info-value {
            font-size: 14px;
            color: var(--text-dark);
            font-weight: 500;
        }
        
        .account-nav {
            list-style: none;
            padding: 0;
        }
        
        .account-nav li {
            margin-bottom: 5px;
        }
        
        .account-nav a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .account-nav a:hover,
        .account-nav a.active {
            background: var(--accent-pink);
            color: white;
        }
        
        .account-nav i {
            width: 20px;
            margin-right: 12px;
        }
        
        .account-main {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .section-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .orders-grid {
            display: grid;
            gap: 20px;
        }
        
        .order-card {
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .order-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .order-id {
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .order-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-delivered {
            background: #d4edda;
            color: #155724;
        }
        
        .status-shipped {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-processing {
            background: #fff3cd;
            color: #856404;
        }
        
        .order-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-info {
            display: flex;
            gap: 20px;
        }
        
        .order-info-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: var(--text-light);
        }
        
        .order-info-item i {
            color: var(--accent-pink);
        }
        
        .order-total {
            font-size: 18px;
            font-weight: 600;
            color: var(--accent-pink);
        }
        
        .login-prompt {
            text-align: center;
            padding: 60px 20px;
        }
        
        .login-icon {
            font-size: 80px;
            color: var(--accent-pink);
            margin-bottom: 30px;
        }
        
        .login-prompt h2 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .login-prompt p {
            font-size: 16px;
            color: var(--text-light);
            margin-bottom: 30px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-primary {
            background-color: var(--accent-pink);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-pink);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .account-content {
                grid-template-columns: 1fr;
            }
            
            .account-sidebar {
                position: static;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="account-page">
        <div class="account-container">
            <div class="account-header">
                <h1>My Account</h1>
                <p>Manage your profile and view your order history</p>
            </div>

            <?php if ($logged_in): ?>
                <div class="account-content">
                    <aside class="account-sidebar">
                        <div class="user-profile">
                            <div class="user-avatar">
                                <?php if ($user_data['profile_photo']): ?>
                                    <img src="public/assets/profile/<?php echo htmlspecialchars($user_data['profile_photo']); ?>" alt="Profile Photo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                <?php else: ?>
                                    <?php echo strtoupper(substr($user_data['name'], 0, 1)); ?>
                                <?php endif; ?>
                            </div>
                            <div class="user-name"><?php echo htmlspecialchars($user_data['name']); ?></div>
                            <div class="user-email"><?php echo htmlspecialchars($user_data['email']); ?></div>
                        </div>

                        <div class="user-info">
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <div class="info-text">
                                    <div class="info-label">Phone</div>
                                    <div class="info-value"><?php echo htmlspecialchars($user_data['phone'] ?: 'Not set'); ?></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="info-text">
                                    <div class="info-label">Address</div>
                                    <div class="info-value"><?php echo htmlspecialchars($user_data['address'] ?: 'Not set'); ?></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <div class="info-text">
                                    <div class="info-label">Member Since</div>
                                    <div class="info-value"><?php echo date('F Y', strtotime($user_data['created_at'])); ?></div>
                                </div>
                            </div>
                        </div>

                        <nav>
                            <ul class="account-nav">
                                <li><a href="#" class="active"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                                <li><a href="addresses.php"><i class="fas fa-map-marker-alt"></i> Addresses</a></li>
                                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </nav>
                    </aside>

                    <div class="account-main">
                        <div class="section-header">
                            <h2 class="section-title">Order History</h2>
                        </div>

                        <div class="orders-grid">
                            <?php if (!empty($orders)): ?>
                                <?php foreach ($orders as $order): ?>
                                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="order-card" style="text-decoration: none; color: inherit; display: block;">
                                        <div class="order-header">
                                            <div class="order-id"><?php echo htmlspecialchars($order['order_number']); ?></div>
                                            <div class="order-status status-<?php echo htmlspecialchars($order['status']); ?>">
                                                <?php echo ucfirst(htmlspecialchars($order['status'])); ?>
                                            </div>
                                        </div>
                                        <div class="order-details">
                                            <div class="order-info">
                                                <div class="order-info-item">
                                                    <i class="fas fa-calendar"></i>
                                                    <?php echo date('Y-m-d', strtotime($order['created_at'])); ?>
                                                </div>
                                                <div class="order-info-item">
                                                    <i class="fas fa-shopping-bag"></i>
                                                    <?php echo $order['item_count']; ?> items
                                                </div>
                                            </div>
                                            <div class="order-total">
                                                RP <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="text-align: center; padding: 40px; color: #666;">
                                    <i class="fas fa-shopping-bag" style="font-size: 48px; margin-bottom: 20px; color: #ddd;"></i>
                                    <p>You haven't placed any orders yet.</p>
                                    <p><a href="catalog.php" style="color: var(--accent-pink); text-decoration: none;">Start Shopping</a></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="login-prompt">
                    <div class="login-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2>Welcome to Aurélia Thriftique</h2>
                    <p>Please login to view your account and manage your orders</p>
                    <div class="login-actions">
                        <a href="login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i>
                            Login to Account
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
