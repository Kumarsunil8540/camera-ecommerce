// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileCloseBtn = document.getElementById('mobileCloseBtn');
    const mobileNavOverlay = document.getElementById('mobileNavOverlay');
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
    
    // Open mobile menu
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileNavOverlay.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        });
    }
    
    // Close mobile menu
    if (mobileCloseBtn) {
        mobileCloseBtn.addEventListener('click', function() {
            mobileNavOverlay.classList.remove('active');
            document.body.style.overflow = ''; // Re-enable scrolling
        });
    }
    
    // Close menu when clicking on overlay (outside the menu)
    mobileNavOverlay.addEventListener('click', function(e) {
        if (e.target === mobileNavOverlay) {
            mobileNavOverlay.classList.remove('active');
            document.body.style.overflow = ''; // Re-enable scrolling
        }
    });
    
    // Close menu when clicking on a link (optional)
    mobileNavLinks.forEach(link => {
        link.addEventListener('click', function() {
            mobileNavOverlay.classList.remove('active');
            document.body.style.overflow = ''; // Re-enable scrolling
        });
    });
    
    // Handle dropdown hover effects for desktop
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        // For touch devices
        dropdown.addEventListener('touchstart', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                dropdown.classList.toggle('active');
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        dropdowns.forEach(dropdown => {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    });
    
    // Header scroll effect (add shadow on scroll)
    const header = document.querySelector('.main-header');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 10) {
            header.style.boxShadow = '0 6px 20px rgba(0, 0, 0, 0.1)';
        } else {
            header.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.08)';
        }
    });
    
    // Active link highlighting based on current page
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
    
    navLinks.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (linkHref === currentPage || 
            (currentPage === '' && linkHref === 'index.php') ||
            (currentPage.includes(linkHref.replace('.php', '')) && linkHref !== 'index.php')) {
            link.classList.add('active');
            
            // For mobile menu, also highlight parent
            if (link.classList.contains('mobile-nav-link')) {
                link.parentElement.classList.add('active');
            }
        }
    });
    
    // Add active style for current page
    const style = document.createElement('style');
    style.textContent = `
        .nav-link.active {
            color: #4f46e5 !important;
            font-weight: 600;
        }
        
        .nav-link.active .nav-icon {
            color: #4f46e5;
        }
        
        .mobile-nav-link.active {
            background-color: #eef2ff;
            color: #4f46e5 !important;
        }
        
        .mobile-nav-link.active i {
            color: #4f46e5;
        }
    `;
    document.head.appendChild(style);
    
    // Handle logout confirmation
    const logoutLinks = document.querySelectorAll('.logout-item, .logout-link');
    
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const confirmLogout = confirm('Are you sure you want to logout?');
            if (!confirmLogout) {
                e.preventDefault();
            }
        });
    });
});