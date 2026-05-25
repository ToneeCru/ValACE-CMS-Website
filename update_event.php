<?php
session_start();
require "db.php";

// Check if user is logged in
if (!isset($_SESSION["email"])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = $_POST['event_id'];
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    // Initialize poster path
    $poster_path = null;
    
    // Handle file upload if a new poster is provided
    if (isset($_FILES['event_poster']) && $_FILES['event_poster']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'images/';
        $file_extension = strtolower(pathinfo($_FILES['event_poster']['name'], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;
        
        // Check if file is an image
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_extension, $allowed_types)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, JPEG, PNG & GIF files are allowed.']);
            exit;
        }
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['event_poster']['tmp_name'], $upload_path)) {
            $poster_path = $upload_path;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error uploading file.']);
            exit;
        }
    }
    
    try {
        // Start transaction
        $conn->begin_transaction();
        
        if ($poster_path) {
            // Update with new poster
            $stmt = $conn->prepare("UPDATE events SET vc_event_name = ?, vc_event_date = ?, vc_event_start_time = ?, vc_event_end_time = ?, vc_event_poster = ? WHERE vc_event_id = ?");
            $stmt->bind_param("sssssi", $event_name, $event_date, $start_time, $end_time, $poster_path, $event_id);
        } else {
            // Update without changing poster
            $stmt = $conn->prepare("UPDATE events SET vc_event_name = ?, vc_event_date = ?, vc_event_start_time = ?, vc_event_end_time = ? WHERE vc_event_id = ?");
            $stmt->bind_param("ssssi", $event_name, $event_date, $start_time, $end_time, $event_id);
        }
        
        if ($stmt->execute()) {
            $conn->commit();
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Error updating event");
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 