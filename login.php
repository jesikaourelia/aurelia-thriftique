<?php
// Start session
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Check if admin is already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: admin/index.php');
    exit;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/inc/functions.php';
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $loginType = $_POST['login_type'] ?? 'user';
    
    // Validate input
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        if ($loginType === 'admin') {
            // Admin login
            require_once __DIR__ . '/inc/admin_functions.php';
            if (adminLogin($email, $password)) {
                header('Location: admin/index.php');
                exit;
            } else {
                $error = 'Invalid admin credentials';
            }
        } else {
            // User login
            $user = authenticateUser($email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid email or password';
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
    <title>Login - Aurélia Thriftique</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <link rel="stylesheet" href="public/assets/css/auth-enhanced.css">
    <link rel="stylesheet" href="public/assets/css/login-toggle.css">
</head>
<body>
    <div class="auth-container">
        <!-- Left Side - Login Form -->
        <div class="auth-form-container">
            <div class="auth-header">
                <a href="index.php" class="auth-logo">
                    <span class="logo-circle">A</span>
                    Aurélia Thriftique
                </a>
                <h1>Welcome Back!</h1>
                <p>Login to access your account and continue your fashion journey</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="auth-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <input type="hidden" name="login_type" id="login_type" value="user">
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="Enter your email"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password"
                            required
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-group">
                        <input type="checkbox" name="remember" id="remember">
                        <span class="checkmark"></span>
                        Remember me
                    </label>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="auth-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </button>
            </form>

            <div class="auth-divider">
                <span>OR</span>
            </div>

            <div class="social-login">
                <button class="social-btn google-btn">
                    <i class="fab fa-google"></i>
                    Continue with Google
                </button>
                <button class="social-btn facebook-btn">
                    <i class="fab fa-facebook-f"></i>
                    Continue with Facebook
                </button>
            </div>

            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <div class="admin-direct-login">
                    <a href="admin/login.php" class="admin-login-btn">
                        <i class="fas fa-user-shield"></i>
                        Direct Admin Login
                    </a>
                </div>
                <div class="back-to-home">
                    <a href="index.php" class="btn-home">
                        <i class="fas fa-home"></i>
                        Back to Homepage
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Side - Visual -->
        <div class="auth-visual">
            <div class="visual-content">
                <div class="floating-elements">
                    <div class="floating-item item-1">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="floating-item item-2">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="floating-item item-3">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="floating-item item-4">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <div class="auth-message">
                    <h2>Join Our Fashion Community</h2>
                    <p>Create your account and start exploring our curated collection of preloved fashion pieces</p>
                    <div class="auth-features">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Curated Fashion Collection</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Affordable Prices</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Secure Shopping</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Fast Delivery</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="public/assets/js/auth.js"></script>
</body>
</html>
