<?php
// Include database configuration
require_once 'config.php';

// Initialize variables
$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;
$event = null;
$photos = [];
$error_message = '';

// Validate event_id
if ($event_id <= 0) {
    $error_message = "Invalid Event ID. Please check the URL.";
} else {
    try {
        // Fetch event details
        $stmt = $conn->prepare("SELECT * FROM events WHERE event_id = :event_id");
        $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
        $stmt->execute();
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$event) {
            $error_message = "Event not found. Please check the Event ID.";
        } else {
            // Fetch photos for this event
            $stmt = $conn->prepare("SELECT * FROM photos WHERE event_id = :event_id ORDER BY uploaded_at DESC");
            $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
            $stmt->execute();
            $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        $error_message = "Database error: " . $e->getMessage();
    }
}

// Handle photo download
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['download_photo'])) {
    $photo_id = intval($_POST['photo_id']);
    $photo_url = $_POST['photo_url'];
    
    // Fetch photo details
    $stmt = $conn->prepare("SELECT * FROM photos WHERE photo_id = :photo_id AND event_id = :event_id");
    $stmt->bindParam(':photo_id', $photo_id, PDO::PARAM_INT);
    $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
    $stmt->execute();
    $photo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($photo) {
        // Log the download
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $log_stmt = $conn->prepare("INSERT INTO download_logs (event_id, photo_id, ip_address) VALUES (:event_id, :photo_id, :ip_address)");
        $log_stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
        $log_stmt->bindParam(':photo_id', $photo_id, PDO::PARAM_INT);
        $log_stmt->bindParam(':ip_address', $ip_address);
        $log_stmt->execute();
        
        // Set headers for download
        $filename = basename($photo_url);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($photo_url));
        readfile($photo_url);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['event_name'] ?? 'Event Photos'); ?> - Wedding Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header Styles */
        .event-header {
            background: linear-gradient(135deg, #1976d2 0%, #42a5f5 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(25, 118, 210, 0.2);
        }
        
        .event-header h1 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .event-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 15px;
            font-size: 15px;
            opacity: 0.95;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .meta-item i {
            font-size: 16px;
        }
        
        .photo-count {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
            margin-top: 10px;
        }
        
        /* Error Message */
        .error-box {
            background-color: #ffebee;
            border-left: 4px solid #f44336;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            margin: 50px auto;
            max-width: 600px;
        }
        
        .error-box i {
            font-size: 48px;
            color: #f44336;
            margin-bottom: 15px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .empty-state i {
            font-size: 64px;
            color: #bdbdbd;
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            color: #666;
            margin-bottom: 10px;
        }
        
        /* Photo Grid */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .photo-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
        
        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .photo-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            cursor: pointer;
            background-color: #f0f0f0;
        }
        
        .photo-info {
            padding: 18px;
        }
        
        .photo-date {
            color: #666;
            font-size: 13px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .photo-actions {
            display: flex;
            gap: 10px;
        }
        
        /* Button Styles */
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            flex: 1;
        }
        
        .btn-view {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .btn-view:hover {
            background-color: #bbdefb;
        }
        
        .btn-download {
            background-color: #1976d2;
            color: white;
        }
        
        .btn-download:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(25, 118, 210, 0.2);
        }
        
        .btn-download:active {
            transform: translateY(0);
        }
        
        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.85);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 900px;
            max-height: 90vh;
            overflow: hidden;
            position: relative;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        
        .modal-overlay.active .modal-content {
            transform: scale(1);
        }
        
        .modal-header {
            padding: 20px;
            background-color: #f5f7fa;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .modal-header h3 {
            color: #1976d2;
            margin-bottom: 8px;
        }
        
        .modal-event-details {
            color: #666;
            font-size: 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .modal-body {
            padding: 30px;
            text-align: center;
            max-height: 60vh;
            overflow-y: auto;
        }
        
        .modal-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Navigation Arrows */
        .nav-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(25, 118, 210, 0.9);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
            z-index: 1001;
        }
        
        .nav-arrow:hover {
            background: #1565c0;
            transform: translateY(-50%) scale(1.1);
        }
        
        .nav-prev {
            left: 20px;
        }
        
        .nav-next {
            right: 20px;
        }
        
        /* Close Button */
        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            border: none;
            z-index: 1002;
            transition: all 0.3s ease;
        }
        
        .close-modal:hover {
            background: rgba(0, 0, 0, 0.8);
            transform: rotate(90deg);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .photo-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .event-header {
                padding: 20px;
            }
            
            .event-header h1 {
                font-size: 26px;
            }
            
            .event-meta {
                flex-direction: column;
                gap: 10px;
            }
            
            .modal-content {
                width: 95%;
                max-height: 95vh;
            }
            
            .nav-arrow {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
            
            .nav-prev {
                left: 10px;
            }
            
            .nav-next {
                right: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .photo-grid {
                grid-template-columns: 1fr;
            }
            
            .photo-actions {
                flex-direction: column;
            }
            
            .container {
                padding: 15px;
            }
        }
        
        /* Loading Animation */
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        /* Download Form */
        .download-form {
            display: inline;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($error_message): ?>
            <div class="error-box">
                <i class="fas fa-exclamation-triangle"></i>
                <h2>Oops! Something went wrong</h2>
                <p><?php echo htmlspecialchars($error_message); ?></p>
                <p style="margin-top: 15px;">
                    <a href="javascript:history.back()" style="color: #1976d2; text-decoration: none;">
                        <i class="fas fa-arrow-left"></i> Go Back
                    </a>
                </p>
            </div>
        <?php elseif ($event): ?>
            <!-- Event Header -->
            <div class="event-header">
                <h1><?php echo htmlspecialchars($event['event_name']); ?></h1>
                <div class="event-meta">
                    <div class="meta-item">
                        <i class="fas fa-user"></i>
                        <span><?php echo htmlspecialchars($event['client_name']); ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($event['address']); ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span><?php echo date('F j, Y', strtotime($event['event_date'])); ?></span>
                    </div>
                    <?php if ($event['client_phone']): ?>
                    <div class="meta-item">
                        <i class="fas fa-phone"></i>
                        <span><?php echo htmlspecialchars($event['client_phone']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="photo-count">
                    <i class="fas fa-camera"></i> Total Photos: <?php echo count($photos); ?>
                </div>
            </div>
            
            <!-- Photo Gallery -->
            <?php if (count($photos) > 0): ?>
                <div class="photo-grid">
                    <?php foreach ($photos as $index => $photo): ?>
                        <div class="photo-card" data-photo-id="<?php echo $photo['photo_id']; ?>">
                            <img src="<?php echo htmlspecialchars($photo['photo_url']); ?>" 
                                 alt="Event Photo" 
                                 class="photo-image"
                                 onclick="openModal(<?php echo $index; ?>)"
                                 onerror="this.src='https://via.placeholder.com/400x300/e0e0e0/666?text=Photo+Not+Found'">
                            
                            <div class="photo-info">
                                <div class="photo-date">
                                    <i class="far fa-clock"></i>
                                    Uploaded: <?php echo date('M d, Y', strtotime($photo['uploaded_at'])); ?>
                                </div>
                                
                                <div class="photo-actions">
                                    <button class="btn btn-view" onclick="openModal(<?php echo $index; ?>)">
                                        <i class="fas fa-expand"></i> View
                                    </button>
                                    
                                    <form method="POST" class="download-form">
                                        <input type="hidden" name="download_photo" value="1">
                                        <input type="hidden" name="photo_id" value="<?php echo $photo['photo_id']; ?>">
                                        <input type="hidden" name="photo_url" value="<?php echo htmlspecialchars($photo['photo_url']); ?>">
                                        <button type="submit" class="btn btn-download">
                                            <i class="fas fa-download"></i> Download
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-images"></i>
                    <h3>No Photos Uploaded Yet</h3>
                    <p>Photos will appear here once they are uploaded by the photographer.</p>
                    <p style="margin-top: 15px; color: #888; font-size: 14px;">
                        Event ID: <?php echo $event_id; ?>
                    </p>
                </div>
            <?php endif; ?>
            
            <!-- Image Modal -->
            <div class="modal-overlay" id="imageModal">
                <div class="modal-content">
                    <button class="close-modal" onclick="closeModal()">
                        <i class="fas fa-times"></i>
                    </button>
                    
                    <div class="modal-header">
                        <h3 id="modalEventName"><?php echo htmlspecialchars($event['event_name']); ?></h3>
                        <div class="modal-event-details">
                            <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($event['client_name']); ?></span>
                            <span><i class="fas fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($event['event_date'])); ?></span>
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['address']); ?></span>
                        </div>
                    </div>
                    
                    <div class="modal-body">
                        <img id="modalImage" src="" alt="Event Photo" class="modal-image">
                        <div style="margin-top: 20px; color: #666; font-size: 14px;">
                            <p id="modalPhotoDate"></p>
                            <p>Photo ID: <span id="modalPhotoId"></span></p>
                        </div>
                    </div>
                    
                    <button class="nav-arrow nav-prev" onclick="changePhoto(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="nav-arrow nav-next" onclick="changePhoto(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Store photo data for modal navigation
        const photos = <?php echo json_encode($photos); ?>;
        const eventData = <?php echo json_encode($event); ?>;
        let currentPhotoIndex = 0;
        
        // Open modal with specific photo
        function openModal(index) {
            currentPhotoIndex = index;
            const photo = photos[index];
            
            if (photo) {
                document.getElementById('modalImage').src = photo.photo_url;
                document.getElementById('modalPhotoDate').innerHTML = 
                    `<i class="far fa-clock"></i> Uploaded: ${new Date(photo.uploaded_at).toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric' 
                    })}`;
                document.getElementById('modalPhotoId').textContent = photo.photo_id;
                
                // Show modal with animation
                const modal = document.getElementById('imageModal');
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }
        
        // Close modal
        function closeModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        // Navigate between photos in modal
        function changePhoto(direction) {
            currentPhotoIndex += direction;
            
            // Wrap around if at ends
            if (currentPhotoIndex < 0) {
                currentPhotoIndex = photos.length - 1;
            } else if (currentPhotoIndex >= photos.length) {
                currentPhotoIndex = 0;
            }
            
            openModal(currentPhotoIndex);
        }
        
        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('imageModal');
            if (modal.classList.contains('active')) {
                if (e.key === 'Escape') {
                    closeModal();
                } else if (e.key === 'ArrowLeft') {
                    changePhoto(-1);
                } else if (e.key === 'ArrowRight') {
                    changePhoto(1);
                }
            }
        });
        
        // Click outside modal to close
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Image error handling
        document.querySelectorAll('.photo-image').forEach(img => {
            img.addEventListener('error', function() {
                this.src = 'https://via.placeholder.com/400x300/e0e0e0/666?text=Photo+Not+Found';
            });
        });
        
        // Smooth scroll to top when page loads
        window.addEventListener('load', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>