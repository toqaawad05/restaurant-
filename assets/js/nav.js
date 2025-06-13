document.addEventListener("DOMContentLoaded", () => {
    // Mobile Navigation
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenu = document.getElementById('closeMenu');
    
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    }
    
    if (closeMenu && mobileMenu) {
        closeMenu.addEventListener('click', () => {
            mobileMenu.classList.remove('show');
            document.body.style.overflow = '';
        });
    }

    // Dropdown & Menu Elements
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    const userIcon = document.getElementById('userIcon');
    const userMenu = document.getElementById('userMenu');
    const searchIcon = document.getElementById('searchIcon');
    const searchContainer = document.getElementById('searchContainer');
    const closeSearch = document.getElementById('closeSearch');
    const cartIcon = document.getElementById('cartIcon');
    const cartDropdown = document.getElementById('cartDropdown');
    
    // Dropdown Toggles
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            this.classList.toggle('active');
            const submenu = this.nextElementSibling;
            if (submenu) submenu.classList.toggle('show');
        });
    });

    // User Menu
    if (userIcon && userMenu) {
        userIcon.addEventListener('click', (e) => {
            e.preventDefault();
            userMenu.classList.toggle('show');
        });
        
        document.addEventListener('click', (e) => {
            if (!userIcon.contains(e.target) && 
                !userMenu.contains(e.target) && 
                userMenu.classList.contains('show')) {
                userMenu.classList.remove('show');
            }
        });
    }

    // Search
    if (searchIcon && searchContainer) {
        searchIcon.addEventListener('click', () => {
            // إخفاء واجهة البحث الصوتي إذا كانت مفتوحة
            const voiceSearchContainer = document.getElementById('voiceSearchContainer');
            if (voiceSearchContainer) {
                voiceSearchContainer.style.display = 'none';
            }
            
            navLinks.style.display = 'none';
            searchContainer.style.display = 'flex';
            const input = searchContainer.querySelector('input');
            if (input) setTimeout(() => input.focus(), 100);
        });
    }
    
    if (closeSearch && searchContainer) {
        closeSearch.addEventListener('click', () => {
            searchContainer.style.display = 'none';
            navLinks.style.display = 'flex';
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchContainer.style.display === 'flex') {
                searchContainer.style.display = 'none';
                navLinks.style.display = 'flex';
            }
        });
    }
    
    // Handle search form submission
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    
    if (searchForm && searchInput) {
        // Submit search form when pressing Enter
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (searchInput.value.trim() !== '') {
                    searchForm.submit();
                }
            }
        });
        
        // Live search results (optional enhancement)
        let searchTimeout;
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            
            const query = searchInput.value.trim();
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    fetch(`controllers/menu/search_products.php?query=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            // Create or get dropdown for search results
                            let searchResults = document.getElementById('searchResults');
                            if (!searchResults) {
                                searchResults = document.createElement('div');
                                searchResults.id = 'searchResults';
                                searchResults.className = 'search-results';
                                searchContainer.appendChild(searchResults);
                            }
                            
                            // Clear previous results
                            searchResults.innerHTML = '';
                            
                            if (data.length === 0) {
                                searchResults.innerHTML = '<div class="no-results">No products found</div>';
                                return;
                            }
                            
                            // Add results to dropdown
                            data.forEach(product => {
                                const resultItem = document.createElement('div');
                                resultItem.className = 'search-result-item';
                                resultItem.innerHTML = `
                                    <img src="${product.image_url}" alt="${product.Pname}">
                                    <div class="result-details">
                                        <div class="result-name">${product.Pname}</div>
                                        <div class="result-price">$${product.price}</div>
                                    </div>
                                `;
                                
                                // Navigate to search page with this product when clicked
                                resultItem.addEventListener('click', () => {
                                    window.location.href = `search.php?query=${encodeURIComponent(product.Pname)}`;
                                });
                                
                                searchResults.appendChild(resultItem);
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching search results:', error);
                        });
                }, 300);
            }
        });
    }

    // Cart
    function toggleCart() {
        if (cartDropdown) {
            cartDropdown.style.display = 
                cartDropdown.style.display === 'block' ? 'none' : 'block';
        }
    }

    if (cartIcon) {
        cartIcon.addEventListener('click', (e) => {
            e.preventDefault();
            toggleCart();
        });
        
        document.addEventListener('click', (e) => {
            if (!cartIcon.contains(e.target) && 
                !cartDropdown.contains(e.target) && 
                cartDropdown.style.display === 'block') {
                cartDropdown.style.display = 'none';
            }
        });
    }

    // window.removeItem = async function(itemId) {
    //     if (itemId > 0) {
    //         try {
    //             const response = await fetch('controllers/cart/remove_cart_item.php', {
    //                 method: 'POST',
    //                 headers: {
    //                     'Content-Type': 'application/x-www-form-urlencoded',
    //                 },
    //                 body: `product_id=${encodeURIComponent(itemId)}`
    //             });
                
    //             // Check if response is ok first
    //             if (!response.ok) {
    //                 throw new Error(`HTTP error! status: ${response.status}`);
    //             }
                
    //             const result = await response.json();
                
    //             // Your PHP returns {success: 'message'} or {error: 'message'} 
    //             // So we check if 'success' property exists (not if it's true)
    //             if (result.success) {
    //                 // Find and remove the cart item from dropdown
    //                 const cartItemElements = document.querySelectorAll('.cart-item-dropdown');
    //                 cartItemElements.forEach(item => {
    //                     const removeButton = item.querySelector('button[onclick*="' + itemId + '"]');
    //                     if (removeButton) {
    //                         // Add smooth fade out animation
    //                         item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    //                         item.style.opacity = '0';
    //                         item.style.transform = 'translateX(100%)';
                            
    //                         setTimeout(() => {
    //                             item.remove();
    //                             updateCartDisplay();
    //                         }, 300);
    //                     }
    //                 });
                    
    //                 // Update cart count - only call if function exists
    //                 if (typeof fetchCartCount === 'function') {
    //                     fetchCartCount();
    //                 }
                    
    //                 // Show SweetAlert success message
    //                 Swal.fire({
    //                     icon: 'success',
    //                     title: 'Removed!',
    //                     text: 'Item removed from cart successfully',
    //                     showConfirmButton: false,
    //                     timer: 1500,
    //                     toast: true,
    //                     position: 'top-end',
    //                     timerProgressBar: true
    //                 });
                    
    //             } else if (result.error) {
    //                 console.error('Failed to remove item:', result.error);
    //                 Swal.fire({
    //                     icon: 'error',
    //                     title: 'Error!',
    //                     text: result.error,
    //                     confirmButtonText: 'OK'
    //                 });
    //             } else {
    //                 // Fallback for unexpected response format
    //                 console.error('Unexpected response format:', result);
    //                 Swal.fire({
    //                     icon: 'error',
    //                     title: 'Error!',
    //                     text: 'Unexpected server response',
    //                     confirmButtonText: 'OK'
    //                 });
    //             }
                
    //         } catch (error) {
    //             console.error('Error removing item:', error);
                
    //             // Add more specific error handling
    //             let errorMessage = 'Unable to connect to server. Please try again.';
                
    //             if (error.name === 'SyntaxError') {
    //                 errorMessage = 'Server returned invalid response. Please try again.';
    //                 console.error('Possible PHP error or non-JSON response');
    //             } else if (error.message.includes('HTTP error')) {
    //                 errorMessage = `Server error: ${error.message}`;
    //             }
                
    //             Swal.fire({
    //                 icon: 'error',
    //                 title: 'Network Error!',
    //                 text: errorMessage,
    //                 confirmButtonText: 'OK'
    //             });
    //         }
    //     }
    // }
    


    // Enhanced removeItem function with dynamic empty state
window.removeItem = async function(itemId) {
    if (itemId > 0) {
        try {
            const response = await fetch('controllers/cart/remove_cart_item.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${encodeURIComponent(itemId)}`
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
                    const removeButton = item.querySelector('button[onclick*="' + itemId + '"]');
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



// Helper function to update cart display
    function updateCartDisplay() {
        const cartItemsList = document.querySelector('.cart-items-list');
        const cartSummary = document.querySelector('.cart-summary');
        
        if (!cartItemsList) return;
        
        const cartItems = cartItemsList.querySelectorAll('.cart-item-dropdown');
        
        // If no items left, show empty cart message and hide summary
        if (cartItems.length === 0) {
            // Hide all cart items and show empty message
            cartItemsList.innerHTML = '<p class="empty-cart">Your shopping cart is empty</p>';
            
            // Hide cart summary if exists
            if (cartSummary) {
                cartSummary.style.display = 'none';
            }
        } else {
            // Show cart summary if items exist
            if (cartSummary) {
                cartSummary.style.display = 'block';
            }
            
            // Update subtotal
            updateCartSubtotal();
        }
    }

    // Cart Counter
    function fetchCartCount() {
        fetch('controllers/navCartCounter/get_cart_count.php')
            .then(response => response.text())
            .then(data => {
                try {
                    const parsedData = JSON.parse(data);
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount && parsedData.count !== undefined) {
                        cartCount.textContent = parsedData.count;
                    }
                } catch (e) {
                    console.error('Error parsing JSON:', e);
                }
            })
            .catch(error => console.error('Error fetching cart count:', error));
    }
    
    fetchCartCount();

    // Login/Registration Popup
    const container = document.getElementById("sign_container");
    const registerBtn = document.getElementById("register");
    const loginBtn = document.getElementById("login");
    const signInSection = document.getElementById("signInSection");
    const popupSignContainer = document.getElementById("popupSignContainer");
    const closePopup = document.getElementById("closeSignContainer");
    const overlay = document.getElementById("overlay");

    if (signInSection && popupSignContainer) {
        signInSection.addEventListener("click", (e) => {
            e.preventDefault();
            showPopup();
        });
    }

    const closePopupHandler = () => {
        hidePopup();
    };
    
    if (closePopup && overlay) {
        closePopup.addEventListener("click", closePopupHandler);
        overlay.addEventListener("click", closePopupHandler);
    }

    function showPopup() {
        popupSignContainer.style.display = "block";
        overlay.style.opacity = "1";
        setTimeout(() => {
            popupSignContainer.classList.add("show-popup");
        }, 10);
    }

    function hidePopup() {
        popupSignContainer.classList.remove("show-popup");
        setTimeout(() => {
            popupSignContainer.style.display = "none";
            overlay.style.opacity = "0";
        }, 500);
    }

    if (container && registerBtn && loginBtn) {
        registerBtn.addEventListener("click", () => {
            container.classList.add("active");
        });
        
        loginBtn.addEventListener("click", () => {
            container.classList.remove("active");
        });
    }

    // Forms
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function(event) {
            event.preventDefault();
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            const errorElement = this.querySelector(".error-message");
            
            if (!email || !password) {
                errorElement.textContent = "Please fill all fields.";
                return;
            }
            
            fetch("controllers/auth/sign.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: new URLSearchParams({ email, password }).toString()
            })
            .then(response => response.text())
            .then(data => {
                const trimmedResponse = data.trim();
                if (trimmedResponse === "success") {
                    window.location.reload();
                } else {
                    errorElement.textContent = trimmedResponse;
                }
            })
            .catch(error => {
                errorElement.textContent = "An error occurred. Please try again.";
                console.error("Fetch Error:", error);
            });
        });
    }

    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function(event) {
            event.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            const errorElement = this.querySelector(".error-message");
            
            if (!data.first_name || !data.last_name || !data.email || 
                !data.password || !data.confirm_password) {
                errorElement.textContent = "Please fill all fields.";
                return;
            }
            
            const url = "controllers/auth/register.php";
            fetch(url, {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    window.location.reload();
                } else {
                    errorElement.textContent = data.message;
                }
            })
            .catch(error => {
                errorElement.textContent = "An error occurred. Please try again.";
                console.error("Fetch Error:", error);
            });
        });
    }

    // Responsive Navigation
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    
    function checkScreenWidth() {
        if (window.innerWidth <= 768) {
            navLinks.style.display = 'none';
            if (hamburger) hamburger.style.display = 'block';
        } else {
            navLinks.style.display = 'flex';
            navLinks.style.flexDirection = 'row';
            if (hamburger) hamburger.style.display = 'none';
            navLinks.classList.remove('sidebar-active');
            document.body.classList.remove('sidebar-open');
            
            // إخفاء واجهة البحث الصوتي عند تغيير حجم الشاشة
            const voiceSearchContainer = document.getElementById('voiceSearchContainer');
            if (voiceSearchContainer) {
                voiceSearchContainer.style.display = 'none';
            }
        }
    }
    
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('sidebar-active');
            document.body.classList.toggle('sidebar-open');
            
            if (navLinks.classList.contains('sidebar-active')) {
                navLinks.style.display = 'flex';
            } else {
                setTimeout(() => {
                    navLinks.style.display = 'none';
                }, 300);
            }
        });
    }
    
    document.addEventListener('click', (e) => {
        const isClickInsideNav = navLinks && navLinks.contains(e.target);
        const isClickOnHamburger = hamburger && hamburger.contains(e.target);
        
        if (navLinks && navLinks.classList.contains('sidebar-active') && 
            !isClickInsideNav && !isClickOnHamburger) {
            navLinks.classList.remove('sidebar-active');
            document.body.classList.remove('sidebar-open');
            if (hamburger) hamburger.classList.remove('active');
            setTimeout(() => {
                navLinks.style.display = 'none';
            }, 300);
        }
    });
    
    window.addEventListener('resize', checkScreenWidth);
    checkScreenWidth();
});


// Make sure this script runs after the DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Cart functionality
    const cartIcon = document.getElementById('cartIcon');
    const cartDropdown = document.getElementById('cartDropdown');
    
    // Toggle cart dropdown
    function toggleCart() {
        if (cartDropdown) {
            // Use getComputedStyle to properly check display value
            const currentDisplay = window.getComputedStyle(cartDropdown).display;
            cartDropdown.style.display = currentDisplay === 'block' ? 'none' : 'block';
            
            // Optional: Add class for better styling control
            cartDropdown.classList.toggle('show');
        }
    }

    // Close cart when clicking outside
    document.addEventListener('click', function(e) {
        if (cartIcon && cartDropdown) {
            // Check if click is outside both cart icon and dropdown
            if (!cartIcon.contains(e.target) && !cartDropdown.contains(e.target)) {
                cartDropdown.style.display = 'none';
                cartDropdown.classList.remove('show');
            }
        }
    });

    // Attach click event to cart icon
    if (cartIcon) {
        cartIcon.addEventListener('click', function(e) {
            e.preventDefault();
            toggleCart();
        });
    }

    // Initialize cart functionality
    window.toggleCart = toggleCart;
});


