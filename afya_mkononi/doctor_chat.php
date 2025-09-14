<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role']!=='doctor'){
    header("Location: login.php");
    exit;
}

// Get doctor info
$stmt = $conn->prepare("SELECT id, username FROM users WHERE username=?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$stmt->bind_result($doctor_id, $doctor_username);
$stmt->fetch();
$stmt->close();

// Fetch patients assigned to this doctor
$patients_result = $conn->query("
    SELECT DISTINCT u.id, u.username
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    WHERE a.doctor_id = $doctor_id
    ORDER BY u.username ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Chat</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:20px; }
.container { max-width:800px; margin:auto; }
h2 { color:#1abc9c; }
.chat-panel { border:1px solid #ddd; border-radius:8px; padding:12px; background:#fff; height:400px; overflow-y:auto; margin-bottom:10px; }
.msg { margin-bottom:8px; padding:8px 12px; border-radius:12px; max-width:70%; }
.msg.me { background:#1abc9c; color:white; margin-left:auto; text-align:right; }
.msg.them { background:#ecf0f1; color:#333; margin-right:auto; text-align:left; }
textarea { width:100%; padding:8px; border-radius:6px; border:1px solid #ccc; margin-bottom:5px; resize:none; }
input[type=file] { margin-bottom:5px; }
button { padding:10px 15px; background:#1abc9c; color:white; border:none; border-radius:6px; cursor:pointer; }
#img-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:999; }
#img-modal img { max-width:90%; max-height:90%; border-radius:10px; }
</style>
</head>
<body>
<div class="container">
<h2>Doctor Chat</h2>

<label for="patient-select">Select Patient:</label>
<select id="patient-select">
    <option value="">-- Select Patient --</option>
    <?php while($p=$patients_result->fetch_assoc()): ?>
        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['username']) ?></option>
    <?php endwhile; ?>
</select>

<div id="chat-box" class="chat-panel"></div>

<textarea id="msg" rows="2" placeholder="Type a message..."></textarea>
<input type="file" id="fileInput" accept="image/*">
<button id="sendBtn">Send</button>

<!-- Modal for images -->
<div id="img-modal">
    <img id="modal-img" src="">
</div>

<script>
const chatBox = document.getElementById("chat-box");
const sendBtn = document.getElementById("sendBtn");
const patientSelect = document.getElementById("patient-select");
const msgInput = document.getElementById("msg");
const fileInput = document.getElementById("fileInput");
const imgModal = document.getElementById("img-modal");
const modalImg = document.getElementById("modal-img");
let lastCount=0;

// Show image in modal
function showImage(src){
    modalImg.src = src;
    imgModal.style.display = "flex";
}
imgModal.addEventListener("click", ()=> imgModal.style.display="none");

// Load messages
function loadMessages(){
    const patientId = patientSelect.value;
    if(!patientId) return;
    fetch("fetch_messages.php?id="+patientId)
    .then(res=>res.json())
    .then(data=>{
        chatBox.innerHTML="";
        data.forEach(m=>{
            const div=document.createElement("div");
            div.classList.add("msg");
            div.classList.add(m.sender_id==<?= $doctor_id ?>?"me":"them");
            let html = '';
            if(m.message) html += `<b>${m.sender_name}</b>: ${m.message}`;
            if(m.file_path) html += `<br><img src="${m.file_path}" style="max-width:150px; margin-top:5px; cursor:pointer;" onclick="showImage('${m.file_path}')">`;
            div.innerHTML = html;
            chatBox.appendChild(div);
        });
        chatBox.scrollTop = chatBox.scrollHeight;
    });
}

// Send message
sendBtn.addEventListener("click", ()=>{
    const patientId = patientSelect.value;
    const msg = msgInput.value.trim();
    const file = fileInput.files[0];
    if(!patientId || (!msg && !file)) return;

    const formData = new FormData();
    formData.append("receiver_id", patientId);
    formData.append("message", msg);
    if(file) formData.append("file", file);

    fetch("send_message.php",{method:"POST",body:formData})
    .then(res=>res.text())
    .then(r=>{
        if(r.trim()==="success"){ msgInput.value=""; fileInput.value=""; loadMessages(); }
        else alert("Message not sent: "+r);
    });
});

// Auto-refresh every 3s
setInterval(loadMessages,3000);
patientSelect.addEventListener("change", loadMessages);
</script>
</div>
</body>
</html>
