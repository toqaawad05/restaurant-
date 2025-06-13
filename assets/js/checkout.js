// checkout.js
document.addEventListener('DOMContentLoaded', function() {
    // Create a separate loading overlay for checkout
    function createCheckoutLoader() {
        const loadingOverlay = document.createElement('div');
        loadingOverlay.id = 'checkout-loading-overlay';
        loadingOverlay.className = 'loading-overlay';
        loadingOverlay.style.display = 'none';
        
        loadingOverlay.innerHTML = `
            <div class="spinner"></div>
            <h2>Processing your order...</h2>
            <p>Please wait while we process your payment and create your order.</p>
        `;
        
        document.body.appendChild(loadingOverlay);
        return loadingOverlay;
    }
    
    // Initialize the checkout loader
    const checkoutLoader = createCheckoutLoader();
    
    // Show checkout loader
    function showCheckoutLoader(message = "Processing your order...") {
        const loaderTitle = checkoutLoader.querySelector('h2');
        if (loaderTitle) {
            loaderTitle.textContent = message;
        }
        checkoutLoader.style.display = 'flex';
    }
    
    // Hide checkout loader
    function hideCheckoutLoader() {
        checkoutLoader.style.display = 'none';
    }
    
    // Handle the global loader separately (keep original behavior)
    // const globalLoader = document.getElementById("loader");
    // const loaderVideo = document.getElementById("loader-video");
    // const loaderText = document.getElementById("g");
    
    // // Update global loader text for checkout page
    // if (loaderText) {
    //     loaderText.textContent = "Loading checkout...";
    // }
    
    // // Hide global loader after page content is loaded
    // window.addEventListener('load', function() {
    //     if (globalLoader) {
    //         globalLoader.classList.add("fade-out");
    //         setTimeout(() => {
    //             globalLoader.style.display = "none";
    //         }, 500);
    //     }
    // });
    
    // Toggle sections
    const toggleButtons = document.querySelectorAll('[data-toggle]');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const section = this.closest('[data-block], .payment-section');
            const body = section.querySelector('.body');
            
            // Close all other sections first
            document.querySelectorAll('[data-block] .body, .payment-section .body').forEach(otherBody => {
                if (otherBody !== body) {
                    otherBody.style.display = 'none';
                    const otherButton = otherBody.closest('[data-block], .payment-section').querySelector('[data-toggle]');
                    if (otherButton) {
                        otherButton.textContent = 'Edit';
                    }
                }
            });
            
            // Toggle current section
            if (body.style.display === 'none' || !body.style.display) {
                body.style.display = 'block';
                this.textContent = 'Change';
            } else {
                body.style.display = 'none';
                this.textContent = 'Edit';
            }
        });
    });

    // Payment method selection
    const paymentOptions = document.querySelectorAll('.payment-option');
    const cardDetails = document.getElementById('cardDetails');
    
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove selected class from all options
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            // Add selected class to clicked option
            this.classList.add('selected');
            
            // Show/hide card details based on selection
            const method = this.getAttribute('data-method');
            if (method === 'card') {
                if (cardDetails) {
                    cardDetails.style.display = 'block';
                    // Enable card input fields
                    cardDetails.querySelectorAll('input').forEach(input => {
                        input.required = true;
                    });
                }
            } else {
                if (cardDetails) {
                    cardDetails.style.display = 'none';
                    // Disable card input fields
                    cardDetails.querySelectorAll('input').forEach(input => {
                        input.required = false;
                    });
                }
            }
        });
    });

    // Card number formatting
    const cardNumber = document.getElementById('cardNumber');
    if (cardNumber) {
        cardNumber.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 16) value = value.slice(0, 16);
            e.target.value = value;
        });
    }

    // Card expiry formatting
    const cardExpiry = document.getElementById('cardExpiry');
    if (cardExpiry) {
        cardExpiry.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value;
        });
    }

    // CVC formatting
    const cardCVC = document.getElementById('cardCVC');
    if (cardCVC) {
        cardCVC.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 4) value = value.slice(0, 4);
            e.target.value = value;
        });
    }

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                // Show validation messages
                const invalidInputs = this.querySelectorAll(':invalid');
                invalidInputs.forEach(input => {
                    input.classList.add('invalid');
                    // Add error message if not exists
                    if (!input.nextElementSibling?.classList.contains('error-message')) {
                        const errorMessage = document.createElement('div');
                        errorMessage.className = 'error-message';
                        errorMessage.textContent = input.validationMessage;
                        input.parentNode.insertBefore(errorMessage, input.nextSibling);
                    }
                });
            }
        });
    });

    // Remove error styling on input
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('invalid');
            const errorMessage = this.nextElementSibling;
            if (errorMessage?.classList.contains('error-message')) {
                errorMessage.remove();
            }
        });
    });

    // Cancel buttons
    const cancelButtons = document.querySelectorAll('.btn.flat');
    cancelButtons.forEach(button => {
        button.addEventListener('click', function() {
            const section = this.closest('[data-block], .payment-section');
            const body = section.querySelector('.body');
            body.style.display = 'none';
            const toggleButton = section.querySelector('[data-toggle]');
            if (toggleButton) {
                toggleButton.textContent = 'Edit';
            }
        });
    });

    // Newsletter checkbox
    const newsletterCheckbox = document.getElementById('newsletter');
    if (newsletterCheckbox) {
        newsletterCheckbox.addEventListener('change', function() {
            console.log('Newsletter subscription:', this.checked);
        });
    }

    // Initialize payment method display
    const selectedPayment = document.querySelector('.payment-option.selected');
    if (selectedPayment) {
        const method = selectedPayment.getAttribute('data-method');
        if (method === 'card' && cardDetails) {
            cardDetails.style.display = 'block';
        } else if (cardDetails) {
            cardDetails.style.display = 'none';
        }
    }

    // Initialize sections display
    document.querySelectorAll('[data-block] .body, .payment-section .body').forEach(body => {
        body.style.display = 'none';
    });

    // Add click event to payment section header
    const paymentSection = document.querySelector('.payment-section');
    if (paymentSection) {
        const paymentHeader = paymentSection.querySelector('header');
        paymentHeader.addEventListener('click', function(e) {
            if (e.target === this || e.target === this.querySelector('.contact-header')) {
                const toggleButton = this.querySelector('[data-toggle]');
                if (toggleButton) {
                    toggleButton.click();
                }
            }
        });
    }

    // Cart and Discount Functionality
    const applyBtn = document.querySelector('.discount-form .btn.small');
    const couponInput = document.querySelector('.discount-form input[name="discount_code"]');
    const appliedCoupon = document.querySelector('.applied-coupon');
    const appliedCodeSpan = document.querySelector('.applied-code');
    const removeCouponBtn = document.querySelector('.remove-coupon');
    const warningElement = document.getElementById('discount-warning');

    let discountAmount = 0;
    let discountData = null;

    // Show discount warning message
    function showDiscountWarning(message) {
        if (warningElement) {
            warningElement.textContent = message;
            warningElement.style.display = 'block';
            setTimeout(() => {
                warningElement.style.display = 'none';
                warningElement.textContent = '';
            }, 5000);
        }
    }

    // Clean number from non-numeric characters
    function cleanNumber(text) {
        return parseFloat(text.replace(/[^0-9.]/g, '')) || 0;
    }

    // Get current subtotal from items
    function getCurrentSubtotal() {
        let currentSubtotal = 0;
        document.querySelectorAll('.items li').forEach(item => {
            const priceText = item.querySelector('.price-box').textContent.trim();
            const price = cleanNumber(priceText);
            if (!isNaN(price)) {
                currentSubtotal += price;
            }
        });
        return currentSubtotal;
    }

    // Remove coupon
    function removeCoupon() {
        discountAmount = 0;
        discountData = null;
        if (appliedCodeSpan) appliedCodeSpan.textContent = '';
        if (appliedCoupon) appliedCoupon.style.display = 'none';
        if (couponInput) couponInput.style.display = 'inline-block';
        if (applyBtn) applyBtn.style.display = 'inline-block';
        // Note: Using memory storage instead of localStorage for artifact compatibility
        updateOrderSummary();
    }

    // Validate discount range
    function validateDiscountRange(subtotal) {
        if (!discountData) return true;
        
        if (discountData.minimumOrderValue && subtotal < discountData.minimumOrderValue) {
            showDiscountWarning(`The discount has been removed because the cart total is below the minimum required amount (${discountData.minimumOrderValue.toFixed(2)} $)`);
            removeCoupon();
            return false;
        }
        
        return true;
    }

    // Calculate discount
    function calculateDiscount(subtotal) {
        if (!discountData) return 0;
        
        let calculatedDiscount = 0;
        if (discountData.discountType === 'percentage') {
            calculatedDiscount = subtotal * (parseFloat(discountData.discountPercentage) / 100);
        } else {
            calculatedDiscount = parseFloat(discountData.discountValue || 0);
        }

        if (discountData.maxDiscountValue && calculatedDiscount > discountData.maxDiscountValue) {
            calculatedDiscount = discountData.maxDiscountValue;
        }

        return calculatedDiscount;
    }

    // Update order summary
    function updateOrderSummary() {
        const cartItems = document.querySelectorAll('.items li');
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

        // Update displays
        const totalItemsElement = document.getElementById('total-items');
        const subtotalElement = document.getElementById('subtotal');
        const taxElement = document.getElementById('tax');
        const deliveryFeeElement = document.getElementById('delivery-fee');
        const discountElement = document.getElementById('discount');
        const totalElement = document.getElementById('total');

        if (totalItemsElement) totalItemsElement.textContent = totalItems;
        if (subtotalElement) subtotalElement.textContent = `$${subtotal.toFixed(2)}`;
        if (taxElement) taxElement.textContent = `$${tax.toFixed(2)}`;
        if (deliveryFeeElement) deliveryFeeElement.textContent = `$${deliveryFee.toFixed(2)}`;
        if (discountElement) {
            discountElement.textContent = appliedDiscount > 0 ? `-$${appliedDiscount.toFixed(2)}` : "$0.00";
        }
        if (totalElement) totalElement.textContent = `$${finalTotal.toFixed(2)}`;

        // Update cart count in navigation
        const cartCount = document.querySelector('.cart-count');
        if (cartCount) {
            cartCount.textContent = totalItems;
        }
    }

    // Handle discount form submission
    if (applyBtn && couponInput) {
        applyBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const code = couponInput.value.trim();
            if (!code) return;

            const currentSubtotal = getCurrentSubtotal();
            
            // Show loading state for discount validation
            showCheckoutLoader("Validating discount code...");

            fetch('controllers/cart/validate_discount_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `code=${encodeURIComponent(code)}&cart_total=${encodeURIComponent(currentSubtotal)}`
            })
            .then(res => res.json())
            .then(data => {
                hideCheckoutLoader();
                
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

                    // Hide input and apply button
                    if (couponInput) {
                        couponInput.style.display = 'none';
                        couponInput.value = ''; // Clear the input
                    }
                    if (applyBtn) applyBtn.style.display = 'none';

                    // Show applied coupon
                    if (appliedCodeSpan) appliedCodeSpan.textContent = code;
                    if (appliedCoupon) appliedCoupon.style.display = 'flex';

                    updateOrderSummary();
                } else {
                    showDiscountWarning(data.message || 'Invalid discount code');
                }
            })
            .catch(error => {
                hideCheckoutLoader();
                console.error('Error applying discount:', error);
                showDiscountWarning('Failed to apply discount. Please try again.');
            });
        });
    }

    // Handle remove coupon button
    if (removeCouponBtn) {
        removeCouponBtn.addEventListener('click', function() {
            // Show input and apply button
            if (couponInput) {
                couponInput.style.display = 'inline-block';
                couponInput.value = ''; // Clear the input
            }
            if (applyBtn) applyBtn.style.display = 'inline-block';

            // Hide applied coupon
            if (appliedCoupon) appliedCoupon.style.display = 'none';
            if (appliedCodeSpan) appliedCodeSpan.textContent = '';

            removeCoupon();
        });
    }

    // Back to cart button
    const backToCartBtn = document.getElementById('BackCart');
    if (backToCartBtn) {
        backToCartBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = 'cart.php';
        });
    }

    // Handle payment form submission - UPDATED to use separate loader
    const paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            // Always prevent default form submission to avoid page reload
            e.preventDefault();
            
            // Form validation
            if (!this.checkValidity()) {
                this.reportValidity();
                return;
            }
            
            // Collect form data
            const formData = new FormData(paymentForm);
            
            // Add discount code if applied
            if (appliedCodeSpan && appliedCodeSpan.textContent) {
                formData.append('discount_code', appliedCodeSpan.textContent);
            }
            
            // Show the checkout loader instead of global loader
            showCheckoutLoader("Processing your order...");
            
            // Submit order
            fetch('controllers/orders/process_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Hide the checkout loader
                hideCheckoutLoader();
                
                if (data.status === 'success') {
                    // Show success message
                    const orderNumber = document.getElementById('orderNumber');
                    const successMessage = document.getElementById('successMessage');
                    const successOverlay = document.getElementById('successOverlay');
                    
                    if (orderNumber) orderNumber.textContent = `#${data.order_id}`;
                    if (successOverlay) successOverlay.style.display = 'block';
                    if (successMessage) successMessage.style.display = 'block';
                    
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = '0'; // Reset cart count in navbar
                    }

                    // Hide main content
                    const mainCheckout = document.querySelector('main.checkout');
                    if (mainCheckout) mainCheckout.style.display = 'none';
                } else {
                    // Show error message
                    alert('Error: ' + (data.message || 'An error occurred while processing your order'));
                }
            })
            .catch(error => {
                // Hide the checkout loader on error too
                hideCheckoutLoader();
                
                console.error('Error:', error);
                alert('An error occurred while processing your order. Please try again.');
            });
        });
    }

    // FIX: Connect ALL confirm order buttons to payment form submission
    const allConfirmButtons = document.querySelectorAll('#confirmOrderBtn, #confirmOrder');
    allConfirmButtons.forEach(button => {
        if (button && paymentForm) {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent any default action
                // Trigger the submit event on the payment form
                paymentForm.dispatchEvent(new Event('submit'));
            });
        }
    });

    // Initial update of order summary
    updateOrderSummary();
});

// Form handling for contact and address updates
document.addEventListener('DOMContentLoaded', function () {
    function showNextSection(currentSectionElement) {
        const sections = document.querySelectorAll('[data-block]');
        const currentIndex = Array.from(sections).indexOf(currentSectionElement);
    
        // Hide all section bodies
        sections.forEach(section => {
            const body = section.querySelector('.body');
            if (body) body.style.display = 'none';
        });
    
        // Show the next section (if exists)
        if (currentIndex + 1 < sections.length) {
            const nextSection = sections[currentIndex + 1];
            const nextBody = nextSection.querySelector('.body');
            const toggleButton = nextSection.querySelector('[data-toggle]');
    
            if (nextBody) {
                nextBody.style.display = 'block';
            }
            if (toggleButton) {
                toggleButton.textContent = 'Change';
            }
        }
    }

    const contactForm = document.getElementById('contactForm');
    const addrForm = document.getElementById('addrForm');
    
    // Get base API path for all requests
    const basePath = window.location.pathname.split('/').slice(0, -1).join('/') || '';
    const apiBasePath = `${basePath}/controllers/checkout`;
    
    // Helper function to show notifications
    function showNotification(message, type = 'success') {
        const existing = document.querySelector('.notification');
        if (existing) existing.remove();

        const div = document.createElement('div');
        div.className = `notification ${type}-message`;
        div.textContent = message;
        document.body.appendChild(div);

        setTimeout(() => div.remove(), 3000);
    }

    // Helper function to refresh customer data after update
    function refreshCustomerData(customerId) {
        if (!customerId) {
            console.error('Customer ID is missing');
            return;
        }
        
        fetch(`${apiBasePath}/get_customer.php?customer_id=${customerId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Server responded with status: ${response.status}`);
                }
                return response.json();
            })
            .then(customer => {
                // Safely update form fields
                updateElementValue('[name="first_name"]', customer.first_name);
                updateElementValue('[name="last_name"]', customer.last_name);
                updateElementValue('[name="address"]', customer.address_street);
                updateElementValue('[name="apt"]', customer.address_apt_suite || '');
                updateElementValue('[name="city"]', customer.address_city);
                updateElementValue('[name="state"]', customer.address_state_province);
                updateElementValue('[name="postal_code"]', customer.address_postal_code);
                updateElementValue('[name="country"]', customer.address_country);

                // Update display text
                updateElementText('.contact-header p', `${customer.first_name} ${customer.last_name}`);
                updateElementText('.contact-header p + p', 
                    `${customer.address_street}, ${customer.address_city}, ${customer.address_state_province} ${customer.address_postal_code}, ${customer.address_country}`);
            })
            .catch(err => {
                console.error('Error refreshing customer data:', err);
                showNotification('Could not load customer data', 'error');
            });
    }
    
    // Helper function to safely update element value
    function updateElementValue(selector, value) {
        const element = document.querySelector(selector);
        if (element) {
            element.value = value;
        }
    }
    
    // Helper function to safely update element text
    function updateElementText(selector, text) {
        const element = document.querySelector(selector);
        if (element) {
            element.textContent = text;
        }
    }

    // Handle Contact Form Submission
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(contactForm);
            const customerId = document.querySelector('[name="customer_id"]')?.value;
    
            if (!customerId) {
                showNotification('Customer ID is missing', 'error');
                return;
            }
    
            fetch(`${apiBasePath}/edit_shipping.php`, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error(`Server responded with status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    refreshCustomerData(customerId);
    
                    const currentSection = document.querySelector('.contact-section');
                    if (currentSection) {
                        showNextSection(currentSection);
                    }
                } else {
                    showNotification(data.message || 'Update failed', 'error');
                }
            })
            .catch(err => {
                console.error('Form submission error:', err);
                showNotification('Error communicating with server', 'error');
            });
        });
    }

    // Handle Address Form Submission
    if (addrForm) {
        addrForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(addrForm);
            const customerId = document.querySelector('[name="customer_id"]')?.value;
    
            if (!customerId) {
                showNotification('Customer ID is missing', 'error');
                return;
            }
    
            fetch(`${apiBasePath}/edit_shipping.php`, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error(`Server responded with status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    refreshCustomerData(customerId);
    
                    const currentSection = document.querySelector('[data-block]:nth-child(2)');
                    if (currentSection) {
                        showNextSection(currentSection);
                    }
                } else {
                    showNotification(data.message || 'Update failed', 'error');
                }
            })
            .catch(err => {
                console.error('Form submission error:', err);
                showNotification('Error communicating with server', 'error');
            });
        });
    }

    // Back to cart functionality
    const BackCart = document.querySelector("#BackCart");
    if (BackCart) {
        BackCart.addEventListener("click", function() {
            window.location.href = "cart.php";
        });
    }
});