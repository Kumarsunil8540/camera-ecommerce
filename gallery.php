<?php
require_once "config.php";

// Fetch Gallery
try {
    $stmt = $conn->prepare("
        SELECT 
            g.*,
            e.event_name,
            e.client_name,
            e.address,
            e.event_date
        FROM gallery g
        LEFT JOIN events e ON g.event_id = e.event_id
        ORDER BY g.uploaded_at DESC
    ");
    $stmt->execute();
    $gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $gallery = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>
    <link rel="stylesheet" href="gallery.css">
</head>
<body>

<h2 class="title">Photo Gallery</h2>

<div class="gallery-container">
<?php foreach($gallery as $p): ?>
    <div class="item"
         data-url="<?= $p['photo_url'] ?>"
         data-type="<?= $p['source_type'] ?>"
         data-desc="<?= htmlspecialchars($p['description']) ?>"
         data-event="<?= htmlspecialchars($p['event_name']) ?>"
         data-location="<?= htmlspecialchars($p['address']) ?>"
         data-date="<?= htmlspecialchars($p['event_date']) ?>"
         data-client="<?= htmlspecialchars($p['client_name']) ?>"
    >
        <img src="<?= $p['photo_url'] ?>" alt="">
        <div class="info">
            <?php if($p['source_type']=="event_photo"): ?>
                <span class="badge event">Event Photo</span>
                <p><?= $p['event_name'] ?></p>
            <?php else: ?>
                <span class="badge manual">Manual Upload</span>
                <p><?= $p['description'] ?: "No Description" ?></p>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

<!-- Modal -->
<div class="modal" id="modal">
    <div class="modal-content">
        <span class="close" id="closeBtn">&times;</span>

        <img id="modalImg">

        <div class="details">
            <h3 id="modalTitle"></h3>

            <p><strong>Date:</strong> <span id="modalDate"></span></p>
            <p><strong>Location:</strong> <span id="modalLocation"></span></p>
            <p><strong>Client:</strong> <span id="modalClient"></span></p>

            <p><strong>Description:</strong></p>
            <p id="modalDesc"></p>
        </div>
    </div>
</div>

<script src="gallery.js"></script>
</body>
</html>
