/**
 * Main Application JavaScript
 * Handles common functionality and event listeners
 */

// Utility Functions

/**
 * Sanitize input to prevent XSS
 */
function sanitize(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Format currency
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-GH', {
        style: 'currency',
        currency: 'GHS'
    }).format(amount);
}

/**
 * Format date
 */
function formatDate(date) {
    return new Intl.DateTimeFormat('en-GH', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    }).format(new Date(date));
}

/**
 * Show toast notification
 */
function showToast(message, type = 'info') {
    const alertClass = `alert-${type}`;
    const toast = document.createElement('div');
    toast.className = `alert ${alertClass} alert-dismissible fade show position-fixed bottom-0 end-0 m-3`;
    toast.style.zIndex = '9999';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => toast.remove(), 4000);
}

/**
 * Show loading spinner
 */
function showLoading() {
    const spinner = document.createElement('div');
    spinner.id = 'loading-spinner';
    spinner.innerHTML = `
        <div class="position-fixed top-50 start-50 translate-middle" style="z-index: 9999;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    document.body.appendChild(spinner);
}

/**
 * Hide loading spinner
 */
function hideLoading() {
    const spinner = document.getElementById('loading-spinner');
    if (spinner) spinner.remove();
}

/**
 * Fetch with error handling
 */
async function fetchApi(url, options = {}) {
    try {
        const response = await fetch(url, options);
        
        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        showToast('Error: ' + error.message, 'danger');
        throw error;
    }
}

/**
 * Initialize tooltips (Bootstrap)
 */
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Initialize popovers (Bootstrap)
 */
function initializePopovers() {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}

/**
 * Setup form submission handlers
 */
function setupFormHandlers() {
    const forms = document.querySelectorAll('form[data-ajax="true"]');
    forms.forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            showLoading();
            
            try {
                const formData = new FormData(form);
                const response = await fetchApi(form.action, {
                    method: form.method || 'POST',
                    body: formData
                });
                
                if (response.success) {
                    showToast(response.message || 'Success!', 'success');
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    }
                } else {
                    showToast(response.error || 'An error occurred', 'danger');
                }
            } catch (error) {
                console.error('Form submission error:', error);
            } finally {
                hideLoading();
            }
        });
    });
}

/**
 * Load and cache data
 */
async function loadAndCacheData(url, storeName) {
    try {
        const response = await fetchApi(url);
        
        if (response.success) {
            // Cache data in IndexedDB
            if (response.data) {
                await idb.put(storeName, response.data);
            }
        }
        
        return response;
    } catch (error) {
        // Try to get from cache
        console.log('Loading from cache due to error');
        const cached = await idb.get(storeName, 1);
        return cached || { error: 'No cached data available' };
    }
}

/**
 * Format time remaining
 */
function getTimeRemaining(deadline) {
    const now = new Date();
    const due = new Date(deadline);
    const diff = due - now;
    
    if (diff < 0) return 'Overdue';
    
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    
    if (days > 0) return `${days}d ${hours}h`;
    if (hours > 0) return `${hours}h ${minutes}m`;
    return `${minutes}m`;
}

/**
 * Initialize app on page load
 */
document.addEventListener('DOMContentLoaded', () => {
    console.log('ATU Student Portal loaded');
    
    // Initialize Bootstrap components
    initializeTooltips();
    initializePopovers();
    
    // Setup form handlers
    setupFormHandlers();
    
    // Check online status
    if (navigator.onLine) {
        console.log('Application is online');
    } else {
        console.log('Application is offline');
        showToast('You are offline. Limited functionality available.', 'warning');
    }
});

/**
 * Log out user
 */
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = '/atu-student-portal/logout';
    }
}
