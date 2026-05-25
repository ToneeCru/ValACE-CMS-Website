<?php
session_start();
require "db.php";

// Check if user is logged in
if (!isset($_SESSION["email"])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit();
}

if (isset($_GET['email'])) {
    $email = $_GET['email'];
    
    $sql = "SELECT vc_id, vc_profile, vc_name, vc_email, vc_role FROM users WHERE vc_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode($user);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Email parameter is required']);
}
?> 