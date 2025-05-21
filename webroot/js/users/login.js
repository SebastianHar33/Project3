function togglePassword(el) {
    const input = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function validateForm() {
    let isValid = true;
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const emailLabel = document.getElementById('emailLabel');
    const passwordLabel = document.getElementById('passwordLabel');
    
    // Reset all error states
    email.classList.remove('has-error');
    password.classList.remove('has-error');
    emailLabel.classList.remove('has-error');
    passwordLabel.classList.remove('has-error');
    emailError.style.display = 'none';
    passwordError.style.display = 'none';
    
    // Validate email
    if (!email.value.trim()) {
        email.classList.add('has-error');
        emailLabel.classList.add('has-error');
        emailError.textContent = 'Please enter your email address';
        emailError.style.display = 'block';
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        email.classList.add('has-error');
        emailLabel.classList.add('has-error');
        emailError.textContent = 'Please enter a valid email address';
        emailError.style.display = 'block';
        isValid = false;
    }
    
    // Validate password
    if (!password.value.trim()) {
        password.classList.add('has-error');
        passwordLabel.classList.add('has-error');
        passwordError.style.display = 'block';
        isValid = false;
    }
    
    if (isValid) {
        document.getElementById('loginForm').submit();
    }
}

// Add 'Enter' key submit functionality
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const inputs = form.querySelectorAll('input');
    
    inputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                validateForm();
            }
        });
    });
}); 