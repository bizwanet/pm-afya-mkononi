<?php
session_start();
include 'db.php';

// Only allow doctor or admin to mark appointments as done
if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['doctor', 'admin'])) {
    header("HTTP/1.1 403 Forbidden");
    exit("Access denied.");
}

// Get appointment ID from GET or POST
$appointment_id = $_GET['id'] ?? null;

if ($appointment_id) {
    $stmt = $conn->prepare("UPDATE appointments SET status='done' WHERE id=?");
    $stmt->bind_param("i", $appointment_id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: appointments_dashboard.php?msg=Appointment marked as done");
        exit;
    } else {
        echo "Error updating appointment: " . $conn->error;
    }
} else {
    echo "No appointment ID provided.";
}
?>
