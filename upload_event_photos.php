<?php
// Include database configuration
require_once 'config.php';

// Initialize variables
$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;
$event = null;
$photos = [];
$error_message = '';
$success_message = '';
$uploaded_photos = [];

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
            // Fetch existing photos for this event
            $stmt = $conn->prepare("SELECT * FROM photos WHERE event_id = :event_id ORDER BY uploaded_at DESC");
            $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
            $stmt->execute();
            $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        $error_message = "Database error: " . $e->getMessage();
    }
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['photos'])) {
    if ($event_id > 0 && $event) {
        $uploaded_files = $_FILES['photos'];
        $upload_count = 0;
        
        // Create uploads directory if it doesn't exist
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Allowed file types
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        foreach ($uploaded_files['name'] as $index => $name) {
            // Skip empty files
            if ($uploaded_files['error'][$index] !== UPLOAD_ERR_OK) {
                continue;
            }
            
            $tmp_name = $uploaded_files['tmp_name'][$index];
            $file_size = $uploaded_files['size'][$index];
            $file_type = $uploaded_files['type'][$index];
            
            // Validate file type
            if (!in_array($file_type, $allowed_types)) {
                $error_message = "Invalid file type for '$name'. Only JPG, PNG, and WEBP are allowed.";
                continue;
            }
            
            // Validate file size
            if ($file_size > $max_size) {
                $error_message = "File '$name' is too large. Maximum size is 5MB.";
                continue;
            }
            
            // Generate unique filename
            $file_extension = pathinfo($name, PATHINFO_EXTENSION);
            $unique_name = 'event_' . $event_id . '_' . uniqid() . '_' . time() . '.' . strtolower($file_extension);
            $destination = $upload_dir . $unique_name;
            
            // Move uploaded file
            if (move_uploaded_file($tmp_name, $destination)) {
                try {
                    // Insert into photos table
                    $stmt = $conn->prepare("INSERT INTO photos (event_id, photo_url) VALUES (:event_id, :photo_url)");
                    $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
                    $stmt->bindParam(':photo_url', $destination);
                    $stmt->execute();
                    
                    $photo_id = $conn->lastInsertId();
                    
                    // Insert into gallery table
                    $stmt = $conn->prepare("INSERT INTO gallery (event_id, photo_id, photo_url, source_type) 
                                          VALUES (:event_id, :photo_id, :photo_url, 'event_photo')");
                    $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
                    $stmt->bindParam(':photo_id', $photo_id, PDO::PARAM_INT);
                    $stmt->bindParam(':photo_url', $destination);
                    $stmt->execute();
                    
                    $upload_count++;
                    
                    // Store uploaded photo info for display
                    $uploaded_photos[] = [
                        'photo_id' => $photo_id,
                        'photo_url' => $destination,
                        'name' => $name
                    ];
                    
                } catch (PDOException $e) {
                    // Rollback: delete the uploaded file
                    if (file_exists($destination)) {
                        unlink($destination);
                    }
                    $error_message = "Database error: " . $e->getMessage();
                }
            }
        }
        
        if ($upload_count > 0) {
            $success_message = "$upload_count photo(s) uploaded successfully!";
            
            // Refresh photos list
            $stmt = $conn->prepare("SELECT * FROM photos WHERE event_id = :event_id ORDER BY uploaded_at DESC");
            $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
            $stmt->execute();
            $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}

// Handle photo deletion
if (isset($_GET['delete_photo'])) {
    $photo_id = intval($_GET['delete_photo']);
    
    try {
        // Get photo details
        $stmt = $conn->prepare("SELECT * FROM photos WHERE photo_id = :photo_id AND event_id = :event_id");
        $stmt->bindParam(':photo_id', $photo_id, PDO::PARAM_INT);
        $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
        $stmt->execute();
        $photo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($photo) {
            // Delete from gallery table first (due to foreign key)
            $stmt = $conn->prepare("DELETE FROM gallery WHERE photo_id = :photo_id");
            $stmt->bindParam(':photo_id', $photo_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Delete from photos table (cascade will handle gallery)
            $stmt = $conn->prepare("DELETE FROM photos WHERE photo_id = :photo_id");
            $stmt->bindParam(':photo_id', $photo_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Delete actual file
            if (file_exists($photo['photo_url'])) {
                unlink($photo['photo_url']);
            }
            
            $success_message = "Photo deleted successfully!";
            
            // Refresh photos list
            $stmt = $conn->prepare("SELECT * FROM photos WHERE event_id = :event_id ORDER BY uploaded_at DESC");
            $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
            $stmt->execute();
            $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        $error_message = "Error deleting photo: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photos - Wedding Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header Styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .page-header h1 {
            color: #1976d2;
            font-size: 28px;
        }
        
        .back-link {
            color: #1976d2;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        /* Event Info Card */
        .event-info {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #1976d2;
        }
        
        .event-info h2 {
            color: #1976d2;
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .event-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .detail-item i {
            color: #1976d2;
            margin-top: 3px;
        }
        
        /* Upload Section */
        .upload-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .upload-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .upload-form {
            background-color: #f8f9fa;
            border: 2px dashed #1976d2;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .upload-form.dragover {
            background-color: #e3f2fd;
            border-color: #0d47a1;
        }
        
        .upload-icon {
            font-size: 48px;
            color: #1976d2;
            margin-bottom: 15px;
        }
        
        .file-input {
            display: none;
        }
        
        .file-label {
            display: inline-block;
            background-color: #1976d2;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }
        
        .file-label:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
        }
        
        .file-hint {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        
        /* Preview Area */
        .preview-area {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 30px;
            max-height: 300px;
            overflow-y: auto;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        
        .preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        
        .preview-img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            display: block;
        }
        
        .remove-preview {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
        }
        
        .upload-button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .upload-button:hover:not(:disabled) {
            background-color: #45a049;
            transform: translateY(-2px);
        }
        
        .upload-button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
        
        /* Messages */
        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #4CAF50;
        }
        
        .error {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #f44336;
        }
        
        /* Photos Grid */
        .photos-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-header h3 {
            color: #333;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .photo-count {
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .photos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }
        
        .photo-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            border: 1px solid #e0e0e0;
        }
        
        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }
        
        .photo-thumb {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
            cursor: pointer;
        }
        
        .photo-info {
            padding: 15px;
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
        
        .action-btn {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.3s ease;
        }
        
        .view-btn {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .view-btn:hover {
            background-color: #bbdefb;
        }
        
        .delete-btn {
            background-color: #ffebee;
            color: #f44336;
        }
        
        .delete-btn:hover {
            background-color: #ffcdd2;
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
            max-width: 800px;
            max-height: 90vh;
            overflow: hidden;
            position: relative;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        
        .modal-overlay.active .modal-content {
            transform: scale(1);
        }
        
        .modal-body {
            padding: 30px;
            text-align: center;
        }
        
        .modal-image {
            max-width: 100%;
            max-height: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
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
        
        /* Delete Confirmation Modal */
        .confirm-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1001;
            align-items: center;
            justify-content: center;
        }
        
        .confirm-modal.active {
            display: flex;
        }
        
        .confirm-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }
        
        .confirm-icon {
            font-size: 48px;
            color: #f44336;
            margin-bottom: 20px;
        }
        
        .confirm-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .confirm-btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .confirm-delete {
            background-color: #f44336;
            color: white;
        }
        
        .confirm-delete:hover {
            background-color: #d32f2f;
        }
        
        .cancel-delete {
            background-color: #e0e0e0;
            color: #333;
        }
        
        .cancel-delete:hover {
            background-color: #bdbdbd;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .photos-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 15px;
            }
            
            .photo-thumb {
                height: 150px;
            }
            
            .upload-form {
                padding: 25px;
            }
            
            .event-details {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .photos-grid {
                grid-template-columns: 1fr;
            }
            
            .photo-actions {
                flex-direction: column;
            }
            
            .confirm-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-camera"></i> Upload Event Photos</h1>
            <a href="javascript:history.back()" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
        </div>
        
        <?php if ($error_message): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i>
                <div><?php echo htmlspecialchars($error_message); ?></div>
            </div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i>
                <div><?php echo htmlspecialchars($success_message); ?></div>
            </div>
        <?php endif; ?>
        
        <?php if ($event): ?>
            <!-- Event Information -->
            <div class="event-info">
                <h2><i class="fas fa-info-circle"></i> Event Information</h2>
                <div class="event-details">
                    <div class="detail-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <strong>Event:</strong><br>
                            <?php echo htmlspecialchars($event['event_name']); ?>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <strong>Client:</strong><br>
                            <?php echo htmlspecialchars($event['client_name']); ?>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Address:</strong><br>
                            <?php echo htmlspecialchars($event['address']); ?>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Event Date:</strong><br>
                            <?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Upload Section -->
            <div class="upload-section">
                <h3><i class="fas fa-cloud-upload-alt"></i> Upload New Photos</h3>
                
                <form method="POST" enctype="multipart/form-data" id="uploadForm">
                    <div class="upload-form" id="dropArea">
                        <div class="upload-icon">
                            <i class="fas fa-images"></i>
                        </div>
                        
                        <input type="file" name="photos[]" id="fileInput" class="file-input" multiple 
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        
                        <label for="fileInput" class="file-label">
                            <i class="fas fa-folder-open"></i> Choose Photos
                        </label>
                        
                        <p class="file-hint">or drag & drop files here</p>
                        <p class="file-hint">Maximum 20 files, 5MB each. Allowed: JPG, PNG, WEBP</p>
                    </div>
                    
                    <!-- Preview Area -->
                    <div class="preview-area" id="previewArea"></div>
                    
                    <button type="submit" class="upload-button" id="uploadButton" disabled>
                        <i class="fas fa-upload"></i> Upload Selected Photos
                    </button>
                </form>
            </div>
            
            <!-- Existing Photos Section -->
            <div class="photos-section">
                <div class="section-header">
                    <h3><i class="fas fa-images"></i> Event Photos</h3>
                    <div class="photo-count">
                        <?php echo count($photos); ?> photo(s)
                    </div>
                </div>
                
                <?php if (count($photos) > 0): ?>
                    <div class="photos-grid">
                        <?php foreach ($photos as $photo): ?>
                            <div class="photo-card">
                                <img src="<?php echo htmlspecialchars($photo['photo_url']); ?>" 
                                     alt="Event Photo" 
                                     class="photo-thumb"
                                     onclick="viewPhoto('<?php echo htmlspecialchars($photo['photo_url']); ?>')"
                                     onerror="this.src='https://via.placeholder.com/400x300/e0e0e0/666?text=Photo+Not+Found'">
                                
                                <div class="photo-info">
                                    <div class="photo-date">
                                        <i class="far fa-clock"></i>
                                        <?php echo date('M d, Y', strtotime($photo['uploaded_at'])); ?>
                                    </div>
                                    
                                    <div class="photo-actions">
                                        <button class="action-btn view-btn" 
                                                onclick="viewPhoto('<?php echo htmlspecialchars($photo['photo_url']); ?>')">
                                            <i class="fas fa-expand"></i> View
                                        </button>
                                        
                                        <button class="action-btn delete-btn" 
                                                onclick="confirmDelete(<?php echo $photo['photo_id']; ?>)">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <i class="fas fa-images" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                        <h3>No Photos Uploaded Yet</h3>
                        <p>Upload photos using the form above.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Image View Modal -->
            <div class="modal-overlay" id="imageModal">
                <div class="modal-content">
                    <button class="close-modal" onclick="closeModal()">
                        <i class="fas fa-times"></i>
                    </button>
                    
                    <div class="modal-body">
                        <img id="modalImage" src="" alt="Event Photo" class="modal-image">
                    </div>
                </div>
            </div>
            
            <!-- Delete Confirmation Modal -->
            <div class="confirm-modal" id="deleteModal">
                <div class="confirm-content">
                    <div class="confirm-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>Delete Photo</h3>
                    <p>Are you sure you want to delete this photo? This action cannot be undone.</p>
                    
                    <div class="confirm-buttons">
                        <button class="confirm-btn cancel-delete" onclick="closeDeleteModal()">
                            Cancel
                        </button>
                        <a href="" class="confirm-btn confirm-delete" id="confirmDeleteLink">
                            Yes, Delete
                        </a>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Error State -->
            <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <i class="fas fa-exclamation-circle" style="font-size: 72px; color: #f44336; margin-bottom: 20px;"></i>
                <h2 style="color: #333; margin-bottom: 15px;">Event Not Found</h2>
                <p style="color: #666; margin-bottom: 25px;"><?php echo htmlspecialchars($error_message); ?></p>
                <a href="javascript:history.back()" style="color: #1976d2; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Go Back
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // DOM Elements
        const fileInput = document.getElementById('fileInput');
        const dropArea = document.getElementById('dropArea');
        const previewArea = document.getElementById('previewArea');
        const uploadButton = document.getElementById('uploadButton');
        const uploadForm = document.getElementById('uploadForm');
        let selectedFiles = [];
        
        // Handle file selection
        fileInput.addEventListener('change', function(e) {
            handleFiles(e.target.files);
        });
        
        // Drag and drop functionality
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            dropArea.classList.add('dragover');
        }
        
        function unhighlight() {
            dropArea.classList.remove('dragover');
        }
        
        dropArea.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        });
        
        // Handle selected files
        function handleFiles(files) {
            // Limit to 20 files
            const fileArray = Array.from(files).slice(0, 20);
            selectedFiles = fileArray;
            
            // Clear previous previews
            previewArea.innerHTML = '';
            
            if (fileArray.length === 0) {
                uploadButton.disabled = true;
                return;
            }
            
            // Update upload button
            uploadButton.disabled = false;
            uploadButton.innerHTML = `<i class="fas fa-upload"></i> Upload ${fileArray.length} Photo(s)`;
            
            // Create previews
            fileArray.forEach((file, index) => {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-img';
                    img.alt = file.name;
                    
                    const removeBtn = document.createElement('button');
                    removeBtn.className = 'remove-preview';
                    removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                    removeBtn.onclick = function() {
                        removeFile(index);
                    };
                    
                    previewItem.appendChild(img);
                    previewItem.appendChild(removeBtn);
                    previewArea.appendChild(previewItem);
                };
                
                reader.readAsDataURL(file);
            });
        }
        
        // Remove file from selection
        function removeFile(index) {
            selectedFiles.splice(index, 1);
            
            // Update file input
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            fileInput.files = dataTransfer.files;
            
            // Refresh preview
            handleFiles(selectedFiles);
        }
        
        // Form submission validation
        uploadForm.addEventListener('submit', function(e) {
            if (selectedFiles.length === 0) {
                e.preventDefault();
                alert('Please select at least one photo to upload.');
                return;
            }
            
            // Show loading state
            uploadButton.disabled = true;
            uploadButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
        });
        
        // Modal functions
        function viewPhoto(photoUrl) {
            document.getElementById('modalImage').src = photoUrl;
            document.getElementById('imageModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            document.getElementById('imageModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        // Delete confirmation
        function confirmDelete(photoId) {
            const deleteLink = `upload_event_photos.php?event_id=<?php echo $event_id; ?>&delete_photo=${photoId}`;
            document.getElementById('confirmDeleteLink').href = deleteLink;
            document.getElementById('deleteModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        // Close modals with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
                closeDeleteModal();
            }
        });
        
        // Click outside modals to close
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
        
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
        
        // Auto-hide success message after 5 seconds
        setTimeout(function() {
            const successMsg = document.querySelector('.message.success');
            if (successMsg) {
                successMsg.style.opacity = '0';
                successMsg.style.transition = 'opacity 0.5s ease';
                setTimeout(() => successMsg.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>