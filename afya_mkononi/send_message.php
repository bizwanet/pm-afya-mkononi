<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['id'])) {
    exit('Not logged in');
}

$sender_id   = $_SESSION['id'];
$receiver_id = $_POST['receiver_id'] ?? null;
$message     = trim($_POST['message'] ?? '');
$file_path   = null;

// Handle optional file upload
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $ext      = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $target   = 'uploads/' . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $file_path = $target;
    }
}

// Ensure at least a message or file exists
if (empty($message) && empty($file_path)) {
    exit('No message or file');
}

// Insert into database
if ($file_path === null) {
    // No file uploaded
    $stmt = $conn->prepare(
        "INSERT INTO messages (sender_id, receiver_id, message, created_at)
         VALUES (?, ?, ?, NOW())"
    );
    $stmt->bind_param("iis", $sender_id, $receiver_id, $message);
} else {
    // With file
    $stmt = $conn->prepare(
        "INSERT INTO messages (sender_id, receiver_id, message, file_path, created_at)
         VALUES (?, ?, ?, ?, NOW())"
    );
    $stmt->bind_param("iiss", $sender_id, $receiver_id, $message, $file_path);
}

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
