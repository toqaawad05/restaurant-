
const apiUrl = 'controllers/cart/get_cart_items.php'; // Replace with your API path
const cartDropdown = document.getElementById('cartDropdown');
const cartItemsList = document.getElementById('cartItemsList');
const cartSummary = document.getElementById('cartSummary');
const cartSubtotal = document.getElementById('cartSubtotal');

// Load cart data
async function loadCart() {
    try {
        const response = await fetch(apiUrl, {
            method: 'GET',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
            }
        });
        const data = await response.json();
        if (data.success) {
            renderCartItems(data.items, data.subtotal, data.total_items);
            // Update counter with number of unique items (not total quantity)
            updateCartCounter(data.items ? data.items.length : 0);
        } else {
            showEmptyCart(data.message);
            updateCartCounter(0); // Set counter to 0 when cart is empty
        }
    } catch (error) {
        console.error('Error loading cart:', error);
        showError('Failed to load cart items');
        updateCartCounter(0); // Set counter to 0 on error
    }
}

// Update cart counter in the UI
function updateCartCounter(uniqueItems) {
    const cartCounter = document.querySelector('.cart-counter, .cart-count, #cartCount, [data-cart-count]');
    const cartBadge = document.querySelector('.cart-badge, .badge, .cart-item-count');
    
    // Update various possible counter elements
    if (cartCounter) {
        cartCounter.textContent = uniqueItems || 0;
        // Hide counter if no items
        if (uniqueItems > 0) {
            cartCounter.style.display = 'inline';
        } 
    }
    
    if (cartBadge) {
        cartBadge.textContent = uniqueItems || 0;
        if (uniqueItems > 0) {
            cartBadge.style.display = 'inline';
        }
    }
    
    // Update any elements with data-cart-count attribute
    document.querySelectorAll('[data-cart-count]').forEach(element => {
        element.textContent = uniqueItems || 0;
        element.setAttribute('data-cart-count', uniqueItems || 0);
    });
}

// Helper function to safely parse numbers
function parseNumber(value) {
    // Handle different input types
    if (typeof value === 'number') {
        return isNaN(value) ? 0 : value;
    }
    
    if (typeof value === 'string') {
        // Remove any non-numeric characters except decimal point and minus sign
        const cleanValue = value.replace(/[^\d.-]/g, '');
        const parsed = parseFloat(cleanValue);
        return isNaN(parsed) ? 0 : parsed;
    }
    
    return 0;
}

// Enhanced helper function to format prices with dollar sign
function formatPrice(price) {
    // Parse the price safely
    const numPrice = parseNumber(price);
    
    // Handle edge cases
    if (numPrice < 0) {
        return '$0.00';
    }
    
    // For very large numbers, use appropriate formatting
    if (numPrice >= 1000000) {
        // For millions and above, show with M suffix for display clarity
        return '$' + (numPrice / 1000000).toFixed(1) + 'M';
    } else if (numPrice >= 1000) {
        // For thousands, use proper comma formatting
        return '$' + numPrice.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    } else {
        // For numbers under 1000, standard formatting
        return '$' + numPrice.toFixed(2);
    }
}

// Alternative formatting function for exact display (no abbreviations)
function formatPriceExact(price) {
    const numPrice = parseNumber(price);
    
    if (numPrice < 0) {
        return '$0.00';
    }
    
    return '$' + numPrice.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Render cart items
function renderCartItems(items, subtotal, totalItems) {
    // Check if cart is empty
    if (!items || items.length === 0) {
        showEmptyCart();
        return;
    }

    // Safely parse subtotal
    subtotal = parseNumber(subtotal);
    
    let html = '';
    let calculatedSubtotal = 0;
    
    items.forEach(item => {
        const itemPrice = parseNumber(item.price);
        const itemQuantity = parseInt(item.quantity) || 1;
        const itemTotal = itemPrice * itemQuantity;
        
        // Add to calculated subtotal
        calculatedSubtotal += itemTotal;
        
        html += `
        <div class="cart-item-dropdown" data-cart-item-id="${item.product_id}">
            <div class="Drop-item-info">
                <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.product_name)}">
                <div>
                    <p class="item-name">${escapeHtml(item.product_name)}</p>
                    <div class="Dropquantity-controls">
                        <button class="Dropquantity-btn minus" data-id="${item.product_id}">-</button>
                        <input type="number" class="Dropquantity-input" value="${itemQuantity}" min="1" readonly>
                        <button class="Dropquantity-btn plus" data-id="${item.product_id}">+</button>
                    </div>
                </div>
            </div>
            <div class="item-price" data-price="${itemPrice}">
                ${formatPriceExact(itemTotal)}
                <button onclick="removeItemWithConfirm(${item.product_id})" class="remove-btn" title="Remove item">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        `;
    });
    
    cartItemsList.innerHTML = html;
    
    // Use calculated subtotal for accuracy, fallback to provided subtotal
    const finalSubtotal = calculatedSubtotal > 0 ? calculatedSubtotal : subtotal;
    cartSubtotal.textContent = formatPriceExact(finalSubtotal);
    cartSummary.style.display = 'block';
    
    // Show view cart and checkout buttons when items exist
    const viewCartBtn = document.querySelector('.view-cart');
    const checkoutBtn = document.querySelector('.checkout-btn');
    if (viewCartBtn) viewCartBtn.style.display = 'block';
    if (checkoutBtn) checkoutBtn.style.display = 'block';
    
    bindQuantityControls();
}

// Show empty cart with Shop Now button
function showEmptyCart(message = 'Your cart is empty') {
    cartItemsList.innerHTML = `
        <div class="empty-cart-container">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
            </div>
            <p class="empty-cart-message">${message}</p>
            <p class="empty-cart-subtitle">Add some delicious items to get started!</p>
            <a href="menu.php" class="shop-now-btn">
                <i class="fas fa-utensils"></i> Shop Now
            </a>
        </div>
    `;
    
    // Hide cart summary (subtotal section)
    cartSummary.style.display = 'none';
    
    // Hide view cart and checkout buttons
    const viewCartBtn = document.querySelector('.view-cart');
    const checkoutBtn = document.querySelector('.checkout-btn');
    if (viewCartBtn) viewCartBtn.style.display = 'none';
    if (checkoutBtn) checkoutBtn.style.display = 'none';
}

// Show error message
function showError(message) {
    cartItemsList.innerHTML = `<p class="error-message">${message}</p>`;
    cartSummary.style.display = 'none';
    
    // Hide view cart and checkout buttons on error
    const viewCartBtn = document.querySelector('.view-cart');
    const checkoutBtn = document.querySelector('.checkout-btn');
    if (viewCartBtn) viewCartBtn.style.display = 'none';
    if (checkoutBtn) checkoutBtn.style.display = 'none';
}

// Bind quantity control button events
function bindQuantityControls() {
    // Remove existing event listeners to prevent duplicates
    document.querySelectorAll('.Dropquantity-btn').forEach(btn => {
        btn.replaceWith(btn.cloneNode(true));
    });
    
    document.querySelectorAll('.Dropquantity-btn.minus').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = e.target.getAttribute('data-id');
            const quantityInput = e.target.nextElementSibling;
            const currentQuantity = parseInt(quantityInput.value) || 1;
            
            if (currentQuantity > 1) {
                // Disable button during update to prevent multiple clicks
                btn.disabled = true;
                updateQuantity(productId, currentQuantity - 1).finally(() => {
                    btn.disabled = false;
                });
            } else {
                // If quantity is 1 and user clicks minus, ask if they want to remove the item
                removeItemWithConfirm(productId);
            }
        });
    });
    
    document.querySelectorAll('.Dropquantity-btn.plus').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = e.target.getAttribute('data-id');
            const quantityInput = e.target.previousElementSibling;
            const currentQuantity = parseInt(quantityInput.value) || 1;
            
            // Disable button during update to prevent multiple clicks
            btn.disabled = true;
            updateQuantity(productId, currentQuantity + 1).finally(() => {
                btn.disabled = false;
            });
        });
    });
}

// Update item quantity
async function updateQuantity(productId, newQuantity) {
    // Validate inputs
    if (!productId || newQuantity < 1) {
        console.error('Invalid product ID or quantity');
        return;
    }
    
    // Prevent multiple simultaneous requests for the same product
    if (window.updatingQuantity && window.updatingQuantity[productId]) {
        console.log('Update already in progress for product:', productId);
        return;
    }
    
    // Initialize tracking object if it doesn't exist
    if (!window.updatingQuantity) {
        window.updatingQuantity = {};
    }
    
    // Mark this product as being updated
    window.updatingQuantity[productId] = true;
    
    try {
        const response = await fetch('controllers/cart/update_cart_quantity.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `product_id=${encodeURIComponent(productId)}&quantity=${encodeURIComponent(newQuantity)}`
        });
        
        if (response.ok) {
            const result = await response.text();
            
            try {
                const jsonResult = JSON.parse(result);
                
                // Check for success property (string) or absence of error property
                if (jsonResult.success || !jsonResult.error) {
                    await loadCart(); // This will update the counter automatically
                } else {
                    console.error('Failed to update quantity:', jsonResult.error || jsonResult.message);
                    await loadCart(); // Still reload to show current state
                }
            } catch (parseError) {
                console.log('JSON Parse Error:', parseError);
                console.log('Response was not valid JSON:', result);
                
                // If the response contains any success indicators, treat as success
                if (result.includes('success') || result.includes('updated') || response.status === 200) {
                    await loadCart();
                } else {
                    console.error('Failed to parse response and no success indicators found');
                    await loadCart();
                }
            }
        } else {
            console.error('Failed to update quantity - HTTP error:', response.status);
            await loadCart(); // Reload to show current state
        }
    } catch (error) {
        console.error('Error updating quantity:', error);
        await loadCart(); // Reload to show current state
    } finally {
        // Always clear the updating flag
        if (window.updatingQuantity) {
            delete window.updatingQuantity[productId];
        }
    }
}

// Remove item with confirmation
async function removeItemWithConfirm(productId) {
        await removeItem(productId);
}

// Remove item (enhanced with better error handling and counter update)
async function removeItem(productId) {
    if (!productId || productId <= 0) {
        console.error('Invalid product ID');
        return;
    }
    
    // Show loading state
    const itemElement = document.querySelector(`[data-cart-item-id="${productId}"]`);
    if (itemElement) {
        itemElement.style.opacity = '0.5';
        const removeBtn = itemElement.querySelector('.remove-btn');
        if (removeBtn) {
            removeBtn.disabled = true;
            removeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
    }
    
    try {
        const response = await fetch('controllers/cart/remove_cart_item.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            credentials: 'include',
            body: `product_id=${encodeURIComponent(productId)}`
        });
        
        if (response.ok) {
            // Parse response to check for success
            try {
                const result = await response.text();
                const jsonResult = JSON.parse(result);
                
                if (jsonResult.success !== false) {
                    // Item removed successfully
                    console.log('Item removed successfully');
                    
                    // Add a small delay for better UX
                    setTimeout(() => {
                        loadCart(); // This will update the counter automatically
                    }, 300);
                } else {
                    console.error('Failed to remove item:', jsonResult.message);
                    loadCart(); // Still reload to show current state
                }
            } catch (parseError) {
                // If response is not JSON, assume success if status is OK
                console.log('Remove item response was not JSON, assuming success');
                setTimeout(() => {
                    loadCart();
                }, 300);
            }
        } else {
            console.error('Failed to remove item - HTTP error:', response.status);
            loadCart(); // Still reload to show current state
        }
    } catch (error) {
        console.error('Error removing item:', error);
        loadCart(); // Reload to show current state
    }
}

// HTML escape function
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Show cart dropdown
function showDropdown() {
    cartDropdown.style.display = 'block';
    loadCart(); // Reload data every time it is shown
}

// Hide cart dropdown
function hideDropdown() {
    cartDropdown.style.display = 'none';
}

// Initialize cart counter on page load
function initializeCartCounter() {
    loadCart(); // This will set the initial counter value
}

// Cart icon click event
document.addEventListener('DOMContentLoaded', function() {
    const cartIcon = document.querySelector('#cartIcon'); // Replace with your cart icon selector
    if (cartIcon) {
        cartIcon.addEventListener('click', function(e) {
            e.preventDefault();
            if (cartDropdown.style.display === 'block') {
                hideDropdown();
            } else {
                showDropdown();
            }
        });
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!cartDropdown.contains(e.target) && !e.target.closest('#cartIcon')) {
            hideDropdown();
        }
    });
    
    // Initialize cart counter on page load
    initializeCartCounter();
});

// Utility function for debugging - logs formatted prices
function debugPriceFormatting(price) {
    console.log('Original price:', price);
    console.log('Parsed number:', parseNumber(price));
    console.log('Formatted price:', formatPriceExact(price));
}

// Expose functions globally if needed
window.removeItem = removeItem;
window.removeItemWithConfirm = removeItemWithConfirm;
window.updateCartCounter = updateCartCounter;
