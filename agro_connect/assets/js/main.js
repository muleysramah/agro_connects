// assets/js/main.js
// Agro Connect - Main JavaScript File

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Initialize all tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize all popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Phone number validation for Ghana
    window.validateGhanaPhone = function(phone) {
        const phoneRegex = /^(0[2-9]\d{8})$/;
        return phoneRegex.test(phone);
    };
    
    // Confirm delete function
    window.confirmDelete = function(itemName) {
        return confirm('Are you sure you want to delete ' + itemName + '? This action cannot be undone.');
    };
    
    // Live search functionality for products
    window.filterProducts = function(searchTerm) {
        const productCards = document.querySelectorAll('.product-card');
        let visibleCount = 0;
        
        productCards.forEach(card => {
            const title = card.querySelector('.product-title')?.textContent.toLowerCase() || '';
            const farmer = card.querySelector('.farmer-name')?.textContent.toLowerCase() || '';
            const location = card.querySelector('.location')?.textContent.toLowerCase() || '';
            
            if (title.includes(searchTerm.toLowerCase()) || 
                farmer.includes(searchTerm.toLowerCase()) ||
                location.includes(searchTerm.toLowerCase())) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        const noResults = document.getElementById('no-results');
        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    };
    
    // Price formatting
    window.formatPrice = function(price) {
        return '₵' + parseFloat(price).toFixed(2);
    };
    
    // Show loading spinner
    window.showLoading = function(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            const originalHtml = element.innerHTML;
            element.disabled = true;
            element.innerHTML = '<span class="loading-spinner"></span> Loading...';
            return originalHtml;
        }
        return null;
    };
    
    // Hide loading spinner
    window.hideLoading = function(elementId, originalHtml) {
        const element = document.getElementById(elementId);
        if (element && originalHtml) {
            element.disabled = false;
            element.innerHTML = originalHtml;
        }
    };
    
    // AJAX function for fetching messages (real-time updates)
    window.fetchNewMessages = function(lastId, callback) {
        fetch('/agro-connect/api/get_messages.php?last_id=' + lastId)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.messages.length > 0) {
                    callback(data.messages);
                }
            })
            .catch(error => console.error('Error fetching messages:', error));
    };
    
    // Auto-refresh message count on dashboard
    const messageBadge = document.querySelector('.message-badge');
    if (messageBadge) {
        setInterval(function() {
            fetch('/agro-connect/api/get_unread_count.php')
                .then(response => response.json())
                .then(data => {
                    if (data.count > 0) {
                        messageBadge.textContent = data.count;
                        messageBadge.style.display = 'inline-block';
                    } else {
                        messageBadge.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error:', error));
        }, 30000); // Check every 30 seconds
    }
});

// Form validation for registration
function validateRegistration() {
    const password = document.getElementById('password')?.value;
    const confirmPassword = document.getElementById('confirm_password')?.value;
    const phone = document.getElementById('phone')?.value;
    
    if (password && password.length < 6) {
        alert('Password must be at least 6 characters long.');
        return false;
    }
    
    if (password !== confirmPassword) {
        alert('Passwords do not match.');
        return false;
    }
    
    if (phone && !validateGhanaPhone(phone)) {
        alert('Please enter a valid Ghana phone number (e.g., 0241234567)');
        return false;
    }
    
    return true;
}

// Product search with debounce
let searchTimeout;
function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function() {
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            filterProducts(searchInput.value);
        }
    }, 300);
}

// Add to cart / inquiry counter
let inquiryCount = 0;
function trackInquiry() {
    inquiryCount++;
    localStorage.setItem('agro_inquiries', inquiryCount);
}

// Load saved inquiries
function loadInquiryCount() {
    const saved = localStorage.getItem('agro_inquiries');
    if (saved) {
        inquiryCount = parseInt(saved);
        const badge = document.getElementById('inquiry-badge');
        if (badge && inquiryCount > 0) {
            badge.textContent = inquiryCount;
            badge.style.display = 'inline-block';
        }
    }
}

// Smooth scroll to top
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Add scroll to top button dynamically
window.addEventListener('scroll', function() {
    const scrollBtn = document.getElementById('scroll-top-btn');
    if (scrollBtn) {
        if (window.pageYOffset > 300) {
            scrollBtn.style.display = 'block';
        } else {
            scrollBtn.style.display = 'none';
        }
    }
});

// Create scroll to top button if not exists
if (!document.getElementById('scroll-top-btn')) {
    const btn = document.createElement('button');
    btn.id = 'scroll-top-btn';
    btn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    btn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: none;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        font-size: 20px;
        cursor: pointer;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    `;
    btn.onclick = scrollToTop;
    btn.onmouseenter = () => btn.style.backgroundColor = '#1e7e34';
    btn.onmouseleave = () => btn.style.backgroundColor = '#28a745';
    document.body.appendChild(btn);
}