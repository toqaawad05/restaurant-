<?php
include "controllers/connection/config.php";


// Initialize variables
$alert = "";
$first_name = $last_name = $email = $phone = $address = '';
$user_profile_picture = '';

$alert = "";
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    unset($_SESSION['alert']);
}

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit;
}
$customer_id = $_SESSION['customer_id'];

// Get current user's data
try {
    $stmt = $connection->prepare("SELECT * FROM view_customers WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            $first_name = $user['first_name'];
            $last_name = $user['last_name'];
            $email = $user['email'];
            $phone = $user['phone'] ?? '';
            $user_profile_picture = $user['profile_picture'] ?? 'assets/imgs/profile/default.jpg';
            $_SESSION['profile_picture'] = $user_profile_picture;
        }
    } else {
        throw new Exception("Database error: " . $stmt->error);
    }
} catch (Exception $e) {
    $alert = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include "./components/head.php" ?>
  <title>Profile</title>
  <link rel="stylesheet" href="./assets/css/profile.css">
  <link rel="stylesheet" href="./assets/css/menu.css">

</head>
<body>
<div id="loader">
    <video autoplay loop muted playsinline id="loader-video">
      <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>

    <!--   <img src="cooking.gif" alt="gif" id="gif-img">
    <audio id="loader-sound" autoplay>
        <source src="cooking-sound.mp3" type="audio/mp3">
      </audio> -->
  </div>
  <!-- Alert message -->
  <?php if (!empty($alert)) : ?>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
          icon: '<?= strpos($alert, 'Error') !== false || strpos($alert, 'error') !== false ? 'error' : 'success' ?>',
          title: '<?= addslashes($alert) ?>',
          showConfirmButton: true
        });
      });
    </script>
  <?php endif; ?>

  <!-- Navigation bar -->
  <nav id="CalledNav">
    <?php include "components/nav.php" ?>
  </nav>

  <div class="account-container">
    <div class="account-header">
      <h1>Account</h1>
    </div>
    
    <nav class="account-nav">
      <ul>
        <li><a href="#info" data-target="info">Info</a></li>
        <li><a href="#favorite" data-target="favorite">Favorite</a></li>
        <li><a href="#reservations" data-target="reservations">Reservations</a></li>
        <li><a href="#security" data-target="security">Security</a></li>
      </ul>
    </nav>
    
    <div class="account-sections">
      <!-- Personal Information Section -->
      <section id="info" class="account-section active">
        <form class="form-section" method="post" action="controllers/profile/update_profile_info.php" enctype="multipart/form-data">
          <h2>Account Information</h2>
          
          <!-- Avatar Upload -->
          <div class="avatar-container">
            <div class="avatar-preview">
              <img id="profile-picture-preview" 
                   src="<?= htmlspecialchars($user_profile_picture) ?>" 
                   alt="Profile Picture">
            </div>
            <div class="avatar-upload">
              <input type="file" id="avatar-upload" name="avatar" accept="image/*">
              <label for="avatar-upload">Change Photo</label>
            </div>
          </div>
          
          <!-- Form Fields -->
          <div class="form-grid">
            <div class="form-group">
              <label for="first-name">First Name</label>
              <input type="text" id="first-name" name="first_name" value="<?= htmlspecialchars($first_name) ?>" required>
            </div>
            <div class="form-group">
              <label for="last-name">Last Name</label>
              <input type="text" id="last-name" name="last_name" value="<?= htmlspecialchars($last_name) ?>" required>
            </div>
            <div class="form-group full-width">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>">
            </div>
          </div>
          
          <!-- Submit Button -->
          <div class="form-actions">
            <input type="hidden" name="update_all" value="1">
            <input type="hidden" name="customer_id" value="<?= $customer_id ?>">
            <button type="submit" class="save-btn">Save Changes</button>
          </div>
        </form>
      </section>

      <!-- Favorite Section -->
      <section id="favorite" class="menu-section account-section">
        <div class="container">
          <h2>Saved Favorites</h2>
          
          <?php
          if (!isset($_SESSION['customer_id'])) {
              echo "<p class='login-prompt'>Please log in to view your favorites.</p>";
          } else {
              try {
                  // استخدام الإجراء المخزن للحصول على المفضلة
                  $stmt = $connection->prepare("CALL GetCustomerFavorites(?)");
                  $stmt->bind_param("i", $_SESSION['customer_id']);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  
                  // عرض أقسام التصنيفات (اختياري)
                  echo '<div class="menu-tabs">';
                  echo '<button class="tab-btn active" data-category="all">Everyone</button>';
                  
                  // جلب التصنيفات الفريدة من نتائج المفضلة
                  $categories = [];
                  while ($row = $result->fetch_assoc()) {
                      $categories[$row['category_name']] = $row['category_name'];
                  }
                  // إعادة مؤشر النتيجة إلى البداية
                  $result->data_seek(0);
                  
                  foreach ($categories as $category) {
                      echo "<button class='tab-btn' data-category='" . htmlspecialchars($category) . "'>" . htmlspecialchars($category) . "</button>";
                  }
                  echo '</div>';
                  
                  echo '<div class="menu-items">';
                  
                  if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                          $product_id = $row['product_id'];
                          $product_name = $row['product_name'];
                          $product_description = $row['Pdescription'] ?? 'No description available';
                          $price = $row['price'];
                          $last_price = $row['Last_price'] ?? $price;
                          $image_url = $row['image_url'];
                          $category_name = $row['category_name'] ?? 'Uncategorized';
                          ?>
                          
                          <div class="menu-item" data-category="<?= htmlspecialchars($category_name) ?>">
                              <div class="item-image">
                                  <img src="<?= htmlspecialchars($image_url) ?>" alt="<?= htmlspecialchars($product_name) ?>">
                                  
                                  <div class="price">
                                      <?php if ($last_price > $price): ?>
                                          <span class="curr_price"><?= number_format($price, 2) ?> $</span>
                                          <del class="last_price"><?= number_format($last_price, 2) ?> $</del>
                                      <?php else: ?>
                                          <span class="curr_price"><?= number_format($price, 2) ?> $</span>
                                      <?php endif; ?>
                                  </div>

                                  <form method="POST" action="controllers/buy/add_favorites.php" class="favoriteForm">
                                      <input type="hidden" name="product_id" value="<?= $product_id ?>">
                                      <button type="submit" class="fav-btn">
                                          <i class="fa-regular fa-heart favIcon"></i>
                                      </button>
                                  </form>
                              </div>

                              <div class="item-info">
                                  <h3><?= htmlspecialchars($product_name) ?></h3>
                                  <p><?= htmlspecialchars($product_description) ?></p>
                                  
                                  <form method="POST" action="controllers/buy/add_to_cart.php">
                                      <input type="hidden" name="product_id" value="<?= $product_id ?>">
                                      <button type="submit" class="cart_add">Add to cart</button>
                                  </form>
                              </div>
                          </div>
                          
                          <?php
                      }
                  } else {
                      echo "<p>You don't have any favorite items yet.</p>";
                  }
                  $stmt->close();
              } catch (Exception $e) {
                  echo "<p>Error loading favorites: " . $e->getMessage() . "</p>";
              }
          }
          ?>
        </div>
      </section>

      <!-- Reservations Section -->
      <section id="reservations" class="account-section">
        <h2>Your Reservations</h2>
        <div class="reservations-container">
            <?php
            try {
                // Get user reservations
                $stmt = $connection->prepare("SELECT * FROM view_bookings WHERE customer_id = ?
                ORDER BY booking_date DESC, booking_time DESC");
                
                $stmt->bind_param("i", $customer_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    ?>
                    <div class="reservations-list">
                    <?php
                    while ($reservation = $result->fetch_assoc()) {
                        // Format date
                        $date = new DateTime($reservation['booking_date']);
                        $formattedDate = $date->format('l, F j, Y');
                        
                        // Format time
                        $time = new DateTime($reservation['booking_time']);
                        $formattedTime = $time->format('g:i A');
                        
                        // Determine if reservation can be cancelled
                        $canCancel = $reservation['booking_status'] !== 'Cancelled' && 
                                     $reservation['booking_status'] !== 'Completed';
                        
                        // Determine status class for styling
                        $statusClass = '';
                        switch($reservation['booking_status']) {
                            case 'Reserved':
                                $statusClass = 'status-reserved';
                                break;
                            case 'Cancelled':
                                $statusClass = 'status-cancelled';
                                break;
                            case 'Completed':
                                $statusClass = 'status-completed';
                                break;
                            default:
                                $statusClass = '';
                        }
                        ?>
                        <div class="reservation-card">
                            <div class="reservation-header">
                                <h3>Reservation #<?= htmlspecialchars($reservation['booking_id'])?></h3>
                                <span class="reservation-status <?= $statusClass ?>"><?= htmlspecialchars($reservation['booking_status']) ?></span>
                            </div>
                            
                            <div class="reservation-details">
                                <p>Table #<?= htmlspecialchars($reservation['table_number']) ?></p>
                                <p><i class="fas fa-calendar"></i> <?= htmlspecialchars($formattedDate) ?></p>
                                <p><i class="fas fa-clock"></i> <?= htmlspecialchars($formattedTime) ?></p>
                                <p><i class="fas fa-users"></i> <?= htmlspecialchars($reservation['number_of_guests']) ?> guests</p>
                            </div>
                            
                            <div class="reservation-actions">
                                <?php if ($canCancel): ?>
                                    <form method="POST" action="controllers/reservation/cancel_reservation.php" class="cancel-form">
                                        <input type="hidden" name="booking_id" value="<?= $reservation['booking_id'] ?>">
                                        <button type="submit" class="cancel-btn">Cancel Reservation</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                    </div>
                    <?php
                } else {
                    ?>
                    <p class="empty-message">You have no reservations yet.</p>
                    <?php
                }
                
                $stmt->close();
            } catch (Exception $e) {
                ?>
                <p class="error-message">Error loading reservations: <?= $e->getMessage() ?></p>
                <?php
            }
            ?>
        </div>
      </section>

      <!-- Security Section -->
      <section id="security" class="account-section">
        <form class="form-section" method="post" action="controllers/profile/change_password.php">
          <h2>Change Password</h2>
          <div class="form-grid">
            <div class="form-group full-width">
              <label for="current-password">Current Password</label>
              <input type="password" id="current-password" name="current-password" required>
            </div>
            <div class="form-group full-width">
              <label for="new-password">New Password</label>
              <input type="password" id="new-password" name="new-password" required>
            </div>
            <div class="form-group full-width">
              <label for="confirm-password">Confirm Password</label>
              <input type="password" id="confirm-password" name="confirm-password" required>
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" class="save-btn">Change Password</button>
          </div>
        </form>
      </section>
    </div>
  </div>

  <!-- Footer -->
  <?php include "components/foot.php" ?>

  <!-- Scripts -->
  <script src="./assets/js/loader.js"></script>
  <script src="./assets/js/nav.js"></script>
  <script src="./assets/js/dark.js"></script>
  <script src="./assets/js/profile.js"></script>
  <script src="./assets/js/menu.js"></script>
  <script src="./assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>