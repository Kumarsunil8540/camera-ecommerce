<?php
session_start();

// Database connection
require_once 'config.php';

// Form submission handling
$message_sent = false;
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));
    $event_date = $_POST['event_date'] ?? '';
    
    // Validation
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($subject)) $errors[] = "Subject is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        try {
            // Insert into database
            $stmt = $conn->prepare("
                INSERT INTO contact_messages 
                (name, email, phone, subject, message, event_date, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([$name, $email, $phone, $subject, $message, $event_date]);
            
            // Send email notification (you'll need to configure this)
            $to = "info@shadishots.com";
            $email_subject = "New Contact Form: " . $subject;
            $email_body = "
                Name: $name\n
                Email: $email\n
                Phone: $phone\n
                Event Date: $event_date\n\n
                Message:\n$message
            ";
            $headers = "From: $email";
            
            // Uncomment when email is configured
            // mail($to, $email_subject, $email_body, $headers);
            
            $message_sent = true;
            $success_message = "Thank you! Your message has been sent. We'll contact you within 24 hours.";
            
            // Clear form
            $_POST = array();
            
        } catch (PDOException $e) {
            $error_message = "Error saving message. Please try again later.";
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

// Create contact_messages table if not exists (Add this to your database)
/*
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    event_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('new', 'read', 'replied') DEFAULT 'new'
);
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - ShadiShots</title>
    
    <link rel="stylesheet" href="header.css">
    
    <style>
    /* ====== CONTACT PAGE STYLES ====== */
    
    /* Hero Section */
    .contact-hero {
        background: linear-gradient(rgba(139, 90, 43, 0.85), rgba(139, 90, 43, 0.85)), 
                    url('https://images.unsplash.com/photo-1514525253161-7a46d19cd819?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0;
        text-align: center;
        margin-bottom: 60px;
        border-radius: 0 0 20px 20px;
    }
    
    .contact-hero h1 {
        font-family: 'Dancing Script', cursive;
        font-size: 4rem;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .contact-hero p {
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
        opacity: 0.95;
    }
    
    /* Contact Container */
    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 50px;
        margin-bottom: 80px;
    }
    
    /* Contact Info Sidebar */
    .contact-info-sidebar {
        background: linear-gradient(135deg, #f9f3e9, #fffaf5);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        height: fit-content;
        position: sticky;
        top: 100px;
    }
    
    .contact-info-sidebar h2 {
        color: #8b5a2b;
        margin-bottom: 30px;
        font-size: 1.8rem;
        border-bottom: 3px solid #ff6b8b;
        padding-bottom: 10px;
    }
    
    .contact-method {
        display: flex;
        align-items: flex-start;
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        transition: transform 0.3s;
    }
    
    .contact-method:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .contact-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff6b8b, #ff8e53);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin-right: 20px;
        flex-shrink: 0;
    }
    
    .contact-details h3 {
        color: #333;
        margin-bottom: 5px;
        font-size: 1.2rem;
    }
    
    .contact-details p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 8px;
    }
    
    .contact-link {
        color: #8b5a2b;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }
    
    .contact-link:hover {
        color: #ff6b8b;
        text-decoration: underline;
    }
    
    /* Business Hours */
    .business-hours {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin-top: 30px;
    }
    
    .business-hours h3 {
        color: #8b5a2b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .hours-list {
        list-style: none;
    }
    
    .hours-list li {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f0e6d6;
    }
    
    .hours-list li:last-child {
        border-bottom: none;
    }
    
    .day {
        color: #333;
        font-weight: 500;
    }
    
    .time {
        color: #666;
    }
    
    /* Contact Form */
    .contact-form-container {
        background: white;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .contact-form-container h2 {
        color: #8b5a2b;
        margin-bottom: 30px;
        font-size: 1.8rem;
        border-bottom: 3px solid #ff6b8b;
        padding-bottom: 10px;
    }
    
    .form-intro {
        color: #666;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    
    /* Form Styles */
    .contact-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
    
    .form-group {
        margin-bottom: 0;
    }
    
    .form-group.full-width {
        grid-column: span 2;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
    }
    
    .form-label .required {
        color: #ff6b8b;
    }
    
    .form-control {
        width: 100%;
        padding: 14px 20px;
        border: 2px solid #e0d6c9;
        border-radius: 10px;
        font-size: 16px;
        transition: all 0.3s;
        background: #fff;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #8b5a2b;
        box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.1);
    }
    
    textarea.form-control {
        min-height: 150px;
        resize: vertical;
    }
    
    .submit-btn {
        background: linear-gradient(135deg, #ff6b8b, #ff8e53);
        color: white;
        border: none;
        padding: 16px 40px;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
    }
    
    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255, 107, 139, 0.3);
    }
    
    .submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }
    
    /* Messages */
    .alert {
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        grid-column: span 2;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    /* Map Section */
    .map-section {
        margin-bottom: 80px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .map-container {
        height: 400px;
        background: #e0d6c9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #8b5a2b;
        position: relative;
    }
    
    .map-overlay {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        max-width: 300px;
    }
    
    /* FAQ Section */
    .faq-section {
        margin-bottom: 80px;
    }
    
    .faq-section h2 {
        text-align: center;
        color: #8b5a2b;
        margin-bottom: 40px;
        font-size: 2.5rem;
    }
    
    .faq-container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .faq-item {
        background: white;
        border-radius: 10px;
        margin-bottom: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .faq-question {
        padding: 20px 30px;
        background: #f9f3e9;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 500;
        color: #333;
        transition: background 0.3s;
    }
    
    .faq-question:hover {
        background: #f0e6d6;
    }
    
    .faq-question i {
        color: #8b5a2b;
        transition: transform 0.3s;
    }
    
    .faq-answer {
        padding: 0 30px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s;
        color: #666;
        line-height: 1.6;
    }
    
    .faq-item.active .faq-answer {
        padding: 20px 30px;
        max-height: 500px;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }
    
    /* Emergency Contact */
    .emergency-contact {
        background: linear-gradient(135deg, #ff6b8b, #ff8e53);
        color: white;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 80px;
    }
    
    .emergency-contact h2 {
        color: white;
        margin-bottom: 20px;
    }
    
    .emergency-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin: 20px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .contact-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }
        
        .contact-info-sidebar {
            position: static;
        }
    }
    
    @media (max-width: 768px) {
        .contact-hero h1 {
            font-size: 2.5rem;
        }
        
        .contact-form {
            grid-template-columns: 1fr;
        }
        
        .form-group.full-width {
            grid-column: span 1;
        }
        
        .contact-form-container,
        .contact-info-sidebar {
            padding: 30px 20px;
        }
        
        .emergency-number {
            font-size: 2rem;
            flex-direction: column;
            gap: 10px;
        }
        
        .map-overlay {
            position: static;
            max-width: 100%;
            border-radius: 0;
        }
    }
    
    /* Loading Animation */
    .loading-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .form-submitting .loading-spinner {
        display: inline-block;
    }
    </style>
</head>
<body>
    <?php include("header.php")?>
    
    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <h1>Get In Touch</h1>
            <p>Have questions about our services? Ready to book your wedding photography? Contact us today and let's create beautiful memories together.</p>
        </div>
    </section>
    
    <div class="container">
        <!-- Contact Container -->
        <div class="contact-container">
            <!-- Contact Info Sidebar -->
            <div class="contact-info-sidebar">
                <h2>Contact Information</h2>
                
                <div class="contact-method">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Our Studio</h3>
                        <p>123 Wedding Street, Bandra West</p>
                        <p>Mumbai, Maharashtra 400050</p>
                        <a href="https://maps.google.com" target="_blank" class="contact-link">
                            <i class="fas fa-directions"></i> Get Directions
                        </a>
                    </div>
                </div>
                
                <div class="contact-method">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Phone Numbers</h3>
                        <p><strong>Primary:</strong> +91 98765 43210</p>
                        <p><strong>WhatsApp:</strong> +91 98765 43210</p>
                        <p><strong>Landline:</strong> 022-1234-5678</p>
                    </div>
                </div>
                
                <div class="contact-method">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Email Address</h3>
                        <p><strong>Bookings:</strong> bookings@shadishots.com</p>
                        <p><strong>Support:</strong> support@shadishots.com</p>
                        <p><strong>General:</strong> info@shadishots.com</p>
                    </div>
                </div>
                
                <!-- Business Hours -->
                <div class="business-hours">
                    <h3><i class="fas fa-clock"></i> Business Hours</h3>
                    <ul class="hours-list">
                        <li>
                            <span class="day">Monday - Friday</span>
                            <span class="time">9:00 AM - 8:00 PM</span>
                        </li>
                        <li>
                            <span class="day">Saturday</span>
                            <span class="time">10:00 AM - 6:00 PM</span>
                        </li>
                        <li>
                            <span class="day">Sunday</span>
                            <span class="time">10:00 AM - 4:00 PM</span>
                        </li>
                        <li>
                            <span class="day">Emergency</span>
                            <span class="time">24/7 Available</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-container">
                <h2>Send Us a Message</h2>
                <p class="form-intro">
                    Fill out the form below and we'll get back to you within 24 hours. 
                    For urgent inquiries, please call us directly.
                </p>
                
                <?php if($message_sent && $success_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php elseif($error_message): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form class="contact-form" method="POST" action="" id="contactForm">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" 
                               name="name" 
                               class="form-control" 
                               value="<?php echo $_POST['name'] ?? ''; ?>" 
                               required 
                               placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               value="<?php echo $_POST['email'] ?? ''; ?>" 
                               required 
                               placeholder="Enter your email">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="tel" 
                               name="phone" 
                               class="form-control" 
                               value="<?php echo $_POST['phone'] ?? ''; ?>" 
                               required 
                               placeholder="Enter your phone number">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Event Date (If known)</label>
                        <input type="date" 
                               name="event_date" 
                               class="form-control" 
                               value="<?php echo $_POST['event_date'] ?? ''; ?>"
                               min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label">Subject <span class="required">*</span></label>
                        <select name="subject" class="form-control" required>
                            <option value="">Select a subject</option>
                            <option value="Booking Inquiry" <?php echo ($_POST['subject'] ?? '') == 'Booking Inquiry' ? 'selected' : ''; ?>>Booking Inquiry</option>
                            <option value="Pricing Information" <?php echo ($_POST['subject'] ?? '') == 'Pricing Information' ? 'selected' : ''; ?>>Pricing Information</option>
                            <option value="Package Customization" <?php echo ($_POST['subject'] ?? '') == 'Package Customization' ? 'selected' : ''; ?>>Package Customization</option>
                            <option value="Existing Customer Support" <?php echo ($_POST['subject'] ?? '') == 'Existing Customer Support' ? 'selected' : ''; ?>>Existing Customer Support</option>
                            <option value="General Inquiry" <?php echo ($_POST['subject'] ?? '') == 'General Inquiry' ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="Other" <?php echo ($_POST['subject'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label">Your Message <span class="required">*</span></label>
                        <textarea name="message" 
                                  class="form-control" 
                                  required 
                                  placeholder="Tell us about your requirements, questions, or anything else..."><?php echo $_POST['message'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span class="btn-text">Send Message</span>
                            <span class="loading-spinner"></span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="map-section">
            <div class="map-container">
                <!-- Replace with actual Google Maps embed code -->
                <i class="fas fa-map-marked-alt" style="font-size: 4rem;"></i>
                <div class="map-overlay">
                    <h3><i class="fas fa-map-pin"></i> Our Location</h3>
                    <p>123 Wedding Street, Bandra West, Mumbai</p>
                    <p>Landmark: Near Bandra Fort</p>
                    <a href="https://maps.google.com" target="_blank" class="contact-link">
                        <i class="fas fa-external-link-alt"></i> Open in Google Maps
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Emergency Contact -->
        <div class="emergency-contact">
            <h2><i class="fas fa-ambulance"></i> Emergency Contact</h2>
            <p>Need immediate assistance for your wedding shoot?</p>
            <div class="emergency-number">
                <i class="fas fa-phone-volume"></i>
                <span>+91 98765 43210</span>
            </div>
            <p>Available 24/7 for wedding emergencies and last-minute bookings</p>
        </div>
        
        <!-- FAQ Section -->
        <section class="faq-section">
            <h2>Frequently Asked Questions</h2>
            
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How soon should I book my wedding photography?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        We recommend booking at least 6-8 months in advance, especially for peak wedding season (November-February). However, we sometimes have last-minute availability.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you travel for destination weddings?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Yes! We've covered weddings across India and internationally. Travel packages include all expenses for our team. Contact us for a customized quote.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How long does it take to receive our photos?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Standard delivery is 15 working days after the wedding. We provide a sneak peek within 48 hours. Express delivery (7 days) is available for an additional charge.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What happens if it rains on our wedding day?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        We're experienced with all weather conditions! We bring protective gear for our equipment and have creative indoor/covered location ideas. Rain can make for beautiful, dramatic photos!
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Can we request specific shots or styles?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Absolutely! We'll schedule a pre-wedding consultation to discuss your vision, must-have shots, family combinations, and any specific requirements you have.
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <?php include("footer.php")?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form submission handling
        const contactForm = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                // Client-side validation
                const requiredFields = contactForm.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = '#ff6b8b';
                        
                        field.addEventListener('input', function() {
                            this.style.borderColor = '#e0d6c9';
                        });
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return;
                }
                
                // Show loading state
                submitBtn.classList.add('form-submitting');
                submitBtn.disabled = true;
                submitBtn.querySelector('.btn-text').textContent = 'Sending...';
            });
        }
        
        // FAQ Accordion
        const faqQuestions = document.querySelectorAll('.faq-question');
        
        faqQuestions.forEach(question => {
            question.addEventListener('click', function() {
                const item = this.parentElement;
                
                // Close other items
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
            });
        });
        
        // Auto-open first FAQ if none is open
        setTimeout(() => {
            const activeItems = document.querySelectorAll('.faq-item.active');
            if (activeItems.length === 0 && faqQuestions.length > 0) {
                faqQuestions[0].parentElement.classList.add('active');
            }
        }, 500);
        
        // Phone number formatting
        const phoneInput = document.querySelector('input[name="phone"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                
                if (value.length > 0) {
                    if (value.length <= 5) {
                        value = value.replace(/(\d{0,5})/, '$1');
                    } else if (value.length <= 10) {
                        value = value.replace(/(\d{5})(\d{0,5})/, '$1 $2');
                    } else {
                        value = value.replace(/(\d{5})(\d{5})(\d{0,5})/, '$1 $2 $3');
                    }
                }
                
                e.target.value = value;
            });
        }
        
        // Set minimum date for event date
        const eventDateInput = document.querySelector('input[name="event_date"]');
        if (eventDateInput) {
            const today = new Date().toISOString().split('T')[0];
            eventDateInput.min = today;
        }
        
        // Auto-fill subject if coming from packages page
        const urlParams = new URLSearchParams(window.location.search);
        const inquiryType = urlParams.get('inquiry');
        if (inquiryType && contactForm) {
            const subjectSelect = contactForm.querySelector('select[name="subject"]');
            if (subjectSelect) {
                subjectSelect.value = inquiryType;
            }
        }
        
        // Smooth scroll to form on error
        if (document.querySelector('.alert-error')) {
            setTimeout(() => {
                contactForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 300);
        }
        
        // Social media links
        const socialLinks = document.querySelectorAll('.contact-link');
        socialLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                    alert('This feature will be enabled soon!');
                }
            });
        });
    });
    </script>
</body>
</html>