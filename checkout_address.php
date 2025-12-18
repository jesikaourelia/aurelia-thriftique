<?php
require_once __DIR__ . '/inc/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout_address.php';
    header('Location: login.php');
    exit;
}

// Get user data
$user_data = getUserById($_SESSION['user_id']);
if (!$user_data) {
    header('Location: login.php');
    exit;
}

// Handle form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_address'])) {
        $label = $_POST['label'] ?? 'Home';
        $recipient_name = $_POST['recipient_name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $city = $_POST['city'] ?? '';
        $province = $_POST['province'] ?? '';
        $postal_code = $_POST['postal_code'] ?? '';
        $is_default = isset($_POST['is_default']) ? 1 : 0;
        
        // Validate
        $errors = [];
        if (empty($recipient_name)) $errors[] = 'Recipient name is required';
        if (empty($address)) $errors[] = 'Address is required';
        if (empty($city)) $errors[] = 'City is required';
        if (empty($province)) $errors[] = 'Province is required';
        if (empty($postal_code)) $errors[] = 'Postal code is required';
        
        if (empty($errors)) {
            // Create new address
            if (createAddress($_SESSION['user_id'], $label, $recipient_name, $phone, $address, $city, $province, $postal_code, $is_default)) {
                $_SESSION['success'] = 'Address added successfully!';
                header('Location: checkout.php');
                exit;
            } else {
                $error_message = 'Error adding address';
            }
        } else {
            $error_message = implode('<br>', $errors);
        }
    }
}

$page_title = "Add Address - Checkout - Aurélia Thriftique";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Address - Checkout - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <style>
        .checkout-address-page {
            min-height: 100vh;
            padding: 40px 20px 120px;
            background-color: #f8f9fa;
        }
        
        .address-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .address-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .address-header h1 {
            font-size: 36px;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .address-header p {
            color: var(--text-light);
            font-size: 16px;
        }
        
        /* Card sizing fixes */
        .checkout-address-page .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            background: white;
            width: 100%;
            min-height: fit-content;
            height: auto;
        }
        
        .checkout-address-page .card-header {
            background: var(--primary-pink);
            border: none;
            border-radius: 15px 15px 0 0;
            padding: 20px;
            min-height: fit-content;
            height: auto;
        }
        
        .checkout-address-page .card-header h5 {
            color: var(--text-dark);
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .checkout-address-page .card-body {
            padding: 30px;
            min-height: fit-content;
            height: auto;
        }
        
        .btn-primary {
            background-color: var(--accent-pink);
            border-color: var(--accent-pink);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-pink);
            border-color: var(--secondary-pink);
            transform: translateY(-2px);
        }
        
        .btn-outline-secondary {
            color: var(--text-light);
            border: 2px solid var(--secondary-pink);
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary:hover {
            background-color: var(--secondary-pink);
            color: var(--text-dark);
            transform: translateY(-2px);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            background: white;
        }
        
        .card-header {
            background: var(--primary-pink);
            border: none;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
        
        .card-header h5 {
            color: var(--text-dark);
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 10px 15px;
            font-size: 14px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-pink);
            box-shadow: 0 0 0 0.2rem rgba(255, 158, 158, 0.25);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .form-check-input:checked {
            background-color: var(--accent-pink);
            border-color: var(--accent-pink);
        }
        
        .form-check-input {
            width: 20px;
            height: 20px;
            margin-top: 2px;
        }
        
        @media (max-width: 768px) {
            .checkout-address-page {
                padding: 20px 10px 60px;
            }
            
            .address-header h1 {
                font-size: 28px;
            }
            
            .card-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="checkout-address-page">
        <div class="address-container">
            <div class="address-header">
                <h1>Add Shipping Address</h1>
                <p>Add a new shipping address for your order</p>
            </div>
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">New Address Details</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="checkout_address.php">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="label" class="form-label">Address Label</label>
                                <select class="form-select" id="label" name="label" required>
                                    <option value="Home">Home</option>
                                    <option value="Office">Office</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="recipient_name" class="form-label">Recipient Name *</label>
                                <input type="text" class="form-control" id="recipient_name" name="recipient_name" 
                                       value="<?php echo htmlspecialchars($user_data['name'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Street Address *</label>
                            <textarea class="form-control" id="address" name="address" rows="3" 
                                      placeholder="Enter your street address" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="province" class="form-label">Province *</label>
                                <input type="text" class="form-control" id="province" name="province" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="postal_code" class="form-label">Postal Code *</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_default" name="is_default">
                                <label class="form-check-label" for="is_default">
                                    Set as default address
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="checkout.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Checkout
                            </a>
                            <button type="submit" name="add_address" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add Address
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
