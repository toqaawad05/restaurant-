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