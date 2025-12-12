// Footer functionality
document.addEventListener('DOMContentLoaded', function() {
    
    // Update copyright year automatically
    const currentYear = document.getElementById('currentYear');
    if (currentYear) {
        currentYear.textContent = new Date().getFullYear();
    }
    
    // Back to Top button
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopBtn.style.opacity = '1';
                backToTopBtn.style.visibility = 'visible';
                backToTopBtn.style.transform = 'translateY(0)';
            } else {
                backToTopBtn.style.opacity = '0';
                backToTopBtn.style.visibility = 'hidden';
                backToTopBtn.style.transform = 'translateY(10px)';
            }
        });
        
        // Initial state
        backToTopBtn.style.transition = 'all 0.3s ease';
        backToTopBtn.style.opacity = '0';
        backToTopBtn.style.visibility = 'hidden';
    }
    
    // Newsletter form submission
    const newsletterForm = document.getElementById('newsletterForm');
    const newsletterMessage = document.getElementById('newsletterMessage');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('.newsletter-input');
            const email = emailInput.value.trim();
            
            if (!email) {
                showMessage('Please enter your email address', 'error');
                return;
            }
            
            if (!validateEmail(email)) {
                showMessage('Please enter a valid email address', 'error');
                return;
            }
            
            // Simulate API call
            showMessage('Subscribing...', '');
            
            setTimeout(() => {
                // In a real application, you would send this to your server
                showMessage('Thank you for subscribing! You will receive updates soon.', 'success');
                newsletterForm.reset();
                
                // Store in localStorage to prevent duplicate submissions
                localStorage.setItem('subscribedEmail', email);
            }, 1500);
        });
        
        // Check if already subscribed
        if (localStorage.getItem('subscribedEmail')) {
            newsletterMessage.textContent = 'You are already subscribed to our newsletter.';
            newsletterMessage.className = 'newsletter-message success-message';
        }
    }
    
    // Email validation helper
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Show message helper
    function showMessage(text, type) {
        if (!newsletterMessage) return;
        
        newsletterMessage.textContent = text;
        newsletterMessage.className = 'newsletter-message';
        
        if (type === 'success') {
            newsletterMessage.classList.add('success-message');
        } else if (type === 'error') {
            newsletterMessage.classList.add('error-message');
        }
        
        // Clear message after 5 seconds
        setTimeout(() => {
            newsletterMessage.textContent = '';
            newsletterMessage.className = 'newsletter-message';
        }, 5000);
    }
    
    // Add smooth hover effects to all links
    const footerLinks = document.querySelectorAll('.footer-link, .legal-link, .contact-link');
    footerLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
        });
    });
    
    // Add active state to current page link
    const currentPage = window.location.pathname.split('/').pop();
    footerLinks.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (linkHref === currentPage || 
            (currentPage === '' && linkHref === 'index.php')) {
            link.classList.add('active');
            link.style.color = '#4f46e5';
        }
    });
    
    // Social media links click tracking (analytics simulation)
    const socialLinks = document.querySelectorAll('.social-link');
    socialLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const platform = this.querySelector('span').textContent;
            console.log(`Social link clicked: ${platform}`);
            
            // In a real app, you would send this to analytics
            // Example: trackSocialClick(platform);
        });
    });
    
    // QR code placeholder click handler
    const qrCode = document.querySelector('.qr-code');
    if (qrCode) {
        qrCode.addEventListener('click', function() {
            alert('In a real implementation, this would show a QR code scanner or generate a QR code for the current event.');
        });
        
        // Add tooltip effect
        qrCode.title = "Click to learn about QR code functionality";
    }
    
    // Contact info copy to clipboard
    const contactLinks = document.querySelectorAll('.contact-link');
    contactLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // For email and phone links, we want them to work normally
            // But we can add a visual feedback
            if (this.href.startsWith('mailto:') || this.href.startsWith('tel:')) {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 200);
            }
        });
    });
    
    // Footer reveal animation on scroll
    const footer = document.querySelector('.main-footer');
    const observerOptions = {
        threshold: 0.1
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                footer.classList.add('revealed');
            }
        });
    }, observerOptions);
    
    if (footer) {
        observer.observe(footer);
    }
});