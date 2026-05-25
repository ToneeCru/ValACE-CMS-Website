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
    $user_name = $_POST['user_name'];
    $user_email = $_POST['user_email'];
    $user_password = $_POST['user_password'];
    $user_role = $_POST['user_role'];
    
    // Validate email format
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit();
    }

    // Check if email already exists
    $check_email = "SELECT vc_email FROM users WHERE vc_email = ?";
    $stmt = $conn->prepare($check_email);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit();
    }
    
    // Handle file upload
    if (isset($_FILES["user_profile"]) && $_FILES["user_profile"]["size"] > 0) {
        $target_dir = "images/";
        $file_extension = strtolower(pathinfo($_FILES["user_profile"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["user_profile"]["tmp_name"]);
        if($check === false) {
            echo json_encode(['success' => false, 'message' => 'File is not an image.']);
            exit();
        }
        
        // Check file size (5MB max)
        if ($_FILES["user_profile"]["size"] > 5000000) {
            echo json_encode(['success' => false, 'message' => 'File is too large.']);
            exit();
        }
        
        // Allow certain file formats
        if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg" && $file_extension != "gif" ) {
            echo json_encode(['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF files are allowed.']);
            exit();
        }
        
        // Try to upload file
        if (move_uploaded_file($_FILES["user_profile"]["tmp_name"], $target_file)) {
            $profile_path = $target_file;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error uploading file']);
            exit();
        }
    } else {
        $profile_path = "images/admin_profile.png"; // Default profile picture
    }
    
    // Insert into database
    $sql = "INSERT INTO users (vc_profile, vc_name, vc_email, vc_role, vc_password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $profile_path, $user_name, $user_email, $user_role, $user_password);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'User added successfully']);
    } else {
        // If database insertion fails, delete uploaded file
        if (isset($target_file) && file_exists($target_file)) {
            unlink($target_file);
        }
        echo json_encode(['success' => false, 'message' => 'Error adding user: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 