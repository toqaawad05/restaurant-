<?php
$catgory_query = "select * from view_category;";
$catgory_result = $connection->query($catgory_query);
?>
<?php include "./components/head.php" ?>
<link rel="stylesheet" href="assets/css/signUI.css">
<link rel="stylesheet" href="assets/css/darkMode.css" />
<link rel="stylesheet" href="assets/css/navbar.css">
<link rel="stylesheet" href="./assets/css/loader.css">


</head>

<body>
<div id="loader">
    <video autoplay loop muted playsinline id="loader-video">
      <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>
  </div>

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

            <a href="#" class="icon" id="cartIcon">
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

    <!-- نافذة تسجيل الدخول/التسجيل -->
    <div class="SignContainer" id="popupSignContainer" style="display: none;">
        <div class="overlay" id="overlay"></div>

        <div class="sign_popup" id="signPopup">
            <button class="close-btn" id="closeSignContainer">&times;</button>

            <div class="sign_container popup" id="sign_container">
                <div class="form-sign_container sign-up">
                    <form id="registerForm">
                        <h1>Create Account</h1>
                        <span>or use your email for registeration</span>
                        <!-- في نموذج التسجيل -->
                        <div class="name-fields">
                            <input type="text" id="fn" name="first_name" placeholder="First Name" required>
                            <input type="text" id="ln" name="last_name" placeholder="Last Name" required>
                        </div>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="tel" name="phone" placeholder="Phone">
                        <div class="password-input-container">
                            <input type="password" name="password" placeholder="Password" required>
                            <span class="toggle-password"><i class="fa fa-eye"></i></span>
                        </div>
                        <div class="count1">
                            <div class="password-strength"></div>
                        </div>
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
                        </div>
                        <span>or use your email password</span>
                        <input type="email" id="email" name="email" placeholder="Email" required>
                        <input type="password" id="password" name="password" placeholder="Password" required>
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


    <script src="assets/js/nav.js"></script>
    <script src="assets/js/voiceSearch.js"></script>
    <script src="assets/js/UserSearch.js"></script>
    <script src="assets/js/cartNavDrop.js"></script>
    <script src="assets/js/sign_register.js"></script>
    
    <script>
        window.onerror = function(msg, url, line, col, error) {
            console.log('Error: ' + msg + ' at ' + url + ':' + line);
            return false;
        };
    </script>
</body>