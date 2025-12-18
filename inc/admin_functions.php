<?php
// Admin Authentication Functions

function adminLogin($username, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        // Update last login
        $updateStmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
        $updateStmt->execute([$admin['id']]);
        
        // Log the login
        logAdminActivity($admin['id'], 'login', 'Admin logged in');
        
        // Set session
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['admin_full_name'] = $admin['full_name'];
        
        return true;
    }
    
    return false;
}

function adminLogout() {
    if (isset($_SESSION['admin_id'])) {
        logAdminActivity($_SESSION['admin_id'], 'logout', 'Admin logged out');
    }
    
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['admin_role']);
    unset($_SESSION['admin_full_name']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        $_SESSION['admin_redirect'] = $_SERVER['REQUEST_URI'];
        header('Location: admin/login.php');
        exit;
    }
}

function getCurrentAdmin() {
    if (!isAdminLoggedIn()) {
        return null;
    }
    
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}

function logAdminActivity($adminId, $action, $details = null) {
    global $pdo;
    
    $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $adminId,
        $action,
        $details,
        $_SERVER['REMOTE_ADDR'] ?? null,
        $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
}

function getAdminLogs($limit = 50) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT al.*, au.username 
        FROM admin_logs al 
        JOIN admin_users au ON al.admin_id = au.id 
        ORDER BY al.created_at DESC 
        LIMIT {$limit}
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Dashboard Statistics Functions
function getDashboardStats() {
    global $pdo;
    
    $stats = [];
    
    // Total orders
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders");
    $stmt->execute();
    $stats['total_orders'] = $stmt->fetch()['count'];
    
    // Total revenue
    $stmt = $pdo->prepare("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'");
    $stmt->execute();
    $stats['total_revenue'] = $stmt->fetch()['total'] ?? 0;
    
    // Total products
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products");
    $stmt->execute();
    $stats['total_products'] = $stmt->fetch()['count'];
    
    // Total users
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users");
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch()['count'];
    
    // Recent orders
    $stmt = $pdo->prepare("
        SELECT o.*, u.name as username, u.email 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $stats['recent_orders'] = $stmt->fetchAll();
    
    // Order status breakdown
    $stmt = $pdo->prepare("
        SELECT status, COUNT(*) as count 
        FROM orders 
        GROUP BY status
    ");
    $stmt->execute();
    $stats['order_status'] = $stmt->fetchAll();
    
    return $stats;
}

function getOrders($status = null, $limit = 50, $offset = 0) {
    global $pdo;
    
    $sql = "
        SELECT o.*, u.name as username, u.email 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id
    ";
    
    $params = [];
    
    if ($status) {
        $sql .= " WHERE o.status = ?";
        $params[] = $status;
    }
    
    $sql .= " ORDER BY o.created_at DESC LIMIT {$limit} OFFSET {$offset}";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function updateOrderStatus($orderId, $status) {
    global $pdo;
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
    $result = $stmt->execute([$status, $orderId]);
    
    if ($result) {
        logAdminActivity($_SESSION['admin_id'], 'update_order_status', "Order #{$orderId} status updated to {$status}");
    }
    
    return $result;
}

function getAllUsers($limit = 50, $offset = 0) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT u.*, 
               (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count,
               (SELECT SUM(total_amount) FROM orders WHERE user_id = u.id AND status != 'cancelled') as total_spent
        FROM users u 
        ORDER BY u.created_at DESC 
        LIMIT {$limit} OFFSET {$offset}
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function updateUserStatus($userId, $isActive) {
    global $pdo;
    
    $stmt = $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ?");
    $result = $stmt->execute([$isActive, $userId]);
    
    if ($result) {
        logAdminActivity($_SESSION['admin_id'], 'update_user_status', "User #{$userId} status updated to " . ($isActive ? 'active' : 'inactive'));
    }
    
    return $result;
}

function addProduct($data) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        INSERT INTO products (title, slug, description, price, image, category, is_active) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        $data['title'],
        $data['slug'],
        $data['description'],
        $data['price'],
        $data['image'],
        $data['category'],
        $data['is_active'] ?? 1
    ]);
    
    if ($result) {
        $productId = $pdo->lastInsertId();
        logAdminActivity($_SESSION['admin_id'], 'add_product', "Product '{$data['title']}' added");
        return $productId;
    }
    
    return false;
}

function updateProduct($productId, $data) {
    global $pdo;
    
    $setParts = [];
    $params = [];
    
    foreach ($data as $key => $value) {
        $setParts[] = "{$key} = ?";
        $params[] = $value;
    }
    
    $params[] = $productId;
    
    $sql = "UPDATE products SET " . implode(', ', $setParts) . " WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute($params);
    
    if ($result) {
        logAdminActivity($_SESSION['admin_id'], 'update_product', "Product #{$productId} updated");
    }
    
    return $result;
}

function deleteProduct($productId) {
    global $pdo;
    
    // Get product info for logging
    $stmt = $pdo->prepare("SELECT title FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $result = $stmt->execute([$productId]);
    
    if ($result && $product) {
        logAdminActivity($_SESSION['admin_id'], 'delete_product', "Product '{$product['title']}' deleted");
    }
    
    return $result;
}
?>
