<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, name, email, password, role FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        header("Location: " . ($user['role'] === 'admin' ? 'admin.php' : 'home.php'));
        exit;
    } else {
        $error = "Invalid email or password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Login</title>
    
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
        
        .login-container {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.5s ease-out;
        }
        
        .login-header {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            color: var(--white);
            padding: 30px 20px;
            text-align: center;
        }
        
        .login-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }
        
        .login-header p {
            margin: 10px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .login-body {
            padding: 30px;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
            margin-bottom: 20px;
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
        }
        
        .btn-login {
            background: linear-gradient(to right, var(--cyan), var(--cyan-dark));
            border: none;
            color: var(--white);
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            background: linear-gradient(to right, var(--cyan-dark), var(--cyan));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.4);
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border-color: rgba(220, 53, 69, 0.3);
            color: #dc3545;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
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
        }
        
        .login-footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        
        .login-footer a {
            color: var(--cyan);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .login-footer a:hover {
            color: var(--cyan-dark);
            text-decoration: underline;
        }
        
        .brand-logo {
            font-size: 36px;
            margin-bottom: 10px;
            color: var(--white);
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
        
        /* Responsive adjustments */
        @media (max-width: 576px) {
            .login-container {
                border-radius: 10px;
            }
            
            .login-body {
                padding: 20px;
            }
            
            body {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="brand-logo">
                <i class="fas fa-user-shield"></i>
            </div>
            <h2>Welcome Back</h2>
            <p>Sign in to your account to continue</p>
        </div>
        
        <div class="login-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" id="errorAlert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="loginForm" action="login.php" >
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
                               id="emailInput">
                    </div>
                    <div class="form-text text-muted small">Enter your registered email address</div>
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
                               id="passwordInput">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-text text-muted small">Must be at least 8 characters long</div>
                </div>
                
                <button type="submit" class="btn btn-login" id="loginButton">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
                
                <div class="text-center mt-3">
                    <a href="#" class="text-decoration-none" style="color: var(--cyan);">
                        <i class="fas fa-key me-1"></i>Forgot your password?
                    </a>
                </div>
            </form>
        </div>
        
        <div class="login-footer">
            <p>Don't have an account? <a href="register.php">Sign up here</a></p>
            <p class="small">&copy; <?php echo date('Y'); ?> All rights reserved</p>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password visibility toggle
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('passwordInput');
            const loginForm = document.getElementById('loginForm');
            const emailInput = document.getElementById('emailInput');
            const loginButton = document.getElementById('loginButton');
            const errorAlert = document.getElementById('errorAlert');
            
            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle eye icon
                const icon = this.querySelector('i');
                if (type === 'text') {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
            
            // Form validation and submission feedback
            loginForm.addEventListener('submit', function(e) {
                let isValid = true;
                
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
                
                // If form is invalid, prevent submission and show feedback
                if (!isValid) {
                    e.preventDefault();
                    
                    // Add shake animation to button
                    loginButton.classList.add('shake');
                    setTimeout(() => {
                        loginButton.classList.remove('shake');
                    }, 500);
                    
                    // Show error message if not already present
                    if (!errorAlert && !document.querySelector('.alert-danger')) {
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'alert alert-danger';
                        errorDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Please check your email and password';
                        loginForm.prepend(errorDiv);
                        
                        // Auto-remove after 5 seconds
                        setTimeout(() => {
                            errorDiv.remove();
                        }, 5000);
                    }
                } else {
                    // If valid, show loading state on button
                    loginButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing in...';
                    loginButton.disabled = true;
                }
            });
            
            // Real-time validation on input
            emailInput.addEventListener('input', function() {
                if (isValidEmail(this.value)) {
                    markValid(this);
                } else if (this.value.length > 0) {
                    markInvalid(this);
                } else {
                    removeValidationMark(this);
                }
            });
            
            passwordInput.addEventListener('input', function() {
                if (this.value.length >= 8) {
                    markValid(this);
                } else if (this.value.length > 0 && this.value.length < 8) {
                    markInvalid(this);
                } else {
                    removeValidationMark(this);
                }
            });
            
            // Focus on email input on page load
            emailInput.focus();
            
            // Helper functions
            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
            function markInvalid(element) {
                element.style.borderColor = '#dc3545';
                element.style.boxShadow = '0 0 0 0.25rem rgba(220, 53, 69, 0.25)';
            }
            
            function markValid(element) {
                element.style.borderColor = '#198754';
                element.style.boxShadow = '0 0 0 0.25rem rgba(25, 135, 84, 0.25)';
            }
            
            function removeValidationMark(element) {
                element.style.borderColor = '#e0e0e0';
                element.style.boxShadow = 'none';
            }
            
            // Auto-hide error alert after 5 seconds
            if (errorAlert) {
                setTimeout(() => {
                    errorAlert.style.opacity = '0';
                    errorAlert.style.transition = 'opacity 0.5s';
                    setTimeout(() => {
                        if (errorAlert.parentElement) {
                            errorAlert.remove();
                        }
                    }, 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>