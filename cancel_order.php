<?php
session_start();
require_once 'inc/config.php';
require_once 'inc/functions.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'my_orders.php';
    header('Location: login.php');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my_orders.php');
    exit;
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$user_id = $_SESSION['user_id'];

// Validate order ID
if ($order_id <= 0) {
    $_SESSION['error'] = 'Invalid order ID';
    header('Location: my_orders.php');
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Get order details and verify ownership
    $stmt = $pdo->prepare('
        SELECT id, status, total_amount, order_number 
        FROM orders 
        WHERE id = :order_id AND user_id = :user_id
    ');
    $stmt->execute([
        ':order_id' => $order_id,
        ':user_id' => $user_id
    ]);
    $order = $stmt->fetch();
    
    if (!$order) {
        throw new Exception('Order not found');
    }
    
    // Check if order can be cancelled
    if (!in_array($order['status'], ['pending', 'processing'])) {
        throw new Exception('This order cannot be cancelled');
    }
    
    // Update order status to cancelled
    $stmt = $pdo->prepare('
        UPDATE orders 
        SET status = \'cancelled\', updated_at = NOW() 
        WHERE id = :order_id
    ');
    $stmt->execute([':order_id' => $order_id]);
    
    // If payment was made, you might want to handle refunds here
    // For now, we'll just mark as cancelled
    
    // Commit transaction
    $pdo->commit();
    
    // Set success message
    $_SESSION['success'] = "Order #{$order['order_number']} has been cancelled successfully.";
    
    // Redirect back to order details
    header('Location: order_details.php?id=' . $order_id);
    exit;
    
} catch (Exception $e) {
    // Rollback transaction on error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Set error message
    $_SESSION['error'] = $e->getMessage();
    
    // Redirect back to order details
    header('Location: order_details.php?id=' . $order_id);
    exit;
}
?>
