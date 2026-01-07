<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare error: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $email, $pass);

    if (!$stmt->execute()) {
        die("Execute error: " . $stmt->error);
    }

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --cyan: #00BCD4;
            --cyan-light: #4DD0E1;
            --cyan-dark: #00838F;
            --black: #212121;
            --white: #FFFFFF;
            --gray-light: #F5F5F5;
            --success: #28a745;
        }
        
        body {
            background: linear-gradient(135deg, var(--black) 0%, var(--cyan-dark) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.5s ease-out;
        }
        
        .register-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 30px 20px;
            text-align: center;
        }
        
        .register-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }
        
        .register-header p {
            margin: 10px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .register-body {
            padding: 30px;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
            margin-bottom: 15px;
        }
        
        .form-control:focus {
            border-color: var(--cyan);
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }
        
        .input-group-text {
            background-color: var(--cyan);
            border: none;
            color: var(--white);
            border-radius: 8px 0 0 8px;
            width: 45px;
            justify-content: center;
        }
        
        .btn-register {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            border: none;
            color: var(--white);
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            margin-top: 15px;
        }
        
        .btn-register:hover {
            background: linear-gradient(to right, var(--cyan-dark), var(--cyan));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.4);
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--cyan);
            cursor: pointer;
            z-index: 10;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 20px;
        }
        
        .register-footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        
        .register-footer a {
            color: var(--cyan);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .register-footer a:hover {
            color: var(--cyan-dark);
            text-decoration: underline;
        }
        
        .brand-logo {
            font-size: 36px;
            margin-bottom: 10px;
            color: var(--white);
        }
        
        .password-strength {
            height: 5px;
            border-radius: 3px;
            margin-top: 5px;
            transition: all 0.3s;
        }
        
        .strength-weak {
            width: 33%;
            background-color: #dc3545;
        }
        
        .strength-medium {
            width: 66%;
            background-color: #ffc107;
        }
        
        .strength-strong {
            width: 100%;
            background-color: var(--success);
        }
        
        .strength-text {
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        
        .requirements {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .requirement-met {
            color: var(--success);
        }
        
        .requirement-not-met {
            color: #dc3545;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .success-pulse {
            animation: successPulse 0.5s ease-in-out;
        }
        
        /* Responsive adjustments */
        @media (max-width: 576px) {
            .register-container {
                border-radius: 10px;
            }
            
            .register-body {
                padding: 20px;
            }
            
            body {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="brand-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Create Account</h2>
            <p>Join our community today</p>
        </div>
        
        <div class="register-body">
        <form id="registerForm" method="POST" action="register.php">

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text"      
                               name="name" 
                               class="form-control" 
                               placeholder="Full Name" 
                               required
                               id="nameInput"
                               autocomplete="name">
                    </div>
                    <div class="form-text text-muted small">Enter your full name</div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               placeholder="Email address" 
                               required
                               id="emailInput"
                               autocomplete="email">
                    </div>
                    <div class="form-text text-muted small">We'll never share your email</div>
                </div>
                
                <div class="mb-3 form-group">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" 
                               name="password" 
                               class="form-control" 
                               placeholder="Password" 
                               required
                               id="passwordInput"
                               autocomplete="new-password">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <div class="password-strength" id="passwordStrength"></div>
                    <span class="strength-text" id="strengthText"></span>
                    
                    <div class="requirements mt-2">
                        <div id="lengthReq" class="requirement-not-met">
                            <i class="fas fa-circle"></i> At least 8 characters
                        </div>
                        <div id="uppercaseReq" class="requirement-not-met">
                            <i class="fas fa-circle"></i> At least one uppercase letter
                        </div>
                        <div id="lowercaseReq" class="requirement-not-met">
                            <i class="fas fa-circle"></i> At least one lowercase letter
                        </div>
                        <div id="numberReq" class="requirement-not-met">
                            <i class="fas fa-circle"></i> At least one number
                        </div>
                    </div>
                </div>
                
                <div class="mb-3 form-group">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" 
                               class="form-control" 
                               placeholder="Confirm Password" 
                               required
                               id="confirmPasswordInput"
                               autocomplete="new-password">
                        <button type="button" class="password-toggle" id="toggleConfirmPassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-text text-muted" id="confirmPasswordMessage"></div>
                </div>
                
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                    <label class="form-check-label small" for="termsCheck">
                        I agree to the <a href="#" style="color: var(--cyan);">Terms of Service</a> and <a href="#" style="color: var(--cyan);">Privacy Policy</a>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-register" id="registerButton">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
                
                <div class="login-link">
                    <p>Already have an account? <a href="login.php" style="color: var(--cyan);">Sign in here</a></p>
                </div>
            </form>
        </div>
        
        <div class="register-footer">
            <p class="small">&copy; <?php echo date('Y'); ?> All rights reserved</p>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const togglePassword = document.getElementById('togglePassword');
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const passwordInput = document.getElementById('passwordInput');
            const confirmPasswordInput = document.getElementById('confirmPasswordInput');
            const registerForm = document.getElementById('registerForm');
            const nameInput = document.getElementById('nameInput');
            const emailInput = document.getElementById('emailInput');
            const registerButton = document.getElementById('registerButton');
            const passwordStrength = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('strengthText');
            const confirmPasswordMessage = document.getElementById('confirmPasswordMessage');
            const termsCheck = document.getElementById('termsCheck');
            
            // Password requirements elements
            const lengthReq = document.getElementById('lengthReq');
            const uppercaseReq = document.getElementById('uppercaseReq');
            const lowercaseReq = document.getElementById('lowercaseReq');
            const numberReq = document.getElementById('numberReq');
            
            // Password visibility toggle
            togglePassword.addEventListener('click', function() {
                togglePasswordVisibility(passwordInput, this);
            });
            
            toggleConfirmPassword.addEventListener('click', function() {
                togglePasswordVisibility(confirmPasswordInput, this);
            });
            
            function togglePasswordVisibility(inputElement, toggleButton) {
                const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
                inputElement.setAttribute('type', type);
                
                // Toggle eye icon
                const icon = toggleButton.querySelector('i');
                if (type === 'text') {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
            
            // Password strength checker
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                checkPasswordStrength(password);
                validatePasswordRequirements(password);
                checkPasswordMatch();
            });
            
            // Confirm password checker
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
            
            function checkPasswordStrength(password) {
                let strength = 0;
                
                // Length check
                if (password.length >= 8) strength += 1;
                
                // Uppercase check
                if (/[A-Z]/.test(password)) strength += 1;
                
                // Lowercase check
                if (/[a-z]/.test(password)) strength += 1;
                
                // Number check
                if (/[0-9]/.test(password)) strength += 1;
                
                // Special character check
                if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                
                // Update UI
                passwordStrength.className = 'password-strength';
                
                if (password.length === 0) {
                    passwordStrength.style.width = '0%';
                    passwordStrength.style.backgroundColor = 'transparent';
                    strengthText.textContent = '';
                } else if (strength <= 2) {
                    passwordStrength.classList.add('strength-weak');
                    strengthText.textContent = 'Weak';
                    strengthText.style.color = '#dc3545';
                } else if (strength <= 4) {
                    passwordStrength.classList.add('strength-medium');
                    strengthText.textContent = 'Medium';
                    strengthText.style.color = '#ffc107';
                } else {
                    passwordStrength.classList.add('strength-strong');
                    strengthText.textContent = 'Strong';
                    strengthText.style.color = '#28a745';
                }
            }
            
            function validatePasswordRequirements(password) {
                // Length requirement
                if (password.length >= 8) {
                    lengthReq.classList.remove('requirement-not-met');
                    lengthReq.classList.add('requirement-met');
                    lengthReq.querySelector('i').className = 'fas fa-check-circle';
                } else {
                    lengthReq.classList.remove('requirement-met');
                    lengthReq.classList.add('requirement-not-met');
                    lengthReq.querySelector('i').className = 'fas fa-circle';
                }
                
                // Uppercase requirement
                if (/[A-Z]/.test(password)) {
                    uppercaseReq.classList.remove('requirement-not-met');
                    uppercaseReq.classList.add('requirement-met');
                    uppercaseReq.querySelector('i').className = 'fas fa-check-circle';
                } else {
                    uppercaseReq.classList.remove('requirement-met');
                    uppercaseReq.classList.add('requirement-not-met');
                    uppercaseReq.querySelector('i').className = 'fas fa-circle';
                }
                
                // Lowercase requirement
                if (/[a-z]/.test(password)) {
                    lowercaseReq.classList.remove('requirement-not-met');
                    lowercaseReq.classList.add('requirement-met');
                    lowercaseReq.querySelector('i').className = 'fas fa-check-circle';
                } else {
                    lowercaseReq.classList.remove('requirement-met');
                    lowercaseReq.classList.add('requirement-not-met');
                    lowercaseReq.querySelector('i').className = 'fas fa-circle';
                }
                
                // Number requirement
                if (/[0-9]/.test(password)) {
                    numberReq.classList.remove('requirement-not-met');
                    numberReq.classList.add('requirement-met');
                    numberReq.querySelector('i').className = 'fas fa-check-circle';
                } else {
                    numberReq.classList.remove('requirement-met');
                    numberReq.classList.add('requirement-not-met');
                    numberReq.querySelector('i').className = 'fas fa-circle';
                }
            }
            
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                if (confirmPassword.length === 0) {
                    confirmPasswordMessage.textContent = '';
                    confirmPasswordMessage.style.color = '';
                    markNeutral(confirmPasswordInput);
                    return false;
                }
                
                if (password === confirmPassword) {
                    confirmPasswordMessage.textContent = '✓ Passwords match';
                    confirmPasswordMessage.style.color = 'var(--success)';
                    markValid(confirmPasswordInput);
                    return true;
                } else {
                    confirmPasswordMessage.textContent = '✗ Passwords do not match';
                    confirmPasswordMessage.style.color = '#dc3545';
                    markInvalid(confirmPasswordInput);
                    return false;
                }
            }
            
            // Form validation and submission
            registerForm.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Name validation
                if (!nameInput.value || nameInput.value.trim().length < 2) {
                    markInvalid(nameInput);
                    isValid = false;
                } else {
                    markValid(nameInput);
                }
                
                // Email validation
                if (!emailInput.value || !isValidEmail(emailInput.value)) {
                    markInvalid(emailInput);
                    isValid = false;
                } else {
                    markValid(emailInput);
                }
                
                // Password validation
                if (!passwordInput.value || passwordInput.value.length < 8) {
                    markInvalid(passwordInput);
                    isValid = false;
                } else {
                    markValid(passwordInput);
                }
                
                // Confirm password validation
                if (!checkPasswordMatch()) {
                    isValid = false;
                }
                
                // Terms check
                if (!termsCheck.checked) {
                    termsCheck.classList.add('is-invalid');
                    isValid = false;
                } else {
                    termsCheck.classList.remove('is-invalid');
                }
                
                // If form is invalid, prevent submission and show feedback
                if (!isValid) {
                    e.preventDefault();
                    
                    // Add shake animation to button
                    registerButton.classList.add('shake');
                    setTimeout(() => {
                        registerButton.classList.remove('shake');
                    }, 500);
                    
                    // Scroll to first error
                    const firstInvalid = document.querySelector('.form-control.is-invalid, .form-check-input.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstInvalid.focus();
                    }
                } else {
                    // If valid, show loading state on button
                    registerButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
                    registerButton.disabled = true;
                    registerButton.classList.add('success-pulse');
                }
            });
            
            // Real-time validation
            nameInput.addEventListener('input', function() {
                if (this.value.trim().length >= 2) {
                    markValid(this);
                } else if (this.value.length > 0) {
                    markInvalid(this);
                } else {
                    removeValidationMark(this);
                }
            });
            
            emailInput.addEventListener('input', function() {
                if (isValidEmail(this.value)) {
                    markValid(this);
                } else if (this.value.length > 0) {
                    markInvalid(this);
                } else {
                    removeValidationMark(this);
                }
            });
            
            // Terms check feedback
            termsCheck.addEventListener('change', function() {
                if (this.checked) {
                    this.classList.remove('is-invalid');
                }
            });
            
            // Focus on name input on page load
            nameInput.focus();
            
            // Helper functions
            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
            function markInvalid(element) {
                element.classList.add('is-invalid');
                element.style.borderColor = '#dc3545';
                element.style.boxShadow = '0 0 0 0.25rem rgba(220, 53, 69, 0.25)';
            }
            
            function markValid(element) {
                element.classList.remove('is-invalid');
                element.classList.add('is-valid');
                element.style.borderColor = '#198754';
                element.style.boxShadow = '0 0 0 0.25rem rgba(25, 135, 84, 0.25)';
            }
            
            function markNeutral(element) {
                element.classList.remove('is-invalid', 'is-valid');
                element.style.borderColor = '#e0e0e0';
                element.style.boxShadow = 'none';
            }
            
            function removeValidationMark(element) {
                element.classList.remove('is-invalid', 'is-valid');
                element.style.borderColor = '#e0e0e0';
                element.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>