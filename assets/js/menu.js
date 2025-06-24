document.addEventListener('DOMContentLoaded', function() {
    // 1. فلترة الأصناف حسب التصنيف
    const tabBtns = document.querySelectorAll('.tab-btn');
    const menuItems = document.querySelectorAll('.menu-item');
    
    // Check if URL has a hash and activate that category
    function handleHashChange() {
        const hash = window.location.hash.substring(1);
        if (hash) {
            console.log("Found hash in URL:", hash);
            const categoryBtn = document.querySelector(`.tab-btn[data-category="${hash}"]`);
            if (categoryBtn) {
                console.log("Found matching category button:", categoryBtn);
                // Manually set active class and filter items
                tabBtns.forEach(btn => btn.classList.remove('active'));
                categoryBtn.classList.add('active');
                
                // Filter menu items based on the category
                menuItems.forEach(item => {
                    if (hash === 'all' || item.getAttribute('data-category') === hash) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            } else {
                console.log("No matching category button found for hash:", hash);
            }
        }
    }
    
    // Initial check for hash on page load
    handleHashChange();
    
    // Listen for hash changes (when user clicks on navbar links)
    window.addEventListener('hashchange', handleHashChange);
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // إزالة النشاط من جميع الأزرار
            tabBtns.forEach(btn => btn.classList.remove('active'));
            
            // إضافة النشاط للزر المختار
            this.classList.add('active');
            
            const category = this.getAttribute('data-category');
            
            // Update URL hash without page jump
            history.pushState(null, null, '#' + category);
            
            // تصفية الأصناف حسب التصنيف المختار
            menuItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // 2. تأثير الظهور التدريجي للأصناف عند التمرير
    const animateOnScroll = function() {
        const items = document.querySelectorAll('.menu-item');
        
        // تعيين الخصائص الأولية
        items.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        });
        
        // التحقف من ظهور العناصر عند التمرير
        const checkVisibility = () => {
            items.forEach((item, index) => {
                const itemPosition = item.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if (itemPosition < screenPosition) {
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, index * 50); // تأخير متدرج للظهور
                }
            });
        };
        
        // تفعيل عند التحميل وعند التمرير
        window.addEventListener('scroll', checkVisibility);
        checkVisibility(); // تفعيل مرة أولى عند التحميل
    };

    // تفعيل جميع الوظائف
    animateOnScroll();

    // Modify menu-item click handler to prevent modal from opening when clicking on form elements
    document.querySelectorAll('.menu-item').forEach(item => {
        item.addEventListener('click', function(e) {
            // Check if the click was on the add to cart button, form, or favorite button
            if (e.target.closest('.cart_add') || 
                e.target.closest('.favoriteForm') || 
                e.target.closest('form[action="controllers/menu/add_to_cart.php"]')) {
                // Don't open the modal when clicking these elements
                return;
            }
            
            const productId = this.querySelector('input[name="product_id"]').value;
            const productName = this.querySelector('h3').textContent;
            const productDesc = this.querySelector('p').textContent;
            const productImg = this.querySelector('img').src;
            const currPrice = this.querySelector('.curr_price').textContent;
            const lastPrice = this.querySelector('.last_price') ? this.querySelector('.last_price').textContent : '';
            
            document.getElementById('modal-title').textContent = productName;
            document.getElementById('modal-desc').textContent = productDesc;
            document.getElementById('modal-img').src = productImg;
            document.getElementById('model_curr_price').textContent = currPrice;
            
            if (lastPrice) {
                document.getElementById('model_last_price').textContent = lastPrice;
                document.getElementById('model_last_price').style.display = 'inline';
            } else {
                document.getElementById('model_last_price').style.display = 'none';
            }
            
            document.getElementById('modal-product-id').value = productId;
            
            // تحميل التعليقات للمنتج
            loadReviews(productId);
            
            const modal = document.getElementById('itemModal');
            modal.style.display = 'block';
        });
    });
});

// Handle favorite button click (on product card)
document.querySelectorAll('.favoriteForm').forEach(form => {
    form.addEventListener('submit', async function (e) {
        e.preventDefault(); // Prevent default form submission
        e.stopPropagation(); // Prevent event from bubbling up to menu-item

        const productId = this.querySelector('input[name="product_id"]').value;
        const favIcon = this.querySelector('.favIcon');

        if (!productId) return;

        favIcon.classList.remove('fa-solid', 'fa-regular');
        favIcon.classList.add('fa-spin');

        try {
            const response = await fetch('controllers/menu/add_favorites.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}`
            });

            const result = await response.json();
            if (result.success) {
                favIcon.classList.remove('fa-spin');
                favIcon.classList.toggle('fa-solid', result.action === 'added');
                favIcon.classList.toggle('fa-regular', result.action === 'removed');

                // التحقف من أن الصفحة تحتوي على الهاش #favorite
                if (window.location.hash === "#favorite") {
                    window.location.reload(); // إعادة التحميل فقط في قسم المفضلة
                }
                
            }
            // } else {
            //     Swal.fire('Error', result.message, 'error');
            // }
        } catch (error) {
            console.error('Error adding/removing from favorites:', error);
            Swal.fire("Error", "An error occurred. Please try again.", "error");
        }
    });
});

// Check favorite status on page load (for product cards)
window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.favoriteForm').forEach(form => {
        const productId = form.querySelector('input[name="product_id"]').value;
        const favIcon = form.querySelector('.favIcon');

        if (productId) {
            updateFavoriteIcon(productId, favIcon);
        }
    });
});

// Update favorite icon based on server status
async function updateFavoriteIcon(productId, favIcon) {
    try {
        const response = await fetch(`controllers/menu/check_favorite.php?product_id=${productId}`);
        const data = await response.json();

        favIcon.classList.toggle('fa-solid', data.isFavorite);
        favIcon.classList.toggle('fa-regular', !data.isFavorite);
    } catch (error) {
        console.error('Error checking favorite status:', error);
    }
}

// وظيفة إغلاق المودال
function closeModal() {
    document.getElementById('itemModal').style.display = "none";
    
    // يمكنك إضافة المزيد من الإجراءات عند الإغلاق إذا لزم الأمر
}

// إضافة مستمعي الأحداث لإغلاق المودال
document.querySelector('.close')?.addEventListener('click', closeModal);

window.addEventListener('click', function (e) {
    const modal = document.getElementById('itemModal');
    if (e.target == modal) {
        closeModal();
    }
});

// تحميل التعليقات للمنتج
function loadReviews(productId) {
    // تعيين معرف المنتج في نموذج التعليق
    document.getElementById('review-product-id').value = productId;
    
    // إعادة تعيين نجوم التقييم
    resetRatingStars();
    
    // جلب التعليقات من الخادم
    fetch(`controllers/menu/get_reviews.php?product_id=${productId}`)
        .then(response => response.json())
        .then(data => {
            const reviewsCarousel = document.querySelector('.reviews-carousel');
            reviewsCarousel.innerHTML = '';
            
            if (data.success && data.reviews && data.reviews.length > 0) {
                // إنشاء عناصر التعليقات
                data.reviews.forEach((review, index) => {
                    const reviewItem = document.createElement('div');
                    reviewItem.className = `review-item ${index === 0 ? 'active' : ''}`;
                    
                    // إنشاء نجوم التقييم
                    let starsHTML = '';
                    for (let i = 1; i <= 5; i++) {
                        starsHTML += `<i class="fa${i <= review.rating ? 's' : 'r'} fa-star"></i>`;
                    }
                    
                    // تنسيق التاريخ
                    const reviewDate = new Date(review.date);
                    const formattedDate = reviewDate.toLocaleDateString('ar-EG');
                    
                    // إنشاء HTML للتعليق
                    reviewItem.innerHTML = `
                        <div class="review-header">
                            <img src="${review.user_image}" alt="${review.user_name}" class="review-user-img">
                            <span class="review-user-name">${review.user_name}</span>
                        </div>
                        <div class="review-rating">${starsHTML}</div>
                        <p class="review-comment">${review.comment}</p>
                        <div class="review-date">${formattedDate}</div>
                    `;
                    
                    reviewsCarousel.appendChild(reviewItem);
                });
                
                // إظهار أزرار التنقل إذا كان هناك أكثر من تعليق واحد
                const prevButton = document.querySelector('.prev-review');
                const nextButton = document.querySelector('.next-review');
                
                if (data.reviews.length > 1) {
                    if (prevButton) prevButton.style.display = 'flex';
                    if (nextButton) nextButton.style.display = 'flex';
                } else {
                    if (prevButton) prevButton.style.display = 'none';
                    if (nextButton) nextButton.style.display = 'none';
                }
                
                // بدء دوران التعليقات
                startReviewsCarousel();
            } else {
                reviewsCarousel.innerHTML = '<p class="no-reviews">No there any review ,be first to write review</p>';
                
                // إخفاء أزرار التنقل
                const prevButton = document.querySelector('.prev-review');
                const nextButton = document.querySelector('.next-review');
                if (prevButton) prevButton.style.display = 'none';
                if (nextButton) nextButton.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error loading reviews:', error);
            const reviewsCarousel = document.querySelector('.reviews-carousel');
            reviewsCarousel.innerHTML =
              '<p class="no-reviews">Error happening while loading reviews.</p>';
              
            // إخفاء أزرار التنقل
            const prevButton = document.querySelector('.prev-review');
            const nextButton = document.querySelector('.next-review');
            if (prevButton) prevButton.style.display = 'none';
            if (nextButton) nextButton.style.display = 'none';
        });
}

// دوران التعليقات تلقائيًا وإضافة التنقل اليدوي
function startReviewsCarousel() {
    const reviewItems = document.querySelectorAll('.review-item');
    if (reviewItems.length <= 1) return;
    
    let currentIndex = 0;
    let intervalId;
    
    // وظيفة للانتقال إلى التعليق التالي
    function goToNextReview() {
        reviewItems[currentIndex].classList.remove('active');
        currentIndex = (currentIndex + 1) % reviewItems.length;
        reviewItems[currentIndex].classList.add('active');
    }
    
    // وظيفة للانتقال إلى التعليق السابق
    function goToPrevReview() {
        reviewItems[currentIndex].classList.remove('active');
        currentIndex = (currentIndex - 1 + reviewItems.length) % reviewItems.length;
        reviewItems[currentIndex].classList.add('active');
    }
    
    // إضافة مستمعي أحداث لأزرار التنقل
    const prevButton = document.querySelector('.prev-review');
    const nextButton = document.querySelector('.next-review');
    
    if (prevButton) {
        prevButton.addEventListener('click', function() {
            // إيقاف التنقل التلقائي مؤقتًا
            clearInterval(intervalId);
            goToPrevReview();
            // إعادة تشغيل التنقل التلقائي بعد النقر
            startAutoRotation();
        });
    }
    
    if (nextButton) {
        nextButton.addEventListener('click', function() {
            // إيقاف التنقل التلقائي مؤقتًا
            clearInterval(intervalId);
            goToNextReview();
            // إعادة تشغيل التنقل التلقائي بعد النقر
            startAutoRotation();
        });
    }
    
    // وظيفة لبدء التنقل التلقائي
    function startAutoRotation() {
        // إلغاء أي فاصل زمني سابق
        if (intervalId) {
            clearInterval(intervalId);
        }
        
        // بدء فاصل زمني جديد
        intervalId = setInterval(goToNextReview, 5000); // تغيير كل 5 ثوانٍ
    }
    
    // بدء التنقل التلقائي عند تحميل الصفحة
    startAutoRotation();
}

// إعداد نجوم التقييم
function setupRatingStars() {
    const stars = document.querySelectorAll('.star-rating');
    const ratingInput = document.getElementById('review-rating');
    
    stars.forEach(star => {
        star.addEventListener('click', () => {
            const rating = parseInt(star.getAttribute('data-rating'));
            ratingInput.value = rating;
            
            // تحديث مظهر النجوم
            stars.forEach(s => {
                const starRating = parseInt(s.getAttribute('data-rating'));
                if (starRating <= rating) {
                    s.classList.remove('far');
                    s.classList.add('fas');
                    s.classList.add('active');
                } else {
                    s.classList.remove('fas');
                    s.classList.add('far');
                    s.classList.remove('active');
                }
            });
        });
    });
}

// إعادة تعيين نجوم التقييم
function resetRatingStars() {
    const stars = document.querySelectorAll('.star-rating');
    const ratingInput = document.getElementById('review-rating');
    if (!ratingInput) return;
    
    ratingInput.value = 0;
    
    stars.forEach(star => {
        star.classList.remove('fas');
        star.classList.add('far');
        star.classList.remove('active');
    });
}

// إرسال التعليق
function submitReview() {
    const productId = document.getElementById('review-product-id').value;
    const rating = document.getElementById('review-rating').value;
    const comment = document.getElementById('review-comment').value;
    
    if (rating === '0') {
        alert("please select a rating");
        return;
    }
    
    if (comment.trim() === '') {
        alert('Please enter a comment');
        return;
    }
    
    // إرسال التعليق إلى الخادم
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('rating', rating);
    formData.append('comment', comment);
    
    fetch('controllers/menu/add_review.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // إعادة تحميل التعليقات
            loadReviews(productId);
            
            // إعادة تعيين النموذج
            document.getElementById('review-comment').value = '';
            resetRatingStars();
            
            alert("added a new review successfully");
        } else {
            alert(data.message || "here1 Error happening while adding review");
        }
    })
    .catch(error => {
        console.error('Error submitting review:', error);
        alert('Error happening while adding review');
    });
}

// تحديث وظيفة فتح المودال لتحميل التعليقات
document.addEventListener('DOMContentLoaded', function() {
    // إعداد نجوم التقييم
    setupRatingStars();
    
    // إضافة مستمع حدث لزر إرسال التعليق
    const submitReviewBtn = document.getElementById('submit-review');
    if (submitReviewBtn) {
        submitReviewBtn.addEventListener('click', submitReview);
    }
    
    // إخفاء أزرار التنقل في البداية حتى يتم تحميل التعليقات
    const prevButton = document.querySelector('.prev-review');
    const nextButton = document.querySelector('.next-review');
    if (prevButton) prevButton.style.display = 'none';
    if (nextButton) nextButton.style.display = 'none';
});

function addToFavorites(productId) {
    // Set the hidden input value
    document.getElementById('modal-product-id').value = productId;

    // Submit the form
    document.getElementById('favoriteForm').submit();
}





// add to cart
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
            success: {
                color: '#10b981',
                icon: 'fa-check-circle',
                bg: '#ecfdf5'
            },
            error: {
                color: '#ef4444',
                icon: 'fa-exclamation-circle',
                bg: '#fef2f2'
            },
            warning: {
                color: '#f59e0b',
                icon: 'fa-exclamation-triangle',
                bg: '#fffbeb'
            },
            info: {
                color: '#3b82f6',
                icon: 'fa-info-circle',
                bg: '#eff6ff'
            }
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