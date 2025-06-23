<?php
$catgory_query = "select * from view_category;";
$catgory_result = $connection->query($catgory_query);
?>
<?php include "./components/head.php" ?>
<link rel="stylesheet" href="assets/css/signUI.css">
<link rel="stylesheet" href="assets/css/darkMode.css" />
<link rel="stylesheet" href="assets/css/navbar.css">
</head>

<body>

    <nav class="navbar">
        <div class="logo">
            <button style="display: none;" id="nav-toggle" class="hamburger">
                <i class="fas fa-bars"></i>
            </button>
            <a href="index.php">
                <img src="assets/imgs/nav/logo6.png" alt="Logo" />
            </a>
        </div>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-house"></i> Home</a>
            <div class="dropdown">
                <a href="menu.php"><i class="fas fa-utensils"></i> Menu</a>
                <ul class="dropdown-menu">
                    <?php
                    while ($row = $catgory_result->fetch_assoc()) {
                        echo "<li>
                    <a href='menu.php#" . htmlspecialchars($row['Caname']) . "'><i class='" . htmlspecialchars($row['Cicon']) . "'></i> " . htmlspecialchars($row['Caname']) . "</a>
                  </li>";
                    }
                    ?>
                </ul>
            </div>
            <a href="aboutUs.php"><i class="fas fa-users"></i>About Us</a>
        </div>

        <div class="icons">
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass search-icon" id="searchIcon"></i>

                <div class="search-container" id="searchContainer" style="display: none;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Search..." id="searchInput" />
                    <i class="fa-solid fa-microphone voice-search-icon" id="voiceSearchIcon"></i>
                    <i class="fa-solid fa-xmark close-search" id="closeSearch"></i>
                </div>

                <div class="voice-search-container" id="voiceSearchContainer" style="display: none;">
                    <div class="voice-search-animation">
                        <div class="voice-wave"></div>
                    </div>
                    <p class="voice-search-text">Listening...</p>
                    <p class="voice-search-result" id="voiceSearchResult"></p>
                    <i class="fa-solid fa-xmark close-voice-search" id="closeVoiceSearch"></i>
                </div>
            </div>

            <a href="#" class="icon" id="cartIcon" >
                <span class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count"><?= $_SESSION['total_items'] ?? 0 ?></span>
                </span>
            </a>

            <div class="cart-dropdown" id="cartDropdown" style="display: none;">
                <div class="cart-items">
                    <h3>Shopping Cart</h3>
                    <div class="cart-items-list" id="cartItemsList">
                        <div class="loading-message">Loading cart items...</div>
                    </div>
                    <div class="cart-summary" id="cartSummary" style="display: none;">
                        <div class="subtotal1">
                            <span>Subtotal</span>
                            <span class="cart-subtotal" id="cartSubtotal">\$0.00</span>
                        </div>
                        <div class="cart-actions">
                            <a href="cart.php" class="view-cart">View Cart</a>
                            <a href="checkout.php" class="checkout-btn">Checkout</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <script>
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
                        } else {
                            showEmptyCart(data.message);
                        }
                    } catch (error) {
                        console.error('Error loading cart:', error);
                        showError('Failed to load cart items');
                    }
                }

                // Render cart items
                function renderCartItems(items, subtotal, totalItems) {
                    if (items.length === 0) {
                        showEmptyCart();
                        return;
                    }
                    let html = '';
                    items.forEach(item => {
                        html += `
                        <div class="cart-item-dropdown" data-cart-item-id="${item.product_id}">
                            <div class="Drop-item-info">
                                <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.product_name)}">
                                <div>
                                    <p class="item-name">${escapeHtml(item.product_name)}</p>
                                    <div class="Dropquantity-controls">
                                        <button class="Dropquantity-btn minus" data-id="${item.product_id}">-</button>
                                        <input type="number" class="Dropquantity-input" value="${item.quantity}" min="1" readonly>
                                        <button class="Dropquantity-btn plus" data-id="${item.product_id}">+</button>
                                    </div>
                                </div>
                            </div>
                            <div class="item-price" data-price="${item.price}">
                                ${(parseFloat(item.price) * parseInt(item.quantity)).toFixed(2)}
                                <button onclick="removeItem(${item.product_id})" class="remove-btn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        `;
                    });
                    cartItemsList.innerHTML = html;
                    cartSubtotal.textContent = `${subtotal}`;
                    cartSummary.style.display = 'block';
                    bindQuantityControls();
                }

                // Show empty cart
                function showEmptyCart(message = 'Your shopping cart is empty') {
                    cartItemsList.innerHTML = `<p class="empty-cart">${message}</p>`;
                    cartSummary.style.display = 'none';
                }

                // Show error message
                function showError(message) {
                    cartItemsList.innerHTML = `<p class="error-message">${message}</p>`;
                    cartSummary.style.display = 'none';
                }

                // Bind quantity control button events
                function bindQuantityControls() {
                    document.querySelectorAll('.Dropquantity-btn.minus').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            const productId = e.target.getAttribute('data-id');
                            const quantityInput = e.target.nextElementSibling;
                            const currentQuantity = parseInt(quantityInput.value);
                            if (currentQuantity > 1) {
                                updateQuantity(productId, currentQuantity - 1);
                            }
                        });
                    });
                    document.querySelectorAll('.Dropquantity-btn.plus').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            const productId = e.target.getAttribute('data-id');
                            const quantityInput = e.target.previousElementSibling;
                            const currentQuantity = parseInt(quantityInput.value);
                            updateQuantity(productId, currentQuantity + 1);
                        });
                    });
                }

                // Update item quantity
                
                function setupQuantityControls() {
                    const cartContainer = document.querySelector('.cart-items-list');
                    if (!cartContainer) return;

                    cartContainer.addEventListener('click', function(e) {
                        // Check if the click is on a quantity button
                        if (!e.target.classList.contains('Dropquantity-btn')) return;

                        const button = e.target;
                        const cartItem = button.closest('.cart-item-dropdown');
                        const input = button.classList.contains('plus') ?
                            button.previousElementSibling :
                            button.nextElementSibling;

                        let quantity = parseInt(input.value);

                        // Determine if it's a plus or minus button
                        if (button.classList.contains('plus')) {
                            quantity++;
                        } else if (button.classList.contains('minus') && quantity > 1) {
                            quantity--;
                        }

                        // Only proceed if quantity changed
                        if (quantity !== parseInt(input.value)) {
                            input.value = quantity;
                            const cartItemId = cartItem.dataset.cartItemId;

                            // Update the server with new quantity
                            fetch('controllers/cart/update_cart_quantity.php', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/x-www-form-urlencoded'
                                    },
                                    body: `product_id=${cartItemId}&quantity=${quantity}`
                                })
                                .then(() => {
                                    // Update subtotal after successful server update
                                    updateCartSubtotal();

                                    // Update cart count if available
                                    if (typeof fetchCartCount === 'function') {
                                        fetchCartCount();
                                    }
                                })
                                .catch(error => {
                                    console.error('Failed to update quantity:', error);
                                    alert('Error updating quantity. Please try again.');

                                    // Revert the quantity change on error
                                    input.value = parseInt(input.value) - (button.classList.contains('plus') ? 1 : -1);
                                });
                        }
                    });
                }

                // Remove item
                async function removeItem(productId) {
                    // if (!confirm('Are you sure you want to remove this item?')) {
                    //     return;
                    // }
                    if (productId > 0) {
                        try {
                            const response = await fetch('controllers/cart/remove_cart_item.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: `product_id=${encodeURIComponent(productId)}`
                            });
                            
                            // Check if response is ok first
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            
                            const result = await response.json();
                            
                            // Your PHP returns {success: 'message'} or {error: 'message'} 
                            // So we check if 'success' property exists (not if it's true)
                            if (result.success) {
                                // Find and remove the cart item from dropdown
                                const cartItemElements = document.querySelectorAll('.cart-item-dropdown');
                                cartItemElements.forEach(item => {
                                    const removeButton = item.querySelector('button[onclick*="' + productId + '"]');
                                    if (removeButton) {
                                        // Add smooth fade out animation
                                        item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                                        item.style.opacity = '0';
                                        item.style.transform = 'translateX(100%)';
                                        
                                        setTimeout(() => {
                                            item.remove();
                                            updateCartDisplay();
                                        }, 300);
                                    }
                                });
                                
                                // Update cart count - only call if function exists
                                if (typeof fetchCartCount === 'function') {
                                    fetchCartCount();
                                }
                                
                                // Show SweetAlert success message
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Removed!',
                                    text: 'Item removed from cart successfully',
                                    showConfirmButton: false,
                                    timer: 1500,
                                    toast: true,
                                    position: 'top-end',
                                    timerProgressBar: true
                                });
                                
                            } else if (result.error) {
                                console.error('Failed to remove item:', result.error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: result.error,
                                    confirmButtonText: 'OK'
                                });
                            } else {
                                // Fallback for unexpected response format
                                console.error('Unexpected response format:', result);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'Unexpected server response',
                                    confirmButtonText: 'OK'
                                });
                            }
                            
                        } catch (error) {
                            console.error('Error removing item:', error);
                            
                            // Add more specific error handling
                            let errorMessage = 'Unable to connect to server. Please try again.';
                            
                            if (error.name === 'SyntaxError') {
                                errorMessage = 'Server returned invalid response. Please try again.';
                                console.error('Possible PHP error or non-JSON response');
                            } else if (error.message.includes('HTTP error')) {
                                errorMessage = `Server error: ${error.message}`;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Network Error!',
                                text: errorMessage,
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                }

                // HTML escape function
                function escapeHtml(text) {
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

                // Cart icon click event
                document.addEventListener('DOMContentLoaded', function() {
                    const cartIcon = document.querySelector('#cartIcon'); // Replace with your cart icon selector
                    if (cartIcon) {
                        cartIcon.addEventListener('click', function(e) {
                            e.preventDefault();
                            if (cartDropdown.style.display === 'none') {
                                showDropdown();
                            } else {
                                hideDropdown();
                            }
                        });
                    }
                    // Close dropdown when clicking outside
                    document.addEventListener('click', function(e) {
                        if (!cartDropdown.contains(e.target) && !e.target.closest('#cartIcon')) {
                            hideDropdown();
                        }
                    });
                });

            </script> -->

<!-- <script>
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
                } else {
                    showEmptyCart(data.message);
                }
            } catch (error) {
                console.error('Error loading cart:', error);
                showError('Failed to load cart items');
            }
        }

        // Render cart items
        function renderCartItems(items, subtotal, totalItems) {
            // Ensure subtotal is a number
            subtotal = parseFloat(subtotal);
            if (isNaN(subtotal)) {
                console.error("Subtotal is not a valid number:", subtotal);
                subtotal = 0; // Default to 0 if invalid
            }

            // Helper function to format prices with dollar sign and proper formatting
            function formatPrice(price) {
                const numPrice = parseFloat(price);
                if (isNaN(numPrice)) return '$0.00';
                
                // Format numbers >= 1000 with commas
                if (numPrice >= 1000) {
                    return '$' + numPrice.toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                } else {
                    return '$' + numPrice.toFixed(2);
                }
            }

            // Proceed with rendering
            let html = '';
            items.forEach(item => {
                const itemTotal = parseFloat(item.price) * parseInt(item.quantity);
                
                html += `
                <div class="cart-item-dropdown" data-cart-item-id="${item.product_id}">
                    <div class="Drop-item-info">
                        <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.product_name)}">
                        <div>
                            <p class="item-name">${escapeHtml(item.product_name)}</p>
                            <div class="Dropquantity-controls">
                                <button class="Dropquantity-btn minus" data-id="${item.product_id}">-</button>
                                <input type="number" class="Dropquantity-input" value="${item.quantity}" min="1" readonly>
                                <button class="Dropquantity-btn plus" data-id="${item.product_id}">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="item-price" data-price="${item.price}">
                        ${formatPrice(itemTotal)}
                        <button onclick="removeItem(${item.product_id})" class="remove-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                `;
            });
            
            cartItemsList.innerHTML = html;
            cartSubtotal.textContent = formatPrice(subtotal);
            cartSummary.style.display = 'block';
            bindQuantityControls();
        }


        // Show empty cart
        function showEmptyCart(message = 'Your shopping cart is empty') {
            cartItemsList.innerHTML = `<p class="empty-cart">${message}</p>`;
            cartSummary.style.display = 'none';
            // Hide view cart and checkout buttons
            document.querySelector('.view-cart').style.display = 'none';
            document.querySelector('.checkout-btn').style.display = 'none';
        }

        // Show error message
        function showError(message) {
            cartItemsList.innerHTML = `<p class="error-message">${message}</p>`;
            cartSummary.style.display = 'none';
        }

        // Bind quantity control button events
        function bindQuantityControls() {
            document.querySelectorAll('.Dropquantity-btn.minus').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const productId = e.target.getAttribute('data-id');
                    const quantityInput = e.target.nextElementSibling;
                    const currentQuantity = parseInt(quantityInput.value);
                    if (currentQuantity > 1) {
                        updateQuantity(productId, currentQuantity - 1);
                    }
                });
            });
            document.querySelectorAll('.Dropquantity-btn.plus').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const productId = e.target.getAttribute('data-id');
                    const quantityInput = e.target.previousElementSibling;
                    const currentQuantity = parseInt(quantityInput.value);
                    updateQuantity(productId, currentQuantity + 1);
                });
            });
        }

        // Update item quantity
        async function updateQuantity(productId, newQuantity) {
            try {
                const response = await fetch('controllers/cart/update_cart_quantity.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `product_id=${productId}&quantity=${newQuantity}`
                });
                if (response.ok) {
                    loadCart(); // Reload cart to reflect changes
                } else {
                    console.error('Failed to update quantity');
                }
            } catch (error) {
                console.error('Error updating quantity:', error);
            }
        }

        // Remove item
        async function removeItem(productId) {
            if (productId > 0) {
                try {
                    const response = await fetch('controllers/cart/remove_cart_item.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `product_id=${encodeURIComponent(productId)}`
                    });
                    if (response.ok) {
                        loadCart(); // Reload cart to reflect changes
                    } else {
                        console.error('Failed to remove item');
                    }
                } catch (error) {
                    console.error('Error removing item:', error);
                }
            }
        }

        // HTML escape function
        function escapeHtml(text) {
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

        // Cart icon click event
        document.addEventListener('DOMContentLoaded', function() {
            const cartIcon = document.querySelector('#cartIcon'); // Replace with your cart icon selector
            if (cartIcon) {
                cartIcon.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (cartDropdown.style.display === 'none') {
                        showDropdown();
                    } else {
                        hideDropdown();
                    }
                });
            }
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!cartDropdown.contains(e.target) && !e.target.closest('#cartIcon')) {
                    hideDropdown();
                }
            });
        });

</script> -->

                <!--last -->
<!-- <script>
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
            } else {
                showEmptyCart(data.message);
            }
        } catch (error) {
            console.error('Error loading cart:', error);
            showError('Failed to load cart items');
        }
    }

    // // Helper function to format prices with dollar sign
    // function formatPrice(price) {
    //     // تحويل المدخل إلى رقم
    //     const numPrice = parseFloat(price);
        
    //     // التحقق من صحة الرقم
    //     if (isNaN(numPrice) || numPrice < 0) {
    //         return '$0.00';
    //     }
        
    //     // تنسيق الرقم مع فواصل الآلاف
    //     return '$' + numPrice.toLocaleString('en-US', {
    //         minimumFractionDigits: 2,
    //         maximumFractionDigits: 2
    //     });
    // }
    function formatPrice(price) {
        const numPrice = parseFloat(price);
        
        if (isNaN(numPrice) || numPrice < 0) {
            return '$0.00';
        }
        
        const fixedPrice = numPrice.toFixed(2);
        const [integerPart, decimalPart] = fixedPrice.split('.');
        const formattedInteger = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        
        return '$' + formattedInteger + '.' + decimalPart;
    }

    // Render cart items
    function renderCartItems(items, subtotal, totalItems) {
        // Ensure subtotal is a number
        subtotal = parseFloat(subtotal);
        if (isNaN(subtotal)) {
            console.error("Subtotal is not a valid number:", subtotal);
            subtotal = 0; // Default to 0 if invalid
        }

        // Proceed with rendering
        let html = '';
        items.forEach(item => {
            const itemTotal = parseFloat(item.price) * parseInt(item.quantity);
            
            html += `
            <div class="cart-item-dropdown" data-cart-item-id="${item.product_id}">
                <div class="Drop-item-info">
                    <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.product_name)}">
                    <div>
                        <p class="item-name">${escapeHtml(item.product_name)}</p>
                        <div class="Dropquantity-controls">
                            <button class="Dropquantity-btn minus" data-id="${item.product_id}">-</button>
                            <input type="number" class="Dropquantity-input" value="${item.quantity}" min="1" readonly>
                            <button class="Dropquantity-btn plus" data-id="${item.product_id}">+</button>
                        </div>
                    </div>
                </div>
                <div class="item-price" data-price="${item.price}">
                    ${formatPrice(itemTotal)}
                    <button onclick="removeItem(${item.product_id})" class="remove-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            `;
        });
        
        cartItemsList.innerHTML = html;
        
        // Double-check subtotal calculation
        let calculatedSubtotal = 0;
        items.forEach(item => {
            calculatedSubtotal += parseFloat(item.price) * parseInt(item.quantity);
        });
        
        // Use the calculated subtotal to ensure accuracy
        const finalSubtotal = calculatedSubtotal > 0 ? calculatedSubtotal : subtotal;
        cartSubtotal.textContent = formatPrice(finalSubtotal);
        cartSummary.style.display = 'block';
        
        // Show view cart and checkout buttons when items exist
        const viewCartBtn = document.querySelector('.view-cart');
        const checkoutBtn = document.querySelector('.checkout-btn');
        if (viewCartBtn) viewCartBtn.style.display = 'block';
        if (checkoutBtn) checkoutBtn.style.display = 'block';
        
        bindQuantityControls();
    }

    // Show empty cart
    function showEmptyCart(message = 'Your shopping cart is empty') {
        cartItemsList.innerHTML = `<p class="empty-cart">${message}</p>`;
        cartSummary.style.display = 'none';
        
        // Hide view cart and checkout buttons safely
        const viewCartBtn = document.querySelector('.view-cart');
        const checkoutBtn = document.querySelector('.checkout-btn');
        if (viewCartBtn) viewCartBtn.style.display = 'none';
        if (checkoutBtn) checkoutBtn.style.display = 'none';
    }

    // Show error message
    function showError(message) {
        cartItemsList.innerHTML = `<p class="error-message">${message}</p>`;
        cartSummary.style.display = 'none';
    }

    // Bind quantity control button events
    function bindQuantityControls() {
        document.querySelectorAll('.Dropquantity-btn.minus').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const productId = e.target.getAttribute('data-id');
                const quantityInput = e.target.nextElementSibling;
                const currentQuantity = parseInt(quantityInput.value);
                if (currentQuantity > 1) {
                    updateQuantity(productId, currentQuantity - 1);
                }
            });
        });
        
        document.querySelectorAll('.Dropquantity-btn.plus').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const productId = e.target.getAttribute('data-id');
                const quantityInput = e.target.previousElementSibling;
                const currentQuantity = parseInt(quantityInput.value);
                updateQuantity(productId, currentQuantity + 1);
            });
        });
    }

    // Update item quantity
    async function updateQuantity(productId, newQuantity) {
        try {
            const response = await fetch('controllers/cart/update_cart_quantity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                credentials: 'include',
                body: `product_id=${productId}&quantity=${newQuantity}`
            });
            
            if (response.ok) {
                const result = await response.text();
                try {
                    const jsonResult = JSON.parse(result);
                    if (jsonResult.success) {
                        loadCart(); // Reload cart to reflect changes
                    } else {
                        console.error('Failed to update quantity:', jsonResult.message);
                        loadCart(); // Still reload to show current state
                    }
                } catch (parseError) {
                    // If response is not JSON, just reload the cart
                    console.log('Non-JSON response, reloading cart');
                    loadCart();
                }
            } else {
                console.error('Failed to update quantity');
                loadCart(); // Reload to show current state
            }
        } catch (error) {
            console.error('Error updating quantity:', error);
            loadCart(); // Reload to show current state
        }
    }

    // Remove item
    async function removeItem(productId) {
        if (productId > 0) {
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
                    loadCart(); // Reload cart to reflect changes
                } else {
                    console.error('Failed to remove item');
                    loadCart(); // Still reload to show current state
                }
            } catch (error) {
                console.error('Error removing item:', error);
                loadCart(); // Reload to show current state
            }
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
    });
</script> -->

                <!--Very correct-->
<!-- <script>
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
            } else {
                showEmptyCart(data.message);
            }
        } catch (error) {
            console.error('Error loading cart:', error);
            showError('Failed to load cart items');
        }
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
                    <button onclick="removeItem(${item.product_id})" class="remove-btn">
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

    // Show empty cart
    function showEmptyCart(message = 'Your shopping cart is empty') {
        cartItemsList.innerHTML = `<p class="empty-cart">${message}</p>`;
        cartSummary.style.display = 'none';
        
        // Hide view cart and checkout buttons safely
        const viewCartBtn = document.querySelector('.view-cart');
        const checkoutBtn = document.querySelector('.checkout-btn');
        if (viewCartBtn) viewCartBtn.style.display = 'none';
        if (checkoutBtn) checkoutBtn.style.display = 'none';
    }

    // Show error message
    function showError(message) {
        cartItemsList.innerHTML = `<p class="error-message">${message}</p>`;
        cartSummary.style.display = 'none';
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
                
                // Debug: Log the actual response (remove this in production)
                // console.log('Raw response:', result);
                
                try {
                    const jsonResult = JSON.parse(result);
                    // console.log('Parsed JSON:', jsonResult);
                    
                    // Check for success property (string) or absence of error property
                    if (jsonResult.success || !jsonResult.error) {
                        // console.log('Update successful, reloading cart');
                        await loadCart(); // Wait for cart to reload
                    } else {
                        console.error('Failed to update quantity:', jsonResult.error || jsonResult.message);
                        await loadCart(); // Still reload to show current state
                    }
                } catch (parseError) {
                    console.log('JSON Parse Error:', parseError);
                    console.log('Response was not valid JSON:', result);
                    
                    // If the response contains any success indicators, treat as success
                    if (result.includes('success') || result.includes('updated') || response.status === 200) {
                        // console.log('Treating as successful update despite JSON parse error');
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

    // Remove item
    async function removeItem(productId) {
        if (!productId || productId <= 0) {
            console.error('Invalid product ID');
            return;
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
                loadCart(); // Reload cart to reflect changes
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
    });

    // Utility function for debugging - logs formatted prices
    function debugPriceFormatting(price) {
        console.log('Original price:', price);
        console.log('Parsed number:', parseNumber(price));
        console.log('Formatted price:', formatPriceExact(price));
    }
</script> -->
<!-- <script>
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
                updateCartCounter(data.total_items); // Update counter
            } else {
                showEmptyCart(data.message);
                updateCartCounter(0); // Reset counter to 0
            }
        } catch (error) {
            console.error('Error loading cart:', error);
            showError('Failed to load cart items');
            updateCartCounter(0); // Reset counter on error
        }
    }

    // Update cart counter in the UI
    function updateCartCounter(totalItems) {
        const cartCounter = document.getElementById('cartCounter'); // Main cart counter
        const cartBadge = document.querySelector('.cart-badge'); // Alternative selector
        const cartCount = document.querySelector('.cart-count'); // Another alternative
        
        // Update all possible cart counter elements
        if (cartCounter) {
            cartCounter.textContent = totalItems || 0;
            //cartCounter.style.display = totalItems > 0 ? 'inline' : 'none';
        }
        
        if (cartBadge) {
            cartBadge.textContent = totalItems || 0;
            //cartBadge.style.display = totalItems > 0 ? 'inline' : 'none';
        }
        
        if (cartCount) {
            cartCount.textContent = totalItems || 0;
            //cartCount.style.display = totalItems > 0 ? 'inline' : 'none';
        }
        
        // Update cart icon classes for styling
        const cartIcon = document.querySelector('#cartIcon');
        if (cartIcon) {
            if (totalItems > 0) {
                cartIcon.classList.add('has-items');
            } else {
                cartIcon.classList.remove('has-items');
            }
        }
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
                    <button onclick="removeItem(${item.product_id})" class="remove-btn">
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

    // Show empty cart
    function showEmptyCart(message = 'Your shopping cart is empty') {
        cartItemsList.innerHTML = `<p class="empty-cart">${message}</p>`;
        cartSummary.style.display = 'none';
        
        // Hide view cart and checkout buttons safely
        const viewCartBtn = document.querySelector('.view-cart');
        const checkoutBtn = document.querySelector('.checkout-btn');
        if (viewCartBtn) viewCartBtn.style.display = 'none';
        if (checkoutBtn) checkoutBtn.style.display = 'none';
    }

    // Show error message
    function showError(message) {
        cartItemsList.innerHTML = `<p class="error-message">${message}</p>`;
        cartSummary.style.display = 'none';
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

    // Remove item with counter update
    async function removeItem(productId) {
        if (!productId || productId <= 0) {
            console.error('Invalid product ID');
            return;
        }
        
        // Show loading state (optional)
        const removeBtn = document.querySelector(`button[onclick="removeItem(${productId})"]`);
        if (removeBtn) {
            removeBtn.disabled = true;
            removeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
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
                const result = await response.text();
                try {
                    const jsonResult = JSON.parse(result);
                    if (jsonResult.success || !jsonResult.error) {
                        // Item successfully removed
                        await loadCart(); // This will update both the cart display and counter
                    } else {
                        console.error('Failed to remove item:', jsonResult.error || jsonResult.message);
                        await loadCart(); // Still reload to show current state
                    }
                } catch (parseError) {
                    // If response is not JSON, check for success indicators
                    if (result.includes('success') || result.includes('removed') || response.status === 200) {
                        await loadCart();
                    } else {
                        console.error('Failed to parse remove response:', parseError);
                        await loadCart();
                    }
                }
            } else {
                console.error('Failed to remove item - HTTP error:', response.status);
                await loadCart(); // Still reload to show current state
            }
        } catch (error) {
            console.error('Error removing item:', error);
            await loadCart(); // Reload to show current state
        } finally {
            // Reset button state
            if (removeBtn) {
                removeBtn.disabled = false;
                removeBtn.innerHTML = '<i class="fas fa-trash"></i>';
            }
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
        // Load cart data silently to get the current count
        fetch(apiUrl, {
            method: 'GET',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartCounter(data.total_items);
            } else {
                updateCartCounter(0);
            }
        })
        .catch(error => {
            console.error('Error initializing cart counter:', error);
            updateCartCounter(0);
        });
    }

    // Cart icon click event
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize cart counter when page loads
        initializeCartCounter();
        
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
    });

    // Utility function for debugging - logs formatted prices
    function debugPriceFormatting(price) {
        console.log('Original price:', price);
        console.log('Parsed number:', parseNumber(price));
        console.log('Formatted price:', formatPriceExact(price));
    }
</script> -->

<!-- JavaScript for cart functionality -->
<!-- <script>
    // Cart functionality
    function toggleCart() {
        const cartDropdown = document.getElementById('cartDropdown');
        cartDropdown.style.display = cartDropdown.style.display === 'block' ? 'none' : 'block';
    }

    // Add this function to calculate and update the subtotal
    function updateCartSubtotal() {
        const cartItems = document.querySelectorAll('.cart-item-dropdown');
        let subtotal = 0;

        cartItems.forEach(item => {
            const priceElement = item.querySelector('.item-price');
            const quantityInput = item.querySelector('.Dropquantity-input');

            if (priceElement && quantityInput) {
                // Extract the base price from data attribute
                const basePrice = parseFloat(priceElement.dataset.price);
                const quantity = parseInt(quantityInput.value);

                // Calculate item total
                const itemTotal = basePrice * quantity;

                // Update the displayed price
                priceElement.innerHTML = `$${itemTotal.toFixed(2)} 
            <button onclick="removeItem(${item.dataset.cartItemId})" class="remove-btn">
                <i class="fas fa-trash"></i> Remove
            </button>`;

                // Add to subtotal
                subtotal += itemTotal;
            }
        });

        // Update the cart summary subtotal
        const subtotalElement = document.querySelector('.cart-subtotal');
        if (subtotalElement) {
            subtotalElement.textContent = `$${subtotal.toFixed(2)}`;
        }

        return subtotal;
    }

    // Add this function to handle quantity changes
    function setupQuantityControls() {
        const cartContainer = document.querySelector('.cart-items-list');
        if (!cartContainer) return;

        cartContainer.addEventListener('click', function(e) {
            // Check if the click is on a quantity button
            if (!e.target.classList.contains('Dropquantity-btn')) return;

            const button = e.target;
            const cartItem = button.closest('.cart-item-dropdown');
            const input = button.classList.contains('plus') ?
                button.previousElementSibling :
                button.nextElementSibling;

            let quantity = parseInt(input.value);

            // Determine if it's a plus or minus button
            if (button.classList.contains('plus')) {
                quantity++;
            } else if (button.classList.contains('minus') && quantity > 1) {
                quantity--;
            }

            // Only proceed if quantity changed
            if (quantity !== parseInt(input.value)) {
                input.value = quantity;
                const cartItemId = cartItem.dataset.cartItemId;

                // Update the server with new quantity
                fetch('controllers/cart/update_cart_quantity.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `product_id=${cartItemId}&quantity=${quantity}`
                    })
                    .then(() => {
                        // Update subtotal after successful server update
                        updateCartSubtotal();

                        // Update cart count if available
                        if (typeof fetchCartCount === 'function') {
                            fetchCartCount();
                        }
                    })
                    .catch(error => {
                        console.error('Failed to update quantity:', error);
                        alert('Error updating quantity. Please try again.');

                        // Revert the quantity change on error
                        input.value = parseInt(input.value) - (button.classList.contains('plus') ? 1 : -1);
                    });
            }
        });
    }

    // Add this to your DOMContentLoaded event listener
    document.addEventListener("DOMContentLoaded", () => {

        // Initialize quantity controls
        setupQuantityControls();

        // Update subtotal on page load
        updateCartSubtotal();

        // If you have a cart count function, make sure it's still initialized
        if (typeof fetchCartCount === 'function') {
            fetchCartCount();
        }
    });
</script> -->

<!-- <script>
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

    // Show empty cart
    function showEmptyCart(message = 'Your shopping cart is empty') {
        cartItemsList.innerHTML = `<p class="empty-cart">${message}</p>`;
        cartSummary.style.display = 'none';
        
        // Hide view cart and checkout buttons safely
        const viewCartBtn = document.querySelector('.view-cart');
        const checkoutBtn = document.querySelector('.checkout-btn');
        if (viewCartBtn) viewCartBtn.style.display = 'none';
        if (checkoutBtn) checkoutBtn.style.display = 'none';
    }

    // Show error message
    function showError(message) {
        cartItemsList.innerHTML = `<p class="error-message">${message}</p>`;
        cartSummary.style.display = 'none';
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
        // Optional: Add confirmation dialog
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            await removeItem(productId);
        }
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
</script> -->

<script>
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
</script>


            <!-- Add the UserSearch.js script -->
            <script src="assets/js/UserSearch.js"></script>
            <!-- Add the VoiceSearch.js script -->
            <script src="assets/js/voiceSearch.js"></script>

            <?php if (isset($_SESSION['customer_name'])): ?>
                <div class="user dropdown" id="userSection">
                    <a href="#" id="userIcon">
                        <i class="fas fa-user"></i>
                    </a>

                    <div class="user-dropdown">
                        <div class="user-menu" id="userMenu">
                            <div class="profile">
                                <img src="<?= htmlspecialchars($_SESSION['profile_picture']) ?>" alt="User">
                                <div class="info">
                                    <strong><?= htmlspecialchars($_SESSION['customer_name']) ?></strong>
                                </div>
                            </div>
                            <a href="profile.php"><i class="fas fa-user"></i>My Account</a>
                            <a href="order.php"><i class="fas fa-box"></i> My Order</a>
                            <a href="profile.php#favorite"><i class="fas fa-heart"></i> Wishlist</a>
                            <label class="switch">
                                <input id="checkbox" type="checkbox" />
                                <span class="slider">
                                    <!-- <span class="material-icons sun-icon">wb_sunny</span>
                  <span class="material-icons moon-icon">mode_night</span> -->
                                    <i class="fas fa-sun sun-icon"></i>
                                    <i class="fas fa-moon moon-icon"></i>
                                </span>
                            </label>
                            <a href="#"><i class="fas fa-life-ring"></i> Help</a>
                            <a href="controllers/auth/logout.php" id="logoutButton"><i class="fas fa-sign-out-alt"></i> Log out</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="user-sign-in" id="signInSection">
                    <a href="#" class="sign-in-link">
                        <i class="fas fa-user-alt"></i>
                        <span>Sign In</span>
                    </a>
                </div>
            <?php endif; ?>


        </div>
    </nav>


    <style>
        .password-input-container {
            position: relative;
            width: 100%;
        }

        #password-requirements {
            width: 100%;
            padding-left: 20px;
            padding-top: 10px;
        }

        #password-requirements li {
            padding: 2px 0px;
        }

        /* #password-requirements li {
  padding: 10px 0px;
} */

        .toggle-password {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            color: #6c757d;
        }

        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 5px;
            background-color: #e9ecef;
            /* لون افتراضي */
            display: block;
            align-self: flex-start;
            /* يجعل العنصر يتجه إلى اليسار */
            width: 100%;
        }

        .count1 {
            width: 100%;
            /* Ensure parent container fills space */
            margin-top: 5px;
            /* Match original spacing */
        }

        .password-match-indicator {
            margin-top: 5px;
            font-size: 0.8rem;
        }

        .badge {
            display: inline-block;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            text-align: center;
            line-height: 24px;
            margin-right: 8px;
            font-size: 14px;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .badge-success,
        .badge-danger {
            color: white;
            padding: 2px;
        }
    </style>


    <!-- نافذة تسجيل الدخول/التسجيل -->
    <div class="SignContainer" id="popupSignContainer" style="display: none;">
        <div class="overlay" id="overlay"></div>

        <div class="sign_popup" id="signPopup">
            <button class="close-btn" id="closeSignContainer">&times;</button>

            <div class="sign_container popup" id="sign_container">
                <div class="form-sign_container sign-up">
                    <form id="registerForm">
                        <h1>Create Account</h1>
                        <!-- <div class="social-icons">
                  <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                  <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                  <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
              </div> -->
                        <span>or use your email for registeration</span>
                        <!-- في نموذج التسجيل -->
                        <div class="name-fields">
                            <input type="text" id="fn" name="first_name" placeholder="First Name" required>
                            <input type="text" id="ln" name="last_name" placeholder="Last Name" required>
                        </div>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="tel" name="phone" placeholder="Phone">
                        <!-- <input type="password" name="password" placeholder="Password" required>
              <input type="password" name="confirm_password" placeholder="Confirm Password" required> -->
                        <!-- Add this inside the login form container (e.g., inside the sign_popup div) -->
                        <div class="password-input-container">
                            <input type="password" name="password" placeholder="Password" required>
                            <span class="toggle-password"><i class="fa fa-eye"></i></span>
                        </div>
                        <div class="count1">
                            <div class="password-strength"></div>
                        </div>
                        <!-- <div class="password-strength"></div> -->
                        <ul id="password-requirements" class="form-text text-muted mt-2">
                            <li data-requirement="length">
                                <span class="badge badge-success" style="display: none;"><i class="fas fa-check"></i></span>
                                <span class="badge badge-danger" style="display: none;"><i class="fas fa-times"></i></span>
                                At least 8 characters
                            </li>
                            <li data-requirement="lowercase">
                                <span class="badge badge-success" style="display: none;"><i class="fas fa-check"></i></span>
                                <span class="badge badge-danger" style="display: none;"><i class="fas fa-times"></i></span>
                                One lowercase letter
                            </li>
                            <li data-requirement="uppercase">
                                <span class="badge badge-success" style="display: none;"><i class="fas fa-check"></i></span>
                                <span class="badge badge-danger" style="display: none;"><i class="fas fa-times"></i></span>
                                One uppercase letter
                            </li>
                            <li data-requirement="number">
                                <span class="badge badge-success" style="display: none;"><i class="fas fa-check"></i></span>
                                <span class="badge badge-danger" style="display: none;"><i class="fas fa-times"></i></span>
                                One number
                            </li>
                            <li data-requirement="special">
                                <span class="badge badge-success" style="display: none;"><i class="fas fa-check"></i></span>
                                <span class="badge badge-danger" style="display: none;"><i class="fas fa-times"></i></span>
                                One special character
                            </li>
                        </ul>

                        <div class="password-input-container">
                            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                            <span class="toggle-password"><i class="fa fa-eye"></i></span>
                        </div>
                        <div class="password-match-indicator"></div>
                        <div class="error-message" style="color: red;"></div>
                        <button type="submit">Sign Up</button>
                    </form>
                </div>
                <div class="form-sign_container sign-in">
                    <form id="loginForm">
                        <h1>Sign In</h1>
                        <div class="social-icons">
                            <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                            <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                            <!-- <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a> -->
                        </div>
                        <span>or use your email password</span>
                        <input type="email" id="email" name="email" placeholder="Email" required>
                        <input type="password" id="password" name="password" placeholder="Password" required>
                        <!-- Add this inside the login form container (e.g., inside the sign_popup div) -->
                        <div class="error-message" style="color: red;"></div>
                        <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
                        <button type="submit">Sign In</button>
                    </form>
                </div>
                <div class="toggle-sign_container">
                    <div class="toggle">
                        <div class="toggle-panel toggle-left">
                            <h1>Welcome Back!</h1>
                            <p>Enter your personal details to use all of site features</p>
                            <button class="hidden" id="login">Sign In</button>
                        </div>
                        <div class="toggle-panel toggle-right">
                            <h1>Hello, Friend!</h1>
                            <p>Register with your personal details to use all of site features</p>
                            <button class="hidden" id="register">Sign Up</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Password visibility toggle
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const passwordInput = this.previousElementSibling;
                const icon = this.querySelector('i');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        // Password strength meter
        const passwordInput = document.querySelector('[name="password"]');
        const confirmPasswordInput = document.querySelector('[name="confirm_password"]');
        const strengthBar = document.querySelector('.password-strength');
        const matchIndicator = document.querySelector('.password-match-indicator');

        function validatePassword(password) {
            return {
                length: password.length >= 8,
                lowercase: /[a-z]/.test(password),
                uppercase: /[A-Z]/.test(password),
                number: /\d/.test(password),
                special: /[^A-Za-z0-9]/.test(password)
            };
        }

        function updatePasswordStrength(password) {
            if (!password) {
                strengthBar.style.width = '100%';
                strengthBar.style.backgroundColor = '#e9ecef'; // لون افتراضي
                return;
            }

            const checks = validatePassword(password);
            let strength = 0;
            if (checks.length) strength += 20;
            if (checks.lowercase) strength += 20;
            if (checks.uppercase) strength += 20;
            if (checks.number) strength += 20;
            if (checks.special) strength += 20;

            strengthBar.style.width = strength + '%';
            if (strength < 40) {
                strengthBar.style.backgroundColor = '#dc3545'; // أحمر (ضعيف)
            } else if (strength < 80) {
                strengthBar.style.backgroundColor = '#ffc107'; // أصفر (متوسط)
            } else {
                strengthBar.style.backgroundColor = '#28a745'; // أخضر (قوي)
            }
        }

        function updatePasswordRequirements(password) {
            const requirementsList = document.getElementById("password-requirements");
            const items = requirementsList.querySelectorAll("li");

            items.forEach(item => {
                const req = item.getAttribute("data-requirement");
                const successBadge = item.querySelector(".badge-success");
                const dangerBadge = item.querySelector(".badge-danger");

                if (password.length > 0) {
                    successBadge.style.display = validatePassword(password)[req] ? "inline-block" : "none";
                    dangerBadge.style.display = validatePassword(password)[req] ? "none" : "inline-block";
                } else {
                    successBadge.style.display = "none";
                    dangerBadge.style.display = "none";
                }
            });
        }

        function checkPasswordMatch() {
            if (!passwordInput || !confirmPasswordInput) return;

            const pass1 = passwordInput.value;
            const pass2 = confirmPasswordInput.value;

            if (!pass1 || !pass2) {
                matchIndicator.textContent = '';
                return;
            }

            if (pass1 === pass2) {
                matchIndicator.innerHTML = '<i class="fas fa-check text-success"></i> Passwords match';
                matchIndicator.style.color = '#28a745';
            } else {
                matchIndicator.innerHTML = '<i class="fas fa-times text-danger"></i> Passwords do not match';
                matchIndicator.style.color = '#dc3545';
            }
        }

        // Event listeners
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                updatePasswordStrength(password);
                updatePasswordRequirements(password);
                checkPasswordMatch();
            });
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        }

        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = passwordInput.value.trim();
            const confirmPassword = confirmPasswordInput.value.trim();

            const checks = validatePassword(password);

            // Check password match
            if (password !== confirmPassword) {
                e.preventDefault();
                document.querySelector('.error-message').textContent = 'Passwords do not match!';
                return;
            }

            // Validate password complexity
            if (!Object.values(checks).every(Boolean)) {
                e.preventDefault();
                let errorMessage = 'Password must meet all requirements:\n';
                if (!checks.length) errorMessage += '• Be at least 8 characters long\n';
                if (!checks.lowercase) errorMessage += '• Contain at least one lowercase letter\n';
                if (!checks.uppercase) errorMessage += '• Contain at least one uppercase letter\n';
                if (!checks.number) errorMessage += '• Include at least one number\n';
                if (!checks.special) errorMessage += '• Include at least one special character\n';

                alert(errorMessage);
                return;
            }

            // Clear error message if passed
            document.querySelector('.error-message').textContent = '';
        });
    </script>