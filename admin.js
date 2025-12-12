// Admin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.querySelector('.dashboard-sidebar');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
    
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 992) {
            if (!sidebar.contains(e.target) && 
                !mobileMenuToggle.contains(e.target) && 
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        }
    });
    
    // Notifications Dropdown
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    
    if (notificationBtn && notificationDropdown) {
        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
                notificationDropdown.classList.remove('show');
            }
        });
        
        // Mark notifications as read
        const notificationItems = document.querySelectorAll('.notification-item.unread');
        const notificationBadge = document.querySelector('.notification-badge');
        
        notificationItems.forEach(item => {
            item.addEventListener('click', function() {
                this.classList.remove('unread');
                updateNotificationCount();
            });
        });
        
        // Mark all as read
        const markAllRead = document.querySelector('.mark-all-read');
        if (markAllRead) {
            markAllRead.addEventListener('click', function(e) {
                e.preventDefault();
                notificationItems.forEach(item => {
                    item.classList.remove('unread');
                });
                updateNotificationCount();
            });
        }
        
        function updateNotificationCount() {
            const unreadCount = document.querySelectorAll('.notification-item.unread').length;
            if (notificationBadge) {
                if (unreadCount > 0) {
                    notificationBadge.textContent = unreadCount;
                    notificationBadge.style.display = 'flex';
                } else {
                    notificationBadge.style.display = 'none';
                }
            }
        }
    }
    
    // Quick Upload Modal
    const quickUploadBtn = document.getElementById('quickUploadBtn');
    const uploadModal = document.getElementById('uploadModal');
    const closeUploadModal = document.getElementById('closeUploadModal');
    const browseFiles = document.getElementById('browseFiles');
    const fileUpload = document.getElementById('fileUpload');
    
    if (quickUploadBtn && uploadModal) {
        quickUploadBtn.addEventListener('click', function() {
            uploadModal.classList.add('show');
        });
    }
    
    if (closeUploadModal) {
        closeUploadModal.addEventListener('click', function() {
            uploadModal.classList.remove('show');
        });
    }
    
    if (browseFiles && fileUpload) {
        browseFiles.addEventListener('click', function() {
            fileUpload.click();
        });
    }
    
    // Close modal when clicking outside
    if (uploadModal) {
        uploadModal.addEventListener('click', function(e) {
            if (e.target === uploadModal) {
                uploadModal.classList.remove('show');
            }
        });
    }
    
    // File upload handling
    if (fileUpload) {
        fileUpload.addEventListener('change', function(e) {
            const files = e.target.files;
            if (files.length > 0) {
                // In a real app, you would upload files here
                alert(`${files.length} file(s) selected for upload. In a real app, these would be uploaded to your server.`);
                
                // Reset file input
                fileUpload.value = '';
                
                // Close modal after a delay
                setTimeout(() => {
                    uploadModal.classList.remove('show');
                }, 1000);
            }
        });
    }
    
    // New Event Button
    const newEventBtn = document.getElementById('newEventBtn');
    if (newEventBtn) {
        newEventBtn.addEventListener('click', function() {
            window.location.href = 'add_event.php';
        });
    }
    
    // Quick Action Button
    const quickActionBtn = document.getElementById('quickActionBtn');
    if (quickActionBtn) {
        quickActionBtn.addEventListener('click', function() {
            // Show quick actions modal or dropdown
            alert('Quick Actions: Choose an action from the sidebar or use the quick actions panel on the right.');
        });
    }
    
    // Table row actions
    const viewBtns = document.querySelectorAll('.view-btn');
    const editBtns = document.querySelectorAll('.edit-btn');
    const qrBtns = document.querySelectorAll('.qr-btn');
    
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const eventName = row.querySelector('.event-name span').textContent;
            alert(`Viewing event: ${eventName}`);
            // In real app: window.location.href = `view_event.php?id=${eventId}`;
        });
    });
    
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const eventName = row.querySelector('.event-name span').textContent;
            alert(`Editing event: ${eventName}`);
            // In real app: window.location.href = `edit_event.php?id=${eventId}`;
        });
    });
    
    qrBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const eventName = row.querySelector('.event-name span').textContent;
            alert(`Generating QR code for: ${eventName}`);
            // In real app: window.location.href = `generate_qr.php?event=${eventId}`;
        });
    });
    
    // Event list item click
    const eventItems = document.querySelectorAll('.event-item');
    eventItems.forEach(item => {
        item.addEventListener('click', function(e) {
            if (!e.target.classList.contains('event-action')) {
                const eventTitle = this.querySelector('.event-title').textContent;
                alert(`Opening event: ${eventTitle}`);
                // In real app: window.location.href = `event_details.php?name=${encodeURIComponent(eventTitle)}`;
            }
        });
    });
    
    // Quick actions items
    const quickActions = document.querySelectorAll('.quick-action');
    quickActions.forEach(action => {
        action.addEventListener('click', function(e) {
            e.preventDefault();
            const actionTitle = this.querySelector('h4').textContent;
            
            // Simulate loading
            this.style.opacity = '0.7';
            setTimeout(() => {
                this.style.opacity = '1';
                alert(`Redirecting to: ${actionTitle}`);
                // In real app, follow the link href
                window.location.href = this.getAttribute('href');
            }, 300);
        });
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    alert(`Searching for: "${searchTerm}"`);
                    // In real app: window.location.href = `search.php?q=${encodeURIComponent(searchTerm)}`;
                }
            }
        });
    }
    
    // Logout confirmation
    const logoutLinks = document.querySelectorAll('.logout-link');
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    });
    
    // Update storage progress animation
    const progressBar = document.querySelector('.progress-bar');
    if (progressBar) {
        // Animate progress bar on load
        setTimeout(() => {
            const width = progressBar.style.width;
            progressBar.style.width = '0';
            setTimeout(() => {
                progressBar.style.width = width;
            }, 300);
        }, 500);
    }
    
    // Auto-refresh notifications count every minute
    setInterval(() => {
        // Simulate checking for new notifications
        const hasNewNotifications = Math.random() > 0.7; // 30% chance
        if (hasNewNotifications && notificationBadge) {
            const currentCount = parseInt(notificationBadge.textContent) || 0;
            notificationBadge.textContent = currentCount + 1;
            notificationBadge.style.display = 'flex';
            
            // Add notification animation
            notificationBadge.style.animation = 'none';
            setTimeout(() => {
                notificationBadge.style.animation = 'pulse 0.5s ease';
            }, 10);
        }
    }, 60000); // Every minute
    
    // Add CSS for pulse animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        /* Active menu item indicator */
        .menu-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: #4f46e5;
            border-radius: 0 2px 2px 0;
        }
        
        /* Loading animation for buttons */
        .btn.loading {
            position: relative;
            color: transparent !important;
        }
        
        .btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin: -10px 0 0 -10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992 && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    });
    
    // Initialize tooltips
    const tooltipElements = document.querySelectorAll('[title]');
    tooltipElements.forEach(el => {
        el.addEventListener('mouseenter', function() {
            // In a real app, you might want to use a proper tooltip library
            // This is just for demonstration
        });
    });
});