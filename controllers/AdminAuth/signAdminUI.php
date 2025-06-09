<?php
include "../connection/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal | Secure Login</title>
  <link rel="stylesheet" href="../../assets/fontawesome-free-6.7.2-web/css/all.min.css">
  <link rel="stylesheet" href="../../assets/AdminCss/Adminsign.css">
</head>
<body>
  <div class="login-container">
    <form id="loginForm" class="login-form" method="post" onsubmit="loginUser(event)">
      <div class="login-header">
        <h2>Admin Dashboard</h2>
        <p>Secure access to management panel</p>
      </div>
      
      <div class="input-group">
        <label for="email">Work Email</label>
        <i class="fas fa-envelope input-icon"></i>
        <input type="email" id="inputEmail5" name="email" placeholder="name@company.com" required>
      </div>
      
      <div class="input-group">
        <label for="password">Password</label>
        <i class="fas fa-lock input-icon"></i>
        <input type="password" id="inputPassword5" name="password" placeholder="••••••••" required>
      </div>
      
      <!-- Error message display -->
      <div id="error-message" class="error-message" style="display: none; color: #dc3545; margin-bottom: 15px; text-align: center;"></div>

      <button type="submit" class="btn">
        <i class="fas fa-sign-in-alt"></i>
        Continue to Dashboard
      </button>
      
      <div class="additional-links">
        <!-- <a href="#forgot-password">Forgot password?</a>
        <span style="color: #94a3b8"> | </span> -->
        <a href="#contact-support">Contact Support</a>
      </div>
    </form>
  </div>

  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script> -->
    <script src="../../assets/AdminJs/signUI.js"></script>
</body>
</html>