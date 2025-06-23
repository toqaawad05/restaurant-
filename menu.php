
<?php
include "controllers/connection/config.php";

// Fetch categories
$catgory_query = "SELECT * FROM view_category";
$catgory_result3 = $connection->query($catgory_query);
if (!$catgory_result3) {
    die("Category query failed: " . $connection->error);
}

// Fetch products with prepared statement
$stmt = $connection->prepare("SELECT *, 
    (SELECT AVG(rating) FROM reviews WHERE product_id = p.product_id) AS avg_rating,
    (SELECT COUNT(*) FROM reviews WHERE product_id = p.product_id) AS review_count
    FROM view_products p");
if (!$stmt) {
    die("Prepare failed: (" . $connection->errno . ") " . $connection->error);
}
$stmt->execute();
$products_result = $stmt->get_result();

// Handle alerts
$alert = "";
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    unset($_SESSION['alert']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Menu</title>
    <link rel="stylesheet" href="assets/css/menu.css">
    <?php include "./components/head.php" ?>
</head>
<body>
<div id="loader">
    <video autoplay loop muted playsinline id="loader-video">
      <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>

    <!--   <img src="cooking.gif" alt="gif" id="gif-img">
    <audio id="loader-sound" autoplay>
        <source src="cooking-sound.mp3" type="audio/mp3">
      </audio> -->
  </div>
    <nav id="CalledNav">
        <?php include "components/nav.php" ?>
    </nav>

    <?php if (!empty($alert)) : ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: '<?= addslashes($alert) ?>',
                    timer: 1500,
                    showConfirmButton: false
                });
                
            });
        </script>
    <?php endif; ?>

    <section class="menu-section">
        <div class="container">
            <!-- <h2 class="section-title"><span> Menu Restaurant DevTeam</span></h2> -->
            <h2 class="section-title"><span>Menu</span></h2>
            <p class="section-subtitle">Our innovative dishes with the finest ingredients</p>
            <?php 
            // بداية طباعة القائمة
            echo '
            <div class="menu-tabs">
                <button class="tab-btn active" data-category="all">Everyone</button>';
            // طباعة التصنيفات
            if ($catgory_result3->num_rows > 0) {
                while ($row = $catgory_result3->fetch_assoc()) {
                    $catName = htmlspecialchars($row['Caname']);
                    echo "<button class='tab-btn' data-category='$catName'>$catName</button>";
                }
            } else
                echo "<p>No categories found.</p>";
            echo ' </div>'
            ?>

            <div class="menu-items">
                <?php
                    if ($products_result->num_rows > 0) {
                        $counter=1;
                        while ($row = $products_result->fetch_assoc()) {  // fetch_assoc() to fetch each row as an associative array
                            $product_id = $row['product_id'];
                            $product_name = $row['Pname'];
                            $product_description = $row['Pdescription'];
                            $price = $row['price'];
                            $last_price = $row['Last_price'];
                            $image_url = $row['image_url'];
                            $category_name = $row['category_name'];
                ?>
                <!-- Item <?= $counter++ ?> -->
                <div class="menu-item" data-category="<?= htmlspecialchars($category_name) ?>">
                    <div class="item-image">
                        <img src="<?= htmlspecialchars($image_url) ?>" alt="<?= htmlspecialchars($product_name) ?>">
                        <div class="price">
                            <?php if ($last_price > $price) { ?>
                                <span class="curr_price"><?= $price ?> $</span>
                                <del class="last_price"><?= $last_price ?> $</del>
                            <?php } else { ?>
                                <span class="curr_price"><?= $price ?> $</span>
                            <?php } ?>
                        </div>
                        <form class="favoriteForm">
                            <input type="hidden" name="product_id" value="<?= $product_id ?>">
                            <button type="submit" class="fav-btn">
                                <i class="fa-regular fa-heart favIcon" class="favIcon"></i>
                            </button>
                        </form>
                    </div>
                    <div class="item-info">
                        <h3><?= htmlspecialchars($product_name) ?></h3>
                        <!-- New review summary -->
                        <div class="reviews-summary">
                            <i class="fa-solid fa-star"></i>
                            <span><?= round($row['avg_rating'] ?? 0, 1) ?></span>
                            <span>(<?= $row['review_count'] ?? 0 ?> reviews)</span>
                        </div>
                        <p style="display: none;"><?= htmlspecialchars($product_description) ?></p>
                        
                        <!-- Updated form to use API -->
                        <form class="addToCartForm" data-product-id="<?= $product_id ?>">
                            <input type="hidden" name="product_id" value="<?= $product_id ?>">
                            <button type="submit" class="cart_add">
                                <span class="btn-text">Add to cart</span>
                                <span class="btn-loading" style="display: none;">Adding...</span>
                            </button>
                        </form>
                    </div>
                    
                </div>
                <?php
                    }
                } else
                    echo "No products found.";
                ?>
            </div>

            

            <style>
            /* Optional: Loading state styles */
            .cart_add:disabled {
                opacity: 0.7;
                cursor: not-allowed;
            }

            .btn-loading {
                font-size: 14px;
            }

            /* Notification styles are handled inline in the JavaScript */
            </style>

        </div>
    </section>


<!-- Model -->
<div id="itemModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="modal-body">
            <img id="modal-img" src="" alt="">
            <div class="modal-details">
                <h3 id="modal-title"></h3>
                <p id="modal-desc"></p>
                <div class="modal-bottom">
                    <div class="modal-price" id="modal-price">
                        <span id="model_curr_price"></span>
                        <del id="model_last_price"></del>
                    </div>
                    <div class="modal-actions">
                        <form method="POST" action="controllers/menu/add_to_cart.php">
                            <input type="hidden" id="modal-product-id" name="product_id" value="">
                            <button type="submit" class="cart_add modal-btn">Order Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="reviews-container"> 
            <h4>Ratings & Reviews</h4> 
            <div class="reviews-carousel-container">
                <button class="review-nav prev-review"><i class="fas fa-chevron-left"></i></button>
                <div class="reviews-carousel"> 
                    <!-- Reviews loaded here via JavaScript --> 
                </div>
                <button class="review-nav next-review"><i class="fas fa-chevron-right"></i></button>
            </div>
            
            <?php if(isset($_SESSION['customer_id'])) { ?>
            <div class="add-review-form">
                <h4>Write a Review</h4>
                <div class="rating-stars">
                    <span>Rating: </span>
                    <div class="stars-container">
                        <i class="far fa-star star-rating" data-rating="1"></i>
                        <i class="far fa-star star-rating" data-rating="2"></i>
                        <i class="far fa-star star-rating" data-rating="3"></i>
                        <i class="far fa-star star-rating" data-rating="4"></i>
                        <i class="far fa-star star-rating" data-rating="5"></i>
                    </div>
                </div>
                <textarea id="review-comment" placeholder="Share your thoughts about this product..."></textarea>
                <input type="hidden" id="review-rating" value="0">
                <input type="hidden" id="review-product-id" value="">
                <button id="submit-review" class="review-btn">Submit Review</button>
            </div>
            <?php } else { ?>
            <div class="login-to-review">
                <p>Please <a href="index.php">sign in</a> to add a review</p>
            </div>
            <?php } ?>
        </div>
    </div>
</div>


    <?php include "components/foot.php" ?>
    <script src="./assets/js/loader.js"></script>
    <script src="assets/js/menu.js"></script>
    <script src="assets/js/nav.js"></script>
    <script src="./assets/js/dark.js"></script>
    <script src="./assets/js/anime.min.js"></script>
<!-- JavaScript to set product_id and submit the form -->
<script>
  function addToFavorites(productId) {
    // Set the hidden input value
    document.getElementById('modal-product-id').value = productId;
    
    // Submit the form
    document.getElementById('favoriteForm').submit();
  }
</script>



            <!--Work-->
<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
    // Configuration - set your preferred endpoints here
    const CONFIG = {
        cartCountEndpoint: 'controllers/navCartCounter/get_cart_count.php',
        cartItemsEndpoint: 'controllers/buy/get_cart_items.php', // Primary endpoint
        cartItemsEndpointFallback: 'controllers/cart/get_cart_items.php', // Fallback
        addToCartEndpoint: 'controllers/menu/add_to_cart_api.php',
        updateQuantityEndpoint: 'controllers/cart/update_cart_quantity.php',
        requestTimeout: 5000 // 5 seconds timeout
    };

    // Cache for cart state
    let cartCache = {
        items: new Map(), // Changed to Map to store product_id -> quantity
        count: 0,
        lastUpdated: 0,
        isInitialized: false
    };

    // Utility function for timeout fetch
    function fetchWithTimeout(url, options = {}, timeout = CONFIG.requestTimeout) {
        return Promise.race([
            fetch(url, options),
            new Promise((_, reject) => 
                setTimeout(() => reject(new Error('Request timeout')), timeout)
            )
        ]);
    }

    // Fast cart count fetch
    function fetchCartCount() {
        fetchWithTimeout(CONFIG.cartCountEndpoint)
            .then(response => response.text())
            .then(data => {
                try {
                    const parsedData = JSON.parse(data);
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount && parsedData.count !== undefined) {
                        cartCount.textContent = parsedData.count;
                        cartCache.count = parsedData.count;
                    }
                } catch (e) {
                    console.error('Error parsing cart count:', e);
                }
            })
            .catch(error => console.error('Error fetching cart count:', error));
    }

    // Optimized cart initialization - only when needed
    async function initializeCartState() {
        if (cartCache.isInitialized) {
            return cartCache;
        }

        try {
            // Try primary endpoint first, then fallback
            let response;
            try {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpoint);
            } catch (e) {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpointFallback);
            }

            if (response.ok) {
                const cartData = await response.json();
                if (cartData.items && Array.isArray(cartData.items)) {
                    cartCache.items.clear();
                    cartData.items.forEach(item => {
                        cartCache.items.set(item.product_id.toString(), parseInt(item.quantity));
                    });
                    cartCache.count = cartData.items.length;
                    cartCache.lastUpdated = Date.now();
                    cartCache.isInitialized = true;
                    console.log('Cart initialized with', cartCache.count, 'items');
                }
            }
        } catch (error) {
            console.log('Cart initialization failed, using empty state:', error);
            cartCache.items.clear();
            cartCache.count = 0;
            cartCache.isInitialized = true;
        }

        return cartCache;
    }

    // Initial setup
    fetchCartCount();

    // Optimized Add to Cart handler
    const addToCartForms = document.querySelectorAll('.addToCartForm');
    
    addToCartForms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const button = this.querySelector('.cart_add');
            const btnText = button.querySelector('.btn-text');
            const btnLoading = button.querySelector('.btn-loading');
            const productId = this.dataset.productId;
            
            // Quick UI feedback first
            button.disabled = true;
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            
            try {
                // Initialize cart state only if not already done
                if (!cartCache.isInitialized) {
                    await initializeCartState();
                }
                
                const itemExistedBefore = cartCache.items.has(productId.toString());
                const previousQuantity = cartCache.items.get(productId.toString()) || 0;
                console.log(`Product ${productId} existed before: ${itemExistedBefore}, previous quantity: ${previousQuantity}`);
                
                // Send add to cart request
                const formData = new FormData();
                formData.append('product_id', productId);
                formData.append('quantity', 1);
                
                const response = await fetchWithTimeout(CONFIG.addToCartEndpoint, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                console.log('Add to cart response:', result);
                
                if (result.success) {
                    // Update local cache immediately (optimistic update)
                    if (!itemExistedBefore) {
                        // New item added - increase count
                        cartCache.items.set(productId.toString(), 1);
                        cartCache.count++;
                        showNotification('Product added to cart successfully!', 'success');
                    } else {
                        // Existing item - update quantity but count stays same
                        cartCache.items.set(productId.toString(), previousQuantity + 1);
                        showNotification('Quantity updated in cart!', 'success');
                    }
                    
                    // Update cart count UI immediately
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = cartCache.count;
                    }
                    
                    // Success UI feedback
                    btnText.textContent = 'Added!';
                    btnText.style.display = 'inline';
                    btnLoading.style.display = 'none';
                    button.style.backgroundColor = '#28a745';
                    
                    // Refresh cart display in background (non-blocking)
                    refreshCartDisplayAsync();
                    
                    // Reset button after 2 seconds
                    setTimeout(() => {
                        btnText.textContent = 'Add to cart';
                        button.style.backgroundColor = '';
                        button.disabled = false;
                    }, 2000);
                    
                } else {
                    handleAddToCartError(result, button, btnText, btnLoading);
                }
                
            } catch (error) {
                console.error('Error adding to cart:', error);
                showNotification('An error occurred. Please try again.', 'error');
                resetButton(button, btnText, btnLoading);
            }
        });
    });
    
    // Non-blocking cart display refresh
    async function refreshCartDisplayAsync() {
        try {
            // Use cached endpoint or try both
            let response;
            try {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpoint);
            } catch (e) {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpointFallback);
            }
            
            if (response.ok) {
                const cartData = await response.json();
                if (cartData.items) {
                    updateCartUI({
                        items: cartData.items,
                        subtotal: cartData.subtotal,
                        total_items: cartData.items.length
                    });
                    
                    // Update cache with fresh data from server
                    cartCache.items.clear();
                    cartData.items.forEach(item => {
                        cartCache.items.set(item.product_id.toString(), parseInt(item.quantity));
                    });
                    cartCache.count = cartData.items.length;
                    cartCache.lastUpdated = Date.now();
                    
                    // Ensure UI reflects server state
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = cartCache.count;
                    }
                }
            }
        } catch (error) {
            console.error('Background cart refresh failed:', error);
            // Fallback: refresh cart count from server
            fetchCartCount();
        }
    }
    
    // Error handling helper
    function handleAddToCartError(result, button, btnText, btnLoading) {
        console.error('Add to cart failed:', result);
        
        if (result.error_code === 'UNAUTHORIZED') {
            showNotification('Please log in to add items to cart.', 'error');
        } else {
            showNotification(result.message || 'Failed to add product to cart.', 'error');
        }
        
        resetButton(button, btnText, btnLoading);
    }
    
    // Button reset helper
    function resetButton(button, btnText, btnLoading) {
        btnText.style.display = 'inline';
        btnLoading.style.display = 'none';
        button.disabled = false;
    }
    
    // Existing functions (optimized where possible)
    function updateCartUI(cartData) {
        console.log('Updating cart UI with data:', cartData);
        
        updateCartItemsList(cartData.items || []);
        updateCartBadge(cartData.total_items || cartData.items?.length || 0);
        updateCartSubtotal(cartData.subtotal || 0);
        setupQuantityControls();
    }
    
    function updateCartItemsList(items) {
        const cartItemsList = document.querySelector('.cart-items-list');
        if (!cartItemsList) return;
        
        if (items.length === 0) {
            cartItemsList.innerHTML = '<p class="empty-cart">Your shopping cart is empty</p>';
            const cartSummary = document.querySelector('.cart-summary');
            if (cartSummary) cartSummary.style.display = 'none';
            return;
        }
        
        let itemsHTML = '';
        items.forEach(item => {
            const itemTotal = (parseFloat(item.price) * parseInt(item.quantity)).toFixed(2);
            itemsHTML += `
                <div class="cart-item-dropdown" data-cart-item-id="${item.product_id}">
                    <div class="Drop-item-info">
                        <img src="${item.image_url || 'default-image.jpg'}" 
                            alt="${item.product_name || 'Product'}">
                        <div>
                            <p class="item-name">${item.product_name || 'Unnamed Product'}</p>
                            <div class="Dropquantity-controls">
                                <button class="Dropquantity-btn minus" data-id="${item.product_id}">-</button>
                                <input type="number" 
                                    class="Dropquantity-input" 
                                    value="${item.quantity}" 
                                    min="1" 
                                    readonly>
                                <button class="Dropquantity-btn plus" data-id="${item.product_id}">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="item-price" data-price="${item.price}">
                        $${itemTotal}
                        <button onclick="removeItem(${item.product_id})" class="remove-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });
        
        cartItemsList.innerHTML = itemsHTML;
        
        const cartSummary = document.querySelector('.cart-summary');
        if (cartSummary) cartSummary.style.display = 'block';
    }
    
    function updateCartBadge(itemCount) {
        console.log('Updating cart badge to:', itemCount);
        const cartCount = document.querySelector('.cart-count');
        if (cartCount) {
            cartCount.textContent = itemCount;
        }
    }
    
    function updateCartSubtotal(subtotal) {
        const subtotalElement = document.querySelector('.cart-subtotal');
        if (subtotalElement) {
            subtotalElement.textContent = `$${parseFloat(subtotal).toFixed(2)}`;
        }
    }
    
    // Optimized quantity controls with debouncing
    function setupQuantityControls() {
        const cartContainer = document.querySelector('.cart-items-list');
        if (!cartContainer || cartContainer.getAttribute('data-handler-attached')) return;
        
        cartContainer.setAttribute('data-handler-attached', 'true');
        
        let updateTimeout;
        
        cartContainer.addEventListener('click', function(e) {
            if (!e.target.classList.contains('Dropquantity-btn')) return;
            
            const button = e.target;
            const cartItem = button.closest('.cart-item-dropdown');
            const input = button.classList.contains('plus') 
                ? button.previousElementSibling 
                : button.nextElementSibling;
            
            let quantity = parseInt(input.value);
            const originalQuantity = quantity;
            
            if (button.classList.contains('plus')) {
                quantity++;
            } else if (button.classList.contains('minus') && quantity > 1) {
                quantity--;
            }
            
            if (quantity !== originalQuantity) {
                input.value = quantity;
                const cartItemId = cartItem.dataset.cartItemId;
                
                // Update local cache
                cartCache.items.set(cartItemId.toString(), quantity);
                
                // Update UI immediately
                updateItemPrice(cartItem, quantity);
                updateDropdownSubtotal();
                
                // Debounce server update
                clearTimeout(updateTimeout);
                updateTimeout = setTimeout(() => {
                    updateQuantityOnServer(cartItemId, quantity, originalQuantity, input);
                }, 300);
            }
        });
    }
    
    // Separate function for server quantity update
    function updateQuantityOnServer(cartItemId, quantity, originalQuantity, input) {
        fetchWithTimeout(CONFIG.updateQuantityEndpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${cartItemId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                throw new Error('Failed to update quantity');
            }
        })
        .catch(error => {
            console.error('Failed to update quantity:', error);
            showNotification('Error updating quantity. Please try again.', 'error');
            input.value = originalQuantity;
            
            // Revert cache
            cartCache.items.set(cartItemId.toString(), originalQuantity);
            
            // Revert UI changes
            const cartItem = input.closest('.cart-item-dropdown');
            updateItemPrice(cartItem, originalQuantity);
            updateDropdownSubtotal();
        });
    }
    
    function updateItemPrice(cartItem, newQuantity) {
        const priceElement = cartItem.querySelector('.item-price');
        const basePrice = parseFloat(priceElement.dataset.price);
        const newTotal = (basePrice * newQuantity).toFixed(2);
        
        const removeButton = priceElement.querySelector('.remove-btn');
        const removeButtonHTML = removeButton ? removeButton.outerHTML : '';
        
        priceElement.innerHTML = `$${newTotal} ${removeButtonHTML}`;
    }
    
    function updateDropdownSubtotal() {
        const cartItems = document.querySelectorAll('.cart-item-dropdown');
        let subtotal = 0;
        
        cartItems.forEach(item => {
            const priceElement = item.querySelector('.item-price');
            const quantityInput = item.querySelector('.Dropquantity-input');
            
            if (priceElement && quantityInput) {
                const basePrice = parseFloat(priceElement.dataset.price);
                const quantity = parseInt(quantityInput.value);
                subtotal += basePrice * quantity;
            }
        });
        
        updateCartSubtotal(subtotal);
    }

    // Optimized notification system
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        document.querySelectorAll('.notification').forEach(notif => notif.remove());
        
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        const colors = {
            success: '#28a745',
            error: '#dc3545',
            info: '#17a2b8'
        };
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 4px;
            color: white;
            font-weight: 500;
            z-index: 1000;
            background-color: ${colors[type] || colors.info};
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        requestAnimationFrame(() => {
            notification.style.transform = 'translateX(0)';
        });
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Initialize
    setupQuantityControls();
});
</script> -->

<style>
    /* Cart Notification Styles */
    .cart-notification {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .cart-notification .card {
        border-radius: 12px;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.98);
    }

    .cart-notification .card-body {
        padding: 1rem;
    }

    .cart-notification .btn-close-notification {
        background: none;
        border: none;
        font-size: 1.2rem;
        opacity: 0.5;
        transition: opacity 0.2s;
    }

    .cart-notification .btn-close-notification:hover {
        opacity: 1;
    }

    .cart-notification .btn-close-notification::before {
        content: "×";
        font-size: 1.5rem;
        line-height: 1;
    }

    .cart-notification img {
        border: 1px solid #e9ecef;
    }

    .cart-notification .btn {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-weight: 500;
    }

    .cart-notification .btn-outline-primary {
        border-color: #0d6efd;
        color: #0d6efd;
    }

    .cart-notification .btn-outline-primary:hover {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: white;
    }

    .cart-notification .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    .cart-notification .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0a58ca;
    }

    .cart-notification .text-success {
        color: #198754 !important;
    }

    .cart-notification .alert {
        border-radius: 8px;
        font-weight: 500;
    }

    /* Animation enhancements */
    .cart-notification {
        animation: slideInRight 0.3s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .cart-notification {
            top: 10px;
            right: 10px;
            left: 10px;
            transform: translateY(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .cart-notification.show {
            transform: translateY(0);
        }
        
        .cart-notification .card {
            max-width: none;
        }
        
        .cart-notification .btn {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }
    }
</style>

<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
    // Configuration - set your preferred endpoints here
    const CONFIG = {
        cartCountEndpoint: 'controllers/navCartCounter/get_cart_count.php',
        cartItemsEndpoint: 'controllers/buy/get_cart_items.php', // Primary endpoint
        cartItemsEndpointFallback: 'controllers/cart/get_cart_items.php', // Fallback
        addToCartEndpoint: 'controllers/menu/add_to_cart_api.php',
        updateQuantityEndpoint: 'controllers/cart/update_cart_quantity.php',
        requestTimeout: 5000 // 5 seconds timeout
    };

    // Cache for cart state
    let cartCache = {
        items: new Map(), // Changed to Map to store product_id -> quantity
        count: 0,
        lastUpdated: 0,
        isInitialized: false
    };

    // Utility function for timeout fetch
    function fetchWithTimeout(url, options = {}, timeout = CONFIG.requestTimeout) {
        return Promise.race([
            fetch(url, options),
            new Promise((_, reject) => 
                setTimeout(() => reject(new Error('Request timeout')), timeout)
            )
        ]);
    }

    // Fast cart count fetch
    function fetchCartCount() {
        fetchWithTimeout(CONFIG.cartCountEndpoint)
            .then(response => response.text())
            .then(data => {
                try {
                    const parsedData = JSON.parse(data);
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount && parsedData.count !== undefined) {
                        cartCount.textContent = parsedData.count;
                        cartCache.count = parsedData.count;
                    }
                } catch (e) {
                    console.error('Error parsing cart count:', e);
                }
            })
            .catch(error => console.error('Error fetching cart count:', error));
    }

    // Optimized cart initialization - only when needed
    async function initializeCartState() {
        if (cartCache.isInitialized) {
            return cartCache;
        }

        try {
            // Try primary endpoint first, then fallback
            let response;
            try {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpoint);
            } catch (e) {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpointFallback);
            }

            if (response.ok) {
                const cartData = await response.json();
                if (cartData.items && Array.isArray(cartData.items)) {
                    cartCache.items.clear();
                    cartData.items.forEach(item => {
                        cartCache.items.set(item.product_id.toString(), parseInt(item.quantity));
                    });
                    cartCache.count = cartData.items.length;
                    cartCache.lastUpdated = Date.now();
                    cartCache.isInitialized = true;
                    console.log('Cart initialized with', cartCache.count, 'items');
                }
            }
        } catch (error) {
            console.log('Cart initialization failed, using empty state:', error);
            cartCache.items.clear();
            cartCache.count = 0;
            cartCache.isInitialized = true;
        }

        return cartCache;
    }

    // Enhanced notification system with Bootstrap styling
    function showCartNotification(productData, type = 'success') {
        // Remove existing notifications
        document.querySelectorAll('.cart-notification').forEach(notif => notif.remove());
        
        if (type === 'success' && productData) {
            // Create the notification container
            const notification = document.createElement('div');
            notification.className = 'cart-notification';
            
            notification.innerHTML = `
                <div class="card shadow-lg border-0" style="max-width: 400px;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="card-title mb-0 text-success">
                                <i class="fas fa-check-circle me-2"></i>Added to cart!
                            </h6>
                            <button type="button" class="btn-close btn-close-notification" aria-label="Close"></button>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="${productData.image || 'default-image.jpg'}" 
                                     alt="${productData.name || 'Product'}" 
                                     class="rounded" 
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            </div>
                            
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">${productData.name || 'Product'}</h6>
                                <p class="text-muted mb-1 small">
                                    ${productData.variant ? productData.variant + ' | ' : ''}${productData.size || ''}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Qty ${productData.quantity || 1}</span>
                                    <span class="fw-bold text-success">${productData.price || '$0.00'}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 pt-2 border-top">
                            <button class="btn btn-outline-primary btn-sm me-2" onclick="toggleCartDropdown()">
                                <i class="fas fa-shopping-cart me-1"></i>View cart
                            </button>
                            <button class="btn btn-primary btn-sm" onclick="window.location.href='checkout.php'">
                                <i class="fas fa-credit-card me-1"></i>Checkout
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            // Styling for the notification container
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1050;
                transform: translateX(100%);
                transition: transform 0.3s ease-in-out;
                max-width: 400px;
            `;
            
            document.body.appendChild(notification);
            
            // Add close button functionality
            const closeBtn = notification.querySelector('.btn-close-notification');
            closeBtn.addEventListener('click', () => {
                hideNotification(notification);
            });
            
            // Animate in
            requestAnimationFrame(() => {
                notification.style.transform = 'translateX(0)';
            });
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                hideNotification(notification);
            }, 5000);
            
        } else {
            // Simple notification for errors or other types
            showSimpleNotification(productData || 'Action completed', type);
        }
    }

    // Simple notification for errors and other messages
    function showSimpleNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = 'cart-notification';
        
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 
                          type === 'warning' ? 'alert-warning' : 'alert-info';
        
        const icon = type === 'success' ? 'fa-check-circle' : 
                     type === 'error' ? 'fa-exclamation-circle' : 
                     type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle';
        
        notification.innerHTML = `
            <div class="alert ${alertClass} alert-dismissible fade show shadow-sm border-0" role="alert" style="max-width: 350px;">
                <i class="fas ${icon} me-2"></i>
                ${message}
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        `;
        
        document.body.appendChild(notification);
        
        // Add close functionality
        const closeBtn = notification.querySelector('.btn-close');
        closeBtn.addEventListener('click', () => {
            hideNotification(notification);
        });
        
        // Animate in
        requestAnimationFrame(() => {
            notification.style.transform = 'translateX(0)';
        });
        
        // Auto-hide after 4 seconds
        setTimeout(() => {
            hideNotification(notification);
        }, 4000);
    }

    // Helper function to hide notification
    function hideNotification(notification) {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }

    // Fallback simple notification function (for backward compatibility)
    function showNotification(message, type = 'info') {
        showSimpleNotification(message, type);
    }

    // Initial setup
    fetchCartCount();

    // Enhanced Add to Cart handler with notification system
    const addToCartForms = document.querySelectorAll('.addToCartForm');
    
    addToCartForms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const button = this.querySelector('.cart_add');
            const btnText = button.querySelector('.btn-text');
            const btnLoading = button.querySelector('.btn-loading');
            const productId = this.dataset.productId;
            
            // Get product data for notification
            const productName = this.dataset.productName || this.querySelector('[data-product-name]')?.dataset.productName || 'Product';
            const productPrice = this.dataset.productPrice || this.querySelector('[data-product-price]')?.dataset.productPrice || '$0.00';
            const productImage = this.dataset.productImage || this.querySelector('[data-product-image]')?.dataset.productImage || 'default-image.jpg';
            const productVariant = this.dataset.productVariant || this.querySelector('[data-product-variant]')?.dataset.productVariant || '';
            const productSize = this.dataset.productSize || this.querySelector('[data-product-size]')?.dataset.productSize || '';
            
            // Quick UI feedback first
            button.disabled = true;
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            
            try {
                // Initialize cart state only if not already done
                if (!cartCache.isInitialized) {
                    await initializeCartState();
                }
                
                const itemExistedBefore = cartCache.items.has(productId.toString());
                const previousQuantity = cartCache.items.get(productId.toString()) || 0;
                console.log(`Product ${productId} existed before: ${itemExistedBefore}, previous quantity: ${previousQuantity}`);
                
                // Send add to cart request
                const formData = new FormData();
                formData.append('product_id', productId);
                formData.append('quantity', 1);
                
                const response = await fetchWithTimeout(CONFIG.addToCartEndpoint, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                console.log('Add to cart response:', result);
                
                if (result.success) {
                    // Update local cache immediately (optimistic update)
                    if (!itemExistedBefore) {
                        // New item added - increase count
                        cartCache.items.set(productId.toString(), 1);
                        cartCache.count++;
                    } else {
                        // Existing item - update quantity but count stays same
                        cartCache.items.set(productId.toString(), previousQuantity + 1);
                    }
                    
                    // Update cart count UI immediately
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = cartCache.count;
                    }
                    
                    // Show enhanced notification
                    showCartNotification({
                        name: productName,
                        price: productPrice,
                        image: productImage,
                        variant: productVariant,
                        size: productSize,
                        quantity: 1
                    }, 'success');
                    
                    // Success UI feedback
                    btnText.textContent = 'Added!';
                    btnText.style.display = 'inline';
                    btnLoading.style.display = 'none';
                    button.style.backgroundColor = '#28a745';
                    
                    // Refresh cart display in background (non-blocking)
                    refreshCartDisplayAsync();
                    
                    // Reset button after 2 seconds
                    setTimeout(() => {
                        btnText.textContent = 'Add to cart';
                        button.style.backgroundColor = '';
                        button.disabled = false;
                    }, 2000);
                    
                } else {
                    handleAddToCartError(result, button, btnText, btnLoading);
                }
                
            } catch (error) {
                console.error('Error adding to cart:', error);
                showSimpleNotification('An error occurred. Please try again.', 'error');
                resetButton(button, btnText, btnLoading);
            }
        });
    });
    
    // Non-blocking cart display refresh
    async function refreshCartDisplayAsync() {
        try {
            // Use cached endpoint or try both
            let response;
            try {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpoint);
            } catch (e) {
                response = await fetchWithTimeout(CONFIG.cartItemsEndpointFallback);
            }
            
            if (response.ok) {
                const cartData = await response.json();
                if (cartData.items) {
                    updateCartUI({
                        items: cartData.items,
                        subtotal: cartData.subtotal,
                        total_items: cartData.items.length
                    });
                    
                    // Update cache with fresh data from server
                    cartCache.items.clear();
                    cartData.items.forEach(item => {
                        cartCache.items.set(item.product_id.toString(), parseInt(item.quantity));
                    });
                    cartCache.count = cartData.items.length;
                    cartCache.lastUpdated = Date.now();
                    
                    // Ensure UI reflects server state
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = cartCache.count;
                    }
                }
            }
        } catch (error) {
            console.error('Background cart refresh failed:', error);
            // Fallback: refresh cart count from server
            fetchCartCount();
        }
    }
    
    // Enhanced error handling with new notification system
    function handleAddToCartError(result, button, btnText, btnLoading) {
        console.error('Add to cart failed:', result);
        
        let message = 'Failed to add product to cart.';
        if (result.error_code === 'UNAUTHORIZED') {
            message = 'Please log in to add items to cart.';
        } else if (result.message) {
            message = result.message;
        }
        
        showSimpleNotification(message, 'error');
        resetButton(button, btnText, btnLoading);
    }
    
    // Button reset helper
    function resetButton(button, btnText, btnLoading) {
        btnText.style.display = 'inline';
        btnLoading.style.display = 'none';
        button.disabled = false;
    }
    
    // Existing functions (optimized where possible)
    function updateCartUI(cartData) {
        console.log('Updating cart UI with data:', cartData);
        
        updateCartItemsList(cartData.items || []);
        updateCartBadge(cartData.total_items || cartData.items?.length || 0);
        updateCartSubtotal(cartData.subtotal || 0);
        setupQuantityControls();
    }
    
    function updateCartItemsList(items) {
        const cartItemsList = document.querySelector('.cart-items-list');
        if (!cartItemsList) return;
        
        if (items.length === 0) {
            cartItemsList.innerHTML = '<p class="empty-cart">Your shopping cart is empty</p>';
            const cartSummary = document.querySelector('.cart-summary');
            if (cartSummary) cartSummary.style.display = 'none';
            return;
        }
        
        let itemsHTML = '';
        items.forEach(item => {
            const itemTotal = (parseFloat(item.price) * parseInt(item.quantity)).toFixed(2);
            itemsHTML += `
                <div class="cart-item-dropdown" data-cart-item-id="${item.product_id}">
                    <div class="Drop-item-info">
                        <img src="${item.image_url || 'default-image.jpg'}" 
                            alt="${item.product_name || 'Product'}">
                        <div>
                            <p class="item-name">${item.product_name || 'Unnamed Product'}</p>
                            <div class="Dropquantity-controls">
                                <button class="Dropquantity-btn minus" data-id="${item.product_id}">-</button>
                                <input type="number" 
                                    class="Dropquantity-input" 
                                    value="${item.quantity}" 
                                    min="1" 
                                    readonly>
                                <button class="Dropquantity-btn plus" data-id="${item.product_id}">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="item-price" data-price="${item.price}">
                        $${itemTotal}
                        <button onclick="removeItem(${item.product_id})" class="remove-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });
        
        cartItemsList.innerHTML = itemsHTML;
        
        const cartSummary = document.querySelector('.cart-summary');
        if (cartSummary) cartSummary.style.display = 'block';
    }
    
    function updateCartBadge(itemCount) {
        console.log('Updating cart badge to:', itemCount);
        const cartCount = document.querySelector('.cart-count');
        if (cartCount) {
            cartCount.textContent = itemCount;
        }
    }
    
    function updateCartSubtotal(subtotal) {
        const subtotalElement = document.querySelector('.cart-subtotal');
        if (subtotalElement) {
            subtotalElement.textContent = `$${parseFloat(subtotal).toFixed(2)}`;
        }
    }
    
    // Optimized quantity controls with debouncing
    function setupQuantityControls() {
        const cartContainer = document.querySelector('.cart-items-list');
        if (!cartContainer || cartContainer.getAttribute('data-handler-attached')) return;
        
        cartContainer.setAttribute('data-handler-attached', 'true');
        
        let updateTimeout;
        
        cartContainer.addEventListener('click', function(e) {
            if (!e.target.classList.contains('Dropquantity-btn')) return;
            
            const button = e.target;
            const cartItem = button.closest('.cart-item-dropdown');
            const input = button.classList.contains('plus') 
                ? button.previousElementSibling 
                : button.nextElementSibling;
            
            let quantity = parseInt(input.value);
            const originalQuantity = quantity;
            
            if (button.classList.contains('plus')) {
                quantity++;
            } else if (button.classList.contains('minus') && quantity > 1) {
                quantity--;
            }
            
            if (quantity !== originalQuantity) {
                input.value = quantity;
                const cartItemId = cartItem.dataset.cartItemId;
                
                // Update local cache
                cartCache.items.set(cartItemId.toString(), quantity);
                
                // Update UI immediately
                updateItemPrice(cartItem, quantity);
                updateDropdownSubtotal();
                
                // Debounce server update
                clearTimeout(updateTimeout);
                updateTimeout = setTimeout(() => {
                    updateQuantityOnServer(cartItemId, quantity, originalQuantity, input);
                }, 300);
            }
        });
    }
    
    // Separate function for server quantity update
    function updateQuantityOnServer(cartItemId, quantity, originalQuantity, input) {
        fetchWithTimeout(CONFIG.updateQuantityEndpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${cartItemId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                throw new Error('Failed to update quantity');
            }
        })
        .catch(error => {
            console.error('Failed to update quantity:', error);
            showSimpleNotification('Error updating quantity. Please try again.', 'error');
            input.value = originalQuantity;
            
            // Revert cache
            cartCache.items.set(cartItemId.toString(), originalQuantity);
            
            // Revert UI changes
            const cartItem = input.closest('.cart-item-dropdown');
            updateItemPrice(cartItem, originalQuantity);
            updateDropdownSubtotal();
        });
    }
    
    function updateItemPrice(cartItem, newQuantity) {
        const priceElement = cartItem.querySelector('.item-price');
        const basePrice = parseFloat(priceElement.dataset.price);
        const newTotal = (basePrice * newQuantity).toFixed(2);
        
        const removeButton = priceElement.querySelector('.remove-btn');
        const removeButtonHTML = removeButton ? removeButton.outerHTML : '';
        
        priceElement.innerHTML = `$${newTotal} ${removeButtonHTML}`;
    }
    
    function updateDropdownSubtotal() {
        const cartItems = document.querySelectorAll('.cart-item-dropdown');
        let subtotal = 0;
        
        cartItems.forEach(item => {
            const priceElement = item.querySelector('.item-price');
            const quantityInput = item.querySelector('.Dropquantity-input');
            
            if (priceElement && quantityInput) {
                const basePrice = parseFloat(priceElement.dataset.price);
                const quantity = parseInt(quantityInput.value);
                subtotal += basePrice * quantity;
            }
        });
        
        updateCartSubtotal(subtotal);
    }

    // Optional: Function to toggle cart dropdown (if you have one)
    function toggleCartDropdown() {
        const cartDropdown = document.querySelector('.cart-dropdown');
        if (cartDropdown) {
            // Bootstrap dropdown toggle logic
            if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                const bsDropdown = new bootstrap.Dropdown(cartDropdown);
                bsDropdown.toggle();
            } else {
                // Fallback toggle logic
                cartDropdown.classList.toggle('show');
            }
        }
    }

    // Make functions globally available
    window.toggleCartDropdown = toggleCartDropdown;
    window.showCartNotification = showCartNotification;
    window.showSimpleNotification = showSimpleNotification;
    
    // Initialize
    setupQuantityControls();
});
</script> -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Configuration - centralized endpoint management
    const CONFIG = {
        cartCountEndpoint: 'controllers/navCartCounter/get_cart_count.php',
        cartItemsEndpoint: 'controllers/buy/get_cart_items.php',
        cartItemsEndpointFallback: 'controllers/cart/get_cart_items.php',
        addToCartEndpoint: 'controllers/menu/add_to_cart_api.php',
        updateQuantityEndpoint: 'controllers/cart/update_cart_quantity.php',
        requestTimeout: 5000,
        notificationDuration: 5000,
        retryAttempts: 3
    };

    // Enhanced cart cache with persistence
    let cartCache = {
        items: new Map(),
        count: 0,
        lastUpdated: 0,
        isInitialized: false,
        version: 1 // For cache invalidation
    };

    // Enhanced fetch with retry logic
    async function fetchWithRetry(url, options = {}, maxRetries = CONFIG.retryAttempts) {
        for (let attempt = 1; attempt <= maxRetries; attempt++) {
            try {
                const response = await Promise.race([
                    fetch(url, options),
                    new Promise((_, reject) => 
                        setTimeout(() => reject(new Error('Request timeout')), CONFIG.requestTimeout)
                    )
                ]);
                
                if (response.ok) {
                    return response;
                }
                
                if (attempt === maxRetries) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
            } catch (error) {
                if (attempt === maxRetries) {
                    throw error;
                }
                // Exponential backoff
                await new Promise(resolve => setTimeout(resolve, Math.pow(2, attempt) * 1000));
            }
        }
    }

    // Enhanced cart count fetch with error handling
    async function fetchCartCount() {
        try {
            const response = await fetchWithRetry(CONFIG.cartCountEndpoint);
            const data = await response.text();
            const parsedData = JSON.parse(data);
            
            const cartCount = document.querySelector('.cart-count');
            if (cartCount && parsedData.count !== undefined) {
                cartCount.textContent = parsedData.count;
                cartCache.count = parsedData.count;
            }
        } catch (error) {
            console.error('Error fetching cart count:', error);
            // Fallback to cached count
            const cartCount = document.querySelector('.cart-count');
            if (cartCount && cartCache.count) {
                cartCount.textContent = cartCache.count;
            }
        }
    }

    // Optimized cart initialization with better error handling
    async function initializeCartState() {
        if (cartCache.isInitialized && Date.now() - cartCache.lastUpdated < 30000) {
            return cartCache;
        }

        try {
            let response;
            try {
                response = await fetchWithRetry(CONFIG.cartItemsEndpoint);
            } catch (e) {
                console.warn('Primary endpoint failed, trying fallback:', e);
                response = await fetchWithRetry(CONFIG.cartItemsEndpointFallback);
            }

            const cartData = await response.json();
            if (cartData.items && Array.isArray(cartData.items)) {
                cartCache.items.clear();
                cartData.items.forEach(item => {
                    cartCache.items.set(item.product_id.toString(), parseInt(item.quantity));
                });
                cartCache.count = cartData.items.length;
                cartCache.lastUpdated = Date.now();
                cartCache.isInitialized = true;
                console.log('Cart initialized with', cartCache.count, 'items');
            }
        } catch (error) {
            console.warn('Cart initialization failed, using empty state:', error);
            cartCache.items.clear();
            cartCache.count = 0;
            cartCache.isInitialized = true;
        }

        return cartCache;
    }

    // // Enhanced notification system with accessibility
    // function showCartNotification(productData, type = 'success') {
    //     // Remove existing notifications
    //     document.querySelectorAll('.cart-notification').forEach(notif => {
    //         hideNotification(notif);
    //     });
        
    //     if (type === 'success' && productData) {
    //         const notification = document.createElement('div');
    //         notification.className = 'cart-notification';
    //         notification.setAttribute('role', 'alert');
    //         notification.setAttribute('aria-live', 'polite');
            
    //         // Extract product data safely
    //         const name = productData.name || 'Product';
    //         const price = productData.price || '$0.00';
    //         const image = productData.image || 'default-image.jpg';
    //         const quantity = productData.quantity || 1;
            
    //         notification.innerHTML = `
    //             <div class="card shadow-lg border-0" style="max-width: 400px;">
    //                 <div class="card-body p-3">
    //                     <div class="d-flex align-items-center justify-content-between mb-2">
    //                         <h6 class="card-title mb-0 text-success">
    //                             <i class="fas fa-check-circle me-2" aria-hidden="true"></i>
    //                             <span>Added to cart!</span>
    //                         </h6>
    //                         <button type="button" class="btn-close btn-close-notification" 
    //                                 aria-label="Close notification">
    //                             <span aria-hidden="true">&times;</span>
    //                         </button>
    //                     </div>
                        
    //                     <div class="d-flex align-items-center">
    //                         <div class="flex-shrink-0 me-3">
    //                             <img src="${image}" 
    //                                  alt="${name}" 
    //                                  class="rounded" 
    //                                  style="width: 60px; height: 60px; object-fit: cover;"
    //                                  onerror="this.src='assets/imgs/default-product.jpg'">
    //                         </div>
                            
    //                         <div class="flex-grow-1">
    //                             <h6 class="mb-1 fw-bold">${name}</h6>
    //                             <div class="d-flex justify-content-between align-items-center">
    //                                 <span class="text-muted small">Qty ${quantity}</span>
    //                                 <span class="fw-bold text-success">${price}</span>
    //                             </div>
    //                         </div>
    //                     </div>
                        
    //                     <div class="mt-3 pt-2 border-top">
    //                         <div class="d-flex gap-2">
    //                             <button class="btn btn-outline-primary btn-sm flex-fill" 
    //                                     onclick="toggleCartDropdown()" 
    //                                     type="button">
    //                                 <i class="fas fa-shopping-cart me-1" aria-hidden="true"></i>
    //                                 View cart
    //                             </button>
    //                             <button class="btn btn-primary btn-sm flex-fill" 
    //                                     onclick="window.location.href='checkout.php'" 
    //                                     type="button">
    //                                 <i class="fas fa-credit-card me-1" aria-hidden="true"></i>
    //                                 Checkout
    //                             </button>
    //                         </div>
    //                     </div>
    //                 </div>
    //             </div>
    //         `;
            
    //         // Enhanced styling with better responsiveness
    //         notification.style.cssText = `
    //             position: fixed;
    //             top: 20px;
    //             right: 20px;
    //             z-index: 1050;
    //             transform: translateX(100%);
    //             transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    //             max-width: min(400px, calc(100vw - 40px));
    //             font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    //         `;
            
    //         document.body.appendChild(notification);
            
    //         // Enhanced close functionality
    //         const closeBtn = notification.querySelector('.btn-close-notification');
    //         closeBtn.addEventListener('click', (e) => {
    //             e.preventDefault();
    //             hideNotification(notification);
    //         });
            
    //         // Keyboard accessibility
    //         closeBtn.addEventListener('keydown', (e) => {
    //             if (e.key === 'Enter' || e.key === ' ') {
    //                 e.preventDefault();
    //                 hideNotification(notification);
    //             }
    //         });
            
    //         // Animate in with better timing
    //         requestAnimationFrame(() => {
    //             notification.style.transform = 'translateX(0)';
    //         });
            
    //         // Auto-hide with pause on hover
    //         let autoHideTimeout = setTimeout(() => {
    //             hideNotification(notification);
    //         }, CONFIG.notificationDuration);
            
    //         notification.addEventListener('mouseenter', () => {
    //             clearTimeout(autoHideTimeout);
    //         });
            
    //         notification.addEventListener('mouseleave', () => {
    //             autoHideTimeout = setTimeout(() => {
    //                 hideNotification(notification);
    //             }, 2000);
    //         });
            
    //     } else {
    //         showSimpleNotification(productData || 'Action completed', type);
    //     }
    // }

    // // Enhanced simple notification with better styling
    // function showSimpleNotification(message, type = 'info') {
    //     const notification = document.createElement('div');
    //     notification.className = 'cart-notification';
    //     notification.setAttribute('role', 'alert');
    //     notification.setAttribute('aria-live', 'polite');
        
    //     const alertClass = {
    //         success: 'alert-success',
    //         error: 'alert-danger',
    //         warning: 'alert-warning',
    //         info: 'alert-info'
    //     }[type] || 'alert-info';
        
    //     const icon = {
    //         success: 'fa-check-circle',
    //         error: 'fa-exclamation-circle',
    //         warning: 'fa-exclamation-triangle',
    //         info: 'fa-info-circle'
    //     }[type] || 'fa-info-circle';
        
    //     notification.innerHTML = `
    //         <div class="alert ${alertClass} alert-dismissible fade show shadow-sm border-0" 
    //              role="alert" style="max-width: 350px; margin: 0;">
    //             <i class="fas ${icon} me-2" aria-hidden="true"></i>
    //             <span>${message}</span>
    //             <button type="button" class="btn-close" aria-label="Close notification"></button>
    //         </div>
    //     `;
        
    //     notification.style.cssText = `
    //         position: fixed;
    //         top: 20px;
    //         right: 20px;
    //         z-index: 1050;
    //         transform: translateX(100%);
    //         transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    //         max-width: min(350px, calc(100vw - 40px));
    //     `;
        
    //     document.body.appendChild(notification);
        
    //     const closeBtn = notification.querySelector('.btn-close');
    //     closeBtn.addEventListener('click', () => hideNotification(notification));
        
    //     // Animate in
    //     requestAnimationFrame(() => {
    //         notification.style.transform = 'translateX(0)';
    //     });
        
    //     // Auto-hide
    //     setTimeout(() => {
    //         hideNotification(notification);
    //     }, 4000);
    // }

    // // Improved hide notification function
    // function hideNotification(notification) {
    //     if (!notification || !notification.parentNode) return;
        
    //     notification.style.transform = 'translateX(100%)';
    //     notification.style.opacity = '0';
        
    //     setTimeout(() => {
    //         if (notification.parentNode) {
    //             notification.remove();
    //         }
    //     }, 300);
    // }

    // Enhanced notification system with modern design matching your reference
function showCartNotification(productData, type = 'success') {
    // Remove existing notifications
    document.querySelectorAll('.cart-notification').forEach(notif => {
        hideNotification(notif);
    });
    
    if (type === 'success' && productData) {
        const notification = document.createElement('div');
        notification.className = 'cart-notification';
        notification.setAttribute('role', 'alert');
        notification.setAttribute('aria-live', 'polite');
        
        // Extract product data safely
        const name = productData.name || 'Product';
        const price = productData.price || '$0.00';
        const image = productData.image || 'default-image.jpg';
        const quantity = productData.quantity || 1;
        
        notification.innerHTML = `
            <div class="modern-cart-card">
                <div class="cart-header">
                    <div class="success-indicator">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <span>Added to cart!</span>
                    </div>
                    <button type="button" class="close-btn" aria-label="Close notification">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </div>
                
                <div class="product-info">
                    <div class="product-image">
                        <img src="${image}" 
                             alt="${name}" 
                             onerror="this.src='assets/imgs/default-product.jpg'">
                    </div>
                    
                    <div class="product-details">
                        <h4 class="product-name">${name}</h4>
                        <div class="product-meta">
                            <span class="quantity">Qty ${quantity}</span>
                            <span class="product-price">${price}</span>
                        </div>
                    </div>
                </div>
                
                <div class="cart-actions">
                    <button class="view-cart-btn" onclick="toggleCartDropdown()" type="button">
                        View cart
                    </button>
                </div>
            </div>
        `;
        
        // Modern styling to match your reference design
        const styles = `
            <style>
            .cart-notification {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1050;
                transform: translateX(100%);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                max-width: min(380px, calc(100vw - 40px));
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            }
            
            .modern-cart-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
                border: 1px solid rgba(0, 0, 0, 0.08);
                overflow: hidden;
                backdrop-filter: blur(10px);
            }
            
            .cart-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 16px 20px 12px;
                border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            }
            
            .success-indicator {
                display: flex;
                align-items: center;
                gap: 8px;
                font-weight: 600;
                font-size: 14px;
                color: #1a1a1a;
            }
            
            .success-indicator i {
                background: #10b981;
                color: white;
                width: 18px;
                height: 18px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 10px;
            }
            
            .close-btn {
                background: none;
                border: none;
                padding: 4px;
                cursor: pointer;
                color: #6b7280;
                border-radius: 4px;
                transition: all 0.2s ease;
                width: 28px;
                height: 28px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .close-btn:hover {
                background: rgba(0, 0, 0, 0.05);
                color: #374151;
            }
            
            .product-info {
                display: flex;
                gap: 16px;
                padding: 16px 20px;
                align-items: center;
            }
            
            .product-image {
                flex-shrink: 0;
                width: 64px;
                height: 64px;
                border-radius: 8px;
                overflow: hidden;
                background: #f3f4f6;
            }
            
            .product-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            
            .product-details {
                flex: 1;
                min-width: 0;
            }
            
            .product-name {
                font-size: 16px;
                font-weight: 600;
                color: #1a1a1a;
                margin: 0 0 8px 0;
                line-height: 1.3;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            
            .product-meta {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 14px;
            }
            
            .quantity {
                color: #6b7280;
                font-weight: 500;
            }
            
            .product-price {
                color: #10b981;
                font-weight: 700;
                font-size: 16px;
            }
            
            .cart-actions {
                padding: 12px 20px 20px;
                border-top: 1px solid rgba(0, 0, 0, 0.06);
            }
            
            .view-cart-btn {
                width: 100%;
                background: #3b82f6;
                color: white;
                border: none;
                padding: 12px 16px;
                border-radius: 8px;
                font-weight: 600;
                font-size: 14px;
                cursor: pointer;
                transition: all 0.2s ease;
                text-transform: none;
            }
            
            .view-cart-btn:hover {
                background: #2563eb;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            }
            
            .view-cart-btn:active {
                transform: translateY(0);
            }
            
            /* Animation keyframes */
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
            
            /* Responsive design */
            @media (max-width: 480px) {
                .cart-notification {
                    top: 10px;
                    right: 10px;
                    left: 10px;
                    max-width: none;
                }
                
                .product-info {
                    padding: 14px 16px;
                    gap: 12px;
                }
                
                .product-image {
                    width: 56px;
                    height: 56px;
                }
                
                .cart-header {
                    padding: 14px 16px 10px;
                }
                
                .cart-actions {
                    padding: 10px 16px 16px;
                }
            }
            </style>
        `;
        
        // Add styles if not already added
        if (!document.querySelector('#modern-cart-styles')) {
            const styleSheet = document.createElement('div');
            styleSheet.id = 'modern-cart-styles';
            styleSheet.innerHTML = styles;
            document.head.appendChild(styleSheet);
        }
        
        document.body.appendChild(notification);
        
        // Enhanced close functionality
        const closeBtn = notification.querySelector('.close-btn');
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            hideNotification(notification);
        });
        
        // Keyboard accessibility
        closeBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                hideNotification(notification);
            }
        });
        
        // Animate in with better timing
        requestAnimationFrame(() => {
            notification.style.transform = 'translateX(0)';
            notification.style.opacity = '1';
        });
        
        // Auto-hide with pause on hover
        let autoHideTimeout = setTimeout(() => {
            hideNotification(notification);
        }, CONFIG.notificationDuration || 5000);
        
        notification.addEventListener('mouseenter', () => {
            clearTimeout(autoHideTimeout);
        });
        
        notification.addEventListener('mouseleave', () => {
            autoHideTimeout = setTimeout(() => {
                hideNotification(notification);
            }, 2000);
        });
        
    } else {
        showSimpleNotification(productData || 'Action completed', type);
    }
}

// Enhanced simple notification with modern styling
function showSimpleNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = 'cart-notification simple-notification';
    notification.setAttribute('role', 'alert');
    notification.setAttribute('aria-live', 'polite');
    
    const typeConfig = {
        success: { color: '#10b981', icon: 'fa-check-circle', bg: '#ecfdf5' },
        error: { color: '#ef4444', icon: 'fa-exclamation-circle', bg: '#fef2f2' },
        warning: { color: '#f59e0b', icon: 'fa-exclamation-triangle', bg: '#fffbeb' },
        info: { color: '#3b82f6', icon: 'fa-info-circle', bg: '#eff6ff' }
    };
    
    const config = typeConfig[type] || typeConfig.info;
    
    notification.innerHTML = `
        <div class="simple-notification-card" style="
            background: ${config.bg};
            border: 1px solid ${config.color}20;
            border-left: 4px solid ${config.color};
        ">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="fas ${config.icon}" 
                   style="color: ${config.color}; font-size: 16px;" 
                   aria-hidden="true"></i>
                <span style="color: #374151; font-weight: 500; flex: 1;">${message}</span>
                <button type="button" class="close-btn" aria-label="Close notification">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1050;
        transform: translateX(100%);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        max-width: min(350px, calc(100vw - 40px));
    `;
    
    const simpleStyles = `
        .simple-notification-card {
            padding: 16px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
    `;
    
    if (!document.querySelector('#simple-notification-styles')) {
        const styleEl = document.createElement('style');
        styleEl.id = 'simple-notification-styles';
        styleEl.textContent = simpleStyles;
        document.head.appendChild(styleEl);
    }
    
    document.body.appendChild(notification);
    
    const closeBtn = notification.querySelector('.close-btn');
    closeBtn.addEventListener('click', () => hideNotification(notification));
    
    // Animate in
    requestAnimationFrame(() => {
        notification.style.transform = 'translateX(0)';
    });
    
    // Auto-hide
    setTimeout(() => {
        hideNotification(notification);
    }, 4000);
}

// Improved hide notification function
function hideNotification(notification) {
    if (!notification || !notification.parentNode) return;
    
    notification.style.transform = 'translateX(100%)';
    notification.style.opacity = '0';
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 300);
}

    // Enhanced add to cart handler with better product data extraction
    function setupAddToCartHandlers() {
        const addToCartForms = document.querySelectorAll('.addToCartForm');
        
        addToCartForms.forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const button = this.querySelector('.cart_add');
                const btnText = button.querySelector('.btn-text');
                const btnLoading = button.querySelector('.btn-loading');
                const productId = this.dataset.productId;
                
                // Enhanced product data extraction
                const menuItem = this.closest('.menu-item');
                const productData = extractProductData(menuItem, this);
                
                // UI feedback
                setButtonLoading(button, btnText, btnLoading, true);
                
                try {
                    await initializeCartState();
                    
                    const itemExistedBefore = cartCache.items.has(productId.toString());
                    const previousQuantity = cartCache.items.get(productId.toString()) || 0;
                    
                    // Send request
                    const formData = new FormData();
                    formData.append('product_id', productId);
                    formData.append('quantity', 1);
                    
                    const response = await fetchWithRetry(CONFIG.addToCartEndpoint, {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Update cache
                        if (!itemExistedBefore) {
                            cartCache.items.set(productId.toString(), 1);
                            cartCache.count++;
                        } else {
                            cartCache.items.set(productId.toString(), previousQuantity + 1);
                        }
                        
                        // Update UI
                        updateCartCount(cartCache.count);
                        showCartNotification(productData, 'success');
                        setButtonSuccess(button, btnText, btnLoading);
                        
                        // Background refresh
                        refreshCartDisplayAsync();
                        
                    } else {
                        handleAddToCartError(result, button, btnText, btnLoading);
                    }
                    
                } catch (error) {
                    console.error('Error adding to cart:', error);
                    showSimpleNotification('Network error. Please check your connection and try again.', 'error');
                    setButtonLoading(button, btnText, btnLoading, false);
                }
            });
        });
    }

    // Helper function to extract product data from DOM
    function extractProductData(menuItem, form) {
        if (!menuItem) return {};
        
        const nameElement = menuItem.querySelector('.item-info h3');
        const priceElement = menuItem.querySelector('.curr_price');
        const imageElement = menuItem.querySelector('.item-image img');
        
        return {
            name: nameElement?.textContent?.trim() || 'Product',
            price: priceElement?.textContent?.trim() || '$0.00',
            image: imageElement?.src || 'assets/imgs/default-product.jpg',
            quantity: 1
        };
    }

    // Button state management helpers
    function setButtonLoading(button, btnText, btnLoading, isLoading) {
        button.disabled = isLoading;
        if (btnText) btnText.style.display = isLoading ? 'none' : 'inline';
        if (btnLoading) btnLoading.style.display = isLoading ? 'inline' : 'none';
    }

    function setButtonSuccess(button, btnText, btnLoading) {
        if (btnText) {
            btnText.textContent = 'Added!';
            btnText.style.display = 'inline';
        }
        if (btnLoading) btnLoading.style.display = 'none';
        
        button.style.backgroundColor = '#28a745';
        button.style.color = 'white';
        
        // Reset after delay
        setTimeout(() => {
            if (btnText) btnText.textContent = 'Add to cart';
            button.style.backgroundColor = '';
            button.style.color = '';
            button.disabled = false;
        }, 2000);
    }

    // Enhanced error handling
    function handleAddToCartError(result, button, btnText, btnLoading) {
        console.error('Add to cart failed:', result);
        
        let message = 'Failed to add product to cart.';
        if (result.error_code === 'UNAUTHORIZED') {
            message = 'Please log in to add items to cart.';
        } else if (result.error_code === 'OUT_OF_STOCK') {
            message = 'Sorry, this item is currently out of stock.';
        } else if (result.message) {
            message = result.message;
        }
        
        showSimpleNotification(message, 'error');
        setButtonLoading(button, btnText, btnLoading, false);
    }

    // Cart count update helper
    function updateCartCount(count) {
        const cartCountElement = document.querySelector('.cart-count');
        if (cartCountElement) {
            cartCountElement.textContent = count;
            
            // Add bounce animation
            cartCountElement.style.transform = 'scale(1.2)';
            setTimeout(() => {
                cartCountElement.style.transform = 'scale(1)';
            }, 150);
        }
    }

    // Background cart refresh with better error handling
    async function refreshCartDisplayAsync() {
        try {
            let response;
            try {
                response = await fetchWithRetry(CONFIG.cartItemsEndpoint);
            } catch (e) {
                response = await fetchWithRetry(CONFIG.cartItemsEndpointFallback);
            }
            
            if (response.ok) {
                const cartData = await response.json();
                if (cartData.items) {
                    updateCartUI(cartData);
                    
                    // Update cache
                    cartCache.items.clear();
                    cartData.items.forEach(item => {
                        cartCache.items.set(item.product_id.toString(), parseInt(item.quantity));
                    });
                    cartCache.count = cartData.items.length;
                    cartCache.lastUpdated = Date.now();
                    
                    updateCartCount(cartCache.count);
                }
            }
        } catch (error) {
            console.error('Background cart refresh failed:', error);
            fetchCartCount(); // Fallback
        }
    }

    // Placeholder for cart UI update (implement based on your existing structure)
    function updateCartUI(cartData) {
        console.log('Updating cart UI with data:', cartData);
        // Implement your existing cart UI update logic here
    }

    // Global function for cart dropdown toggle
    function toggleCartDropdown() {
        const cartDropdown = document.querySelector('.cart-dropdown');
        if (cartDropdown) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                const bsDropdown = new bootstrap.Dropdown(cartDropdown);
                bsDropdown.toggle();
            } else {
                cartDropdown.classList.toggle('show');
            }
        }
    }

    // Initialize everything
    function initialize() {
        fetchCartCount();
        setupAddToCartHandlers();
        
        // Make functions globally available
        window.toggleCartDropdown = toggleCartDropdown;
        window.showCartNotification = showCartNotification;
        window.showSimpleNotification = showSimpleNotification;
    }

    // Start the app
    initialize();
});
</script>

<script src="./assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>
