<?php
    include "controllers/connection/config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "./components/head.php" ?>
    <title>Portfolio Landing Page</title>
    <link rel="stylesheet" href="assets/css/aboutUs.css">
</head>
<body>
<div id="loader">
    <video autoplay muted loop playsinline id="loader-video">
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


    <main class="l-main">
        <section class="home" id="home">
            <div class="home-container bd-grid">
                <h1 class="home-title"><span>ABOUT</span><br>US</h1>

                <div class="home-scroll">
                    <a href="#about" class="home-scroll-link"><i class='bx bx-up-arrow-alt' ></i>SCROLL DOWN</a>
                </div>

            </div>
        </section>
    
        <!-- Team Grid Section -->
        <div class="team-grid">
        <?php
        try {
            // Get team members from creators view
            $stmt = $connection->prepare("SELECT * FROM creators");
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                while ($creator = $result->fetch_assoc()) {
                    // Get creator data
                    $fullName = $creator['first_name'] . ' ' . $creator['last_name'];
                    $role = $creator['role'] ?? 'IT Programmer';
                    $age = $creator['age'];
                    $university = $creator['university'] ?? 'Fayoum International Technology University (FITU)';
                    $imagePath = $creator['image_path'];
                    $linkedinUrl = $creator['linkedin_url'] ?? '#';
                    $githubUrl = $creator['github_url'] ?? '#';
                    $instagramUrl = $creator['instagram_url'] ?? '#';
                    
                    // Generate alt text for image
                    $altText = strtolower(str_replace(' ', '_', $fullName));
                    ?>
                    <section class="about section" id="about">
                        <div class="about-container bd-grid">
                            <div class="about-img">
                                <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($altText) ?>" class="about-img">
                            </div>

                            <div>
                                <h2 class="about-subtitle"><?= htmlspecialchars($fullName) ?></h2>
                                <span class="about-profession"><?= htmlspecialchars($role) ?></span>
                                <p class="about-text"><?= htmlspecialchars($age) ?> years old <br><?= htmlspecialchars($university) ?></p>

                                <div class="about-social">
                                    <a href="<?= htmlspecialchars($linkedinUrl) ?>" class="about-social-icon"><i class='bx bxl-linkedin'></i></a>
                                    <a href="<?= htmlspecialchars($githubUrl) ?>" class="about-social-icon"><i class='bx bxl-github'></i></a>
                                    <a href="<?= htmlspecialchars($instagramUrl) ?>" class="about-social-icon"><i class='bx bxl-instagram'></i></a>
                                </div>
                            </div>   
                        </div>
                    </section>
                    <?php
                }
            } else {
                ?>
                <div class="no-creators">
                    <p>No team members found.</p>
                </div>
                <?php
            }
            $stmt->close();
        } catch (Exception $e) {
            ?>
            <div class="error-message">
                <p>Error loading team members: <?= $e->getMessage() ?></p>
            </div>
            <?php
        }
        ?>
        </div>
    </main>

    <?php include "components/foot.php" ?>

    <script src="./assets/js/loader.js"></script>
    <script src="./assets/js/scrollreveal.min.js"></script>
    <script src="./assets/js/dark.js"></script>
    <script src="assets/js/aboutUs.js"></script>
    <script src="./assets/js/loader.js"></script>
    <script defer src="assets/js/nav.js"></script>
</body>
</html>