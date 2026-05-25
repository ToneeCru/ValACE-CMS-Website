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
    $user_id = $_POST['user_id'];
    $user_name = $_POST['user_name'];
    $user_email = $_POST['user_email'];
    $user_role = $_POST['user_role'];
    
    // Validate email format
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit();
    }

    // Check if email already exists for other users
    $check_email = "SELECT vc_email FROM users WHERE vc_email = ? AND vc_id != ?";
    $stmt = $conn->prepare($check_email);
    $stmt->bind_param("si", $user_email, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit();
    }

    // Get current user data
    $get_current = "SELECT vc_profile FROM users WHERE vc_id = ?";
    $stmt = $conn->prepare($get_current);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();
    $current_profile = $current['vc_profile'];
    
    // Handle file upload if a new file is provided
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
            // Delete old profile picture if it exists and is not the default
            if ($current_profile && $current_profile != "images/admin_profile.png") {
                unlink($current_profile);
            }
            $profile_path = $target_file;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error uploading file']);
            exit();
        }
    } else {
        $profile_path = $current_profile;
    }
    
    // Update database
    $sql = "UPDATE users SET vc_profile = ?, vc_name = ?, vc_email = ?, vc_role = ? WHERE vc_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $profile_path, $user_name, $user_email, $user_role, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating user: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 