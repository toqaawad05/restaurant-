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
          while($row = $catgory_result->fetch_assoc()){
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
  
      <a href="#" class="icon" id="cartIcon" onclick="toggleCart()">
        <span class="cart-icon">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count"><?= $_SESSION['total_items'] ?? 0 ?></span>
        </span>
      </a>

      <div class="cart-dropdown" id="cartDropdown" style="display: none;">
        <div class="cart-items">
          <h3>Shopping Cart</h3>
          
          <?php 
          // Initialize variables
          $items = [];
          $subtotal = 0;
          
          // Check if user is logged in and connection exists
          if (isset($_SESSION['customer_id']) && isset($connection)) {
              // Fetch cart items from database
              $stmt = $connection->prepare("SELECT * FROM view_cart_items WHERE customer_id = ?");
              if ($stmt) {
                  $stmt->bind_param("i", $_SESSION['customer_id']);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  $items = $result->fetch_all(MYSQLI_ASSOC);
                  
                  // Calculate subtotal
                  $subtotal = array_reduce($items, function ($carry, $item) {
                      return $carry + ($item['price'] * $item['quantity']);
                  }, 0);
              }
          }
          ?>
          
          <div class="cart-items-list">
            <?php if (!empty($items)): ?>
                <?php foreach ($items as $item): ?>
                    <div class="cart-item-dropdown" data-cart-item-id="<?= $item['cart_item_id'] ?? 0 ?>">
                        <div class="Drop-item-info">
                            <img src="<?= htmlspecialchars($item['image_url']) ?>" 
                                alt="<?= htmlspecialchars($item['product_name'] ?? 'Product') ?>">
                            <div>
                                <p class="item-name"><?= htmlspecialchars($item['product_name'] ?? 'Unnamed Product') ?></p>
                                <!-- Quantity Controls -->
                                <div class="Dropquantity-controls">
                                    <button class="Dropquantity-btn minus" data-id="<?= $item['cart_item_id'] ?? 0 ?>">-</button>
                                    <input type="number" 
                                          class="Dropquantity-input" 
                                          value="<?= htmlspecialchars($item['quantity'] ?? 0) ?>" 
                                          min="1" 
                                          readonly>
                                    <button class="Dropquantity-btn plus" data-id="<?= $item['cart_item_id'] ?? 0 ?>">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="item-price" data-price="<?= htmlspecialchars($item['price'] ?? 0) ?>">
                            $<?= number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 0), 2) ?>
                            <button onclick="removeItem(<?= $item['cart_item_id'] ?? 0 ?>)" class="remove-btn">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-cart">Your shopping cart is empty</p>
            <?php endif; ?>
          </div>
          
          <?php if (!empty($items)): ?>
          <div class="cart-summary">
            <div class="subtotal1">
                <span>Subtotal</span>
                <span class="cart-subtotal">$<?= number_format($subtotal, 2) ?></span>
            </div>
            <div class="cart-actions">
                <a href="cart.php" class="view-cart">View Cart</a>
                <a href="checkout.php" class="checkout-btn">Checkout</a>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>

    <!-- JavaScript for cart functionality -->
    <script>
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
        const input = button.classList.contains('plus') 
            ? button.previousElementSibling 
            : button.nextElementSibling;
        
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
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `cart_item_id=${cartItemId}&quantity=${quantity}`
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
    background-color: #e9ecef; /* لون افتراضي */
    display: block;
    align-self: flex-start; /* يجعل العنصر يتجه إلى اليسار */
    width: 100%;
}

.count1 {
  width: 100%; /* Ensure parent container fills space */
  margin-top: 5px; /* Match original spacing */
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

.badge-success, .badge-danger {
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
              <div class="count1"><div class="password-strength"></div></div>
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
    passwordInput.addEventListener('input', function () {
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