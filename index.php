<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhotoGallery - Professional Event Photography Management</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="main.css">
    
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <!-- Include Header -->
    <?php include 'header.php'; ?>
    
    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="container">
                    <div class="hero-text">
                        <h1 class="hero-title fade-in">
                            Professional Event Photography
                        </h1>
                        <p class="hero-subtitle fade-in">
                            Capture. Upload. Share. Access your wedding and event photos instantly via QR code.
                        </p>
                        <div class="hero-buttons fade-in">
                            <?php if ($isLoggedIn): ?>
                                <a href="dashboard.php" class="btn btn-primary">
                                    <i class="fas fa-tachometer-alt"></i>
                                    Go to Dashboard
                                </a>
                                <a href="events.php" class="btn btn-secondary">
                                    <i class="fas fa-calendar-alt"></i>
                                    View Events
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Login for Photographers
                                </a>
                                <a href="#how-it-works" class="btn btn-secondary">
                                    <i class="fas fa-qrcode"></i>
                                    How QR Access Works
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- QR Scanner Demo -->
                    <div class="qr-demo fade-in">
                        <div class="qr-phone-mockup">
                            <div class="phone-screen">
                                <div class="qr-scanner-animation">
                                    <div class="qr-scanner-line"></div>
                                    <i class="fas fa-qrcode"></i>
                                    <p>Scan Event QR Code</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- How It Works Section -->
        <section class="how-it-works" id="how-it-works">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">How PhotoGallery Works</h2>
                    <p class="section-subtitle">Simple three-step process for photographers and clients</p>
                </div>
                
                <div class="steps-container">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <div class="step-icon">
                            <i class="fas fa-camera-retro"></i>
                        </div>
                        <h3 class="step-title">Capture Event</h3>
                        <p class="step-description">
                            Photographer captures moments and creates an event in the dashboard.
                        </p>
                    </div>
                    
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <div class="step-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <h3 class="step-title">Upload Photos</h3>
                        <p class="step-description">
                            Upload high-quality photos to the event. System generates a unique QR code.
                        </p>
                    </div>
                    
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <div class="step-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="step-title">Scan & Access</h3>
                        <p class="step-description">
                            Clients scan QR code with smartphone to access all event photos instantly.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Why Choose PhotoGallery</h2>
                    <p class="section-subtitle">Designed for professional photographers and happy clients</p>
                </div>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Secure Photo Access</h3>
                        <p class="feature-description">
                            Each event has a unique QR code. Only those with the code can access the photos.
                        </p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="feature-title">Instant Delivery</h3>
                        <p class="feature-description">
                            No waiting for USB drives or downloads. Photos available immediately after upload.
                        </p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hdd"></i>
                        </div>
                        <h3 class="feature-title">Cloud Storage</h3>
                        <p class="feature-description">
                            Secure cloud storage for all your event photos. Access from anywhere, anytime.
                        </p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="feature-title">Download Analytics</h3>
                        <p class="feature-description">
                            Track how many times photos are downloaded. Get insights on client engagement.
                        </p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="feature-title">Mobile Friendly</h3>
                        <p class="feature-description">
                            Clients can view and download photos directly on their smartphones.
                        </p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-infinity"></i>
                        </div>
                        <h3 class="feature-title">Unlimited Events</h3>
                        <p class="feature-description">
                            Create unlimited events. No restrictions on the number of photos per event.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Events Preview Section -->
        <section class="events-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Recent Events</h2>
                    <p class="section-subtitle">Beautiful moments captured by our photographers</p>
                </div>
                
                <div class="events-grid">
                    <!-- Event 1 -->
                    <div class="event-card">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Wedding Event">
                            <div class="event-overlay">
                                <a href="#" class="view-event-btn">
                                    <i class="fas fa-eye"></i> View Photos
                                </a>
                            </div>
                        </div>
                        <div class="event-info">
                            <h3 class="event-title">Sharma Wedding</h3>
                            <p class="event-date">
                                <i class="far fa-calendar"></i> December 15, 2023
                            </p>
                            <p class="event-location">
                                <i class="fas fa-map-marker-alt"></i> Mumbai
                            </p>
                            <div class="event-stats">
                                <span class="stat">
                                    <i class="fas fa-images"></i> 245 Photos
                                </span>
                                <span class="stat">
                                    <i class="fas fa-download"></i> 189 Downloads
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Event 2 -->
                    <div class="event-card">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Corporate Event">
                            <div class="event-overlay">
                                <a href="#" class="view-event-btn">
                                    <i class="fas fa-eye"></i> View Photos
                                </a>
                            </div>
                        </div>
                        <div class="event-info">
                            <h3 class="event-title">Tech Conference 2023</h3>
                            <p class="event-date">
                                <i class="far fa-calendar"></i> November 28, 2023
                            </p>
                            <p class="event-location">
                                <i class="fas fa-map-marker-alt"></i> Bangalore
                            </p>
                            <div class="event-stats">
                                <span class="stat">
                                    <i class="fas fa-images"></i> 187 Photos
                                </span>
                                <span class="stat">
                                    <i class="fas fa-download"></i> 342 Downloads
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Event 3 -->
                    <div class="event-card">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Birthday Celebration">
                            <div class="event-overlay">
                                <a href="#" class="view-event-btn">
                                    <i class="fas fa-eye"></i> View Photos
                                </a>
                            </div>
                        </div>
                        <div class="event-info">
                            <h3 class="event-title">Mehta Anniversary</h3>
                            <p class="event-date">
                                <i class="far fa-calendar"></i> December 5, 2023
                            </p>
                            <p class="event-location">
                                <i class="fas fa-map-marker-alt"></i> Delhi
                            </p>
                            <div class="event-stats">
                                <span class="stat">
                                    <i class="fas fa-images"></i> 156 Photos
                                </span>
                                <span class="stat">
                                    <i class="fas fa-download"></i> 98 Downloads
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Event 4 -->
                    <div class="event-card">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1519677100203-8c0d2dda6e4f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Engagement Ceremony">
                            <div class="event-overlay">
                                <a href="#" class="view-event-btn">
                                    <i class="fas fa-eye"></i> View Photos
                                </a>
                            </div>
                        </div>
                        <div class="event-info">
                            <h3 class="event-title">Patel Engagement</h3>
                            <p class="event-date">
                                <i class="far fa-calendar"></i> December 10, 2023
                            </p>
                            <p class="event-location">
                                <i class="fas fa-map-marker-alt"></i> Ahmedabad
                            </p>
                            <div class="event-stats">
                                <span class="stat">
                                    <i class="fas fa-images"></i> 210 Photos
                                </span>
                                <span class="stat">
                                    <i class="fas fa-download"></i> 167 Downloads
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="section-footer">
                    <a href="events.php" class="btn btn-outline">
                        <i class="fas fa-calendar-alt"></i>
                        View All Events
                    </a>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2 class="cta-title">Ready to Manage Your Events?</h2>
                    <p class="cta-text">
                        Join hundreds of photographers who trust PhotoGallery for their event photography management.
                    </p>
                    <div class="cta-buttons">
                        <?php if ($isLoggedIn): ?>
                            <a href="upload.php" class="btn btn-primary btn-large">
                                <i class="fas fa-cloud-upload-alt"></i>
                                Upload New Photos
                            </a>
                            <a href="create-event.php" class="btn btn-secondary btn-large">
                                <i class="fas fa-plus-circle"></i>
                                Create New Event
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline btn-large">
                                <i class="fas fa-sign-in-alt"></i>
                                Login to Dashboard
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        
    </main>
    
    <!-- Include Footer -->
    <?php include 'footer.php'; ?>
    
    <!-- JavaScript -->
    <script src="header.js"></script>
    <script src="footer.js"></script>
    <script src="main.js"></script>
    
</body>
</html>