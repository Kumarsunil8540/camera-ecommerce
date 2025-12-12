<?php
// Include database configuration
require_once 'config.php';

// Initialize variables
$success = false;
$event_id = null;
$event_link = null;
$error_message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $event_name = $_POST['event_name'] ?? '';
    $client_name = $_POST['client_name'] ?? '';
    $client_phone = $_POST['client_phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    
    // Basic validation
    if (empty($event_name) || empty($client_name) || empty($client_phone) || empty($address) || empty($event_date)) {
        $error_message = "Please fill in all required fields.";
    } else {
        try {
            // Insert event into database
            $sql = "INSERT INTO events (event_name, client_name, client_phone, address, event_date) 
                    VALUES (:event_name, :client_name, :client_phone, :address, :event_date)";
            
            $stmt = $conn->prepare($sql);
            
            // Bind parameters
            $stmt->bindParam(':event_name', $event_name);
            $stmt->bindParam(':client_name', $client_name);
            $stmt->bindParam(':client_phone', $client_phone);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':event_date', $event_date);
            
            // Execute the query
            if ($stmt->execute()) {
                // Get the last inserted ID
                $event_id = $conn->lastInsertId();
                
                // Generate the event link
                $event_link = "localhost/cameraWeb/event_photos.php?event_id=" . $event_id;
                
                // Update the qr_code field with the link (not image)
                $update_sql = "UPDATE events SET qr_code = :qr_code WHERE event_id = :event_id";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bindParam(':qr_code', $event_link);
                $update_stmt->bindParam(':event_id', $event_id);
                $update_stmt->execute();
                
                $success = true;
            }
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Event - Wedding Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
        }
        
        .card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: #1976d2;
            color: white;
            padding: 24px 32px;
        }
        
        .card-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin: 0;
        }
        
        .card-header p {
            margin-top: 8px;
            opacity: 0.9;
            font-size: 15px;
        }
        
        .card-body {
            padding: 32px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 15px;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #fff;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #1976d2;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
        }
        
        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: #1976d2;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.2);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            margin-left: 12px;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .btn-success {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            font-size: 14px;
        }
        
        .btn-success:hover {
            background-color: #45a049;
        }
        
        .success-box {
            background-color: #f0f9ff;
            border-left: 4px solid #1976d2;
            padding: 24px;
            border-radius: 8px;
            margin-top: 24px;
        }
        
        .success-box h3 {
            color: #1976d2;
            margin-bottom: 16px;
            font-size: 22px;
        }
        
        .link-box {
            background-color: #f8f9fa;
            border: 1px solid #e0e0e0;
            padding: 16px;
            border-radius: 8px;
            margin: 20px 0;
            font-family: monospace;
            font-size: 15px;
            word-break: break-all;
            color: #333;
        }
        
        .error-box {
            background-color: #ffebee;
            border-left: 4px solid #f44336;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            color: #c62828;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .card-body {
                padding: 24px;
            }
            
            .card-header {
                padding: 20px 24px;
            }
        }
        
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>Create New Event</h1>
                <p>Fill in the event details below to create a new photography event</p>
            </div>
            
            <div class="card-body">
                <?php if ($error_message): ?>
                    <div class="error-box">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!$success): ?>
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="event_name">Event Name *</label>
                                <input type="text" id="event_name" name="event_name" class="form-control" 
                                       placeholder="e.g., John & Sarah Wedding" required 
                                       value="<?php echo isset($_POST['event_name']) ? htmlspecialchars($_POST['event_name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="client_name">Client Name *</label>
                                <input type="text" id="client_name" name="client_name" class="form-control" 
                                       placeholder="Full name of client" required
                                       value="<?php echo isset($_POST['client_name']) ? htmlspecialchars($_POST['client_name']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="client_phone">Client Phone *</label>
                                <input type="tel" id="client_phone" name="client_phone" class="form-control" 
                                       placeholder="e.g., 9876543210" required
                                       value="<?php echo isset($_POST['client_phone']) ? htmlspecialchars($_POST['client_phone']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="event_date">Event Date *</label>
                                <input type="date" id="event_date" name="event_date" class="form-control" required
                                       value="<?php echo isset($_POST['event_date']) ? htmlspecialchars($_POST['event_date']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address *</label>
                            <textarea id="address" name="address" class="form-control" 
                                      rows="3" placeholder="Full event venue address" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>
                        
                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">Create Event</button>
                            <button type="reset" class="btn btn-secondary">Clear Form</button>
                        </div>
                    </form>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="success-box">
                        <h3>🎉 Event Created Successfully!</h3>
                        <p><strong>Event ID:</strong> <?php echo htmlspecialchars($event_id); ?></p>
                        <p><strong>Event Link:</strong></p>
                        <div class="link-box" id="linkBox">
                            <?php echo htmlspecialchars($event_link); ?>
                        </div>
                        <button class="btn btn-success" onclick="copyToClipboard()">📋 Copy Link</button>
                        <a href="add_event.php" class="btn btn-secondary" style="margin-left: 10px;">Create Another Event</a>
                        
                        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e0e0e0;">
                            <p style="color: #666; font-size: 14px;">
                                <strong>Note:</strong> Share this link with your client to give them access to their event photos.
                                The camera man can upload photos using the event ID.
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Set minimum date to today for event date
        window.onload = function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('event_date').setAttribute('min', today);
        };
        
        function copyToClipboard() {
            const linkText = "<?php echo $event_link; ?>";
            
            // Create a temporary textarea element
            const textarea = document.createElement('textarea');
            textarea.value = linkText;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            
            // Select and copy the text
            textarea.select();
            textarea.setSelectionRange(0, 99999); // For mobile devices
            
            try {
                const successful = document.execCommand('copy');
                if (successful) {
                    // Visual feedback
                    const button = document.querySelector('.btn-success');
                    const originalText = button.textContent;
                    button.textContent = '✓ Link Copied!';
                    button.style.backgroundColor = '#2E7D32';
                    
                    setTimeout(() => {
                        button.textContent = originalText;
                        button.style.backgroundColor = '#4CAF50';
                    }, 2000);
                }
            } catch (err) {
                console.error('Failed to copy: ', err);
                alert('Failed to copy link. Please copy manually.');
            }
            
            // Remove the temporary element
            document.body.removeChild(textarea);
        }
        
        // Add some interactivity to form
        document.addEventListener('DOMContentLoaded', function() {
            const formControls = document.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>