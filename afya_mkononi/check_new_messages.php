<?php
session_start();
include 'db.php';

$appointment_id = $_GET['appointment_id'];
$username = $_SESSION['username'];

// Hesabu messages ambazo hazijasomwa
$stmt = $conn->prepare("SELECT COUNT(*) as new_count FROM messages WHERE appointment_id=? AND is_read=0 AND sender<>?");
$stmt->bind_param("is", $appointment_id, $username);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
echo $result['new_count'];
$stmt->close();
?>
