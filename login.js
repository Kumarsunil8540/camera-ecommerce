// Login Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Update current year in footer
    const currentYear = document.getElementById('currentYear');
    if (currentYear) {
        currentYear.textContent = new Date().getFullYear();
    }
    
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle eye icon
            const eyeIcon = this.querySelector('i');
            if (type === 'password') {
                eyeIcon.className = 'fas fa-eye';
                this.title = 'Show password';
            } else {
                eyeIcon.className = 'fas fa-eye-slash';
                this.title = 'Hide password';
            }
        });
    }
    
    // Form validation and submission
    const loginForm = document.querySelector('.login-form');
    const loginBtn = document.getElementById('loginBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            
            // Basic validation
            if (!email || !password) {
                showError('Please fill in all fields');
                return;
            }
            
            if (!isValidEmail(email)) {
                showError('Please enter a valid email address');
                return;
            }
            
            if (password.length < 8) {
                showError('Password must be at least 8 characters');
                return;
            }
            
            // Show loading state
            if (loginBtn) {
                loginBtn.classList.add('loading');
            }
            
            if (loadingOverlay) {
                loadingOverlay.classList.add('active');
            }
            
            // Simulate network delay for demo
            setTimeout(() => {
                // In real app, this would be an AJAX call
                // For now, submit the form
                this.submit();
            }, 1500);
        });
    }
    
    // Email validation helper
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Show error message
    function showError(message) {
        // Remove any existing error message
        const existingError = document.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        
        // Create error message element
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-circle"></i>
            <span>${message}</span>
        `;
        
        // Insert after login subtitle or before first input
        const loginSubtitle = document.querySelector('.login-subtitle');
        if (loginSubtitle) {
            loginSubtitle.parentNode.insertBefore(errorDiv, loginSubtitle.nextSibling);
        } else {
            const loginTitle = document.querySelector('.login-title');
            if (loginTitle) {
                loginTitle.parentNode.insertBefore(errorDiv, loginTitle.nextSibling);
            }
        }
        
        // Scroll to error
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Remove error after 5 seconds
        setTimeout(() => {
            if (errorDiv.parentNode) {
                errorDiv.style.opacity = '0';
                errorDiv.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    if (errorDiv.parentNode) {
                        errorDiv.parentNode.removeChild(errorDiv);
                    }
                }, 300);
            }
        }, 5000);
    }
    

    
    
    
    document.head.appendChild(style);

    
    // Show success message
    function showSuccess(message) {
        // Remove any existing success message
        const existingSuccess = document.querySelector('.success-message');
        if (existingSuccess) {
            existingSuccess.remove();
        }
        
        // Create success message element
        const successDiv = document.createElement('div');
        successDiv.className = 'success-message';
        successDiv.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <span>${message}</span>
        `;
        
        // Insert after login subtitle or before first input
        const loginSubtitle = document.querySelector('.login-subtitle');
        if (loginSubtitle) {
            loginSubtitle.parentNode.insertBefore(successDiv, loginSubtitle.nextSibling);
        }
        
        // Remove after 3 seconds
        setTimeout(() => {
            if (successDiv.parentNode) {
                successDiv.style.opacity = '0';
                successDiv.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    if (successDiv.parentNode) {
                        successDiv.parentNode.removeChild(successDiv);
                    }
                }, 300);
            }
        }, 3000);
    }
    
    // Input focus effects
    const inputs = document.querySelectorAll('.login-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
    
    // Add focused class style
    const focusStyle = document.createElement('style');
    focusStyle.textContent = `
        .input-wrapper.focused .login-input {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .input-wrapper.focused .input-icon {
            color: #4f46e5;
        }
    `;
    document.head.appendChild(focusStyle);
    
    // Auto-focus on email field
    const emailField = document.getElementById('email');
    if (emailField) {
        setTimeout(() => {
            emailField.focus();
        }, 300);
    }
    
    // Handle browser autofill
    setTimeout(() => {
        if (emailField.value) {
            emailField.parentElement.classList.add('filled');
        }
        if (passwordInput.value) {
            passwordInput.parentElement.classList.add('filled');
        }
    }, 100);
});