// Search Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Auto-suggest functionality
    const searchInput = document.querySelector('.search-input-large');
    let suggestTimeout;
    
    if (searchInput) {
        // Debounced search suggestions
        searchInput.addEventListener('input', function() {
            clearTimeout(suggestTimeout);
            const query = this.value.trim();
            
            if (query.length >= 2) {
                suggestTimeout = setTimeout(() => {
                    showSuggestions(query);
                }, 300);
            } else {
                hideSuggestions();
            }
        });
        
        // Hide suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-input-large') && !e.target.closest('.suggestions-dropdown')) {
                hideSuggestions();
            }
        });
        
        // Handle keyboard navigation
        searchInput.addEventListener('keydown', function(e) {
            const suggestions = document.querySelectorAll('.suggestion-item');
            const activeSuggestion = document.querySelector('.suggestion-item.active');
            
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (activeSuggestion) {
                    activeSuggestion.classList.remove('active');
                    if (activeSuggestion.nextElementSibling) {
                        activeSuggestion.nextElementSibling.classList.add('active');
                    }
                } else if (suggestions.length > 0) {
                    suggestions[0].classList.add('active');
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (activeSuggestion) {
                    activeSuggestion.classList.remove('active');
                    if (activeSuggestion.previousElementSibling) {
                        activeSuggestion.previousElementSibling.classList.add('active');
                    }
                } else if (suggestions.length > 0) {
                    suggestions[suggestions.length - 1].classList.add('active');
                }
            } else if (e.key === 'Enter') {
                if (activeSuggestion) {
                    e.preventDefault();
                    activeSuggestion.click();
                }
            } else if (e.key === 'Escape') {
                hideSuggestions();
            }
        });
    }
    
    // Quick view functionality
    const quickViewButtons = document.querySelectorAll('.btn-quick-view');
    
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const card = this.closest('.search-result-card');
            const productTitle = card.querySelector('h3').textContent;
            const productPrice = card.querySelector('.result-price').textContent;
            
            showQuickView(productTitle, productPrice);
        });
    });
    
    // Add to cart functionality
    const addCartButtons = document.querySelectorAll('.btn-add-cart');
    
    addCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const card = this.closest('.search-result-card');
            const productTitle = card.querySelector('h3').textContent;
            
            addToCartAnimation(this, productTitle);
        });
    });
    
    // Search suggestions function
    function showSuggestions(query) {
        // Mock suggestions - in real app, this would come from API
        const mockSuggestions = [
            { title: 'Summer Dress', category: 'Women' },
            { title: 'Vintage Jacket', category: 'Men' },
            { title: 'Casual Shirt', category: 'Men' },
            { title: 'Designer Bag', category: 'Accessories' },
            { title: 'Classic Jeans', category: 'Women' }
        ].filter(item => 
            item.title.toLowerCase().includes(query.toLowerCase()) ||
            item.category.toLowerCase().includes(query.toLowerCase())
        );
        
        if (mockSuggestions.length > 0) {
            createSuggestionsDropdown(mockSuggestions, query);
        } else {
            hideSuggestions();
        }
    }
    
    // Create suggestions dropdown
    function createSuggestionsDropdown(suggestions, query) {
        // Remove existing dropdown
        hideSuggestions();
        
        const dropdown = document.createElement('div');
        dropdown.className = 'suggestions-dropdown';
        
        suggestions.forEach(suggestion => {
            const item = document.createElement('div');
            item.className = 'suggestion-item';
            item.innerHTML = `
                <div class="suggestion-content">
                    <div class="suggestion-title">${highlightMatch(suggestion.title, query)}</div>
                    <div class="suggestion-category">${suggestion.category}</div>
                </div>
                <div class="suggestion-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>
            `;
            
            item.addEventListener('click', function() {
                searchInput.value = suggestion.title;
                hideSuggestions();
                submitSearch();
            });
            
            dropdown.appendChild(item);
        });
        
        // Position dropdown
        const inputRect = searchInput.getBoundingClientRect();
        dropdown.style.top = (inputRect.bottom + window.scrollY + 5) + 'px';
        dropdown.style.left = inputRect.left + 'px';
        dropdown.style.width = inputRect.width + 'px';
        
        document.body.appendChild(dropdown);
        
        // Add animation
        setTimeout(() => dropdown.classList.add('show'), 10);
    }
    
    // Highlight matching text
    function highlightMatch(text, query) {
        const regex = new RegExp(`(${query})`, 'gi');
        return text.replace(regex, '<strong>$1</strong>');
    }
    
    // Hide suggestions dropdown
    function hideSuggestions() {
        const dropdown = document.querySelector('.suggestions-dropdown');
        if (dropdown) {
            dropdown.classList.remove('show');
            setTimeout(() => dropdown.remove(), 300);
        }
    }
    
    // Submit search
    function submitSearch() {
        const form = searchInput.closest('form');
        if (form) {
            form.submit();
        }
    }
    
    // Quick view modal
    function showQuickView(title, price) {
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
        
        window.closeQuickView = function() {
            modal.remove();
            document.body.style.overflow = 'auto';
        };
    }
    
    // Add to cart animation
    function addToCartAnimation(button, productName) {
        button.innerHTML = '<i class="fas fa-check"></i>';
        button.style.background = 'var(--accent-pink)';
        
        showNotification(`${productName} added to cart!`);
        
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
        
        setTimeout(() => notification.classList.add('show'), 100);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Search history
    function saveSearchQuery(query) {
        if (query.length < 2) return;
        
        let searches = JSON.parse(localStorage.getItem('searchHistory') || '[]');
        searches = searches.filter(s => s !== query);
        searches.unshift(query);
        searches = searches.slice(0, 10); // Keep only last 10 searches
        
        localStorage.setItem('searchHistory', JSON.stringify(searches));
    }
    
    // Load search history
    function loadSearchHistory() {
        const searches = JSON.parse(localStorage.getItem('searchHistory') || '[]');
        return searches;
    }
    
    // Save current search
    const currentQuery = new URLSearchParams(window.location.search).get('q');
    if (currentQuery) {
        saveSearchQuery(currentQuery);
    }
    
    // Add search analytics
    function trackSearch(query, resultsCount) {
        // In a real application, this would send data to analytics service
        console.log('Search tracked:', { query, resultsCount, timestamp: new Date().toISOString() });
    }
    
    // Track current search
    if (currentQuery) {
        const resultsCount = document.querySelectorAll('.search-result-card').length;
        trackSearch(currentQuery, resultsCount);
    }
});

// Add styles for suggestions dropdown
const suggestionStyles = `
    .suggestions-dropdown {
        position: absolute;
        background: var(--white);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        max-height: 300px;
        overflow-y: auto;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.3s ease;
    }
    
    .suggestions-dropdown.show {
        opacity: 1;
        transform: translateY(0);
    }
    
    .suggestion-item {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        cursor: pointer;
        transition: background 0.2s ease;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .suggestion-item:last-child {
        border-bottom: none;
    }
    
    .suggestion-item:hover,
    .suggestion-item.active {
        background: var(--primary-pink);
    }
    
    .suggestion-content {
        flex: 1;
    }
    
    .suggestion-title {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 4px;
    }
    
    .suggestion-title strong {
        color: var(--accent-pink);
    }
    
    .suggestion-category {
        font-size: 0.85rem;
        color: var(--text-light);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .suggestion-arrow {
        color: var(--text-light);
        opacity: 0.5;
        transition: all 0.3s ease;
    }
    
    .suggestion-item:hover .suggestion-arrow {
        opacity: 1;
        transform: translateX(3px);
    }
    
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
    
    @media (max-width: 768px) {
        .suggestions-dropdown {
            left: 15px !important;
            right: 15px;
            width: auto !important;
        }
        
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

// Inject suggestion styles
const suggestionStyleSheet = document.createElement('style');
suggestionStyleSheet.textContent = suggestionStyles;
document.head.appendChild(suggestionStyleSheet);
