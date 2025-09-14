<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username       = $_SESSION['username'];
$role           = $_SESSION['role'];
$appointment_id = $_GET['appointment_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chat Page</title>
<style>
#chat-box {
    border:1px solid #ccc;
    padding:10px;
    height:300px;
    overflow-y:scroll;
    background:#f9f9f9;
    font-family: Arial, sans-serif;
}
#message { width:80%; padding:5px; }
#send-btn { padding:5px 10px; }
</style>
</head>
<body>

<h2>Chat</h2>
<div id="chat-box"></div>

<form id="chat-form">
    <input type="text" name="message" id="message" placeholder="Type your message">
    <button type="submit" id="send-btn">Send</button>
</form>

<script>
// Track last message ID so we only notify on new ones
let lastMessageId = 0;

function loadMessages(scroll = false) {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "load_messages.php?appointment_id=<?php echo $appointment_id; ?>", true);
    xhr.onload = function() {
        if (this.status === 200) {
            document.getElementById('chat-box').innerHTML = this.responseText;

            if (scroll) {
                // Auto scroll to bottom when new messages load
                const chatBox = document.getElementById('chat-box');
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        }
    };
    xhr.send();
}

function checkNewMessages() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "check_new_messages.php?appointment_id=<?php echo $appointment_id; ?>", true);
    xhr.onload = function() {
        if (this.status === 200) {
            const response = JSON.parse(this.responseText);

            if (response.new_count > 0 && response.latest_id > lastMessageId) {
                lastMessageId = response.latest_id;

                // Append instead of full reload
                const chatBox = document.getElementById('chat-box');
                chatBox.innerHTML += response.new_html;

                // Auto-scroll
                chatBox.scrollTop = chatBox.scrollHeight;

                // Browser notification
                if ("Notification" in window) {
                    if (Notification.permission === "granted") {
                        new Notification("New message", {
                            body: response.latest_message,
                            icon: "chat_icon.png" // optional icon
                        });
                    } else if (Notification.permission !== "denied") {
                        Notification.requestPermission();
                    }
                }
            }
        }
    };
    xhr.send();
}

// Poll every 5 seconds
setInterval(checkNewMessages, 5000);

// Load all messages on page load
loadMessages(true);

// Handle sending message
document.getElementById('chat-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const message = document.getElementById('message').value;
    if (message.trim() === '') return;

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "send_message.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        if (this.status === 200) {
            document.getElementById('message').value = '';
            loadMessages(true);
        }
    };
    xhr.send("appointment_id=<?php echo $appointment_id; ?>&message=" + encodeURIComponent(message));
});
</script>

</body>
</html>
