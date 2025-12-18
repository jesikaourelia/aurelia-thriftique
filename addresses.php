<?php
require_once __DIR__ . '/inc/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user data
$user_data = getUserById($_SESSION['user_id']);
if (!$user_data) {
    header('Location: login.php');
    exit;
}

// Handle form submissions
$success_message = '';
$error_message = '';
$editing_address = null;

// Handle add/edit address
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_address'])) {
        $address_id = $_POST['address_id'] ?? '';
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
        
        if (empty($errors)) {
            if ($address_id) {
                // Update existing address
                if (updateAddress($address_id, $_SESSION['user_id'], $label, $recipient_name, $phone, $address, $city, $province, $postal_code, $is_default)) {
                    $success_message = 'Address updated successfully!';
                } else {
                    $error_message = 'Error updating address';
                }
            } else {
                // Create new address
                if (createAddress($_SESSION['user_id'], $label, $recipient_name, $phone, $address, $city, $province, $postal_code, $is_default)) {
                    $success_message = 'Address added successfully!';
                } else {
                    $error_message = 'Error adding address';
                }
            }
        } else {
            $error_message = implode('<br>', $errors);
        }
    }
    
    // Handle delete address
    if (isset($_POST['delete_address'])) {
        $address_id = $_POST['address_id'] ?? '';
        if (deleteAddress($address_id, $_SESSION['user_id'])) {
            $success_message = 'Address deleted successfully!';
        } else {
            $error_message = 'Error deleting address';
        }
    }
    
    // Handle set default address
    if (isset($_POST['set_default'])) {
        $address_id = $_POST['address_id'] ?? '';
        if (setDefaultAddress($address_id, $_SESSION['user_id'])) {
            $success_message = 'Default address updated!';
        } else {
            $error_message = 'Error setting default address';
        }
    }
}

// Handle edit request
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing_address = getAddressById($_GET['edit'], $_SESSION['user_id']);
}

// Get all addresses
$addresses = getUserAddresses($_SESSION['user_id']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Addresses - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <style>
        .addresses-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffeef8 0%, #fff5f8 100%);
            padding: 40px 20px;
        }
        
        .addresses-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .addresses-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .addresses-header h1 {
            font-size: 48px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .addresses-header p {
            font-size: 18px;
            color: var(--text-light);
        }
        
        .addresses-content {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 40px;
            align-items: start;
        }
        
        .addresses-sidebar {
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
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-pink), var(--secondary-pink));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: white;
            font-weight: 600;
        }
        
        .user-name {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }
        
        .user-email {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .addresses-nav {
            list-style: none;
            padding: 0;
        }
        
        .addresses-nav li {
            margin-bottom: 5px;
        }
        
        .addresses-nav a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .addresses-nav a:hover,
        .addresses-nav a.active {
            background: var(--accent-pink);
            color: white;
        }
        
        .addresses-nav i {
            width: 20px;
            margin-right: 12px;
        }
        
        .addresses-main {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .addresses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        
        .address-card {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .address-card:hover {
            border-color: var(--accent-pink);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.15);
            transform: translateY(-2px);
        }
        
        .address-card.default {
            border-color: var(--accent-pink);
            background: linear-gradient(135deg, #fff5f8 0%, #ffeef8 100%);
        }
        
        .default-badge {
            position: absolute;
            top: -10px;
            right: 20px;
            background: var(--accent-pink);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .address-label {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .address-label i {
            color: var(--accent-pink);
            font-size: 16px;
        }
        
        .address-recipient {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .address-phone {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 12px;
        }
        
        .address-text {
            color: var(--text-dark);
            line-height: 1.5;
            margin-bottom: 8px;
        }
        
        .address-location {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .address-actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-small {
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .btn-edit {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .btn-edit:hover {
            background: #bbdefb;
        }
        
        .btn-delete {
            background: #ffebee;
            color: #d32f2f;
        }
        
        .btn-delete:hover {
            background: #ffcdd2;
        }
        
        .btn-default {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .btn-default:hover {
            background: #c8e6c9;
        }
        
        .add-address-btn {
            width: 100%;
            padding: 16px;
            border: 2px dashed var(--accent-pink);
            border-radius: 15px;
            background: transparent;
            color: var(--accent-pink);
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .add-address-btn:hover {
            background: var(--accent-pink);
            color: white;
            border-style: solid;
        }
        
        .address-form {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-pink);
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: auto;
            accent-color: var(--accent-pink);
        }
        
        .form-actions {
            display: flex;
            gap: 12px;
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
            font-size: 1rem;
        }
        
        .btn-primary {
            background-color: var(--accent-pink);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-pink);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }
        
        .empty-state i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: var(--text-dark);
        }
        
        @media (max-width: 768px) {
            .addresses-content {
                grid-template-columns: 1fr;
            }
            
            .addresses-sidebar {
                position: static;
            }
            
            .addresses-grid {
                grid-template-columns: 1fr;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="addresses-page">
        <div class="addresses-container">
            <div class="addresses-header">
                <h1>My Addresses</h1>
                <p>Manage your shipping addresses for faster checkout</p>
            </div>

            <div class="addresses-content">
                <aside class="addresses-sidebar">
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

                    <nav>
                        <ul class="addresses-nav">
                            <li><a href="account.php"><i class="fas fa-arrow-left"></i> Back to Account</a></li>
                            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                            <li><a href="#" class="active"><i class="fas fa-map-marker-alt"></i> Addresses</a></li>
                            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </nav>
                </aside>

                <div class="addresses-main">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($editing_address || !isset($_GET['edit'])): ?>
                        <div class="address-form">
                            <h3 class="section-title">
                                <?php echo $editing_address ? 'Edit Address' : 'Add New Address'; ?>
                            </h3>
                            
                            <form method="POST">
                                <input type="hidden" name="address_id" value="<?php echo $editing_address['id'] ?? ''; ?>">
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="label">Address Label</label>
                                        <select id="label" name="label">
                                            <option value="Home" <?php echo ($editing_address['label'] ?? '') === 'Home' ? 'selected' : ''; ?>>Home</option>
                                            <option value="Office" <?php echo ($editing_address['label'] ?? '') === 'Office' ? 'selected' : ''; ?>>Office</option>
                                            <option value="Other" <?php echo ($editing_address['label'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="recipient_name">Recipient Name *</label>
                                        <input 
                                            type="text" 
                                            id="recipient_name" 
                                            name="recipient_name" 
                                            value="<?php echo htmlspecialchars($editing_address['recipient_name'] ?? ''); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input 
                                            type="tel" 
                                            id="phone" 
                                            name="phone" 
                                            value="<?php echo htmlspecialchars($editing_address['phone'] ?? ''); ?>"
                                            placeholder="+62 812-3456-7890"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="postal_code">Postal Code</label>
                                        <input 
                                            type="text" 
                                            id="postal_code" 
                                            name="postal_code" 
                                            value="<?php echo htmlspecialchars($editing_address['postal_code'] ?? ''); ?>"
                                            placeholder="12345"
                                        >
                                    </div>

                                    <div class="form-group full-width">
                                        <label for="address">Street Address *</label>
                                        <textarea 
                                            id="address" 
                                            name="address" 
                                            required
                                            placeholder="Jl. Fashion No. 123, Jakarta Selatan"
                                        ><?php echo htmlspecialchars($editing_address['address'] ?? ''); ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input 
                                            type="text" 
                                            id="city" 
                                            name="city" 
                                            value="<?php echo htmlspecialchars($editing_address['city'] ?? ''); ?>"
                                            placeholder="Jakarta Selatan"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="province">Province</label>
                                        <input 
                                            type="text" 
                                            id="province" 
                                            name="province" 
                                            value="<?php echo htmlspecialchars($editing_address['province'] ?? ''); ?>"
                                            placeholder="DKI Jakarta"
                                        >
                                    </div>
                                </div>

                                <div class="checkbox-group">
                                    <input type="checkbox" name="is_default" id="is_default" <?php echo ($editing_address['is_default'] ?? 0) ? 'checked' : ''; ?>>
                                    <label for="is_default">Set as default address</label>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" name="save_address" class="btn btn-primary">
                                        <i class="fas fa-save"></i>
                                        <?php echo $editing_address ? 'Update Address' : 'Add Address'; ?>
                                    </button>
                                    <a href="addresses.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i>
                                        Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>

                    <div class="section-header">
                        <h2 class="section-title">Saved Addresses</h2>
                        <span><?php echo count($addresses); ?> address(es)</span>
                    </div>

                    <?php if (!empty($addresses)): ?>
                        <div class="addresses-grid">
                            <?php foreach ($addresses as $address): ?>
                                <div class="address-card <?php echo $address['is_default'] ? 'default' : ''; ?>">
                                    <?php if ($address['is_default']): ?>
                                        <span class="default-badge">Default</span>
                                    <?php endif; ?>
                                    
                                    <div class="address-label">
                                        <i class="fas fa-<?php echo $address['label'] === 'Home' ? 'home' : ($address['label'] === 'Office' ? 'briefcase' : 'map-marker-alt'); ?>"></i>
                                        <?php echo htmlspecialchars($address['label']); ?>
                                    </div>
                                    
                                    <div class="address-recipient"><?php echo htmlspecialchars($address['recipient_name']); ?></div>
                                    <?php if ($address['phone']): ?>
                                        <div class="address-phone"><?php echo htmlspecialchars($address['phone']); ?></div>
                                    <?php endif; ?>
                                    
                                    <div class="address-text"><?php echo htmlspecialchars($address['address']); ?></div>
                                    <?php if ($address['city'] || $address['province']): ?>
                                        <div class="address-location">
                                            <?php 
                                            $location_parts = [];
                                            if ($address['city']) $location_parts[] = htmlspecialchars($address['city']);
                                            if ($address['province']) $location_parts[] = htmlspecialchars($address['province']);
                                            if ($address['postal_code']) $location_parts[] = htmlspecialchars($address['postal_code']);
                                            echo implode(', ', $location_parts);
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="address-actions">
                                        <a href="addresses.php?edit=<?php echo $address['id']; ?>" class="btn-small btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <?php if (!$address['is_default']): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="address_id" value="<?php echo $address['id']; ?>">
                                                <button type="submit" name="set_default" class="btn-small btn-default">
                                                    <i class="fas fa-star"></i> Set Default
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                            <input type="hidden" name="address_id" value="<?php echo $address['id']; ?>">
                                            <button type="submit" name="delete_address" class="btn-small btn-delete">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-map-marked-alt"></i>
                            <h3>No Addresses Yet</h3>
                            <p>Add your first address to make checkout faster</p>
                        </div>
                    <?php endif; ?>

                    <?php if (!$editing_address): ?>
                        <button class="add-address-btn" onclick="window.location.href='addresses.php?edit=new'">
                            <i class="fas fa-plus"></i>
                            Add New Address
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
