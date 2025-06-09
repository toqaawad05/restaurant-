
<?php
include "controllers/connection/config.php";

// Fetch categories
$catgory_query = "SELECT * FROM view_category";
$catgory_result3 = $connection->query($catgory_query);
if (!$catgory_result3) {
    die("Category query failed: " . $connection->error);
}

// Fetch products with prepared statement
$stmt = $connection->prepare("SELECT *, 
    (SELECT AVG(rating) FROM reviews WHERE product_id = p.product_id) AS avg_rating,
    (SELECT COUNT(*) FROM reviews WHERE product_id = p.product_id) AS review_count
    FROM view_products p");
if (!$stmt) {
    die("Prepare failed: (" . $connection->errno . ") " . $connection->error);
}
$stmt->execute();
$products_result = $stmt->get_result();

// Handle alerts
$alert = "";
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    unset($_SESSION['alert']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Menu</title>
    <link rel="stylesheet" href="assets/css/menu.css">
    <?php include "./components/head.php" ?>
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
    <nav id="CalledNav">
        <?php include "components/nav.php" ?>
    </nav>

    <?php if (!empty($alert)) : ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: '<?= addslashes($alert) ?>',
                    timer: 1500,
                    showConfirmButton: false
                });
                
            });
        </script>
    <?php endif; ?>

    <section class="menu-section">
        <div class="container">
            <!-- <h2 class="section-title"><span> Menu Restaurant DevTeam</span></h2> -->
            <h2 class="section-title"><span>Menu</span></h2>
            <p class="section-subtitle">Our innovative dishes with the finest ingredients</p>
            <?php 
            // بداية طباعة القائمة
            echo '
            <div class="menu-tabs">
                <button class="tab-btn active" data-category="all">Everyone</button>';
            // طباعة التصنيفات
            if ($catgory_result3->num_rows > 0) {
                while ($row = $catgory_result3->fetch_assoc()) {
                    $catName = htmlspecialchars($row['Caname']);
                    echo "<button class='tab-btn' data-category='$catName'>$catName</button>";
                }
            } else
                echo "<p>No categories found.</p>";
            echo ' </div>'
            ?>

            <div class="menu-items">
                <?php
                    if ($products_result->num_rows > 0) {
                        $counter=1;
                        while ($row = $products_result->fetch_assoc()) {  // fetch_assoc() to fetch each row as an associative array
                            $product_id = $row['product_id'];
                            $product_name = $row['Pname'];
                            $product_description = $row['Pdescription'];
                            $price = $row['price'];
                            $last_price = $row['Last_price'];
                            $image_url = $row['image_url'];
                            $category_name = $row['category_name'];
                ?>
                <!-- Item <?= $counter++ ?> -->
                <div class="menu-item" data-category="<?= htmlspecialchars($category_name) ?>">
                    <div class="item-image">
                        <img src="<?= htmlspecialchars($image_url) ?>" alt="<?= htmlspecialchars($product_name) ?>">
                        <div class="price">
                            <?php if ($last_price > $price) { ?>
                                <span class="curr_price"><?= $price ?> $</span>
                                <del class="last_price"><?= $last_price ?> $</del>
                            <?php } else { ?>
                                <span class="curr_price"><?= $price ?> $</span>
                            <?php } ?>
                        </div>
                        <form class="favoriteForm">
                            <input type="hidden" name="product_id" value="<?= $product_id ?>">
                            <button type="submit" class="fav-btn">
                                <i class="fa-regular fa-heart favIcon" class="favIcon"></i>
                            </button>
                        </form>
                    </div>
                    <div class="item-info">
                        <h3><?= htmlspecialchars($product_name) ?></h3>
                        <!-- New review summary -->
                        <div class="reviews-summary">
                            <i class="fa-solid fa-star"></i>
                            <span><?= round($row['avg_rating'] ?? 0, 1) ?></span>
                            <span>(<?= $row['review_count'] ?? 0 ?> reviews)</span>
                        </div>
                        <p style="display: none;"><?= htmlspecialchars($product_description) ?></p>
                        <form method="POST" action="controllers/menu/add_to_cart.php">
                            <input type="hidden" name="product_id" value="<?= $product_id ?>">
                            <button type="submit" class="cart_add">Add to cart</button>
                        </form>
                    </div>
                    
                </div>
                <?php
                    }
                } else
                    echo "No products found.";
                ?>
            </div>

        </div>
    </section>


<!-- Model -->
<div id="itemModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="modal-body">
            <img id="modal-img" src="" alt="">
            <div class="modal-details">
                <h3 id="modal-title"></h3>
                <p id="modal-desc"></p>
                <div class="modal-bottom">
                    <div class="modal-price" id="modal-price">
                        <span id="model_curr_price"></span>
                        <del id="model_last_price"></del>
                    </div>
                    <div class="modal-actions">
                        <form method="POST" action="controllers/menu/add_to_cart.php">
                            <input type="hidden" id="modal-product-id" name="product_id" value="">
                            <button type="submit" class="cart_add modal-btn">Order Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="reviews-container"> 
            <h4>Ratings & Reviews</h4> 
            <div class="reviews-carousel-container">
                <button class="review-nav prev-review"><i class="fas fa-chevron-left"></i></button>
                <div class="reviews-carousel"> 
                    <!-- Reviews loaded here via JavaScript --> 
                </div>
                <button class="review-nav next-review"><i class="fas fa-chevron-right"></i></button>
            </div>
            
            <?php if(isset($_SESSION['customer_id'])) { ?>
            <div class="add-review-form">
                <h4>Write a Review</h4>
                <div class="rating-stars">
                    <span>Rating: </span>
                    <div class="stars-container">
                        <i class="far fa-star star-rating" data-rating="1"></i>
                        <i class="far fa-star star-rating" data-rating="2"></i>
                        <i class="far fa-star star-rating" data-rating="3"></i>
                        <i class="far fa-star star-rating" data-rating="4"></i>
                        <i class="far fa-star star-rating" data-rating="5"></i>
                    </div>
                </div>
                <textarea id="review-comment" placeholder="Share your thoughts about this product..."></textarea>
                <input type="hidden" id="review-rating" value="0">
                <input type="hidden" id="review-product-id" value="">
                <button id="submit-review" class="review-btn">Submit Review</button>
            </div>
            <?php } else { ?>
            <div class="login-to-review">
                <p>Please <a href="index.php">sign in</a> to add a review</p>
            </div>
            <?php } ?>
        </div>
    </div>
</div>


    <?php include "components/foot.php" ?>
    <script src="./assets/js/loader.js"></script>
    <script src="assets/js/menu.js"></script>
    <script src="assets/js/nav.js"></script>
    <script src="./assets/js/dark.js"></script>
    <script src="./assets/js/anime.min.js"></script>
<!-- JavaScript to set product_id and submit the form -->
<script>
  function addToFavorites(productId) {
    // Set the hidden input value
    document.getElementById('modal-product-id').value = productId;
    
    // Submit the form
    document.getElementById('favoriteForm').submit();
  }
</script>
<script src="./assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>
