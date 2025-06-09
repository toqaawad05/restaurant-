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
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .reset-password-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 5px;
        }
        .toggle-password {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            color: #6c757d;
        }
        .toggle-password:hover {
            color: #0d6efd;
        }
        .password-input-container {
            position: relative;
        }
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 5px;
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

        .badge-success , .badge-danger {
            color: white;
            padding: 2px;
        }

        ul {
            padding-left: 5px !important;
        }

        ul li {
            padding-bottom: 10px;
            list-style-type: none;
        }
    </style>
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
    
    <script>
        // Password visibility toggle
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordInput = document.querySelector(targetId);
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
        const passwordInput = document.getElementById('Npassword');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const strengthBar = document.querySelector('.password-strength');
        const matchIndicator = document.querySelector('.password-match-indicator');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function () {
                const password = this.value;

                if (!password) {
                    strengthBar.style.width = '0%';
                    strengthBar.style.backgroundColor = '#e9ecef';
                    matchIndicator.textContent = '';
                    updatePasswordRequirements(password);
                    return;
                }

                const hasLower = /[a-z]/.test(password);
                const hasUpper = /[A-Z]/.test(password);
                const hasNumber = /\d/.test(password);
                const hasSpecial = /[^A-Za-z0-9]/.test(password);
                const isValidLength = password.length >= 8;

                let strength = 0;
                if (isValidLength) strength += 20;
                if (hasLower) strength += 20;
                if (hasUpper) strength += 20;
                if (hasNumber) strength += 20;
                if (hasSpecial) strength += 20;

                strengthBar.style.width = strength + '%';

                if (strength < 40) {
                    strengthBar.style.backgroundColor = '#dc3545'; // Red
                } else if (strength < 80) {
                    strengthBar.style.backgroundColor = '#ffc107'; // Yellow
                } else {
                    strengthBar.style.backgroundColor = '#28a745'; // Green
                }

                checkPasswordMatch();
                updatePasswordRequirements(password);
            });
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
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
        
        // Form validation and submission
        const resetForm = document.getElementById('resetForm');
        const resetBtn = document.getElementById('resetBtn');
        
        if (resetForm) {
            resetForm.addEventListener('submit', function (e) {
                const password = passwordInput.value.trim();
                const confirmPassword = confirmPasswordInput.value.trim();
                const hasLower = /[a-z]/.test(password);
                const hasUpper = /[A-Z]/.test(password);
                const hasNumber = /\d/.test(password);
                const hasSpecial = /[^A-Za-z0-9]/.test(password);
                const isValidLength = password.length >= 8;

                // Check password match
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return;
                }

                // Validate password complexity
                if (!isValidLength || !hasLower || !hasUpper || !hasNumber || !hasSpecial) {
                    e.preventDefault();
                    let errorMessage = 'Password must meet all requirements:\n';
                    if (!isValidLength) errorMessage += '• Be at least 8 characters long\n';
                    if (!hasLower) errorMessage += '• Contain at least one lowercase letter\n';
                    if (!hasUpper) errorMessage += '• Contain at least one uppercase letter\n';
                    if (!hasNumber) errorMessage += '• Include at least one number\n';
                    if (!hasSpecial) errorMessage += '• Include at least one special character\n';
                    alert(errorMessage);
                    return;
                }

                // Show loading state
                const spinner = resetBtn.querySelector('.spinner-border');
                spinner.style.display = 'inline-block';
                resetBtn.disabled = true;
                resetBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Resetting Password...';
            });
        }

        function updatePasswordRequirements(password) {
            const requirementsList = document.getElementById("password-requirements");
            const items = requirementsList.querySelectorAll("li");

            // Check requirements
            const meetsLength = password.length >= 8;
            const hasLowercase = /[a-z]/.test(password);
            const hasUppercase = /[A-Z]/.test(password);
            const hasNumber = /\d/.test(password);
            const hasSpecial = /[^A-Za-z0-9]/.test(password);

            // Update each requirement
            items.forEach(item => {
                const req = item.getAttribute("data-requirement");
                const successBadge = item.querySelector(".badge-success");
                const dangerBadge = item.querySelector(".badge-danger");

                let isValid = false;
                
                switch(req) {
                    case "length":
                        isValid = meetsLength;
                        break;
                    case "lowercase":
                        isValid = hasLowercase;
                        break;
                    case "uppercase":
                        isValid = hasUppercase;
                        break;
                    case "number":
                        isValid = hasNumber;
                        break;
                    case "special":
                        isValid = hasSpecial;
                        break;
                }

                if (password.length > 0) {
                    successBadge.style.display = isValid ? "inline-block" : "none";
                    dangerBadge.style.display = isValid ? "none" : "inline-block";
                } else {
                    successBadge.style.display = "none";
                    dangerBadge.style.display = "none";
                }
            });
        }
    </script>
</body>
</html>