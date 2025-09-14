<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role']!=='patient') {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['id'];

if(!isset($_GET['id'])) {
    header("Location: patient_dashboard.php");
    exit;
}

$appointment_id = (int)$_GET['id'];

// Delete appointment
$stmt = $conn->prepare("DELETE FROM appointments WHERE id=? AND patient_id=?");
$stmt->bind_param("ii", $appointment_id, $patient_id);

$stmt->execute();
header("Location: patient_dashboard.php");
exit;
?>
