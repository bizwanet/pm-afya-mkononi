<?php
include 'db.php';

$lab = $_GET['lab'] ?? '';

if($lab){
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE role='doctor' AND lab_name=? ORDER BY username");
    $stmt->bind_param("s", $lab);
} else {
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE role='doctor' ORDER BY username");
}

$stmt->execute();
$result = $stmt->get_result();
$doctors = [];
while($row = $result->fetch_assoc()){
    $doctors[] = $row;
}
header('Content-Type: application/json');
echo json_encode($doctors);
