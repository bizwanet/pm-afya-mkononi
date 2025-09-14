<?php
session_start();
include 'db.php';

// Get patient ID from GET
$patient_id = $_GET['id'] ?? null;
if (!$patient_id) {
    exit("No patient ID provided.");
}

// Only allow admin or doctor
if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin','doctor'])) {
    header("HTTP/1.1 403 Forbidden");
    exit("Access denied.");
}

// If doctor, ensure this patient belongs to them
if ($_SESSION['role'] === 'doctor') {
    $stmt = $conn->prepare("
        SELECT COUNT(*) FROM appointments
        WHERE patient_id=? AND doctor_id=(SELECT id FROM users WHERE username=?)
    ");
    $stmt->bind_param("is", $patient_id, $_SESSION['username']);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count == 0) {
        exit("You cannot delete this patient.");
    }
}

// Delete messages sent or received by this patient
$stmt = $conn->prepare("DELETE FROM messages WHERE sender_id=? OR receiver_id=?");
$stmt->bind_param("ii", $patient_id, $patient_id);
$stmt->execute();
$stmt->close();

// Delete appointments for this patient
$stmt = $conn->prepare("DELETE FROM appointments WHERE patient_id=?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$stmt->close();

// Delete patient record
$stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='patient'");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$stmt->close();

// Redirect back with a success message
if ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php?msg=Patient deleted successfully");
} else {
    header("Location: doctor_dashboard.php?msg=Patient deleted successfully");
}
exit;
?>
