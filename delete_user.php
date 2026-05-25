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
    if (isset($_POST['email'])) {
        $email = $_POST['email'];
        
        // First check if the user exists and is not an admin
        $check_sql = "SELECT vc_id, vc_role, vc_profile FROM users WHERE vc_email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Check if user is an admin
            if ($user['vc_role'] === 'admin') {
                echo json_encode(['success' => false, 'message' => 'Cannot delete admin accounts']);
                exit();
            }
            
            // Delete the user
            $delete_sql = "DELETE FROM users WHERE vc_email = ?";
            $stmt = $conn->prepare($delete_sql);
            $stmt->bind_param("s", $email);
            
            if ($stmt->execute()) {
                // Delete profile picture if it exists and is not the default
                if ($user['vc_profile'] && $user['vc_profile'] != "images/admin_profile.png") {
                    unlink($user['vc_profile']);
                }
                echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error deleting user: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Email parameter is required']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 