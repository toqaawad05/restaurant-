// Login/Registration Popup
const container = document.getElementById("sign_container");
const registerBtn = document.getElementById("register");
const loginBtn = document.getElementById("login");
const signInSection = document.getElementById("signInSection");
const popupSignContainer = document.getElementById("popupSignContainer");
const closePopup = document.getElementById("closeSignContainer");
const overlay = document.getElementById("overlay");

if (signInSection && popupSignContainer) {
    signInSection.addEventListener("click", (e) => {
        e.preventDefault();
        showPopup();
    });
}

const closePopupHandler = () => {
    hidePopup();
};

if (closePopup && overlay) {
    closePopup.addEventListener("click", closePopupHandler);
    overlay.addEventListener("click", closePopupHandler);
}

function showPopup() {
    popupSignContainer.style.display = "block";
    overlay.style.opacity = "1";
    setTimeout(() => {
        popupSignContainer.classList.add("show-popup");
    }, 10);
}

function hidePopup() {
    popupSignContainer.classList.remove("show-popup");
    setTimeout(() => {
        popupSignContainer.style.display = "none";
        overlay.style.opacity = "0";
    }, 500);
}

if (container && registerBtn && loginBtn) {
    registerBtn.addEventListener("click", () => {
        container.classList.add("active");
    });
    
    loginBtn.addEventListener("click", () => {
        container.classList.remove("active");
    });
}

// Forms
const loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function(event) {
        event.preventDefault();
        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const errorElement = this.querySelector(".error-message");
        
        if (!email || !password) {
            errorElement.textContent = "Please fill all fields.";
            return;
        }
        
        fetch("controllers/auth/sign.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: new URLSearchParams({ email, password }).toString()
        })
        .then(response => response.text())
        .then(data => {
            const trimmedResponse = data.trim();
            if (trimmedResponse === "success") {
                window.location.reload();
            } else {
                errorElement.textContent = trimmedResponse;
            }
        })
        .catch(error => {
            errorElement.textContent = "An error occurred. Please try again.";
            console.error("Fetch Error:", error);
        });
    });
}

const registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        const errorElement = this.querySelector(".error-message");
        
        if (!data.first_name || !data.last_name || !data.email || 
            !data.password || !data.confirm_password) {
            errorElement.textContent = "Please fill all fields.";
            return;
        }
        
        const url = "controllers/auth/register.php";
        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: new URLSearchParams(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                window.location.reload();
            } else {
                errorElement.textContent = data.message;
            }
        })
        .catch(error => {
            errorElement.textContent = "An error occurred. Please try again.";
            console.error("Fetch Error:", error);
        });
    });
}


// Password visibility toggle
document.querySelectorAll(".toggle-password").forEach((toggle) => {
toggle.addEventListener("click", function () {
    const passwordInput = this.previousElementSibling;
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
const passwordInput = document.querySelector('[name="password"]');
const confirmPasswordInput = document.querySelector(
'[name="confirm_password"]'
);
const strengthBar = document.querySelector(".password-strength");
const matchIndicator = document.querySelector(".password-match-indicator");

function validatePassword(password) {
return {
    length: password.length >= 8,
    lowercase: /[a-z]/.test(password),
    uppercase: /[A-Z]/.test(password),
    number: /\d/.test(password),
    special: /[^A-Za-z0-9]/.test(password),
};
}

function updatePasswordStrength(password) {
if (!password) {
    strengthBar.style.width = "100%";
    strengthBar.style.backgroundColor = "#e9ecef"; // لون افتراضي
    return;
}

const checks = validatePassword(password);
let strength = 0;
if (checks.length) strength += 20;
if (checks.lowercase) strength += 20;
if (checks.uppercase) strength += 20;
if (checks.number) strength += 20;
if (checks.special) strength += 20;

strengthBar.style.width = strength + "%";
if (strength < 40) {
    strengthBar.style.backgroundColor = "#dc3545"; // أحمر (ضعيف)
} else if (strength < 80) {
    strengthBar.style.backgroundColor = "#ffc107"; // أصفر (متوسط)
} else {
    strengthBar.style.backgroundColor = "#28a745"; // أخضر (قوي)
}
}

function updatePasswordRequirements(password) {
const requirementsList = document.getElementById("password-requirements");
const items = requirementsList.querySelectorAll("li");

items.forEach((item) => {
    const req = item.getAttribute("data-requirement");
    const successBadge = item.querySelector(".badge-success");
    const dangerBadge = item.querySelector(".badge-danger");

    if (password.length > 0) {
    successBadge.style.display = validatePassword(password)[req]
        ? "inline-block"
        : "none";
    dangerBadge.style.display = validatePassword(password)[req]
        ? "none"
        : "inline-block";
    } else {
    successBadge.style.display = "none";
    dangerBadge.style.display = "none";
    }
});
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

// Event listeners
if (passwordInput) {
passwordInput.addEventListener("input", function () {
    const password = this.value;
    updatePasswordStrength(password);
    updatePasswordRequirements(password);
    checkPasswordMatch();
});
}

if (confirmPasswordInput) {
confirmPasswordInput.addEventListener("input", checkPasswordMatch);
}

// Form validation
document
.getElementById("registerForm")
.addEventListener("submit", function (e) {
    const password = passwordInput.value.trim();
    const confirmPassword = confirmPasswordInput.value.trim();

    const checks = validatePassword(password);

    // Check password match
    if (password !== confirmPassword) {
    e.preventDefault();
    document.querySelector(".error-message").textContent =
        "Passwords do not match!";
    return;
    }

    // Validate password complexity
    if (!Object.values(checks).every(Boolean)) {
    e.preventDefault();
    let errorMessage = "Password must meet all requirements:\n";
    if (!checks.length) errorMessage += "• Be at least 8 characters long\n";
    if (!checks.lowercase)
        errorMessage += "• Contain at least one lowercase letter\n";
    if (!checks.uppercase)
        errorMessage += "• Contain at least one uppercase letter\n";
    if (!checks.number) errorMessage += "• Include at least one number\n";
    if (!checks.special)
        errorMessage += "• Include at least one special character\n";

    alert(errorMessage);
    return;
    }

    // Clear error message if passed
    document.querySelector(".error-message").textContent = "";
});
