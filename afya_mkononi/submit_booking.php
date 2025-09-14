<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role']!=='patient') {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['user_id']; // hakikisha una store user_id kwa patient
$doctor_id = $_POST['doctor_id'];
$lab_name = $_POST['lab'];
$appointment_date = $_POST['appointment_date'];

// Insert appointment
$stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, lab_name, appointment_date, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param("iiss", $patient_id, $doctor_id, $lab_name, $appointment_date);
if($stmt->execute()){
    echo "Appointment booked successfully!";
}else{
    echo "Error booking appointment: " . $stmt->error;
}
$stmt->close();
?>
<br><a href="dashboard.php">Go back to Dashboard</a>
