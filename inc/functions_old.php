<?php
// inc/functions.php
require_once __DIR__ . '/config.php';


function getProducts($limit = 12) {
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM products ORDER BY created_at DESC LIMIT :limit');
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->execute();
return $stmt->fetchAll();
}


function getProductBySlug($slug) {
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM products WHERE slug = :slug LIMIT 1');
$stmt->execute([':slug' => $slug]);
return $stmt->fetch();
}


function getProductById($id) {
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
return $stmt->fetch();
}


function searchProducts($query) {
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM products WHERE title LIKE :query OR description LIKE :query ORDER BY created_at DESC');
$searchTerm = '%' . $query . '%';
$stmt->bindValue(':query', $searchTerm, PDO::PARAM_STR);
$stmt->execute();
return $stmt->fetchAll();
}

// Cart Functions
function addToCart($product_id, $quantity = 1, $user_id = null, $session_id = null) {
    global $pdo;
    
    $product = getProductById($product_id);
    if (!$product) {
        return false;
    }
    
    if ($user_id) {
        $stmt = $pdo->prepare('SELECT id, quantity FROM cart WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->execute([':user_id' => $user_id, ':product_id' => $product_id]);
    } else {
        $session_id = $session_id ?: session_id();
        $stmt = $pdo->prepare('SELECT id, quantity FROM cart WHERE session_id = :session_id AND product_id = :product_id');
        $stmt->execute([':session_id' => $session_id, ':product_id' => $product_id]);
    }
    
    $existing = $stmt->fetch();
    
    if ($existing) {
        $new_quantity = $existing['quantity'] + $quantity;
        if ($user_id) {
            $stmt = $pdo->prepare('UPDATE cart SET quantity = :quantity WHERE user_id = :user_id AND product_id = :product_id');
            $stmt->execute([':quantity' => $new_quantity, ':user_id' => $user_id, ':product_id' => $product_id]);
        } else {
            $stmt = $pdo->prepare('UPDATE cart SET quantity = :quantity WHERE session_id = :session_id AND product_id = :product_id');
            $stmt->execute([':quantity' => $new_quantity, ':session_id' => $session_id, ':product_id' => $product_id]);
        }
    } else {
        if ($user_id) {
            $stmt = $pdo->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)');
            $stmt->execute([':user_id' => $user_id, ':product_id' => $product_id, ':quantity' => $quantity]);
        } else {
            $session_id = $session_id ?: session_id();
            $stmt = $pdo->prepare('INSERT INTO cart (session_id, product_id, quantity) VALUES (:session_id, :product_id, :quantity)');
            $stmt->execute([':session_id' => $session_id, ':product_id' => $product_id, ':quantity' => $quantity]);
        }
    }
    
    return true;
}

function getCartItems($user_id = null, $session_id = null) {
    global $pdo;
    
    if ($user_id) {
        $stmt = $pdo->prepare('SELECT c.*, p.title, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = :user_id');
        $stmt->execute([':user_id' => $user_id]);
    } else {
        $session_id = $session_id ?: session_id();
        $stmt = $pdo->prepare('SELECT c.*, p.title, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = :session_id');
        $stmt->execute([':session_id' => $session_id]);
    }
    
    return $stmt->fetchAll();
}

// User authentication functions
function registerUser($name, $email, $password, $phone = null, $address = null) {
    global $pdo;
    
    // Check if email already exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    
    if ($stmt->fetch()) {
        return false; // Email already exists
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone, address) VALUES (:name, :email, :password, :phone, :address)');
    return $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':password' => $hashed_password,
        ':phone' => $phone,
        ':address' => $address
    ]);
}

function authenticateUser($email, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    
    return false;
}

function getUserById($user_id) {
    global $pdo;
    
    $stmt = $pdo->prepare('SELECT id, name, email, phone, address, profile_photo, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $user_id]);
    return $stmt->fetch();
}

function getUserOrders($user_id) {
    global $pdo;
    
    $stmt = $pdo->prepare('
        SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = :user_id 
        GROUP BY o.id 
        ORDER BY o.created_at DESC
    ');
    $stmt->execute([':user_id' => $user_id]);
    return $stmt->fetchAll();
}

// Address functions
function getUserAddresses($user_id) {
    global $pdo;
    
    $stmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = :user_id ORDER BY is_default DESC, created_at ASC');
    $stmt->execute([':user_id' => $user_id]);
    return $stmt->fetchAll();
}

function getAddressById($address_id, $user_id) {
    global $pdo;
    
    $stmt = $pdo->prepare('SELECT * FROM addresses WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmt->execute([':id' => $address_id, ':user_id' => $user_id]);
    return $stmt->fetch();
}

function createAddress($user_id, $label, $recipient_name, $phone, $address, $city, $province, $postal_code, $is_default = 0) {
    global $pdo;
    
    try {
        // If setting as default, unset other default addresses
        if ($is_default) {
            $stmt = $pdo->prepare('UPDATE addresses SET is_default = 0 WHERE user_id = :user_id');
            $stmt->execute([':user_id' => $user_id]);
        }
        
        // Insert new address
        $stmt = $pdo->prepare('
            INSERT INTO addresses (user_id, label, recipient_name, phone, address, city, province, postal_code, is_default) 
            VALUES (:user_id, :label, :recipient_name, :phone, :address, :city, :province, :postal_code, :is_default)
        ');
        
        return $stmt->execute([
            ':user_id' => $user_id,
            ':label' => $label,
            ':recipient_name' => $recipient_name,
            ':phone' => $phone,
            ':address' => $address,
            ':city' => $city,
            ':province' => $province,
            ':postal_code' => $postal_code,
            ':is_default' => $is_default
        ]);
        
    } catch (PDOException $e) {
        return false;
    }
}

function updateAddress($address_id, $user_id, $label, $recipient_name, $phone, $address, $city, $province, $postal_code, $is_default = 0) {
    global $pdo;
    
    try {
        // If setting as default, unset other default addresses
        if ($is_default) {
            $stmt = $pdo->prepare('UPDATE addresses SET is_default = 0 WHERE user_id = :user_id AND id != :address_id');
            $stmt->execute([':user_id' => $user_id, ':address_id' => $address_id]);
        }
        
        // Update address
        $stmt = $pdo->prepare('
            UPDATE addresses SET 
            label = :label, 
            recipient_name = :recipient_name, 
            phone = :phone, 
            address = :address, 
            city = :city, 
            province = :province, 
            postal_code = :postal_code, 
            is_default = :is_default 
            WHERE id = :id AND user_id = :user_id
        ');
        
        return $stmt->execute([
            ':label' => $label,
            ':recipient_name' => $recipient_name,
            ':phone' => $phone,
            ':address' => $address,
            ':city' => $city,
            ':province' => $province,
            ':postal_code' => $postal_code,
            ':is_default' => $is_default,
            ':id' => $address_id,
            ':user_id' => $user_id
        ]);
        
    } catch (PDOException $e) {
        return false;
    }
}

function deleteAddress($address_id, $user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare('DELETE FROM addresses WHERE id = :id AND user_id = :user_id');
        return $stmt->execute([':id' => $address_id, ':user_id' => $user_id]);
    } catch (PDOException $e) {
        return false;
    }
}

function setDefaultAddress($address_id, $user_id) {
    global $pdo;
    
    try {
        // Unset all default addresses for this user
        $stmt = $pdo->prepare('UPDATE addresses SET is_default = 0 WHERE user_id = :user_id');
        $stmt->execute([':user_id' => $user_id]);
        
        // Set new default
        $stmt = $pdo->prepare('UPDATE addresses SET is_default = 1 WHERE id = :id AND user_id = :user_id');
        return $stmt->execute([':id' => $address_id, ':user_id' => $user_id]);
        
    } catch (PDOException $e) {
        return false;
    }
}

// Profile photo functions
function uploadProfilePhoto($user_id, $file) {
    global $pdo;
    
    // Validate file
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'error' => 'Invalid file upload'];
    }
    
    // Check file type
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $file_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($file_type, $allowed_types)) {
        return ['success' => false, 'error' => 'Only JPG, PNG, GIF, and WebP images are allowed'];
    }
    
    // Check file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'error' => 'File size must be less than 5MB'];
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'profile_' . $user_id . '_' . time() . '.' . $extension;
    $upload_path = __DIR__ . '/../public/assets/profile/' . $filename;
    
    // Create directory if it doesn't exist
    if (!is_dir(__DIR__ . '/../public/assets/profile/')) {
        mkdir(__DIR__ . '/../public/assets/profile/', 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Update database
        try {
            // Delete old photo if exists
            $stmt = $pdo->prepare('SELECT profile_photo FROM users WHERE id = :user_id');
            $stmt->execute([':user_id' => $user_id]);
            $old_photo = $stmt->fetchColumn();
            
            if ($old_photo && file_exists(__DIR__ . '/../public/assets/profile/' . $old_photo)) {
                unlink(__DIR__ . '/../public/assets/profile/' . $old_photo);
            }
            
            // Update with new photo
            $stmt = $pdo->prepare('UPDATE users SET profile_photo = :profile_photo WHERE id = :user_id');
            $stmt->execute([':profile_photo' => $filename, ':user_id' => $user_id]);
            
            return ['success' => true, 'filename' => $filename];
            
        } catch (PDOException $e) {
            // Remove uploaded file if database update fails
            unlink($upload_path);
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    } else {
        return ['success' => false, 'error' => 'Failed to upload file'];
    }
}

function deleteProfilePhoto($user_id) {
    global $pdo;
    
    try {
        // Get current photo
        $stmt = $pdo->prepare('SELECT profile_photo FROM users WHERE id = :user_id');
        $stmt->execute([':user_id' => $user_id]);
        $photo = $stmt->fetchColumn();
        
        if ($photo && file_exists(__DIR__ . '/../public/assets/profile/' . $photo)) {
            unlink(__DIR__ . '/../public/assets/profile/' . $photo);
        }
        
        // Update database
        $stmt = $pdo->prepare('UPDATE users SET profile_photo = NULL WHERE id = :user_id');
        $stmt->execute([':user_id' => $user_id]);
        
        return true;
        
    } catch (PDOException $e) {
        return false;
    }
}

// Cart functions - Database based
function addToCart($user_id, $product_id, $quantity = 1, $size = null) {
    global $pdo;
    
    try {
        // Check if item already exists in cart
        $stmt = $pdo->prepare('SELECT id, quantity FROM cart WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->execute([':user_id' => $user_id, ':product_id' => $product_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update quantity if item exists
            $stmt = $pdo->prepare('UPDATE cart SET quantity = quantity + :quantity WHERE id = :id');
            return $stmt->execute([':quantity' => $quantity, ':id' => $existing['id']]);
        } else {
            // Insert new item
            $stmt = $pdo->prepare('INSERT INTO cart (user_id, product_id, quantity, size) VALUES (:user_id, :product_id, :quantity, :size)');
            return $stmt->execute([
                ':user_id' => $user_id,
                ':product_id' => $product_id,
                ':quantity' => $quantity,
                ':size' => $size
            ]);
        }
    } catch (PDOException $e) {
        return false;
    }
}

function getCartItems($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare('
            SELECT c.*, p.title, p.price, p.image, p.size as product_size
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = :user_id
            ORDER BY c.created_at DESC
        ');
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function updateCartItemQuantity($user_id, $product_id, $quantity) {
    global $pdo;
    
    try {
        if ($quantity <= 0) {
            // Remove item if quantity is 0 or less
            $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id');
        } else {
            // Update quantity
            $stmt = $pdo->prepare('UPDATE cart SET quantity = :quantity WHERE user_id = :user_id AND product_id = :product_id');
            $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        }
        
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        return false;
    }
}

function removeFromCart($user_id, $product_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        return false;
    }
}

function clearCart($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = :user_id');
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        return false;
    }
}

function getCartCount($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare('SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id');
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    } catch (PDOException $e) {
        return 0;
    }
}