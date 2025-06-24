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
    // function toggleCart() {
    //     if (cartDropdown) {
    //         cartDropdown.style.display = 
    //             cartDropdown.style.display === 'block' ? 'none' : 'block';
    //     }
    // }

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


