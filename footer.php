<?php
// Session check for login state
if(session_status()===PHP_SESSION_NONE){
session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhotoGallery - Footer</title>
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Footer Section -->
    <footer class="main-footer">
        <div class="footer-container">
            
            <!-- Top Section -->
            <div class="footer-top">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <i class="fas fa-camera"></i>
                        <span>PhotoGallery</span>
                    </div>
                    <p class="footer-tagline">Professional Event Photography Management</p>
                </div>
                
                <div class="footer-newsletter">
                    <h3 class="newsletter-title">Stay Updated</h3>
                    <p class="newsletter-desc">Get notified about new events and photos</p>
                    <form class="newsletter-form" id="newsletterForm">
                        <input type="email" placeholder="Your email address" class="newsletter-input" required>
                        <button type="submit" class="newsletter-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                    <p class="newsletter-message" id="newsletterMessage"></p>
                </div>
            </div>
            
            <!-- Main Content Section -->
            <div class="footer-content">
                
                <!-- About Section -->
                <div class="footer-section about-section">
                    <h3 class="section-title">About PhotoGallery</h3>
                    <p class="about-text">
                        A professional platform for photographers to manage events, upload photos, 
                        and share them with clients via QR codes. Streamlining photography workflow 
                        from capture to delivery.
                    </p>
                    <div class="about-features">
                        <div class="feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Event Management</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-check-circle"></i>
                            <span>QR Code Sharing</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Secure Photo Delivery</span>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links Section -->
                <div class="footer-section links-section">
                    <h3 class="section-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li class="link-item">
                            <a href="index.php" class="footer-link">
                                <i class="fas fa-chevron-right"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li class="link-item">
                            <a href="events.php" class="footer-link">
                                <i class="fas fa-chevron-right"></i>
                                <span>Events Gallery</span>
                            </a>
                        </li>
                        <li class="link-item">
                            <a href="how-it-works.php" class="footer-link">
                                <i class="fas fa-chevron-right"></i>
                                <span>How It Works</span>
                            </a>
                        </li>
                        <li class="link-item">
                            <a href="pricing.php" class="footer-link">
                                <i class="fas fa-chevron-right"></i>
                                <span>Pricing</span>
                            </a>
                        </li>
                        <li class="link-item">
                            <a href="faq.php" class="footer-link">
                                <i class="fas fa-chevron-right"></i>
                                <span>FAQ</span>
                            </a>
                        </li>
                        <?php if (!$isLoggedIn): ?>
                        <li class="link-item">
                            <a href="login.php" class="footer-link login-link">
                                <i class="fas fa-chevron-right"></i>
                                <span>Login / Register</span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- Contact Section -->
                <div class="footer-section contact-section">
                    <h3 class="section-title">Contact Us</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-details">
                                <span class="contact-label">Phone</span>
                                <a href="tel:+919876543210" class="contact-link">+91 98765 43210</a>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <span class="contact-label">Email</span>
                                <a href="mailto:support@photogallery.com" class="contact-link">support@photogallery.com</a>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-details">
                                <span class="contact-label">Support Hours</span>
                                <span class="contact-text">Mon-Sat: 9AM - 7PM</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <span class="contact-label">Office</span>
                                <span class="contact-text">Mumbai, Maharashtra</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Social & QR Section -->
                <div class="footer-section social-section">
                    <h3 class="section-title">Connect With Us</h3>
                    <div class="social-links">
                        <a href="https://facebook.com" class="social-link facebook" target="_blank" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </a>
                        <a href="https://instagram.com" class="social-link instagram" target="_blank" title="Instagram">
                            <i class="fab fa-instagram"></i>
                            <span>Instagram</span>
                        </a>
                        <a href="https://wa.me/919876543210" class="social-link whatsapp" target="_blank" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="https://twitter.com" class="social-link twitter" target="_blank" title="Twitter">
                            <i class="fab fa-twitter"></i>
                            <span>Twitter</span>
                        </a>
                    </div>
                    
                    <div class="qr-section">
                        <h4 class="qr-title">Scan QR to View Events</h4>
                        <div class="qr-placeholder">
                            <div class="qr-code">
                                <!-- In real implementation, this would be a generated QR image -->
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="qr-info">
                                <p>Scan QR code to access event photos directly on your mobile</p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <!-- Divider Line -->
            <div class="footer-divider"></div>
            
            <!-- Bottom Section -->
            <div class="footer-bottom">
                <div class="copyright">
                    <p>&copy; <span id="currentYear">2025</span> PhotoGallery. All rights reserved.</p>
                </div>
                
                <div class="footer-legal">
                    <a href="privacy.php" class="legal-link">Privacy Policy</a>
                    <span class="legal-separator">|</span>
                    <a href="terms.php" class="legal-link">Terms of Service</a>
                    <span class="legal-separator">|</span>
                    <a href="cookies.php" class="legal-link">Cookie Policy</a>
                </div>
                
                <div class="back-to-top" id="backToTop">
                    <i class="fas fa-chevron-up"></i>
                    <span>Back to Top</span>
                </div>
            </div>
            
        </div>
    </footer>

    <script src="footer.js"></script>
</body>
</html>