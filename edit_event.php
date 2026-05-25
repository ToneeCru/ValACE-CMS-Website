<?php
session_start();
require "db.php";

header('Content-Type: application/json');

if (!isset($_SESSION["email"])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = $_POST['event_id'] ?? '';
    $event_name = $_POST['event_name'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $event_start_time = $_POST['event_start_time'] ?? '';
    $event_end_time = $_POST['event_end_time'] ?? '';

    if (empty($event_id) || empty($event_name) || empty($event_date)) {
        echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
        exit();
    }

    // Handle image upload
    $event_poster = null;
    if (isset($_FILES['event_poster']) && $_FILES['event_poster']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/events/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_extension = strtolower(pathinfo($_FILES['event_poster']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($file_extension, $allowed_extensions)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, JPEG, PNG & GIF files are allowed.']);
            exit();
        }

        // Generate unique filename
        $new_filename = 'event_' . $event_id . '_' . time() . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES['event_poster']['tmp_name'], $upload_path)) {
            $event_poster = $upload_path;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error uploading image']);
            exit();
        }
    }

    // Prepare SQL query based on whether there's a new image
    if ($event_poster) {
        $sql = "UPDATE events SET 
                vc_event_name = ?,
                vc_event_date = ?,
                vc_event_start_time = ?,
                vc_event_end_time = ?,
                vc_event_poster = ?
                WHERE vc_event_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $event_name, $event_date, $event_start_time, $event_end_time, $event_poster, $event_id);
    } else {
        $sql = "UPDATE events SET 
                vc_event_name = ?,
                vc_event_date = ?,
                vc_event_start_time = ?,
                vc_event_end_time = ?
                WHERE vc_event_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $event_name, $event_date, $event_start_time, $event_end_time, $event_id);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Event updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating event: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
} 