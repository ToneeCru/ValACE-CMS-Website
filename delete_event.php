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
    
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Get the event poster path before deletion
        $stmt = $conn->prepare("SELECT vc_event_poster FROM events WHERE vc_event_id = ?");
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $event = $result->fetch_assoc();
        
        // Delete the event
        $stmt = $conn->prepare("DELETE FROM events WHERE vc_event_id = ?");
        $stmt->bind_param("i", $event_id);
        
        if ($stmt->execute()) {
            // If deletion was successful, try to delete the poster file
            if ($event && $event['vc_event_poster'] && file_exists($event['vc_event_poster'])) {
                unlink($event['vc_event_poster']);
            }
            
            $conn->commit();
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Error deleting event");
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 