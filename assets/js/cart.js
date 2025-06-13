document.addEventListener('DOMContentLoaded', function () {
    // عناصر واجهة المستخدم
    const applyBtn = document.querySelector('.apply-coupon');
    const couponInput = document.querySelector('.coupon-input');
    const appliedCoupon = document.querySelector('.applied-coupon');
    const appliedCodeSpan = document.querySelector('.applied-code');
    const removeCouponBtn = document.querySelector('.remove-coupon');

    // المتغيرات الأساسية
    let discountAmount = 0;
    let discountData = null;


    // دالة لعرض الرسائل في العنصر بدلاً من alert
    function showDiscountWarning(message) {
        const warningElement = document.getElementById('discount-warning');
        if (warningElement) {
            warningElement.textContent = message;
            warningElement.style.display = 'block';
            
            // إخفاء الرسالة تلقائيًا بعد 5 ثوانٍ
            setTimeout(() => {
                warningElement.style.display = 'none';
                warningElement.textContent = '';
            }, 5000);
        } else {
            console.warn('No Alert Found: ', message);
        }
    }



    // دالة تنظيف النصوص من الرموز غير الرقمية
    function cleanNumber(text) {
        return parseFloat(text.replace(/[^\d.]/g, ''));
    }

    // دالة لحساب المجموع الفرعي الحالي من العناصر
    function getCurrentSubtotal() {
        let currentSubtotal = 0;
        document.querySelectorAll('.cart-item').forEach(item => {
            const priceText = item.querySelector('.item-price').textContent.trim();
            const quantity = parseInt(item.querySelector('.quantity-input').value);
            const price = cleanNumber(priceText);

            if (!isNaN(price) && !isNaN(quantity)) {
                currentSubtotal += price * quantity;
            }
        });
        return currentSubtotal;
    }

    // دالة لإزالة الكوبون بشكل موحد
    function removeCoupon() {
        discountAmount = 0;
        discountData = null;
        appliedCodeSpan.textContent = '';
        appliedCoupon.style.display = 'none';
        couponInput.style.display = 'inline-block';
        applyBtn.style.display = 'inline-block';
        localStorage.removeItem('appliedDiscount');
    }

    // دالة التحقق من الحد الأدنى والأقصى للطلب
    function validateDiscountRange(subtotal) {
        if (!discountData) return true;
        
        // التحقق من الحد الأدنى للطلب
        if (discountData.minimumOrderValue && subtotal < discountData.minimumOrderValue) {
            showDiscountWarning(`The discount has been removed because the cart total is below the minimum required amount (${discountData.minimumOrderValue.toFixed(2)} $)`);
            // alert(`الخصم أُزيل لأن إجمالي السلة أقل من الحد الأدنى (${discountData.minimumOrderValue.toFixed(2)} $).`);
            removeCoupon();
            return false;
        }
        
        return true;
    }

    // دالة حساب وتقييد الخصم
    function calculateDiscount(subtotal) {
        if (!discountData) return 0;
        
        let calculatedDiscount = 0;
        if (discountData.discountType === 'percentage') {
            calculatedDiscount = subtotal * (parseFloat(discountData.discountPercentage) / 100);
        } else {
            calculatedDiscount = parseFloat(discountData.discountValue || 0);
        }

        // تقييد الخصم بالحد الأقصى للخصم
        if (discountData.maxDiscountValue && calculatedDiscount > discountData.maxDiscountValue) {
            calculatedDiscount = discountData.maxDiscountValue;
        }

        return calculatedDiscount;
    }

    // تحديث الملخص مع العداد والخصم
    function updateCartSummaryAndCount() {
        const cartItems = document.querySelectorAll('.cart-item');
        const totalItems = cartItems.length;
        const navCount = document.querySelector('.cart-count');
        
        if (navCount) navCount.textContent = totalItems;


        const subtotal = getCurrentSubtotal(); // إجمالي السعر قبل الخصم
        const isInRange = validateDiscountRange(subtotal);
        const appliedDiscount = isInRange ? calculateDiscount(subtotal) : 0;
        const discountedTotal = subtotal - appliedDiscount; // السعر بعد الخصم
        const tax = discountedTotal * 0.14; // ✅ الضريبة على السعر بعد الخصم
        const deliveryFee = subtotal > 100 ? 0 : 15; // حسب سياسة التوصيل
        const finalTotal = discountedTotal + tax + deliveryFee;


        // تحديث العروض في الصفحة
        document.querySelector('.total-items').textContent = totalItems;
        document.querySelector('.subtotal').textContent = `${subtotal.toFixed(2)} $`;
        document.querySelector('.tax').textContent = `${tax.toFixed(2)} $`;
        document.querySelector('.delivery-fee').textContent = `${deliveryFee.toFixed(2)} $`;
        document.querySelector('.final-price').textContent = `${finalTotal.toFixed(2)} $`;
        document.querySelector('.discount').textContent = appliedDiscount > 0 ? `-${appliedDiscount.toFixed(2)} $` : "0.00 $";
    }

    // دالة تطبيق الكوبون
    if (applyBtn && couponInput && appliedCodeSpan && appliedCoupon && removeCouponBtn) {
        applyBtn.addEventListener('click', function () {
            const code = couponInput.value.trim();
            if (!code) return;

            const currentSubtotal = getCurrentSubtotal();

            fetch('controllers/cart/validate_discount_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `code=${encodeURIComponent(code)}&cart_total=${encodeURIComponent(currentSubtotal)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const discount = data.data;
                    let calculatedDiscount = 0;

                    if (discount.discount_type === 'percentage') {
                        calculatedDiscount = currentSubtotal * (parseFloat(discount.discount_percentage) / 100);
                        if (discount.maximum_discount && calculatedDiscount > discount.maximum_discount) {
                            calculatedDiscount = parseFloat(discount.maximum_discount);
                        }
                    } else {
                        calculatedDiscount = parseFloat(discount.discount_value || 0);
                        if (discount.maximum_discount && calculatedDiscount > discount.maximum_discount) {
                            calculatedDiscount = parseFloat(discount.maximum_discount);
                        }
                    }

                    // تعيين بيانات الكوبون
                    discountData = {
                        code: code,
                        discount_id: discount.discount_id,
                        discountType: discount.discount_type,
                        discountPercentage: discount.discount_percentage,
                        discountValue: discount.discount_value,
                        minimumOrderValue: parseFloat(discount.minimum_order_value),
                        maxDiscountValue: parseFloat(discount.maximum_discount),
                        maximumOrderValue: parseFloat(discount.maximum_order_value) || null
                    };

                    discountAmount = calculatedDiscount;

                    appliedCodeSpan.textContent = code;
                    appliedCoupon.style.display = 'flex';
                    couponInput.style.display = 'none';
                    applyBtn.style.display = 'none';

                    updateCartSummaryAndCount();

                    localStorage.setItem('appliedDiscount', JSON.stringify({
                        ...discountData,
                        discountAmount: calculatedDiscount
                    }));
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error applying discount:', error);
                alert('فشل في تطبيق الخصم. يرجى المحاولة مجددًا.');
            });
        });
    }

    // دالة إلغاء الكوبون
    if (removeCouponBtn) {
        removeCouponBtn.addEventListener('click', function () {
            removeCoupon();
            updateCartSummaryAndCount();
        });
    }

    // تحميل الكوبون المطبقة عند فتح الصفحة
    window.addEventListener('load', function () {
        const savedDiscount = localStorage.getItem('appliedDiscount');
        if (savedDiscount) {
            try {
                const data = JSON.parse(savedDiscount);
                discountData = {
                    code: data.code,
                    discount_id: data.discount_id,
                    discountType: data.discountType,
                    discountPercentage: data.discountPercentage,
                    discountValue: data.discountValue,
                    minimumOrderValue: parseFloat(data.minimumOrderValue),
                    maxDiscountValue: parseFloat(data.maxDiscountValue),
                    maximumOrderValue: parseFloat(data.maximumOrderValue) || null
                };
                discountAmount = parseFloat(data.discountAmount);
                
                appliedCodeSpan.textContent = data.code;
                appliedCoupon.style.display = 'flex';
                couponInput.style.display = 'none';
                applyBtn.style.display = 'none';
                updateCartSummaryAndCount();
            } catch (e) {
                console.error('Error parsing saved discount:', e);
                localStorage.removeItem('appliedDiscount');
            }
        }
    });

    // زيادة الكمية
    document.querySelectorAll('.quantity-btn.plus').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.previousElementSibling;
            let quantity = parseInt(input.value) + 1;
            const cartItemId = this.dataset.id;

            fetch('controllers/cart/update_cart_quantity.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `cart_item_id=${cartItemId}&quantity=${quantity}`
            })
            .then(() => {
                input.value = quantity;
                updateCartSummaryAndCount();
                
                if (discountData) {
                    localStorage.setItem('appliedDiscount', JSON.stringify({
                        ...discountData,
                        discountAmount: discountAmount
                    }));
                }
            })
            .catch(error => {
                console.error('فشل في تحديث الكمية:', error);
                alert('حدث خطأ أثناء تحديث الكمية. يرجى إعادة تحميل الصفحة.');
            });
        });
    });

    // نقصان الكمية
    document.querySelectorAll('.quantity-btn.minus').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.nextElementSibling;
            let quantity = parseInt(input.value) - 1;

            if (quantity > 0) {
                const cartItemId = this.dataset.id;

                fetch('controllers/cart/update_cart_quantity.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `cart_item_id=${cartItemId}&quantity=${quantity}`
                })
                .then(() => {
                    input.value = quantity;
                    updateCartSummaryAndCount();
                    
                    if (discountData) {
                        localStorage.setItem('appliedDiscount', JSON.stringify({
                            ...discountData,
                            discountAmount: discountAmount
                        }));
                    }
                })
                .catch(error => {
                    console.error('فشل في تحديث الكمية:', error);
                    alert('حدث خطأ أثناء تحديث الكمية. يرجى إعادة تحميل الصفحة.');
                });
            }
        });
    });

    // حذف المنتج
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function () {
            const itemId = this.dataset.id;

            fetch("controllers/cart/remove_cart_item.php", {
              method: "POST",
              headers: { "Content-Type": "application/x-www-form-urlencoded" },
              body: `cart_item_id=${itemId}`,
            })
              .then(() => {
                const itemElement = document.querySelector(
                  `.cart-item[data-item-id="${itemId}"]`
                );
                if (itemElement) itemElement.remove();

                updateCartSummaryAndCount();

                if (discountData) {
                  localStorage.setItem(
                    "appliedDiscount",
                    JSON.stringify({
                      ...discountData,
                      discountAmount: discountAmount,
                    })
                  );
                }
              })
              .catch((error) => {
                console.error("فشل في حذف العنصر:", error);
                alert("حدث خطأ أثناء حذف العنصر. يرجى إعادة تحميل الصفحة.");
              });
        });
    });

    // تحديث المجموع الأولي
    updateCartSummaryAndCount(discountAmount);
});