<?php
include 'db.php';
$lab = $_GET['lab'] ?? '';
$patients = [];
if($lab){
    $stmt = $conn->prepare("SELECT DISTINCT u.id,u.username FROM users u INNER JOIN appointments a ON a.patient_id=u.id WHERE a.lab_name=?");
    $stmt->bind_param("s",$lab);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()){ $patients[]=$row; }
}
echo json_encode($patients);
