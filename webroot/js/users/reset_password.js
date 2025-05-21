document.addEventListener('DOMContentLoaded', function() {
    // Get reference to the password field
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('confirmPassword');
    const registerButton = document.getElementById('registerButton');

    // Check password strength once at initialization (if there's a value)
    if (passwordField && passwordField.value) {
        checkPasswordStrength(passwordField.value);
    }

    // Add input event listener (not depending on HTML's oninput attribute)
    if (passwordField) {
        passwordField.addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });
    }

    // Add click event for the register button
    if (registerButton) {
        registerButton.addEventListener('click', function(e) {
            if (validateForm()) {
                // Execute reCAPTCHA validation
                grecaptcha.ready(function() {
                    grecaptcha.execute('6Ld1vBorAAAAAEvpOtccOkYWgCogTY8LhwDyM_jW', {action: 'register'}).then(function(token) {
                        // Set token value in the form
                        document.getElementById('g-recaptcha-response').value = token;

                        // Submit the form
                        document.getElementById('registerForm').submit();
                    });
                });
            }
        });
    }
});

function validateForm() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const nameField = document.getElementById('name');
    const emailField = document.getElementById('email');

    // Clear previous error messages
    clearErrorMessages();

    let isValid = true;

    // Check name field
    if (nameField && !nameField.value.trim()) {
        showError(nameField, 'Please enter your name');
        isValid = false;
    }

    // Check email field
    if (emailField && !emailField.value.trim()) {
        showError(emailField, 'Please enter your email address');
        isValid = false;
    } else if (emailField && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value.trim())) {
        showError(emailField, 'Please enter a valid email address');
        isValid = false;
    }

    // Check password strength
    const strengthScore = calculatePasswordStrength(password);
    if (strengthScore < 6) {
        showError(document.getElementById('password'), 'Password is too weak. Please follow the password requirements');
        isValid = false;
    }

    // Check if passwords match
    if (password !== confirmPassword) {
        showError(document.getElementById('confirmPassword'), 'Passwords do not match');
        isValid = false;
    }

    return isValid;
}

function showError(field, message) {
    // Check if error message already exists
    let errorDiv = field.nextElementSibling.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('error-message')) {
        // Create error message element
        errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        field.parentNode.appendChild(errorDiv);
    }

    // Display error message
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';

    // Add error style to input field
    field.style.borderColor = '#d93025';
}

function clearErrorMessages() {
    // Remove all error messages and styles
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(function(errorMsg) {
        errorMsg.style.display = 'none';
    });

    // Reset input field styles
    const formInputs = document.querySelectorAll('.form-control');
    formInputs.forEach(function(input) {
        input.style.borderColor = '#dadce0';
    });
}

function togglePassword(inputId, el) {
    const input = document.getElementById(inputId);
    const icon = el.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
}

function checkPasswordStrength(password) {
    // Update password rule indicators
    updatePasswordRules(password);

    // Calculate password strength
    let strength = calculatePasswordStrength(password);

    // Update strength meter
    updateStrengthMeter(strength);
}

function updatePasswordRules(password) {
    // Check different password rules
    const hasMinLength = password.length >= 8;
    const hasUppercase = /[A-Z]/.test(password);
    const hasLowercase = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);

    // Update visual indicator for each rule
    updateRuleIndicator('rule-length', hasMinLength);
    updateRuleIndicator('rule-uppercase', hasUppercase);
    updateRuleIndicator('rule-lowercase', hasLowercase);
    updateRuleIndicator('rule-number', hasNumber);
    updateRuleIndicator('rule-special', hasSpecial);
}

function updateRuleIndicator(ruleId, isValid) {
    const ruleElement = document.getElementById(ruleId);
    const iconElement = ruleElement.querySelector('.rule-icon i');

    if (isValid) {
        ruleElement.classList.add('rule-valid');
        ruleElement.classList.remove('rule-invalid');
        iconElement.classList.remove('fa-circle');
        iconElement.classList.add('fa-check-circle');
    } else {
        ruleElement.classList.add('rule-invalid');
        ruleElement.classList.remove('rule-valid');
        iconElement.classList.remove('fa-check-circle');
        iconElement.classList.add('fa-circle');
    }
}

function calculatePasswordStrength(password) {
    if (!password) return 0;

    let score = 0;

    // Password length
    if (password.length >= 8) score += 1;
    if (password.length >= 12) score += 1;
    if (password.length >= 16) score += 1;

    // Character type diversity
    if (/[A-Z]/.test(password)) score += 1;
    if (/[a-z]/.test(password)) score += 1;
    if (/[0-9]/.test(password)) score += 1;
    if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) score += 1;

    // Check mixture level
    const hasVariety = (/[A-Z]/.test(password) && /[a-z]/.test(password) &&
                      /[0-9]/.test(password) && /[!@#$%^&*(),.?":{}|<>]/.test(password));
    if (hasVariety) score += 2;

    // Check for sequential numbers or letters
    const hasSequential = /(012|123|234|345|456|567|678|789|abc|bcd|cde|def|efg|fgh|ghi|hij|ijk|jkl|klm|lmn|mno|nop|opq|pqr|qrs|rst|stu|tuv|uvw|vwx|wxy|xyz)/i.test(password);
    if (!hasSequential) score += 1;

    // Calculate final strength (0-10)
    return Math.min(10, score);
}

function updateStrengthMeter(strength) {
    const meterFill = document.getElementById('strength-meter-fill');
    const strengthText = document.getElementById('password-strength-text');

    // Remove all previous classes
    meterFill.classList.remove('strength-weak', 'strength-medium', 'strength-strong', 'strength-hard');

    // Set width and style based on strength
    if (strength === 0) {
        meterFill.style.width = '0';
        strengthText.textContent = '';
    } else if (strength < 4) {
        meterFill.classList.add('strength-weak');
        strengthText.textContent = 'Weak';
        strengthText.style.color = '#ff4d4d';
    } else if (strength < 6) {
        meterFill.classList.add('strength-medium');
        strengthText.textContent = 'Medium';
        strengthText.style.color = '#ffa64d';
    } else if (strength < 8) {
        meterFill.classList.add('strength-strong');
        strengthText.textContent = 'Strong';
        strengthText.style.color = '#2ecc71';
    } else {
        meterFill.classList.add('strength-hard');
        strengthText.textContent = 'Hard';
        strengthText.style.color = '#27ae60';
    }
} 