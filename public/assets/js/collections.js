// Collections Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Category filtering
    const categoryItems = document.querySelectorAll('.category-item');
    const collectionCards = document.querySelectorAll('.collection-card');
    
    // Add click event to category items
    categoryItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all items
            categoryItems.forEach(cat => cat.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Get selected category
            const selectedCategory = this.querySelector('a').getAttribute('data-category');
            
            // Filter products
            filterProducts(selectedCategory);
        });
    });
    
    // Filter products function
    function filterProducts(category) {
        collectionCards.forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            
            if (category === 'all' || cardCategory === category) {
                card.classList.remove('hidden');
                card.classList.add('visible');
            } else {
                card.classList.remove('visible');
                card.classList.add('hidden');
            }
        });
        
        // Update grid layout
        updateGridLayout();
    }
    
    // Update grid layout after filtering
    function updateGridLayout() {
        const grid = document.querySelector('.collections-grid');
        const visibleCards = grid.querySelectorAll('.collection-card.visible');
        
        if (visibleCards.length === 0) {
            // Show no products message
            if (!grid.querySelector('.no-products')) {
                const noProducts = document.createElement('div');
                noProducts.className = 'no-products';
                noProducts.innerHTML = `
                    <div class="no-products-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>No products found</h3>
                    <p>Try selecting a different category</p>
                `;
                grid.appendChild(noProducts);
            }
        } else {
            // Remove no products message if exists
            const noProducts = grid.querySelector('.no-products');
            if (noProducts) {
                noProducts.remove();
            }
        }
    }
    
    // Quick view functionality
    const quickViewButtons = document.querySelectorAll('.btn-quick-view');
    
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const card = this.closest('.collection-card');
            const productTitle = card.querySelector('h3').textContent;
            const productPrice = card.querySelector('.price').textContent;
            
            // Create quick view modal (simplified version)
            showQuickView(productTitle, productPrice);
        });
    });
    
    // Add to cart functionality
    const addCartButtons = document.querySelectorAll('.btn-add-cart');
    
    addCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const card = this.closest('.collection-card');
            const productTitle = card.querySelector('h3').textContent;
            
            // Add to cart animation
            addToCartAnimation(this, productTitle);
        });
    });
    
    // Load more functionality
    const loadMoreBtn = document.querySelector('.btn-load-more');
    
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            loadMoreProducts();
        });
    }
    
    // Quick view modal function
    function showQuickView(title, price) {
        // Create modal overlay
        const modal = document.createElement('div');
        modal.className = 'quick-view-modal';
        modal.innerHTML = `
            <div class="modal-overlay" onclick="closeQuickView()"></div>
            <div class="modal-content">
                <button class="modal-close" onclick="closeQuickView()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-body">
                    <h2>${title}</h2>
                    <div class="modal-price">${price}</div>
                    <p>Quick view of the product details would go here.</p>
                    <button class="btn btn-primary">View Full Details</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        document.body.style.overflow = 'hidden';
        
        // Add to global scope for close function
        window.closeQuickView = function() {
            modal.remove();
            document.body.style.overflow = 'auto';
        };
    }
    
    // Add to cart animation
    function addToCartAnimation(button, productName) {
        // Add animation class
        button.innerHTML = '<i class="fas fa-check"></i>';
        button.style.background = 'var(--accent-pink)';
        
        // Show notification
        showNotification(`${productName} added to cart!`);
        
        // Reset button after delay
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-shopping-bag"></i>';
            button.style.background = 'transparent';
        }, 2000);
    }
    
    // Show notification
    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'cart-notification';
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        // Hide and remove notification
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    // Load more products (simulation)
    function loadMoreProducts() {
        const button = document.querySelector('.btn-load-more');
        const grid = document.querySelector('.collections-grid');
        
        // Show loading state
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        button.disabled = true;
        
        // Simulate loading delay
        setTimeout(() => {
            // In a real application, this would load actual products from server
            // For now, we'll just show a message
            showNotification('No more products to load');
            
            // Reset button
            button.innerHTML = '<i class="fas fa-plus"></i> Load More Products';
            button.disabled = false;
        }, 1500);
    }
    
    // Add smooth scroll behavior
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

// Add styles for modal and notifications
const additionalStyles = `
    .quick-view-modal {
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
        padding: 40px;
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        z-index: 1001;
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
    }
    
    .modal-close:hover {
        color: var(--text-dark);
    }
    
    .modal-body h2 {
        margin-bottom: 10px;
        color: var(--text-dark);
    }
    
    .modal-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--accent-pink);
        margin-bottom: 20px;
    }
    
    .cart-notification {
        position: fixed;
        top: 100px;
        right: 20px;
        background: var(--white);
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        padding: 15px 20px;
        z-index: 1000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
    }
    
    .cart-notification.show {
        transform: translateX(0);
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .notification-content i {
        color: #4CAF50;
        font-size: 1.2rem;
    }
    
    .no-products {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: var(--text-light);
    }
    
    .no-products-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .no-products h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: var(--text-dark);
    }
    
    @media (max-width: 768px) {
        .modal-content {
            padding: 30px 20px;
            margin: 20px;
        }
        
        .cart-notification {
            right: 10px;
            left: 10px;
            transform: translateY(-100px);
        }
        
        .cart-notification.show {
            transform: translateY(0);
        }
    }
`;

// Inject additional styles
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);
