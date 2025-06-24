// Password visibility toggle
document.querySelectorAll(".toggle-password").forEach((toggle) => {
toggle.addEventListener("click", function () {
    const targetId = this.getAttribute("data-target");
    const passwordInput = document.querySelector(targetId);
    const icon = this.querySelector("i");

    if (passwordInput.type === "password") {
    passwordInput.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
    } else {
    passwordInput.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
    }
});
});

// Password strength meter
const passwordInput = document.getElementById("Npassword");
const confirmPasswordInput = document.getElementById("confirm_password");
const strengthBar = document.querySelector(".password-strength");
const matchIndicator = document.querySelector(".password-match-indicator");

if (passwordInput) {
passwordInput.addEventListener("input", function () {
    const password = this.value;

    if (!password) {
    strengthBar.style.width = "0%";
    strengthBar.style.backgroundColor = "#e9ecef";
    matchIndicator.textContent = "";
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

    strengthBar.style.width = strength + "%";

    if (strength < 40) {
    strengthBar.style.backgroundColor = "#dc3545"; // Red
    } else if (strength < 80) {
    strengthBar.style.backgroundColor = "#ffc107"; // Yellow
    } else {
    strengthBar.style.backgroundColor = "#28a745"; // Green
    }

    checkPasswordMatch();
    updatePasswordRequirements(password);
});
}

if (confirmPasswordInput) {
confirmPasswordInput.addEventListener("input", checkPasswordMatch);
}

function checkPasswordMatch() {
if (!passwordInput || !confirmPasswordInput) return;

const pass1 = passwordInput.value;
const pass2 = confirmPasswordInput.value;

if (!pass1 || !pass2) {
    matchIndicator.textContent = "";
    return;
}

if (pass1 === pass2) {
    matchIndicator.innerHTML =
    '<i class="fas fa-check text-success"></i> Passwords match';
    matchIndicator.style.color = "#28a745";
} else {
    matchIndicator.innerHTML =
    '<i class="fas fa-times text-danger"></i> Passwords do not match';
    matchIndicator.style.color = "#dc3545";
}
}

// Form validation and submission
const resetForm = document.getElementById("resetForm");
const resetBtn = document.getElementById("resetBtn");

if (resetForm) {
resetForm.addEventListener("submit", function (e) {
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
    alert("Passwords do not match!");
    return;
    }

    // Validate password complexity
    if (!isValidLength || !hasLower || !hasUpper || !hasNumber || !hasSpecial) {
    e.preventDefault();
    let errorMessage = "Password must meet all requirements:\n";
    if (!isValidLength) errorMessage += "• Be at least 8 characters long\n";
    if (!hasLower)
        errorMessage += "• Contain at least one lowercase letter\n";
    if (!hasUpper)
        errorMessage += "• Contain at least one uppercase letter\n";
    if (!hasNumber) errorMessage += "• Include at least one number\n";
    if (!hasSpecial)
        errorMessage += "• Include at least one special character\n";
    alert(errorMessage);
    return;
    }

    // Show loading state
    const spinner = resetBtn.querySelector(".spinner-border");
    spinner.style.display = "inline-block";
    resetBtn.disabled = true;
    resetBtn.innerHTML =
    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Resetting Password...';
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
items.forEach((item) => {
    const req = item.getAttribute("data-requirement");
    const successBadge = item.querySelector(".badge-success");
    const dangerBadge = item.querySelector(".badge-danger");

    let isValid = false;

    switch (req) {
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
