// Cuzzi Poultry Farm - Main JavaScript

// Global variables
let cartData = {
    items: [],
    total: 0
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
    // Auto-hide flash messages after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Global variables
const API_BASE = './api/cart.php'; // Try relative path first

// Cart functionality
async function showCart() {
    try {
        const response = await fetch('./api/cart.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        console.log('Cart API response:', result); // Debug log
        
        if (!result.success) {
            throw new Error(result.message || 'Failed to load cart');
        }
        
        cartData = result;
        
        if (!result.items || result.items.length === 0) {
            document.getElementById('cart-items').innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Your cart is empty</p>
                    <a href="products.php" class="btn btn-primary">Shop Now</a>
                </div>
            `;
        } else {
            let cartHTML = '';
            result.items.forEach(item => {
                cartHTML += `
                    <div class="cart-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>${item.name}</h6>
                                <small class="text-muted">${format_price(item.price)} per ${item.unit}</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="number" class="form-control form-control-sm me-2 quantity-input" 
                                       value="${item.quantity}" min="1" max="${item.stock || 999}"
                                       onchange="updateQuantity(${item.id}, this.value)">
                                <span class="me-3 fw-bold">${format_price(item.price * item.quantity)}</span>
                                <button class="btn btn-sm btn-danger" onclick="removeFromCart(${item.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            document.getElementById('cart-items').innerHTML = cartHTML;
        }
        
        document.getElementById('cart-total').textContent = format_price(result.total || 0);
        
        const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
        cartModal.show();
    } catch (error) {
        console.error('Error loading cart:', error);
        showToast('Error loading cart: ' + error.message, 'error');
    }
}

async function addToCart(productId, event) {
    try {
        // Prevent default button behavior if event is provided
        if (event) {
            event.preventDefault();
        }
        
        // Find the button element
        const button = event ? event.target : document.querySelector(`button[onclick*="addToCart(${productId})"]`);
        showButtonLoading(button);
        
        const response = await fetch('./api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'add',
                product_id: productId,
                quantity: 1
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Update cart count immediately
            await updateCartCount();
            
            // Refresh cart data to show new item
            await refreshCartData();
            
            // Show success message with product info
            showToast('Product added to cart successfully!', 'success');
            
            // Optional: Update button to show it's in cart
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Added!';
            button.classList.remove('btn-primary');
            button.classList.add('btn-success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('btn-success');
                button.classList.add('btn-primary');
            }, 2000);
            
        } else {
            showToast(result.message || 'Error adding to cart', 'error');
        }
    } catch (error) {
        console.error('Error adding to cart:', error);
        showToast('Error adding to cart. Please try again.', 'error');
    } finally {
        hideButtonLoading(event.target);
    }
}

async function updateQuantity(itemId, quantity) {
    try {
        const response = await fetch('./api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'update',
                item_id: itemId,
                quantity: parseInt(quantity)
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            await refreshCartData(); // Refresh cart data
            showCart(); // Refresh cart modal
        } else {
            showToast(result.message || 'Error updating quantity', 'error');
        }
    } catch (error) {
        console.error('Error updating quantity:', error);
        showToast('Error updating quantity', 'error');
    }
}

async function removeFromCart(itemId) {
    try {
        const response = await fetch('./api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'remove',
                item_id: itemId
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            await refreshCartData(); // Refresh cart data
            showCart(); // Refresh cart modal
            updateCartCount(); // Update cart count
            showToast('Item removed from cart', 'success');
        } else {
            showToast(result.message || 'Error removing item', 'error');
        }
    } catch (error) {
        console.error('Error removing from cart:', error);
        showToast('Error removing item', 'error');
    }
}

// Refresh cart data variable
async function refreshCartData() {
    try {
        const response = await fetch('./api/cart.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            cartData = result;
            console.log('Cart data refreshed:', cartData);
        }
    } catch (error) {
        console.error('Error refreshing cart data:', error);
    }
}

async function updateCartCount() {
    try {
        const response = await fetch('./api/cart.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Cart count response:', data); // Debug log
        
        if (data.success) {
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                const itemCount = data.items ? data.items.length : 0;
                cartCount.textContent = itemCount;
                cartCount.style.display = itemCount > 0 ? 'flex' : 'none';
                
                // Add animation effect
                cartCount.classList.add('cart-bounce');
                setTimeout(() => {
                    cartCount.classList.remove('cart-bounce');
                }, 300);
            }
        } else {
            console.error('Cart count error:', data.message);
        }
    } catch (error) {
        console.error('Error updating cart count:', error);
    }
}

// Checkout functionality
function checkout() {
    if (!cartData || !cartData.items || cartData.items.length === 0) {
        showToast('Your cart is empty', 'error');
        return;
    }
    
    // Redirect to M-Pesa payment page
    window.location.href = 'mpesa_payment.php';
}

// Order viewing functionality
async function viewOrder(orderId) {
    try {
        const response = await fetch(`api/orders.php?order_id=${orderId}`);
        const result = await response.json();
        
        if (result.success) {
            displayOrderDetails(result.order);
        } else {
            showToast(result.message || 'Error loading order', 'error');
        }
    } catch (error) {
        console.error('Error loading order:', error);
        showToast('Error loading order details', 'error');
    }
}

function displayOrderDetails(order) {
    let itemsHTML = '';
    order.items.forEach(item => {
        itemsHTML += `
            <tr>
                <td>${item.name}</td>
                <td>${item.quantity} ${item.unit}</td>
                <td>${format_price(item.price)}</td>
                <td>${format_price(item.price * item.quantity)}</td>
            </tr>
        `;
    });
    
    const orderHTML = `
        <div class="order-details">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Order Information</h6>
                    <p><strong>Order ID:</strong> #${order.id}</p>
                    <p><strong>Date:</strong> ${new Date(order.order_date).toLocaleDateString()}</p>
                    <p><strong>Status:</strong> <span class="badge bg-${getStatusColor(order.status)}">${order.status}</span></p>
                    <p><strong>Payment:</strong> <span class="badge bg-${getPaymentStatusColor(order.payment_status)}">${order.payment_status}</span></p>
                </div>
                <div class="col-md-6">
                    <h6>Shipping Address</h6>
                    <p>${order.shipping_street}<br>
                    ${order.shipping_city}, ${order.shipping_county}<br>
                    Phone: ${order.shipping_phone}</p>
                </div>
            </div>
            
            <h6>Order Items</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemsHTML}
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total Amount:</th>
                            <th class="text-success">${format_price(order.total_amount)}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            ${order.notes ? `<div class="mt-3"><p><strong>Notes:</strong> ${order.notes}</p></div>` : ''}
        </div>
    `;
    
    document.getElementById('order-details').innerHTML = orderHTML;
    
    const modal = new bootstrap.Modal(document.getElementById('orderModal'));
    modal.show();
}

// Admin functionality
async function updateOrderStatus(orderId, newStatus) {
    try {
        const response = await fetch('api/orders.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'update_status',
                order_id: orderId,
                status: newStatus
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Order status updated successfully', 'success');
            // Reload page to show updated status
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(result.message || 'Error updating order status', 'error');
        }
    } catch (error) {
        console.error('Error updating order status:', error);
        showToast('Error updating order status', 'error');
    }
}

// Utility functions
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

function format_price(price) {
    return 'KES ' + parseFloat(price).toFixed(2);
}

function showButtonLoading(button) {
    const btnText = button.querySelector('.btn-text');
    const loading = button.querySelector('.loading');
    
    if (btnText) btnText.style.display = 'none';
    if (loading) loading.style.display = 'inline-block';
    
    button.disabled = true;
}

function hideButtonLoading(button) {
    const btnText = button.querySelector('.btn-text');
    const loading = button.querySelector('.loading');
    
    if (btnText) btnText.style.display = 'inline';
    if (loading) loading.style.display = 'none';
    
    button.disabled = false;
}

function getStatusColor(status) {
    const colors = {
        'pending': 'warning',
        'confirmed': 'info',
        'processing': 'primary',
        'shipped': 'secondary',
        'delivered': 'success',
        'cancelled': 'danger'
    };
    return colors[status] || 'secondary';
}

function getPaymentStatusColor(status) {
    const colors = {
        'pending': 'warning',
        'paid': 'success',
        'failed': 'danger'
    };
    return colors[status] || 'secondary';
}

// Form validation
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Phone number validation
function validatePhoneNumber(phone) {
    const phoneRegex = /^254\d{9}$/;
    return phoneRegex.test(phone);
}

// Email validation
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Smooth scroll for anchor links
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

// Auto-resize textareas
document.querySelectorAll('textarea').forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
});

// Print functionality
function printOrder(orderId) {
    window.open(`print_order.php?order_id=${orderId}`, '_blank');
}

// Export functionality
function exportOrders(format) {
    window.open(`api/export.php?format=${format}`, '_blank');
}

// Search functionality
function searchProducts(query) {
    if (query.length < 2) {
        return;
    }
    
    fetch(`api/search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displaySearchResults(data);
        })
        .catch(error => console.error('Error searching products:', error));
}

function displaySearchResults(products) {
    // Implementation depends on where search is being used
    console.log('Search results:', products);
}
