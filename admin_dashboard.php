<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if user is admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: camera_dashboard.php');
    exit();
}

include("config.php");

// Get dashboard statistics FOR ADMIN (all data, not just specific user)
try {
    // Total Events (ALL events in system)
    $events_stmt = $conn->prepare("SELECT COUNT(*) as total FROM events");
    $events_stmt->execute();
    $events_data = $events_stmt->fetch(PDO::FETCH_ASSOC);
    $total_events = $events_data['total'];
    
    // Total Photos (ALL photos in system)
    $photos_stmt = $conn->prepare("SELECT COUNT(*) as total FROM photos");
    $photos_stmt->execute();
    $photos_data = $photos_stmt->fetch(PDO::FETCH_ASSOC);
    $total_photos = $photos_data['total'];
    
    // Today's Uploads (ALL uploads today)
    $today = date('Y-m-d');
    $today_stmt = $conn->prepare("SELECT COUNT(*) as total FROM photos WHERE DATE(uploaded_at) = :today");
    $today_stmt->bindParam(':today', $today, PDO::PARAM_STR);
    $today_stmt->execute();
    $today_data = $today_stmt->fetch(PDO::FETCH_ASSOC);
    $today_uploads = $today_data['total'];
    
    // Total Camera Men
    $camera_stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'camera_man'");
    $camera_stmt->execute();
    $camera_data = $camera_stmt->fetch(PDO::FETCH_ASSOC);
    $total_camera_men = $camera_data['total'];
    
    // Recent Events (last 5 events from ALL users)
    $recent_stmt = $conn->prepare("SELECT e.*, u.name as camera_man_name 
                                   FROM events e 
                                   LEFT JOIN users u ON e.user_id = u.user_id 
                                   ORDER BY e.created_at DESC LIMIT 5");
    $recent_stmt->execute();
    $recent_events = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Upcoming Events (next 7 days from ALL users)
    $next_week = date('Y-m-d', strtotime('+7 days'));
    $upcoming_stmt = $conn->prepare("SELECT e.*, u.name as camera_man_name 
                                     FROM events e 
                                     LEFT JOIN users u ON e.user_id = u.user_id 
                                     WHERE e.event_date BETWEEN :today AND :next_week 
                                     ORDER BY e.event_date ASC LIMIT 5");
    $upcoming_stmt->bindParam(':today', $today, PDO::PARAM_STR);
    $upcoming_stmt->bindParam(':next_week', $next_week, PDO::PARAM_STR);
    $upcoming_stmt->execute();
    $upcoming_events = $upcoming_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Recent Uploads (last 10 photos)
    $uploads_stmt = $conn->prepare("SELECT p.*, e.event_name, u.name as uploaded_by 
                                    FROM photos p 
                                    JOIN events e ON p.event_id = e.event_id 
                                    LEFT JOIN users u ON e.user_id = u.user_id 
                                    ORDER BY p.uploaded_at DESC LIMIT 5");
    $uploads_stmt->execute();
    $recent_uploads = $uploads_stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Handle error gracefully
    $total_events = 0;
    $total_photos = 0;
    $today_uploads = 0;
    $total_camera_men = 0;
    $recent_events = [];
    $upcoming_events = [];
    $recent_uploads = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PhotoGallery</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link rel="stylesheet" href="admin.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    
    <style>
        /* Additional styles for admin-specific features */
        .admin-badge {
            background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-left: 10px;
        }
        
        .camera-man-tag {
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
            margin-left: 8px;
        }
        
        .admin-stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        
        .admin-stats h2 {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .stat-summary-item {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        
        .stat-summary-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-summary-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .quick-admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .quick-admin-btn {
            background: white;
            color: #333;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }
        
        .quick-admin-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .recent-uploads-table {
            margin-top: 20px;
        }
        
        .upload-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #e0e0e0;
        }
        
        @media (max-width: 768px) {
            .stats-summary {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .quick-admin-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Dashboard Wrapper -->
    <div class="dashboard-wrapper">
        
        <!-- Sidebar (Same as before) -->
        <aside class="dashboard-sidebar">
            <!-- Sidebar Header -->
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-camera"></i>
                    <div class="logo-text">
                        <span class="logo-primary">Photo</span>
                        <span class="logo-secondary">Gallery</span>
                    </div>
                </div>
                <div class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
            
            <!-- User Profile -->
            <div class="sidebar-profile">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($_SESSION['name'], 0, 2)); ?>
                </div>
                <div class="profile-info">
                    <h4 class="profile-name"><?php echo htmlspecialchars($_SESSION['name']); ?>
                        <span class="admin-badge">ADMIN</span>
                    </h4>
                    <p class="profile-role"><?php echo ucfirst($_SESSION['role']); ?></p>
                </div>
            </div>
            
            <!-- Sidebar Menu -->
            <nav class="sidebar-menu">
                <ul class="menu-list">
                    <li class="menu-item active">
                        <a href="admin_dashboard.php" class="menu-link">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="add_event.php" class="menu-link">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add Event</span>
                        </a>
                    </li>

                    <li class="menu-item">
                        <a href="upload_event_photos.php" class="menu-link">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Upload Photos</span>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="upload_gallery_photo.php" class="menu-link">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Upload gallery Photos</span>
                        </a>
                    </li>

                
                <!-- Divider -->
                <div class="menu-divider"></div>
                
                <!-- Bottom Menu -->
                <ul class="menu-list menu-bottom">
                    <li class="menu-item">
                        <a href="admin_profile.php" class="menu-link">
                            <i class="fas fa-user-circle"></i>
                            <span>Admin Profile</span>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="logout.php" class="menu-link logout-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <p class="version">v1.0.0</p>
                <p class="copyright">© <?php echo date('Y'); ?> PhotoGallery</p>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="dashboard-content">
            
            <!-- Top Navigation Bar -->
            <header class="dashboard-header">
                <div class="header-left">
                    <h1 class="page-title">Admin Dashboard 
                        <span style="font-size: 14px; color: #667eea; margin-left: 10px;">
                            <i class="fas fa-shield-alt"></i> Super Admin Panel
                        </span>
                    </h1>
                    <nav class="breadcrumb">
                        <a href="admin_dashboard.php">Home</a>
                        <span>/</span>
                        <span>Admin Dashboard</span>
                    </nav>
                </div>
                
                <div class="header-right">
                    <!-- Search -->
                    <div class="header-search">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search events, photos, users..." class="search-input">
                    </div>
                    
                    <!-- Notifications -->
                    <div class="header-notifications">
                        <button class="notification-btn" id="notificationBtn">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge"><?php echo min($today_uploads, 9); ?></span>
                        </button>
                        <div class="notification-dropdown" id="notificationDropdown">
                            <div class="notification-header">
                                <h4>System Notifications</h4>
                                <a href="#" class="mark-all-read">Mark all as read</a>
                            </div>
                            <div class="notification-list">
                                <?php if ($today_uploads > 0): ?>
                                <div class="notification-item unread">
                                    <div class="notification-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p><?php echo $today_uploads; ?> new photos uploaded today</p>
                                        <span class="notification-time">Today</span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (count($upcoming_events) > 0): ?>
                                <div class="notification-item unread">
                                    <div class="notification-icon">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p><?php echo count($upcoming_events); ?> upcoming events this week</p>
                                        <span class="notification-time">This week</span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <div class="notification-item">
                                    <div class="notification-icon">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p>System storage at 24% capacity</p>
                                        <span class="notification-time">Yesterday</span>
                                    </div>
                                </div>
                            </div>
                            <div class="notification-footer">
                                <a href="admin_notifications.php">View All Notifications</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="header-actions">
                        <a href="add_event.php" class="action-btn" title="Add Event">
                            <i class="fas fa-plus"></i>
                        </a>
                        <a href="manage_camera_men.php" class="action-btn" title="Manage Camera Men">
                            <i class="fas fa-users"></i>
                        </a>
                    </div>
                    
                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </header>
            
            <!-- Dashboard Content -->
            <div class="content-wrapper">
                
                <!-- Welcome Section -->
                <div class="welcome-section">
                    <div class="welcome-content">
                        <h2>Welcome, Super Admin <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
                        <p>You're managing the entire PhotoGallery system with <?php echo $total_events; ?> events and <?php echo $total_photos; ?> photos.</p>
                    </div>
                    <div class="welcome-actions">
                        <button class="btn btn-primary" id="quickActionBtn">
                            <i class="fas fa-bolt"></i>
                            Quick Admin Actions
                        </button>
                    </div>
                </div>
                
                <!-- Admin Overview Stats -->
                <div class="admin-stats">
                    <h2><i class="fas fa-chart-pie"></i> System Overview</h2>
                    <div class="stats-summary">
                        <div class="stat-summary-item">
                            <div class="stat-summary-number"><?php echo $total_events; ?></div>
                            <div class="stat-summary-label">Total Events</div>
                        </div>
                        <div class="stat-summary-item">
                            <div class="stat-summary-number"><?php echo $total_photos; ?></div>
                            <div class="stat-summary-label">Total Photos</div>
                        </div>
                        <div class="stat-summary-item">
                            <div class="stat-summary-number"><?php echo $total_camera_men; ?></div>
                            <div class="stat-summary-label">Camera Men</div>
                        </div>
                        <div class="stat-summary-item">
                            <div class="stat-summary-number"><?php echo $today_uploads; ?></div>
                            <div class="stat-summary-label">Today's Uploads</div>
                        </div>
                    </div>
                    
                    <div class="quick-admin-actions">
                        <a href="add_event.php" class="quick-admin-btn">
                            <i class="fas fa-plus-circle"></i> Add Event
                        </a>

                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: rgba(79, 70, 229, 0.1); color: #4f46e5;">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number"><?php echo $total_events; ?></h3>
                            <p class="stat-label">Total Events</p>
                            <p class="stat-subtext">Across all camera men</p>
                        </div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>View All</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fas fa-images"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number"><?php echo $total_photos; ?></h3>
                            <p class="stat-label">Total Photos</p>
                            <p class="stat-subtext">System-wide uploads</p>
                        </div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>View Gallery</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number"><?php echo $total_camera_men; ?></h3>
                            <p class="stat-label">Camera Men</p>
                            <p class="stat-subtext">Active photographers</p>
                        </div>
                        <div class="stat-trend neutral">
                            <span>Manage</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number"><?php echo $today_uploads; ?></h3>
                            <p class="stat-label">Today's Activity</p>
                            <p class="stat-subtext">Photos uploaded today</p>
                        </div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>View Logs</span>
                        </div>
                    </div>
                </div>
                
                <!-- Main Content Grid -->
                <div class="content-grid">
                    
                    <!-- Recent Events Table -->
                    <div class="content-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-history"></i>
                                Recent Events (All Users)
                            </h3>
                            <a href="all_events.php" class="card-link">View All Events</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Event Name</th>
                                            <th>Client</th>
                                            <th>Camera Man</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($recent_events) > 0): ?>
                                            <?php foreach ($recent_events as $event): ?>
                                            <tr>
                                                <td>
                                                    <div class="event-name">
                                                        <i class="fas fa-calendar"></i>
                                                        <span><?php echo htmlspecialchars($event['event_name']); ?></span>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($event['client_name']); ?></td>
                                                <td>
                                                    <span class="camera-man-tag">
                                                        <?php echo htmlspecialchars($event['camera_man_name'] ?? 'Not Assigned'); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="date-cell">
                                                        <i class="far fa-calendar"></i>
                                                        <span><?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="table-actions">
                                                        <a href="event_photos.php?event_id=<?php echo $event['event_id']; ?>" class="action-btn view-btn" title="View Photos">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="upload_event_photos.php?event_id=<?php echo $event['event_id']; ?>" class="action-btn edit-btn" title="Upload Photos">
                                                            <i class="fas fa-upload"></i>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="empty-state">
                                                    <i class="fas fa-calendar-times"></i>
                                                    <p>No events found in system.</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Sidebar -->
                    <div class="content-sidebar">
                        
                        <!-- Recent Uploads -->
                        <div class="sidebar-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    Recent Uploads
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php if (count($recent_uploads) > 0): ?>
                                    <div class="recent-uploads-table">
                                        <table style="width: 100%;">
                                            <?php foreach ($recent_uploads as $upload): ?>
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #f0f0f0;">
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                        <img src="<?php echo htmlspecialchars($upload['photo_url']); ?>" 
                                                             alt="Photo" 
                                                             class="upload-thumb"
                                                             onerror="this.src='https://via.placeholder.com/50x50/e0e0e0/666?text=IMG'">
                                                        <div>
                                                            <div style="font-weight: 500; font-size: 13px;">
                                                                <?php echo htmlspecialchars(substr($upload['event_name'], 0, 20)); ?>...
                                                            </div>
                                                            <div style="font-size: 11px; color: #666;">
                                                                <?php echo htmlspecialchars($upload['uploaded_by'] ?? 'System'); ?> • 
                                                                <?php echo date('h:i A', strtotime($upload['uploaded_at'])); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="empty-state small">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>No recent uploads</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Upcoming Events -->
                        <div class="sidebar-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-calendar-check"></i>
                                    Upcoming Events
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php if (count($upcoming_events) > 0): ?>
                                    <div class="event-list">
                                        <?php foreach ($upcoming_events as $event): ?>
                                        <div class="event-item">
                                            <div class="event-date">
                                                <span class="event-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                                <span class="event-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                                            </div>
                                            <div class="event-details">
                                                <h4 class="event-title"><?php echo htmlspecialchars(substr($event['event_name'], 0, 25)); ?>...</h4>
                                                <p class="event-client">
                                                    <?php echo htmlspecialchars($event['client_name']); ?>
                                                    <?php if ($event['camera_man_name']): ?>
                                                        <span style="font-size: 11px; color: #667eea;">• <?php echo htmlspecialchars($event['camera_man_name']); ?></span>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <a href="upload_event_photos.php?event_id=<?php echo $event['event_id']; ?>" class="event-action">
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="empty-state small">
                                        <i class="fas fa-calendar-plus"></i>
                                        <p>No upcoming events</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- System Status -->
                        <div class="sidebar-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-server"></i>
                                    System Status
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="system-status">
                                    <div class="status-item">
                                        <div class="status-label">Database</div>
                                        <div class="status-value">
                                            <span class="status-indicator active"></span>
                                            Online
                                        </div>
                                    </div>
                                    <div class="status-item">
                                        <div class="status-label">Upload Service</div>
                                        <div class="status-value">
                                            <span class="status-indicator active"></span>
                                            Running
                                        </div>
                                    </div>
                                    <div class="status-item">
                                        <div class="status-label">Storage</div>
                                        <div class="status-value">
                                            <span class="status-indicator warning"></span>
                                            24% used
                                        </div>
                                    </div>
                                    <div class="status-item">
                                        <div class="status-label">Last Backup</div>
                                        <div class="status-value">
                                            <span class="status-indicator active"></span>
                                            Today, 02:00 AM
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Admin Dashboard JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Quick Actions Dropdown
            const quickActionBtn = document.getElementById('quickActionBtn');
            if (quickActionBtn) {
                quickActionBtn.addEventListener('click', function() {
                    alert('Quick Admin Actions:\n1. Add New Camera Man\n2. System Backup\n3. Generate Reports\n4. View System Logs');
                });
            }
            
            // Notification Toggle
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationDropdown = document.getElementById('notificationDropdown');
            
            if (notificationBtn && notificationDropdown) {
                notificationBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notificationDropdown.classList.toggle('show');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function() {
                    notificationDropdown.classList.remove('show');
                });
            }
            
            // Sidebar Toggle
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const sidebar = document.querySelector('.dashboard-sidebar');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                });
            }
            
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('mobile-open');
                });
            }
            
            // Auto-refresh dashboard every 60 seconds
            setTimeout(function() {
                window.location.reload();
            }, 60000); // 60 seconds
        });
    </script>
</body>
</html>