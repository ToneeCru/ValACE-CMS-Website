<?php
session_start();
require "db.php";

header('Content-Type: application/json');

if (!isset($_SESSION["email"])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];
    
    $sql = "SELECT * FROM events WHERE vc_event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $event = $result->fetch_assoc();
        echo json_encode($event);
    } else {
        echo json_encode(['success' => false, 'message' => 'Event not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Event ID not provided']);
}
?> 