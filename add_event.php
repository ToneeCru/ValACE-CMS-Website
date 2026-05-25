<?php
session_start();
require "db.php";

// Check if user is logged in
if (!isset($_SESSION["email"])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit();
}

// Check if it's a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $event_start_time = $_POST['event_start_time'];
    $event_end_time = $_POST['event_end_time'];
    
    // Handle file upload
    $target_dir = "images/";
    $file_extension = strtolower(pathinfo($_FILES["event_poster"]["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["event_poster"]["tmp_name"]);
    if($check === false) {
        echo json_encode(['success' => false, 'message' => 'File is not an image.']);
        exit();
    }
    
    // Check file size (5MB max)
    if ($_FILES["event_poster"]["size"] > 5000000) {
        echo json_encode(['success' => false, 'message' => 'File is too large.']);
        exit();
    }
    
    // Allow certain file formats
    if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg" && $file_extension != "gif" ) {
        echo json_encode(['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF files are allowed.']);
        exit();
    }
    
    // Try to upload file
    if (move_uploaded_file($_FILES["event_poster"]["tmp_name"], $target_file)) {
        // File uploaded successfully, now insert into database
        $sql = "INSERT INTO events (vc_event_name, vc_event_poster, vc_event_date, vc_event_start_time, vc_event_end_time) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $event_name, $target_file, $event_date, $event_start_time, $event_end_time);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Event added successfully']);
        } else {
            // If database insert fails, delete the uploaded file
            unlink($target_file);
            echo json_encode(['success' => false, 'message' => 'Error adding event to database']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error uploading file']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 