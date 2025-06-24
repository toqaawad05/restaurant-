<?php
require_once './controllers/connection/config.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - Restaurant</title>
    <?php include "./components/head.php" ?>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .forgot-password-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 5px;
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav id="CalledNav"><?php include "components/nav.php" ?></nav>
    
    <div class="container forgot-password-container">
        <h2 class="text-center mb-4">Forgot Password</h2>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($_SESSION['message']) ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
        
        <p class="text-center mb-4">Enter your email address and we'll send you a link to reset your password.</p>
        
        <form action="controllers/auth/send-reset.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        </form>
        
        <div class="text-center mt-3">
            <a href="index.php">Back to Home</a>
        </div>
    </div>
    
    <?php include 'components/foot.php'; ?>
</body>
</html>