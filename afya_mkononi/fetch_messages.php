<?php
session_start();
include 'db.php';

if(!isset($_SESSION['id'])) exit('Not logged in');

$my_id = $_SESSION['id'];
$other_id = $_GET['id'] ?? '';

$stmt = $conn->prepare("
    SELECT m.*, u.username AS sender_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)
    ORDER BY m.created_at ASC
");
$stmt->bind_param("iiii", $my_id, $other_id, $other_id, $my_id);
$stmt->execute();
$result = $stmt->get_result();
$messages = [];
while($row = $result->fetch_assoc()){
    $messages[] = $row;
}
$stmt->close();

echo json_encode($messages);
?>
