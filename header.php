<?php
// Start session for user state management
if(session_status()===PHP_SESSION_NONE){
    session_start();
}


// Check if user is logged in (in real scenario, this would check your database)
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : null;
$isAdmin = $userRole === 'admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhotoGallery - Event Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header class="main-header">
        <div class="header-container">
            <!-- Logo Section -->
            <div class="logo-section">
                <a href="index.php" class="logo-link">
                    <div class="logo-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <div class="logo-text">
                        <span class="logo-primary">Photo</span>
                        <span class="logo-secondary">Gallery</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="desktop-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="fas fa-home nav-icon"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="events.php" class="nav-link">
                            <i class="fas fa-calendar-alt nav-icon"></i>
                            <span>Events</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="gallery.php" class="nav-link">
                            <i class="fa-solid fa-book-open"></i>
                            <span> Gallery</span>
                        </a>
                    </li>
                    
                    <?php if ($isLoggedIn && $isAdmin): ?>
                    <li class="nav-item">
                        <a href="admin_dashboard.php" class="nav-link">
                            <i class="fas fa-tachometer-alt nav-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($isLoggedIn): ?>
                    <li class="nav-item">
                        <a href="upload.php" class="nav-link upload-btn">
                            <i class="fas fa-cloud-upload-alt nav-icon"></i>
                            <span>Upload</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link user-profile">
                            <i class="fas fa-user-circle nav-icon"></i>
                            <span>Profile</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="profile.php" class="dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>My Profile</span>
                            </a>
                            <a href="my-events.php" class="dropdown-item">
                                <i class="fas fa-calendar"></i>
                                <span>My Events</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php" class="dropdown-item logout-item">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link login-btn">
                            <i class="fas fa-sign-in-alt nav-icon"></i>
                            <span>Login</span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
                <span class="menu-bar"></span>
                <span class="menu-bar"></span>
                <span class="menu-bar"></span>
            </button>

            <!-- Mobile Navigation Overlay -->
            <div class="mobile-nav-overlay" id="mobileNavOverlay">
                <nav class="mobile-nav">
                    <div class="mobile-nav-header">
                        <div class="mobile-logo">
                            <i class="fas fa-camera"></i>
                            <span>PhotoGallery</span>
                        </div>
                        <button class="mobile-close-btn" id="mobileCloseBtn" aria-label="Close menu">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <ul class="mobile-nav-list">
                        <li class="mobile-nav-item">
                            <a href="index.php" class="mobile-nav-link">
                                <i class="fas fa-home"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="events.php" class="mobile-nav-link">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Events</span>
                            </a>
                        </li>
                        
                        <?php if ($isLoggedIn && $isAdmin): ?>
                        <li class="mobile-nav-item">
                            <a href="dashboard.php" class="mobile-nav-link">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if ($isLoggedIn): ?>
                        <li class="mobile-nav-item">
                            <a href="upload.php" class="mobile-nav-link">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Upload Photos</span>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="profile.php" class="mobile-nav-link">
                                <i class="fas fa-user-circle"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="my-events.php" class="mobile-nav-link">
                                <i class="fas fa-calendar"></i>
                                <span>My Events</span>
                            </a>
                        </li>
                        <li class="mobile-nav-item">
                            <a href="logout.php" class="mobile-nav-link logout-link">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                        <?php else: ?>
                        <li class="mobile-nav-item">
                            <a href="login.php" class="mobile-nav-link login-link">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Login</span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <div class="mobile-nav-footer">
                        <p>© 2023 PhotoGallery. All rights reserved.</p>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <script src="header.js"></script>
</body>
</html>