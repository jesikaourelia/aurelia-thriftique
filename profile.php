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

// Handle profile update
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle photo upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $upload_result = uploadProfilePhoto($_SESSION['user_id'], $_FILES['profile_photo']);
        if ($upload_result['success']) {
            $success_message = 'Profile photo updated successfully!';
            // Refresh user data
            $user_data = getUserById($_SESSION['user_id']);
        } else {
            $error_message = $upload_result['error'];
        }
    }
    
    // Handle delete photo
    if (isset($_POST['delete_photo'])) {
        if (deleteProfilePhoto($_SESSION['user_id'])) {
            $success_message = 'Profile photo deleted successfully!';
            // Refresh user data
            $user_data = getUserById($_SESSION['user_id']);
        } else {
            $error_message = 'Error deleting profile photo';
        }
    }
    
    // Handle form data update
    if (isset($_POST['save_profile']) || (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK)) {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Only validate and save profile data if save_profile is clicked
        if (isset($_POST['save_profile'])) {
            // Validate basic info
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Name is required';
            }
            
            if (empty($email)) {
                $errors[] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
            
            // Check if email is being changed and if it already exists
            if ($email !== $user_data['email']) {
                global $pdo;
                $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
                $stmt->execute([':email' => $email, ':id' => $_SESSION['user_id']]);
                if ($stmt->fetch()) {
                    $errors[] = 'Email already exists';
                }
            }
            
            // Validate password change if attempted
            if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
                if (empty($current_password)) {
                    $errors[] = 'Current password is required to change password';
                } elseif (!password_verify($current_password, $user_data['password'])) {
                    $errors[] = 'Current password is incorrect';
                }
                
                if (empty($new_password)) {
                    $errors[] = 'New password is required';
                } elseif (strlen($new_password) < 6) {
                    $errors[] = 'New password must be at least 6 characters';
                }
                
                if ($new_password !== $confirm_password) {
                    $errors[] = 'New passwords do not match';
                }
            }
            
            if (empty($errors)) {
                global $pdo;
                
                try {
                    // Update basic info
                    $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id');
                    $stmt->execute([
                        ':name' => $name,
                        ':email' => $email,
                        ':phone' => $phone,
                        ':address' => $address,
                        ':id' => $_SESSION['user_id']
                    ]);
                    
                    // Update password if provided
                    if (!empty($new_password)) {
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
                        $stmt->execute([
                            ':password' => $hashed_password,
                            ':id' => $_SESSION['user_id']
                        ]);
                    }
                    
                    // Update session data
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    
                    // Refresh user data
                    $user_data = getUserById($_SESSION['user_id']);
                    
                    if (!$success_message) {
                        $success_message = 'Profile updated successfully!';
                    }
                    
                } catch (PDOException $e) {
                    $error_message = 'Error updating profile. Please try again.';
                }
            } else {
                $error_message = implode('<br>', $errors);
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile - Aurélia Thriftique</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <style>
        .profile-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffeef8 0%, #fff5f8 100%);
            padding: 40px 20px;
        }
        
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .profile-header h1 {
            font-size: 48px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .profile-header p {
            font-size: 18px;
            color: var(--text-light);
        }
        
        .profile-content {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 40px;
            align-items: start;
        }
        
        .profile-sidebar {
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
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-pink), var(--secondary-pink));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 48px;
            color: white;
            font-weight: 600;
            position: relative;
        }
        
        .avatar-upload {
            position: absolute;
            bottom: 0;
            right: 0;
            background: var(--accent-pink);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid white;
            transition: all 0.3s ease;
        }
        
        .avatar-upload:hover {
            transform: scale(1.1);
        }
        
        .avatar-upload input {
            display: none;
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
        
        .profile-nav {
            list-style: none;
            padding: 0;
        }
        
        .profile-nav li {
            margin-bottom: 5px;
        }
        
        .profile-nav a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .profile-nav a:hover,
        .profile-nav a.active {
            background: var(--accent-pink);
            color: white;
        }
        
        .profile-nav i {
            width: 20px;
            margin-right: 12px;
        }
        
        .profile-main {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 24px;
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
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-pink);
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .password-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 40px;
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
        
        .form-actions {
            display: flex;
            gap: 16px;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .profile-content {
                grid-template-columns: 1fr;
            }
            
            .profile-sidebar {
                position: static;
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

    <main class="profile-page">
        <div class="profile-container">
            <div class="profile-header">
                <h1>Edit Profile</h1>
                <p>Update your personal information and preferences</p>
            </div>

            <div class="profile-content">
                <aside class="profile-sidebar">
                    <div class="user-profile">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="user-avatar">
                                <?php if ($user_data['profile_photo']): ?>
                                    <img src="public/assets/profile/<?php echo htmlspecialchars($user_data['profile_photo']); ?>" alt="Profile Photo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                    <label class="avatar-upload">
                                        <i class="fas fa-camera"></i>
                                        <input type="file" name="profile_photo" accept="image/*" onchange="this.form.submit()">
                                    </label>
                                <?php else: ?>
                                    <?php echo strtoupper(substr($user_data['name'], 0, 1)); ?>
                                    <label class="avatar-upload">
                                        <i class="fas fa-camera"></i>
                                        <input type="file" name="profile_photo" accept="image/*" onchange="this.form.submit()">
                                    </label>
                                <?php endif; ?>
                            </div>
                            <div class="user-name"><?php echo htmlspecialchars($user_data['name']); ?></div>
                            <div class="user-email"><?php echo htmlspecialchars($user_data['email']); ?></div>
                            <?php if ($user_data['profile_photo']): ?>
                                <button type="submit" name="delete_photo" class="btn-small btn-delete" style="font-size: 12px; padding: 6px 12px; margin-top: 10px;">
                                    <i class="fas fa-trash"></i> Remove Photo
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>

                    <nav>
                        <ul class="profile-nav">
                            <li><a href="account.php"><i class="fas fa-arrow-left"></i> Back to Account</a></li>
                            <li><a href="#" class="active"><i class="fas fa-user"></i> Edit Profile</a></li>
                            <li><a href="addresses.php"><i class="fas fa-map-marker-alt"></i> Addresses</a></li>
                            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </nav>
                </aside>

                <div class="profile-main">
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

                    <form method="POST" enctype="multipart/form-data" style="position: relative;">
                        <h2 class="section-title">Personal Information</h2>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="<?php echo htmlspecialchars($user_data['name']); ?>"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="<?php echo htmlspecialchars($user_data['email']); ?>"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>"
                                    placeholder="+62 812-3456-7890"
                                >
                            </div>

                            <div class="form-group">
                                <label for="address">Address</label>
                                <input 
                                    type="text" 
                                    id="address" 
                                    name="address" 
                                    value="<?php echo htmlspecialchars($user_data['address'] ?? ''); ?>"
                                    placeholder="Jl. Fashion No. 123, Jakarta Selatan"
                                >
                            </div>
                        </div>

                        <div class="password-section">
                            <h3 class="section-title">Change Password</h3>
                            <p style="color: var(--text-light); margin-bottom: 20px;">Leave blank if you don't want to change your password</p>
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <input 
                                        type="password" 
                                        id="current_password" 
                                        name="current_password"
                                        placeholder="Enter current password"
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="new_password">New Password</label>
                                    <input 
                                        type="password" 
                                        id="new_password" 
                                        name="new_password"
                                        placeholder="Enter new password"
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password">Confirm New Password</label>
                                    <input 
                                        type="password" 
                                        id="confirm_password" 
                                        name="confirm_password"
                                        placeholder="Confirm new password"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="save_profile" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Save Changes
                            </button>
                            <a href="account.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
