<?php
include "controllers/connection/config.php";
$catgory_query = "select * from view_category;";
$catgory_result2 = $connection->query($catgory_query);

$alert = "";
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    unset($_SESSION['alert']);
}

$stmt = $connection->prepare("SELECT * FROM view_customers WHERE customer_id = ?");
$stmt->bind_param("i", $_SESSION['customer_id']);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            $user_profile_picture = $user['profile_picture'] ?? 'assets/imgs/profile/default.jpg';
            $_SESSION['profile_picture'] = $user_profile_picture;
        }
    }
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <title>Food</title>
  <?php include "./components/head.php" ?>
  <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>
  <div id="loader">
    <video autoplay loop muted playsinline id="loader-video">
      <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>

  </div>
  <?php if (!empty($alert)) : ?>
      <script>
          document.addEventListener('DOMContentLoaded', function () {
              Swal.fire({
                  icon: 'success',
                  title: '<?= addslashes($alert) ?>',
                  timer: 2500,
                  showConfirmButton: false
              });
          });
      </script>
  <?php endif; ?>
  <nav id="CalledNav">
    <?php include "components/nav.php" ?>
  </nav>


  <div class="content-container">
    <div class="hero-image">
      <img src="assets/imgs/home/5.png" alt="Steak">
    </div>
    <div class="content-wrapper">
      <div class="logo" id="logo">Food</div>
      <h1 id="headline">Your Favourite Food Delivered Hot & Fresh</h1>
      <p id="description">
        Healthy switcher chefs do all the prep work, like peeking, shopping & marinating, so you can cook a fresh food.
      </p>
      <a href="#" class="order-btn" id="orderBtn" onclick="window.location.href='menu.php'">
        <span>Order Now →</span>
      </a>
    </div>
  </div>

  <section class="popular-menus">
    <h3 class="section-title"><span class="highlighted-word">Menu</span></h3>
    
    <div class="menu-items" id="menu-items">
      <?php 
      while($row = $catgory_result2->fetch_assoc()){
        echo '
        <div class="menu-item">
          <i class="' . htmlspecialchars($row['Cicon']) . '"></i>
          <div class="menu-info">
            <div class="menu-name">' . htmlspecialchars($row['Caname']) . '</div>
          </div>
        </div>';
      } 
      ?>
      <!-- <div class="menu-price">$0.00</div> -->
    </div>

    <div>
    <div class="arrow-group">
      <div class=" arrow0 arrow-left" onclick="scrollMenu(-1)"><i class="fas fa-chevron-left"></i></div>
      <div class=" arrow0 arrow-right" onclick="scrollMenu(1)"><i class="fas fa-chevron-right"></i></div>
    </div>
  </div>
  </section>

  <section class="video-section">
    <div class="video-1container">
      <video autoplay muted loop id="background-video">
        <source src="assets/imgs/home/video.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
    <div class="video-content">
      <h2>Enjoy Our Delicious Dishes</h2>
      <p>Experience the taste of freshly prepared meals.</p>
    </div>
  </section>
  <!-- --------------------- -->
  <section class="about-section">
      <div class="container">
        <div class="about_img">
          <img src="assets/imgs/home/about.png" alt="" class="img-fluid rounded">
        </div>
        <div class="about_text">
          <h4 class="section-subtitle">Who We Are</h4>
          <h3 class="section-title"><span class="highlighted-word">Our </span>History</h3>
          <h2> From the Kitchen to Your Heart🧡</h2>
          <p>
            Our journey in the culinary world began with great passion, and that passion transformed into a restaurant that became a unique destination for food lovers seeking exceptional flavors.
          </p>
          <p>
            Anyone can cook, but only the fearless can be great.<br>
            We satisfy people's hunger for simple pleasures, serving every dish from the heart to the heart.
          </p>
        </div>
      </div>
  </section>
    <!-- ------------------ -->
  <div class="about_text">
    <h4 class="section-subtitle">Recent News</h4>  
      <h3 class="section-title">  
        <span class="highlighted-word">Latest From </span>  Blog </h3> 
  </div>
  <section class="exclusive-items">
    <div class="card-container">
      <div class="food-card">
        <img src="assets/imgs/home/single_food_1.png" alt="Indian Burger" />
        <div class="date">
          <a href="#" class="date_item">Apr 04, 2025 </a>
          <a href="#" class="date_item"> <span class="te">#</span> Food News </a>
      </div>
        <p>Adama kind deep gatherin first over fter his great</p>
        <a href="#"class="te">Read More <span class="arrow">➞</span></a>
      </div>
      <!-- --- -->
      <div class="food-card">
        <img src="assets/imgs/home/single_food_2.png" alt="Indian Burger" />
        <div class="date">
          <a href="#" class="date_item">Apr 04, 2025 </a>
          <a href="#" class="date_item"> <span class="te">#</span> Food News </a>
      </div>
        <p>Adama kind deep gatherin first over fter his great</p>
        <a href="#"class="te">Read More <span class="arrow">➞</span></a>
      </div>
      <!-- -- -->
      <div class="food-card">
        <img src="assets/imgs/home/single_food_3.png" alt="Indian Burger" />
        <div class="date">
          <a href="#" class="date_item">Apr 04, 2025 </a>
          <a href="#" class="date_item"> <span class="te">#</span> Food News </a>
      </div>
        <p>Adama kind deep gatherin first over fter his great</p>
        <a href="#"class="te">Read More <span class="arrow">➞</span></a>
      </div>
    </div>
  </section>  
  <!-- ----------------- -->
  <div class="about_text">
    <h4 class="section-subtitle">See All New</h4>
    <h3 class="section-title"><span class="highlighted-word">offers and </span>discounts</h3></div>
  <section class="video-section1">
    <div class="video-container1">
      <video src="assets/imgs/home/declaration.mp4" controls autoplay muted loop></video>
    </div>
    <div class="image-box">
        <div><img src="assets/imgs/home/Discounts1.png" alt="Image 1" class="side-img"></div>
        <div><img src="assets/imgs/home/Discounts2.png" alt="Image 2" class="side-img"></div>
    </div>
  </section>
  <section class="offer-section">
    <div class="offer-content">
      <h2> Limited Time Offer!🔥</h2>
      <p>Get 30% OFF on all orders over $100. Don't miss out!</p>
      <button class="offer-btn">Claim Offer Now</button>
    </div>
  </section>
  <!-- ----------------- -->
    <div class="about_text">
    <h4 class="section-subtitle">Popular Dishes</h4>
    <h3 class="section-title"> <span class="highlighted-word">Our Exclusive</span> Items</h3>
      </div>
    <section class="exclusive-items">
    <div class="card-1container">
      <div class="food-card">
        <img src="assets/imgs/home/food_item_1.png" alt="Indian Burger" />
        <h4>Indian Burger</h4>
        <p>Indulge in the unique flavors of India with our Indian Burger, combining delicious spices and fresh ingredients. It's one of the most popular dishes on our menu!</p>
        <a href="#"class="te">Read More <span class="arrow">➞</span></a>
      </div>
      <div class="food-card">
        <img src="assets/imgs/home/food_item_2.png" alt="Creamy Noodles" />
        <h4>Creamy Noodles</h4>
        <p>Creamy Noodles are the perfect choice for pasta lovers, with a perfect balance of creamy sauce and fresh ingredients. It's one of our most requested dishes!</p>
        <a href="#" class="te">Read More <span class="arrow">➞</span></a>
      </div>
      <div class="food-card">
        <img src="assets/imgs/home/food_item_3.png" alt="Honey Meat" />
        <h4>Honey Meat</h4>
        <p>Honey Meat, with its unique sweetness, is one of the standout dishes that customers ask for the most. Taste its irresistible flavor!</p>
        <a href="#" class="te">Read More <span class="arrow">➞</span></a>
      </div>
      <div class="food-card">
        <img src="assets/imgs/home/food_item_4.png" alt="Cheesy Pizza" />
        <h4>Cheesy Pizza</h4>
        <p>Cheesy Pizza is the most famous among our customers, with layers of rich melted cheese and fresh sauce. An irresistible flavor!</p>
        <a href="#"class="te"> Read More<span class="arrow">➞</span></a>
      </div>
    </div>
  </section>
    <!-- ------------------ -->
    <div class="about_text">
      <h4 class="section-subtitle">Reservation</h4>  
        <h3 class="section-title">  
          <span class="highlighted-word">Book </span>A Table </h3> 
    </div>
  <section class="reservation-order-container">
    <div class="reservation-section" aria-label="Reserve a Table">
      <h2>Reserve a Table</h2>
      <p class="reservation-description">Select your details and we'll try to get the best <br> seats for you.</p>
      <form id="reservation-form" action="./controllers/reservation/reservation.php" method="post">
    <!-- Party Size -->
    <label for="party-size">Party Size</label>
    <select id="party-size" name="party_size" required>
        <?php for ($count = 1; $count <= 8; $count++): ?>
            <option value="<?= htmlspecialchars($count) ?>">
                <?= $count ?> guest<?= $count > 1 ? 's' : '' ?>
            </option>
        <?php endfor; ?>
  </select>

    <!-- Date -->
    <label for="date">Date</label>
    <input type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>" />

    <!-- Time -->
    <label for="time">Time</label>
    <select id="time" name="time" required>
        <?php for ($count = 8; $count <= 18; $count++): 
            $hourValue = str_pad($count, 2, '0', STR_PAD_LEFT) . ':00:00';
            $displayHour = $count > 12 ? $count - 12 : $count;
            $suffix = $count >= 12 ? 'PM' : 'AM';
            $displayText = $displayHour . ':00 ' . $suffix;
            $selected = $count == 8 ? 'selected' : '';
        ?>
            <option value="<?= htmlspecialchars($hourValue) ?>" <?= $selected ?>>
                <?= $displayText ?>
            </option>
        <?php endfor; ?>
    </select>

    <!-- Submit -->
    <button class="btn-find" type="submit">Book Table</button>
</form>
    </div>
    <div class="order-section" aria-label="Order Online Section">
      <p style="margin:0; font-weight: 600; color:#666;">Order Online</p>
      <h3 class="order-title">Our Noodles Are Coming Your Way</h3>
      <button class="btn-order-now" id="order-now">Order Now</button>
      <svg class="order-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
        <g fill="none" stroke="#c2102e" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
          <path d="M12 32h24v12H12z" />
          <path d="M19 32v-8a7 7 0 0 1 14 0v8" />
          <path d="M15 23c1.5-3 1.5-7 0-9" />
          <path d="M20 23c1.5-3 1.5-7 0-9" />
          <path d="M25 23c1.5-3 1.5-7 0-9" />
          <circle cx="10" cy="44" r="6" />
          <circle cx="44" cy="44" r="6" />
          <path d="M10 44h34" />
          <path d="M32 44v-12h6" />
          <path d="M44 44v-10h6" />
          <path d="M50 34v-6" />
          <path d="M44 22h-8" />
          <path d="M29 38l-5-15" />
          <path d="M39 38l5-15" />
        </g>
      </svg>
    </div>
  </section>
   <!-- -------------- -->
   <div class="about_text">
    <h4 class="section-subtitle">Team Member</h4>  
      <h3 class="section-title">  
        <span class="highlighted-word">Our Experience </span> Chefs </h3> 
  </div>
  <div class="card-container">  
    <div class="food-card"> 
      <img src="assets/imgs/home/chefs_1.png" alt="Adam Billiard">  
      <h4>Adam Billiard</h4>  
      <p>Chef Master</p>  
      <div class="social_icon">  
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>  
        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>  
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>  
        <a href="#" aria-label="Skype"><i class="fab fa-skype"></i></a>  
      </div>  
    </div>  
    <div class="food-card">  
      <img src="assets/imgs/home/chefs_2.png" alt="Fred Macyard">  
      <h4>Fred Macyard</h4>  
      <p>Chef Master</p>  
      <div class="social_icon">  
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>  
        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>  
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>  
        <a href="#" aria-label="Skype"><i class="fab fa-skype"></i></a>  
      </div>  
    </div>  
    <div class="food-card">  
      <img src="assets/imgs/home/chefs_3.png" alt="Justin Stuard">  
      <h4>Justin Stuard</h4>  
      <p>Chef Master</p>  
      <div class="social_icon">  
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>  
        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>  
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>  
        <a href="#" aria-label="Skype"><i class="fab fa-skype"></i></a>  
      </div>  
    </div>  
  </div>  
  </section>

  <?php include "components/foot.php" ?>

  <script src="./assets/js/loader.js"></script>
  <script src="./assets/js/dark.js"></script>

  <script defer src="assets/js/nav.js"></script>
  <script defer src="assets/js/home.js"></script>
  <!-- <script defer src="assets/js/cart.js"></script>-->
  <script src="./assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>