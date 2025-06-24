<?php
require_once 'controllers/connection/config.php';

$token = $_GET["token"] ?? '';

if (empty($token)) {
    header("Location: forgot-password.php");
    exit;
}

$token_hash = hash("sha256", $token);

$stmt = $connection->prepare("SELECT *, reset_token_expires_at AS expiry_time FROM Customer WHERE reset_token_hash = ?");
$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check if token is valid and not expired
$now = date("Y-m-d H:i:s");
$valid_token = ($user !== null && $user['expiry_time'] > $now);


?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - Restaurant</title>
    <?php include './components/head.php'; ?>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="assets/css/restPass.css">
</head>
<body>
    <?php include 'components/nav.php'; ?>
    
    <div class="container reset-password-container">
        <h2 class="text-center mb-4">Reset Password</h2>
        
        <?php if (isset($_SESSION['alert'])): ?>
            <div class="alert <?= isset($_SESSION['message_type']) ? ($_SESSION['message_type'] === 'success' ? 'alert-success' : 'alert-danger') : 'alert-info' ?>">
                <?= htmlspecialchars($_SESSION['alert']) ?>
                <?php 
                unset($_SESSION['alert']); 
                unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$valid_token): ?>
            <div class="alert alert-danger">
                <h5>Invalid or Expired Reset Link</h5>
                <p>This password reset link is either invalid or has expired. Reset links are only valid for 30 minutes after being requested.</p>
                <p>Please request a new password reset link to continue.</p>
            </div>
            <div class="text-center mt-3">
                <a href="forgot-password.php" class="btn btn-primary">Request New Reset Link</a>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <h5>Reset Your Password</h5>
                <p class="mb-0">Please enter your new password below. Make sure it meets all the security requirements.</p>
            </div>
            
            <form action="controllers/auth/update-password.php" method="POST" id="resetForm">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                
                <div class="mb-3">
                    <label for="Npassword" class="form-label">New Password</label>
                    <div class="password-input-container">
                        <input type="password" class="form-control" id="Npassword" name="Npassword" required>
                        <span class="toggle-password" data-target="#Npassword">
                            <i class="fa fa-eye"></i>
                        </span>
                    </div>
                    <div class="password-strength"></div>
                    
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
                </div>
                
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <div class="password-input-container">
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        <span class="toggle-password" data-target="#confirm_password">
                            <i class="fa fa-eye"></i>
                        </span>
                    </div>
                    <div class="password-match-indicator"></div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100" id="resetBtn">
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" style="display: none;"></span>
                    Reset Password
                </button>
            </form>
        <?php endif; ?>
        
        <div class="text-center mt-3">
            <a href="index.php">Back to Home</a> | 
            <a href="login.php">Login</a>
        </div>
    </div>
    
    <?php include 'components/foot.php'; ?>
    <script src="./assets/js/restPass.js"></script>
    
    
</body>
</html>