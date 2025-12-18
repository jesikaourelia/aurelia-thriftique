// Authentication JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Password toggle functionality
    window.togglePassword = function(inputId) {
        const input = document.getElementById(inputId);
        const button = input.nextElementSibling;
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    };
    
    // Form validation
    const authForms = document.querySelectorAll('.auth-form');
    
    authForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const submitButton = form.querySelector('.auth-btn');
            const originalText = submitButton.innerHTML;
            
            // Show loading state
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            submitButton.disabled = true;
            
            // Basic validation
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            // Email validation
            const emailField = form.querySelector('input[type="email"]');
            if (emailField && emailField.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value)) {
                    isValid = false;
                    emailField.classList.add('error');
                    showNotification('Please enter a valid email address', 'error');
                }
            }
            
            // Password confirmation for register form
            const passwordField = form.querySelector('#password');
            const confirmPasswordField = form.querySelector('#confirm_password');
            
            if (passwordField && confirmPasswordField) {
                if (passwordField.value !== confirmPasswordField.value) {
                    isValid = false;
                    confirmPasswordField.classList.add('error');
                    showNotification('Passwords do not match', 'error');
                }
            }
            
            // Password strength validation
            if (passwordField && passwordField.value) {
                if (passwordField.value.length < 6) {
                    isValid = false;
                    passwordField.classList.add('error');
                    showNotification('Password must be at least 6 characters long', 'error');
                }
            }
            
            // Terms validation for register form
            const termsCheckbox = form.querySelector('#terms');
            if (termsCheckbox && !termsCheckbox.checked) {
                isValid = false;
                showNotification('Please agree to the terms and conditions', 'error');
            }
            
            setTimeout(() => {
                if (!isValid) {
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                    e.preventDefault();
                }
            }, 500);
        });
    });
    
    // Remove error class on input
    const inputs = document.querySelectorAll('.auth-form input');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('error');
        });
    });
    
    // Social login handlers
    const socialButtons = document.querySelectorAll('.social-btn');
    socialButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const provider = this.classList.contains('google-btn') ? 'Google' : 'Facebook';
            showNotification(`${provider} login is not available yet`, 'info');
        });
    });
    
    // Forgot password handler
    const forgotPasswordLink = document.querySelector('.forgot-password');
    if (forgotPasswordLink) {
        forgotPasswordLink.addEventListener('click', function(e) {
            e.preventDefault();
            showNotification('Password reset feature coming soon', 'info');
        });
    }
    
    // Terms link handler
    const termsLinks = document.querySelectorAll('.terms-link');
    termsLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            showTermsModal();
        });
    });
    
    // Show notification function
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `auth-notification auth-notification-${type}`;
        
        let icon = 'fa-info-circle';
        if (type === 'error') icon = 'fa-exclamation-circle';
        if (type === 'success') icon = 'fa-check-circle';
        
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas ${icon}"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => notification.classList.add('show'), 10);
        
        // Hide and remove notification
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Show terms modal
    function showTermsModal() {
        const modal = document.createElement('div');
        modal.className = 'terms-modal';
        modal.innerHTML = `
            <div class="modal-overlay" onclick="closeTermsModal()"></div>
            <div class="modal-content">
                <button class="modal-close" onclick="closeTermsModal()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-body">
                    <h2>Terms and Conditions</h2>
                    <div class="terms-content">
                        <h3>1. Account Registration</h3>
                        <p>By creating an account with Aurélia Thriftique, you agree to provide accurate and complete information.</p>
                        
                        <h3>2. Privacy Policy</h3>
                        <p>We respect your privacy and are committed to protecting your personal information. Your data will be used in accordance with our privacy policy.</p>
                        
                        <h3>3. Product Information</h3>
                        <p>All products listed on our platform are preloved items. We strive to provide accurate descriptions and images of all products.</p>
                        
                        <h3>4. Payment and Pricing</h3>
                        <p>All prices are listed in Indonesian Rupiah (IDR). We accept various payment methods as indicated on our platform.</p>
                        
                        <h3>5. Shipping and Delivery</h3>
                        <p>We offer shipping within Indonesia. Delivery times may vary depending on your location.</p>
                        
                        <h3>6. Returns and Refunds</h3>
                        <p>Returns are accepted within 7 days of delivery if the product doesn't match the description. Please review our return policy for details.</p>
                        
                        <h3>7. User Responsibilities</h3>
                        <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities under your account.</p>
                        
                        <h3>8. Prohibited Activities</h3>
                        <p>You may not use our platform for any illegal or unauthorized purpose.</p>
                        
                        <h3>9. Intellectual Property</h3>
                        <p>All content on our platform, including text, graphics, and images, is the property of Aurélia Thriftique.</p>
                        
                        <h3>10. Changes to Terms</h3>
                        <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting.</p>
                    </div>
                    <div class="modal-actions">
                        <button class="btn btn-primary" onclick="closeTermsModal()">I Understand</button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        document.body.style.overflow = 'hidden';
        
        window.closeTermsModal = function() {
            modal.remove();
            document.body.style.overflow = 'auto';
        };
    }
    
    // Add input animations
    const inputGroups = document.querySelectorAll('.input-group');
    inputGroups.forEach(group => {
        const input = group.querySelector('input');
        const icon = group.querySelector('i');
        
        if (input && icon) {
            input.addEventListener('focus', function() {
                icon.style.color = 'var(--accent-pink)';
            });
            
            input.addEventListener('blur', function() {
                icon.style.color = 'var(--text-light)';
            });
        }
    });
    
    // Add form field animations
    const formGroups = document.querySelectorAll('.form-group');
    formGroups.forEach(group => {
        const label = group.querySelector('label');
        const input = group.querySelector('input');
        
        if (label && input) {
            input.addEventListener('focus', function() {
                label.style.color = 'var(--accent-pink)';
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    label.style.color = 'var(--text-dark)';
                }
            });
        }
    });
    
    // Check URL parameters for error messages
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    
    if (error) {
        switch(error) {
            case 'login_failed':
                showNotification('Login failed. Please check your credentials.', 'error');
                break;
            case 'session_expired':
                showNotification('Your session has expired. Please login again.', 'info');
                break;
            case 'access_denied':
                showNotification('Access denied. Please login to continue.', 'info');
                break;
            default:
                showNotification('An error occurred. Please try again.', 'error');
        }
        
        // Clean URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        // Escape key to close modals
        if (e.key === 'Escape') {
            const modal = document.querySelector('.terms-modal');
            if (modal) {
                modal.remove();
                document.body.style.overflow = 'auto';
            }
        }
        
        // Enter key on form submission
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
            const form = e.target.closest('.auth-form');
            if (form) {
                const submitButton = form.querySelector('.auth-btn');
                if (submitButton && !submitButton.disabled) {
                    submitButton.click();
                }
            }
        }
    });
    
    // Add smooth scroll for any anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Additional styles for notifications and modals
const additionalStyles = `
    .auth-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: var(--white);
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        padding: 15px 20px;
        z-index: 1000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        max-width: 350px;
    }
    
    .auth-notification.show {
        transform: translateX(0);
    }
    
    .auth-notification-error {
        border-left: 4px solid #f44336;
    }
    
    .auth-notification-success {
        border-left: 4px solid #4CAF50;
    }
    
    .auth-notification-info {
        border-left: 4px solid #2196F3;
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .notification-content i {
        font-size: 1.2rem;
    }
    
    .auth-notification-error .notification-content i {
        color: #f44336;
    }
    
    .auth-notification-success .notification-content i {
        color: #4CAF50;
    }
    
    .auth-notification-info .notification-content i {
        color: #2196F3;
    }
    
    .terms-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
    }
    
    .modal-content {
        position: relative;
        background: var(--white);
        border-radius: 20px;
        padding: 0;
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow: hidden;
        z-index: 1001;
        display: flex;
        flex-direction: column;
    }
    
    .modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--text-light);
        transition: color 0.3s ease;
        z-index: 1002;
    }
    
    .modal-close:hover {
        color: var(--text-dark);
    }
    
    .modal-body {
        padding: 40px;
        overflow-y: auto;
    }
    
    .modal-body h2 {
        margin-bottom: 25px;
        color: var(--text-dark);
        font-size: 1.8rem;
    }
    
    .terms-content {
        margin-bottom: 30px;
    }
    
    .terms-content h3 {
        color: var(--text-dark);
        font-size: 1.1rem;
        margin: 20px 0 10px;
    }
    
    .terms-content p {
        color: var(--text-light);
        line-height: 1.6;
        margin-bottom: 15px;
    }
    
    .modal-actions {
        display: flex;
        justify-content: center;
        padding-top: 20px;
        border-top: 1px solid #e0e0e0;
    }
    
    .btn-primary {
        background: var(--accent-pink);
        color: var(--white);
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        background: var(--text-dark);
    }
    
    .auth-form input.error {
        border-color: #f44336 !important;
        box-shadow: 0 0 0 4px rgba(244, 67, 54, 0.1) !important;
    }
    
    @media (max-width: 768px) {
        .auth-notification {
            right: 10px;
            left: 10px;
            max-width: none;
        }
        
        .modal-content {
            margin: 20px;
            width: calc(100% - 40px);
        }
        
        .modal-body {
            padding: 30px 20px;
        }
        
        .modal-body h2 {
            font-size: 1.5rem;
        }
    }
`;

// Inject additional styles
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);
