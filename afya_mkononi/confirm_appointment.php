<?php
session_start();
include 'db.php';

// Only allow doctor or admin
if(!isset($_SESSION['username']) || $_SESSION['role']!=='doctor') {
    header("HTTP/1.1 403 Forbidden");
    exit("Access denied.");
}

$appointment_id = $_GET['id'] ?? null;

if($appointment_id){
    $stmt = $conn->prepare("
        UPDATE appointments
        SET status='confirmed'
        WHERE id=?
        AND status='pending'
    ");
    $stmt->bind_param("i", $appointment_id);

    if($stmt->execute()){
        $stmt->close();
        header("Location: doctor_dashboard.php?msg=Appointment confirmed");
        exit;
    } else {
        echo "Error: ".$conn->error;
    }
}else{
    echo "No appointment ID provided.";
}
?>
