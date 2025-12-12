<?php
session_start();

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

include("config.php");

// Login handling
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if (!empty($email) && !empty($password)) {
        try {
            // Prepare statement to prevent SQL injection using PDO
            $stmt = $conn->prepare("SELECT user_id, name, email, password, role FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            
            // Check if user exists
            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Verify password
                // First check if password is plain text (for existing users)
                // Then check if password is hashed (for new users)
                if ($password === $user['password'] || password_verify($password, $user['password'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect based on role
                    if ($user['role'] == 'admin') {
                        header('Location: admin_dashboard.php');
                    } else {
                        header('Location: camera_dashboard.php');
                    }
                    exit();
                } else {
                    $error = "Invalid email or password";
                }
            } else {
                $error = "Invalid email or password";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields";
    }
}

// Note: Don't close PDO connection, it closes automatically
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - PhotoGallery</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link rel="stylesheet" href="login.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="login-container">
        <!-- Background Elements -->
        <div class="bg-shape bg-shape-1"></div>
        <div class="bg-shape bg-shape-2"></div>
        <div class="bg-shape bg-shape-3"></div>
        
        <!-- Login Card -->
        <div class="login-card">
            <!-- Logo Section -->
            <div class="login-logo">
                <div class="logo-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <div class="logo-text">
                    <span class="logo-primary">Photo</span>
                    <span class="logo-secondary">Gallery</span>
                </div>
                <div class="logo-subtitle">Admin Portal</div>
            </div>
            
            <!-- Login Form -->
            <form class="login-form" method="POST" action="">
                <h2 class="login-title">Admin Login</h2>
                <p class="login-subtitle">Enter your credentials to access the dashboard</p>
                
                <!-- Error Message -->
                <?php if (!empty($error)): ?>
                <div class="error-message" id="errorMessage">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
                <?php endif; ?>
                
                <!-- Success Message (for password reset etc.) -->
                <?php if (isset($_GET['success'])): ?>
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                </div>
                <?php endif; ?>
                
                <!-- Email Input -->
                <div class="input-group">
                    <label for="email" class="input-label">
                        <i class="fas fa-user"></i>
                        <span>Email Address</span>
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="login-input" 
                            placeholder="admin@photogallery.com"
                            required
                            autocomplete="email"
                            <?php if (isset($_POST['email'])) echo 'value="' . htmlspecialchars($_POST['email']) . '"'; ?>
                        >
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                    <div class="input-hint">Use your registered email address</div>
                </div>
                
                <!-- Password Input -->
                <div class="input-group">
                    <div class="label-row">
                        <label for="password" class="input-label">
                            <i class="fas fa-lock"></i>
                            <span>Password</span>
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                    </div>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="login-input" 
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >
                        <i class="fas fa-key input-icon"></i>
                        <button type="button" class="toggle-password" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="input-hint">Minimum 8 characters</div>
                </div>
                
                <!-- Remember Me Checkbox (Optional) -->
                <div class="checkbox-group">
                    <input type="checkbox" id="remember" name="remember" class="checkbox-input">
                    <label for="remember" class="checkbox-label">
                        <span class="checkmark"></span>
                        <span>Remember me on this device</span>
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="login-btn" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login to Dashboard</span>
                    <div class="btn-loader"></div>
                </button>
                
                <!-- Role Selection -->
                <div class="role-selector">
                    <p class="role-label">Login as:</p>
                    <div class="role-options">
                        <label class="role-option">
                            <input type="radio" name="loginType" value="admin" checked>
                            <span class="role-icon">
                                <i class="fas fa-user-shield"></i>
                            </span>
                            <span class="role-text">Admin</span>
                        </label>
                        <label class="role-option">
                            <input type="radio" name="loginType" value="camera_man">
                            <span class="role-icon">
                                <i class="fas fa-camera"></i>
                            </span>
                            <span class="role-text">Camera Man</span>
                        </label>
                    </div>
                </div>
            </form>
            
            
            
            <!-- Footer Links -->
            <div class="login-footer">
                <p class="footer-text">
                    © <span id="currentYear"></span> PhotoGallery. All rights reserved.
                </p>
                <div class="footer-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <span class="separator">•</span>
                    <a href="terms.php">Terms of Service</a>
                </div>
            </div>
        </div>
        
        <!-- Back to Home Link -->
        <a href="index.php" class="back-home">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Home</span>
        </a>
        
        <!-- Loading Overlay -->
        <div class="loading-overlay" id="loadingOverlay">
            <div class="loading-spinner">
                <i class="fas fa-camera"></i>
            </div>
            <p>Authenticating...</p>
        </div>
    </div>

    <script src="login.js"></script>
</body>
</html>