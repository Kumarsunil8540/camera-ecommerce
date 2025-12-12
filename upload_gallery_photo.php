<?php
session_start();
require_once 'config.php';

// Admin check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// ===== SECTION 1: UPLOAD NEW PHOTO =====
$upload_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_manual'])) {
    $description = $_POST['description'] ?? '';
    $source_type = 'manual';
    
    if (isset($_FILES['new_photo']) && $_FILES['new_photo']['error'] === UPLOAD_ERR_OK) {
        $file_name = $_FILES['new_photo']['name'];
        $file_tmp = $_FILES['new_photo']['tmp_name'];
        $file_size = $_FILES['new_photo']['size'];
        
        // Validate file type
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        // File size validation (20MB)
        $max_file_size = 20 * 1024 * 1024;
        
        if (in_array($file_ext, $allowed_ext)) {
            if ($file_size > $max_file_size) {
                $upload_message = '<div class="alert error"><i class="fas fa-exclamation-circle"></i> File size exceeds 20MB limit. Your file is ' . round($file_size / (1024 * 1024), 2) . ' MB.</div>';
            } else {
                // Create upload directory
                $upload_dir = 'uploads/gallery/manual/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Generate unique filename
                $new_filename = 'gallery_manual_' . time() . '_' . uniqid() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_filename;
                
                // Move uploaded file
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    // Insert into gallery table
                    try {
                        $stmt = $conn->prepare("INSERT INTO gallery (photo_url, description, source_type, uploaded_at) VALUES (:photo_url, :description, :source_type, NOW())");
                        $stmt->execute([
                            ':photo_url' => $upload_path,
                            ':description' => $description,
                            ':source_type' => $source_type
                        ]);
                        
                        $upload_message = '<div class="alert success"><i class="fas fa-check-circle"></i> Photo uploaded successfully to gallery!</div>';
                    } catch (PDOException $e) {
                        $upload_message = '<div class="alert error"><i class="fas fa-times-circle"></i> Database error: ' . $e->getMessage() . '</div>';
                        if (file_exists($upload_path)) {
                            unlink($upload_path);
                        }
                    }
                } else {
                    $upload_message = '<div class="alert error"><i class="fas fa-times-circle"></i> File upload failed. Check folder permissions.</div>';
                }
            }
        } else {
            $upload_message = '<div class="alert error"><i class="fas fa-times-circle"></i> Only JPG, PNG, GIF, WebP files are allowed.</div>';
        }
    } else {
        $upload_error = $_FILES['new_photo']['error'];
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload limit',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds form limit',
            UPLOAD_ERR_PARTIAL => 'File partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file selected',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temp folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
            UPLOAD_ERR_EXTENSION => 'File upload stopped'
        ];
        $error_msg = isset($error_messages[$upload_error]) ? $error_messages[$upload_error] : 'Unknown error';
        $upload_message = '<div class="alert error"><i class="fas fa-times-circle"></i> ' . $error_msg . '</div>';
    }
}

// ===== SECTION 2: ADD FROM EVENT PHOTOS =====
$add_event_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_from_event'])) {
    $photo_url = $_POST['photo_url'] ?? '';
    $event_id = intval($_POST['event_id'] ?? 0);
    $source_type = 'event_photo';
    
    if (!empty($photo_url) && $event_id > 0) {
        try {
            // Check if photo already exists in gallery
            $check_stmt = $conn->prepare("SELECT gallery_id FROM gallery WHERE photo_url = :photo_url");
            $check_stmt->execute([':photo_url' => $photo_url]);
            
            if ($check_stmt->fetch()) {
                $add_event_message = '<div class="alert error"><i class="fas fa-times-circle"></i> This photo is already in gallery!</div>';
            } else {
                // Get photo_id from photos table
                $photo_stmt = $conn->prepare("SELECT photo_id FROM photos WHERE photo_url = :photo_url");
                $photo_stmt->execute([':photo_url' => $photo_url]);
                $photo_data = $photo_stmt->fetch(PDO::FETCH_ASSOC);
                $photo_id = $photo_data ? $photo_data['photo_id'] : null;
                
                // Insert into gallery
                $stmt = $conn->prepare("INSERT INTO gallery (photo_url, event_id, photo_id, source_type, uploaded_at) 
                                        VALUES (:photo_url, :event_id, :photo_id, :source_type, NOW())");
                $stmt->execute([
                    ':photo_url' => $photo_url,
                    ':event_id' => $event_id,
                    ':photo_id' => $photo_id,
                    ':source_type' => $source_type
                ]);
                
                $add_event_message = '<div class="alert success"><i class="fas fa-check-circle"></i> Photo added to gallery successfully!</div>';
            }
        } catch (PDOException $e) {
            $add_event_message = '<div class="alert error"><i class="fas fa-times-circle"></i> Error: ' . $e->getMessage() . '</div>';
        }
    } else {
        $add_event_message = '<div class="alert error"><i class="fas fa-times-circle"></i> Invalid photo data.</div>';
    }
}

// ===== FETCH EVENT PHOTOS FROM photos TABLE =====
$event_photos = [];
try {
    $stmt = $conn->prepare("
        SELECT DISTINCT p.*, e.event_name, e.address, e.event_date 
        FROM photos p 
        LEFT JOIN events e ON p.event_id = e.event_id 
        WHERE p.photo_url IS NOT NULL 
        AND p.photo_url != '' 
        ORDER BY p.uploaded_at DESC 
        LIMIT 100
    ");
    $stmt->execute();
    $event_photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'Error fetching photos: ' . $e->getMessage();
}

$total_photos = count($event_photos);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📸 Add Gallery Photos - Admin Panel</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="upload_gallery_photo.css">
    <style>
        /* CSS will be included in the next section */
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-camera"></i>
                <span>PhotoGallery Admin</span>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['name']); ?> (Admin)</span>
                <a href="admin_dashboard.php" class="btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="container main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-plus-circle"></i> Add Photos to Gallery</h1>
            <p class="subtitle">Upload new photos or select from existing event photos</p>
        </div>

        <!-- Tab Navigation -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="upload-new">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Upload New Photo</span>
            </button>
            <button class="tab-btn" data-tab="from-events">
                <i class="fas fa-calendar-alt"></i>
                <span>Add from Event Photos</span>
                <span class="badge"><?php echo $total_photos; ?></span>
            </button>
        </div>

        <!-- Messages -->
        <div class="messages">
            <?php echo $upload_message . $add_event_message; ?>
        </div>

        <!-- Tab 1: Upload New -->
        <div class="tab-content active" id="upload-new">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-upload"></i> Upload New Gallery Photo</h3>
                    <p>Upload high-quality photos for your gallery</p>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" class="upload-form">
                        <!-- File Upload Area -->
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h4>Drag & Drop or Click to Upload</h4>
                            <p>Supports JPG, PNG, GIF, WebP (Max 20MB)</p>
                            <input type="file" name="new_photo" id="fileInput" accept="image/*" required>
                            <button type="button" class="btn btn-primary" id="browseBtn">
                                <i class="fas fa-folder-open"></i> Browse Files
                            </button>
                            <div class="selected-file" id="selectedFile"></div>
                        </div>

                        <!-- Image Preview -->
                        <div class="preview-container" id="previewContainer">
                            <div class="preview-header">
                                <h5>Preview</h5>
                                <button type="button" class="btn-icon" id="removePreview">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <img src="" alt="Preview" class="preview-img" id="previewImg">
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description">
                                <i class="fas fa-comment-alt"></i> Photo Description (Optional)
                            </label>
                            <textarea name="description" id="description" rows="3" 
                                      placeholder="Enter a description for this photo..."></textarea>
                            <div class="char-count">
                                <span id="charCount">0</span>/500 characters
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-actions">
                            <button type="submit" name="upload_manual" class="btn btn-success">
                                <i class="fas fa-cloud-upload-alt"></i> Upload to Gallery
                            </button>
                            <button type="reset" class="btn btn-outline" id="resetBtn">
                                <i class="fas fa-redo"></i> Reset Form
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab 2: From Events -->
        <div class="tab-content" id="from-events">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-images"></i> Select from Event Photos</h3>
                    <p>Choose from <?php echo $total_photos; ?> available event photos</p>
                </div>
                <div class="card-body">
                    <?php if ($total_photos > 0): ?>
                        <!-- Search and Filter -->
                        <div class="filter-bar">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchInput" placeholder="Search events...">
                            </div>
                            <div class="photo-count">
                                Showing <span id="currentCount"><?php echo $total_photos; ?></span> of <?php echo $total_photos; ?> photos
                            </div>
                        </div>

                        <!-- Photos Grid -->
                        <div class="photos-grid" id="photosGrid">
                            <?php foreach ($event_photos as $photo): ?>
                            <div class="photo-card" 
                                 data-id="<?php echo $photo['photo_id']; ?>"
                                 data-event-id="<?php echo $photo['event_id']; ?>"
                                 data-event-name="<?php echo htmlspecialchars($photo['event_name']); ?>"
                                 data-location="<?php echo htmlspecialchars($photo['address']); ?>"
                                 data-url="<?php echo htmlspecialchars($photo['photo_url']); ?>">
                                
                                <div class="photo-img-container">
                                    <img src="<?php echo $photo['photo_url']; ?>" 
                                         alt="<?php echo htmlspecialchars($photo['event_name']); ?>"
                                         onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 fill=%22%23f0f0f0%22/><text x=%2250%22 y=%2255%22 text-anchor=%22middle%22 font-size=%2210%22>Photo</text></svg>'">
                                    
                                    <div class="photo-overlay">
                                        <button type="button" class="btn-icon view-btn" title="Preview">
                                            <i class="fas fa-expand-alt"></i>
                                        </button>
                                        <button type="button" class="btn-icon add-btn" title="Add to Gallery">
                                            <i class="fas fa-plus-circle"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="photo-info">
                                    <h5 class="event-name"><?php echo htmlspecialchars($photo['event_name']); ?></h5>
                                    <p class="event-date">
                                        <i class="far fa-calendar"></i>
                                        <?php echo date('M d, Y', strtotime($photo['event_date'])); ?>
                                    </p>
                                    <p class="event-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?php echo htmlspecialchars(substr($photo['address'], 0, 30)) . (strlen($photo['address']) > 30 ? '...' : ''); ?>
                                    </p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-images fa-3x"></i>
                            <h4>No Event Photos Found</h4>
                            <p>Upload photos to events first to add them to gallery</p>
                            <a href="upload_event_photos.php" class="btn btn-primary">
                                <i class="fas fa-camera"></i> Upload Event Photos
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="modal" id="previewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-expand-alt"></i> Photo Preview</h3>
                <button class="modal-close" id="modalClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-image-container">
                    <img id="modalImage" src="" alt="Preview">
                </div>
                <div class="modal-info">
                    <h4 id="modalEventName"></h4>
                    <p id="modalEventLocation"></p>
                    <p id="modalEventDate"></p>
                </div>
            </div>
            <div class="modal-footer">
                <form id="addPhotoForm" method="POST" style="display: none;">
                    <input type="hidden" name="photo_url" id="addPhotoUrl">
                    <input type="hidden" name="event_id" id="addEventId">
                    <input type="hidden" name="add_from_event" value="1">
                </form>
                <button class="btn btn-outline" id="modalCancel">Cancel</button>
                <button class="btn btn-success" id="modalAddBtn">
                    <i class="fas fa-plus-circle"></i> Add to Gallery
                </button>
            </div>
        </div>
    </div>

    <!-- Success Toast -->
    <div class="toast" id="successToast">
        <div class="toast-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="toast-message" id="toastMessage">Photo added to gallery!</div>
    </div>

    <script>
        // Pass PHP data to JS
        const EVENT_PHOTOS = <?php echo json_encode($event_photos); ?>;
    </script>
    <script src="upload_gallery_photo.js"></script>
</body>
</html>