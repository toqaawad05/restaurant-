<?php
include "controllers/connection/config.php";

// Get search query
$search_query = isset($_GET['query']) ? $_GET['query'] : '';

// Default sort order
$sort_order = isset($_GET['sort']) ? $_GET['sort'] : 'default';

// Prepare the SQL query based on search term and sort order
$sql = "CALL SearchProducts(?)";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $search_query);
$stmt->execute();
$products_result = $stmt->get_result();

// Store results in array for sorting
$products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[] = $row;
}

// Close the first statement before executing another query
$stmt->close();

// Get product details including ratings
if (!empty($products)) {
    $product_ids = array_column($products, 'product_id');
    $product_ids_str = implode(',', $product_ids);
    
    $details_sql = "SELECT p.*, 
        (SELECT AVG(rating) FROM reviews WHERE product_id = p.product_id) AS avg_rating,
        (SELECT COUNT(*) FROM reviews WHERE product_id = p.product_id) AS review_count
        FROM view_products p 
        WHERE p.product_id IN ($product_ids_str)";
    
    $details_result = $connection->query($details_sql);
    
    // Replace products array with detailed results
    $products = [];
    while ($row = $details_result->fetch_assoc()) {
        $products[] = $row;
    }
    
    // Sort products based on price
    if ($sort_order == 'price_low_high') {
        usort($products, function($a, $b) {
            return $a['price'] - $b['price'];
        });
    } elseif ($sort_order == 'price_high_low') {
        usort($products, function($a, $b) {
            return $b['price'] - $a['price'];
        });
    }
}

// Fetch categories for the filter menu
$catgory_query = "SELECT * FROM view_category";
$catgory_result = $connection->query($catgory_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="assets/css/menu.css">
    <?php include "./components/head.php" ?>
    <style>
        .search-header {
            text-align: center;
            margin: 20px 0;
        }
        
        .search-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0;
            padding: 0 20px;
        }
        
        .search-query {
            font-size: 1.2em;
            color: #ff9500;
        }
        
        .sort-controls {
            display: flex;
            gap: 10px;
        }
        
        .sort-controls select {
            padding: 8px 15px;
            border-radius: 20px;
            border: 1px solid #ddd;
            background-color: white;
            cursor: pointer;
        }
        
        .no-results {
            text-align: center;
            padding: 50px;
            font-size: 1.2em;
            color: #666;
        }
        
        body.dark .sort-controls select {
            background-color: #333;
            color: white;
            border-color: #555;
        }
    </style>
</head>
<body>
<div id="loader">
    <video autoplay loop muted playsinline id="loader-video">
      <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>
</div>

<nav id="CalledNav">
    <?php include "components/nav.php" ?>
</nav>

<section class="menu-section">
    <div class="container">
        <h2 class="section-title"><span>Search Results</span></h2>
        
        <div class="search-controls">
            <div class="search-query">
                <?php if (!empty($search_query)): ?>
                    Results for: <strong>"<?= htmlspecialchars($search_query) ?>"</strong>
                <?php else: ?>
                    All Products
                <?php endif; ?>
            </div>
            
            <div class="sort-controls">
                <input type="hidden" id="currentQuery" value="<?= htmlspecialchars($search_query) ?>">
                <select id="sortSelect">
                    <option value="default" <?= $sort_order == 'default' ? 'selected' : '' ?>>Default Sorting</option>
                    <option value="price_low_high" <?= $sort_order == 'price_low_high' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_high_low" <?= $sort_order == 'price_high_low' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>
            </div>
        </div>
        
        <?php 
        // Print categories for filtering
        echo '
        <div class="menu-tabs">
            <button class="tab-btn active" data-category="all">Everyone</button>';
        // Print categories
        if ($catgory_result->num_rows > 0) {
            while ($row = $catgory_result->fetch_assoc()) {
                $catName = htmlspecialchars($row['Caname']);
                echo "<button class='tab-btn' data-category='$catName'>$catName</button>";
            }
        }
        echo '</div>';
        ?>

        <div class="menu-items">
            <?php
            if (!empty($products)) {
                foreach ($products as $row) {
                    $product_id = $row['product_id'];
                    $product_name = $row['Pname'];
                    $product_description = $row['Pdescription'];
                    $price = $row['price'];
                    $last_price = $row['Last_price'];
                    $image_url = $row['image_url'];
                    $category_name = $row['category_name'];
            ?>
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
            } else {
                echo '<div class="no-results">No products found matching your search criteria.</div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Modal for product details -->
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
<script src="./assets/sweetalert2/sweetalert2.min.js"></script>

<script>
// Client-side sorting functionality
document.addEventListener('DOMContentLoaded', function() {
    const sortSelect = document.getElementById('sortSelect');
    const menuItems = document.querySelectorAll('.menu-item');
    const currentQuery = document.getElementById('currentQuery').value;
    
    // Update URL without reloading
    function updateUrlParams(sort) {
        const url = new URL(window.location);
        url.searchParams.set('sort', sort);
        window.history.pushState({}, '', url);
    }
    
    // Sort menu items based on price
    function sortItems(sortOrder) {
        // Convert NodeList to Array for sorting
        const itemsArray = Array.from(menuItems);
        const menuItemsContainer = document.querySelector('.menu-items');
        
        // Sort the array based on price
        itemsArray.sort((a, b) => {
            const priceA = parseFloat(a.querySelector('.curr_price').textContent);
            const priceB = parseFloat(b.querySelector('.curr_price').textContent);
            
            if (sortOrder === 'price_low_high') {
                return priceA - priceB;
            } else if (sortOrder === 'price_high_low') {
                return priceB - priceA;
            }
            
            // Default sorting (by original order)
            return 0;
        });
        
        // Clear the container
        menuItemsContainer.innerHTML = '';
        
        // Append sorted items back to the container
        itemsArray.forEach(item => {
            // Preserve the original opacity and transform for animation
            const originalOpacity = item.style.opacity;
            const originalTransform = item.style.transform;
            
            menuItemsContainer.appendChild(item);
            
            // Apply animation effect after sorting
            if (originalOpacity === '0') {
                // If item was not visible yet, keep it that way for scroll animation
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
            } else {
                // If item was already visible, keep it visible
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }
        });
        
        // Update URL parameters
        updateUrlParams(sortOrder);
    }
    
    // Add event listener to sort select
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            sortItems(this.value);
        });
    }
});
</script>
</body>
</html>