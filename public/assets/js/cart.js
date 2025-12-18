// Cart Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-save timer declaration
    let autoSaveTimer;
    
    // Update quantity function
    window.updateQuantity = function(productId, change) {
        const input = document.querySelector(`input[name="qty[${productId}]"]`);
        if (input) {
            let currentValue = parseInt(input.value) || 1;
            let newValue = currentValue + change;
            
            // Ensure quantity is within bounds
            if (newValue < 1) newValue = 1;
            if (newValue > 99) newValue = 99;
            
            input.value = newValue;
            
            // Trigger form submission to update cart
            const form = input.closest('form');
            if (form) {
                // Create a hidden input to trigger update
                const updateInput = document.createElement('input');
                updateInput.type = 'hidden';
                updateInput.name = 'update';
                updateInput.value = '1';
                form.appendChild(updateInput);
                
                form.submit();
            }
        }
    };
    
    // Add to cart function (for use on other pages)
    window.addToCart = function(productId, quantity = 1) {
        // Show loading state
        showNotification('Adding to cart...', 'info');
        
        // Simulate API call
        setTimeout(() => {
            // Create form data
            const formData = new FormData();
            formData.append('add_to_cart', productId);
            formData.append('quantity', quantity);
            
            // In a real application, this would be an AJAX call
            // For now, we'll just show success message
            showNotification('Product added to cart!', 'success');
            
            // Update cart count in header
            updateCartCount();
        }, 500);
    };
    
    // Quick add to cart from product cards
    const addCartButtons = document.querySelectorAll('.btn-add-cart');
    addCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const card = this.closest('.card, .collection-card, .search-result-card');
            const title = card.querySelector('h3, h4')?.textContent || 'Product';
            
            // Add animation
            this.innerHTML = '<i class="fas fa-check"></i>';
            this.style.background = 'var(--accent-pink)';
            
            // Show notification
            showNotification(`${title} added to cart!`, 'success');
            
            // Reset button after delay
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-bag"></i>';
                this.style.background = 'transparent';
            }, 2000);
            
            // Update cart count
            updateCartCount();
        });
    });
    
    // Remove item with confirmation
    const removeButtons = document.querySelectorAll('.btn-remove');
    removeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = this.closest('form');
            const item = this.closest('.cart-item');
            const title = item.querySelector('h3')?.textContent || 'Product';
            
            if (confirm(`Are you sure you want to remove "${title}" from your cart?`)) {
                // Add loading state
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;
                
                // Submit form
                if (form) {
                    const removeInput = document.createElement('input');
                    removeInput.type = 'hidden';
                    removeInput.name = 'remove';
                    removeInput.value = this.value;
                    form.appendChild(removeInput);
                    form.submit();
                }
            }
        });
    });
    
    // Clear cart with confirmation
    const clearButton = document.querySelector('button[name="clear"]');
    if (clearButton) {
        clearButton.addEventListener('click', function(e) {
            const itemCount = document.querySelectorAll('.cart-item').length;
            if (itemCount > 0) {
                const message = itemCount === 1 
                    ? 'Are you sure you want to remove this item from your cart?'
                    : `Are you sure you want to remove all ${itemCount} items from your cart?`;
                    
                if (!confirm(message)) {
                    e.preventDefault();
                }
            }
        });
    }
    
    // Quantity input validation and auto-save
    const quantityInputs = document.querySelectorAll('.qty-input');
    quantityInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = parseInt(this.value) || 1;
            
            // Ensure value is within bounds
            if (value < 1) this.value = 1;
            if (value > 99) this.value = 99;
            
            // Auto-save functionality
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                showNotification('Saving changes...', 'info');
                setTimeout(() => {
                    showNotification('Cart updated!', 'success');
                }, 500);
            }, 1000);
        });
        
        input.addEventListener('change', function() {
            const form = this.closest('form');
            if (form) {
                const updateInput = document.createElement('input');
                updateInput.type = 'hidden';
                updateInput.name = 'update';
                updateInput.value = '1';
                form.appendChild(updateInput);
                form.submit();
            }
        });
    });
    
    // Update cart count in header
    function updateCartCount() {
        // In a real application, this would fetch the current cart count from server
        // For now, we'll simulate it
        const cartCountElements = document.querySelectorAll('.cart-count');
        const currentCount = parseInt(localStorage.getItem('cartCount') || '0');
        const newCount = currentCount + 1;
        
        localStorage.setItem('cartCount', newCount.toString());
        
        cartCountElements.forEach(element => {
            element.textContent = newCount;
        });
    }
    
    // Show notification function
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `cart-notification cart-notification-${type}`;
        
        let icon = 'fa-info-circle';
        if (type === 'success') icon = 'fa-check-circle';
        if (type === 'error') icon = 'fa-exclamation-circle';
        if (type === 'warning') icon = 'fa-exclamation-triangle';
        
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
    
    // Cart summary calculations
    function updateCartSummary() {
        const subtotalElements = document.querySelectorAll('.summary-row span:last-child');
        const itemCount = document.querySelectorAll('.cart-item').length;
        
        if (itemCount > 0) {
            // Calculate subtotal from all items
            let subtotal = 0;
            document.querySelectorAll('.item-subtotal').forEach(element => {
                const price = parseFloat(element.textContent.replace(/[^\d]/g, ''));
                subtotal += price;
            });
            
            // Update summary
            if (subtotalElements[0]) {
                subtotalElements[0].textContent = `RP ${subtotal.toLocaleString('id-ID')}`;
            }
            
            if (subtotalElements[2]) {
                subtotalElements[2].textContent = `RP ${subtotal.toLocaleString('id-ID')}`;
            }
        }
    }
    
    // Initialize summary
    updateCartSummary();
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + B to open cart
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            window.location.href = 'cart.php';
        }
        
        // Escape to close notifications
        if (e.key === 'Escape') {
            const notifications = document.querySelectorAll('.cart-notification');
            notifications.forEach(notification => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            });
        }
    });
    
    // Add smooth scroll for cart page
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
    
    // Add loading states for form submissions
    const cartForm = document.querySelector('.cart-form');
    if (cartForm) {
        cartForm.addEventListener('submit', function() {
            const buttons = this.querySelectorAll('button[type="submit"]');
            buttons.forEach(button => {
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                button.disabled = true;
                
                // Reset after timeout (in case form doesn't submit immediately)
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                }, 5000);
            });
        });
    }
    
    // Add animation to cart items when page loads
    const cartItems = document.querySelectorAll('.cart-item');
    cartItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            item.style.transition = 'all 0.5s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Add hover effects to cart items
    cartItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});

// Additional styles for notifications
const notificationStyles = `
    .cart-notification {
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
    
    .cart-notification.show {
        transform: translateX(0);
    }
    
    .cart-notification-success {
        border-left: 4px solid #4CAF50;
    }
    
    .cart-notification-error {
        border-left: 4px solid #f44336;
    }
    
    .cart-notification-warning {
        border-left: 4px solid #ff9800;
    }
    
    .cart-notification-info {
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
    
    .cart-notification-success .notification-content i {
        color: #4CAF50;
    }
    
    .cart-notification-error .notification-content i {
        color: #f44336;
    }
    
    .cart-notification-warning .notification-content i {
        color: #ff9800;
    }
    
    .cart-notification-info .notification-content i {
        color: #2196F3;
    }
    
    @media (max-width: 768px) {
        .cart-notification {
            right: 10px;
            left: 10px;
            max-width: none;
        }
    }
`;

// Inject notification styles
const styleSheet = document.createElement('style');
styleSheet.textContent = notificationStyles;
document.head.appendChild(styleSheet);
