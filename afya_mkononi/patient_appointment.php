<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

if (!isset($_GET['appointment_id'])) {
    echo "Invalid appointment.";
    exit;
}

$appointment_id = $_GET['appointment_id'];

// Handle sending message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $stmt = $conn->prepare("INSERT INTO appointment_messages (appointment_id, sender_role, message) VALUES (?, 'patient', ?)");
    $stmt->bind_param("is", $appointment_id, $_POST['message']);
    $stmt->execute();
    $stmt->close();
}

// Fetch messages
$stmt = $conn->prepare("SELECT sender_role, message, created_at FROM appointment_messages WHERE appointment_id=? ORDER BY created_at ASC");
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$messages = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chat with Doctor</title>
    <style>
        body { font-family: Arial; background: #f5f8ff; padding: 20px; }
        .chat-box { border:1px solid #ccc; padding:10px; max-height:400px; overflow-y:scroll; background:white; }
        .message { margin-bottom:10px; }
        .patient { color: #007BFF; }
        .doctor { color: #28a745; }
        textarea { width:100%; padding:10px; margin-top:10px; }
        button { padding:10px 20px; margin-top:5px; background:#007BFF; color:white; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#0056b3; }
    </style>
</head>
<body>
<h2>Chat with Doctor</h2>

<div class="chat-box" id="chat-box">
    <!-- messages zinajazwa hapa kwa JS -->
</div>

<form id="chat-form">
    <textarea name="message" placeholder="Describe your symptoms..." required></textarea><br>
    <button type="submit">Send</button>
</form>

<script>
function loadMessages() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "load_messages.php?appointment_id=<?php echo $appointment_id; ?>", true);
    xhr.onload = function() {
        if (this.status === 200) {
            document.getElementById("chat-box").innerHTML = this.responseText;
            document.getElementById("chat-box").scrollTop = document.getElementById("chat-box").scrollHeight;
        }
    };
    xhr.send();
}

// Load messages initially
loadMessages();

// Refresh every 5 seconds
setInterval(loadMessages, 5000);

// Send message via AJAX
document.getElementById("chat-form").addEventListener("submit", function(e) {
    e.preventDefault();
    const message = this.message.value;
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "send_message.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        if (this.status === 200) {
            document.getElementById("chat-form").reset();
            loadMessages();
        }
    };
    xhr.send("appointment_id=<?php echo $appointment_id; ?>&message=" + encodeURIComponent(message));
});
</script>

</body>
</html>
