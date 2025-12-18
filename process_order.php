<?php
session_start();
require_once 'inc/config.php';
require_once 'inc/functions.php';

// Redirect if not logged in or no checkout data
if (!isset($_SESSION['user_id']) || !isset($_SESSION['checkout_data'])) {
    header('Location: cart.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$checkout_data = $_SESSION['checkout_data'];

// Start transaction
$pdo->beginTransaction();

try {
    // Get cart items with product details
    $cart_items = getCartItems($user_id);
    
    if (empty($cart_items)) {
        throw new Exception("Your cart is empty.");
    }
    
    // Calculate total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    // Get address details
    $address = getAddressById($checkout_data['address_id'], $user_id);
    if (!$address) {
        throw new Exception("Invalid shipping address.");
    }
    
    // Format shipping address
    $shipping_address = "";
    $shipping_address .= $address['recipient_name'] . "\n";
    $shipping_address .= $address['phone'] . "\n";
    $shipping_address .= $address['address'] . "\n";
    $shipping_address .= $address['city'] . ", " . $address['province'] . " " . $address['postal_code'];
    
    // Generate order number
    $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -8));
    
    // Create order
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            user_id, 
            order_number, 
            total_amount, 
            status, 
            shipping_address, 
            payment_method, 
            notes
        ) VALUES (
            :user_id, 
            :order_number, 
            :total_amount, 
            'pending', 
            :shipping_address, 
            :payment_method, 
            :notes
        )
    ");
    
    $stmt->execute([
        ':user_id' => $user_id,
        ':order_number' => $order_number,
        ':total_amount' => $total,
        ':shipping_address' => $shipping_address,
        ':payment_method' => $checkout_data['payment_method'],
        ':notes' => $checkout_data['notes'] ?? ''
    ]);
    
    $order_id = $pdo->lastInsertId();
    
    // Insert order items
    $stmt = $pdo->prepare("
        INSERT INTO order_items (
            order_id, 
            product_id, 
            quantity, 
            price, 
            product_title, 
            product_image
        ) VALUES (
            :order_id, 
            :product_id, 
            :quantity, 
            :price, 
            :product_title, 
            :product_image
        )
    ");
    
    foreach ($cart_items as $item) {
        $stmt->execute([
            ':order_id' => $order_id,
            ':product_id' => $item['product_id'],
            ':quantity' => $item['quantity'],
            ':price' => $item['price'],
            ':product_title' => $item['title'],
            ':product_image' => $item['image']
        ]);
    }
    
    // Clear the cart
    clearCart($user_id);
    
    // Commit transaction
    $pdo->commit();
    
    // Store order ID in session for confirmation page
    $_SESSION['order_confirmation'] = [
        'order_id' => $order_id,
        'order_number' => $order_number,
        'total' => $total
    ];
    
    // Clear checkout data
    unset($_SESSION['checkout_data']);
    
    // Redirect to order details
    header('Location: order_details.php?id=' . $order_id);
    exit;
    
} catch (Exception $e) {
    // Rollback transaction on error
    $pdo->rollBack();
    
    // Log the error (in a real app, you'd log this to a file)
    error_log("Order processing error: " . $e->getMessage());
    
    // Redirect back to checkout with error
    $_SESSION['checkout_error'] = "Error processing your order: " . $e->getMessage();
    header('Location: checkout.php');
    exit;
}
?>
