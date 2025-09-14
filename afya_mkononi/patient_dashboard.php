<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role']!=='patient') {
    header("Location: login.php");
    exit;
}

$username=$_SESSION['username'];

// Fetch user info
$stmt=$conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();
$patient_id=$user['id'];
$_SESSION['id']=$patient_id;

// Fetch appointments
$appointments_stmt = $conn->prepare("
    SELECT a.*, u.username AS doctor_name
    FROM appointments a
    JOIN users u ON a.doctor_id=u.id
    WHERE a.patient_id=?
    ORDER BY a.appointment_date ASC
");
$appointments_stmt->bind_param("i", $patient_id);
$appointments_stmt->execute();
$appointments = $appointments_stmt->get_result();
$appointments_stmt->close();

// Fetch doctors for chat dropdown
$doctors_result = $conn->query("SELECT id, username FROM users WHERE role='doctor'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Dashboard</title>
<style>
body { font-family: Arial, sans-serif; margin:0; background:#f4f6f9; color:#333; }
.container { display:flex; min-height:100vh; }
.sidebar { width:220px; background:linear-gradient(180deg,#2c3e50,#1a252f); color:white; padding:25px 20px; display:flex; flex-direction:column; gap:18px; }
.sidebar h3 { margin-top:0; font-size:20px; margin-bottom:20px; text-transform:uppercase; text-align:center; color:#1abc9c; }
.sidebar a { display:flex; align-items:center; gap:12px; color:#ecf0f1; text-decoration:none; padding:12px 15px; border-radius:8px; font-size:15px; font-weight:500; transition: all 0.25s ease; }
.sidebar a:hover { background: rgba(26,188,156,0.15); color:#1abc9c; }
.sidebar a.active { background: rgba(26,188,156,0.25); color:#1abc9c; font-weight:600; }
.main { flex:1; padding:25px; }
.card { background:#fff; padding:20px; border-radius:12px; box-shadow:0 3px 8px rgba(0,0,0,0.08); margin-bottom:20px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border:1px solid #ddd; text-align:center; }
th { background:#1abc9c; color:white; }
button { padding:6px 10px; border:none; border-radius:6px; cursor:pointer; }
button.edit { background:#007BFF; color:white; }
button.delete { background:#e74c3c; color:white; }
.chat-panel { display:flex; flex-direction:column; height:420px; }
.chat-box { flex:1; border:1px solid #ddd; border-radius:8px; padding:12px; overflow-y:auto; background:#fafafa; margin-bottom:10px; }
.chat-input { display:flex; flex-direction:column; gap:8px; }
.chat-input select, .chat-input textarea, .chat-input input[type="file"] { padding:8px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
.chat-input textarea { resize:none; }
.msg { margin-bottom:8px; padding:8px 12px; border-radius:12px; max-width:70%; }
.msg.me { background:#1abc9c; color:white; margin-left:auto; text-align:right; }
.msg.them { background:#ecf0f1; color:#333; margin-right:auto; text-align:left; }
#img-modal { display:none; position:fixed; z-index:999; left:0; top:0; width:100%; height:100%; overflow:auto; background-color: rgba(0,0,0,0.8); justify-content:center; align-items:center; }
#img-modal img { max-width:90%; max-height:90%; border-radius:10px; }
</style>
</head>
<body>

<div class="container">
  <div class="sidebar">
    <h3>Patient Dashboard</h3>
    <a href="patient_dashboard.php" class="active">My Profile</a>
    <a href="book_appointment.php">Appointments</a>
    <a href="#">Invoices</a>
    <a href="chat.php">Chat</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="main">
    <h2>Welcome, <?= htmlspecialchars($user['username']) ?></h2>

    <!-- Upcoming Appointments -->
    <div class="card">
      <h3>Upcoming Appointments</h3>
      <?php if($appointments->num_rows>0): ?>
      <table>
        <tr><th>Doctor</th><th>Date & Time</th><th>Status</th><th>Actions</th></tr>
        <?php
        $now = date("Y-m-d H:i:s");
        $today = date("Y-m-d");
        while($a=$appointments->fetch_assoc()):
            $apptDateTime = $a['appointment_date'];
            $apptDateOnly = date("Y-m-d", strtotime($apptDateTime));

            // Determine status text and color
            if($a['status']=="done") {
                $color = "green";
                $statusText = '<span style="color:green;font-weight:bold;">Done</span>';
            } elseif($a['status']=="confirmed") {
                $color = "blue";
                $statusText = '<span style="color:blue;font-weight:bold;">Confirmed</span>';
            } elseif($apptDateOnly < $today) {
                $color = "red";
                $statusText = '<span style="color:red;font-weight:bold;">Pending</span>';
            } elseif($apptDateOnly == $today) {
                $color = "orange";
                $statusText = '<span style="color:orange;font-weight:bold;">Pending</span>';
            } else {
                $color = "black";
                $statusText = '<span style="color:black;">Pending</span>';
            }
        ?>
        <tr style="color:<?= $color ?>; font-weight:<?= $color != 'black' ? 'bold' : 'normal' ?>">
          <td><?= htmlspecialchars($a['doctor_name']) ?></td>
          <td><?= date("d M Y h:i A", strtotime($apptDateTime)) ?></td>
          <td><?= $statusText ?></td>
          <td>
            <a href="edit_appointment.php?id=<?= $a['id'] ?>"><button class="edit">Edit</button></a>
            <a href="delete_appointment.php?id=<?= $a['id'] ?>" onclick="return confirm('Are you sure to delete this appointment?');"><button class="delete">Delete</button></a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
      <?php else: ?>
      <p>No upcoming appointments. <a href="book_appointment.php">Book one now</a>.</p>
      <?php endif; ?>
    </div>
    

    <!-- Chat Section -->
    <div class="card chat-panel">
      <h3>Chat with Doctor</h3>
      <div id="chat-box" class="chat-box"></div>
      <div class="chat-input">
        <select id="doctor-select">
          <option value="">-- Select Doctor --</option>
          <?php
          $doctors_result->data_seek(0); // reset pointer
          while($doc=$doctors_result->fetch_assoc()):
          ?>
            <option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['username']) ?></option>
          <?php endwhile; ?>
        </select>
        <div style="display:flex; gap:8px; align-items:center;">
          <textarea id="msg" rows="2" placeholder="Type a message..." style="flex:1"></textarea>
          <input type="file" id="fileInput" accept="image/*">
          <button id="sendBtn">Send</button>
        </div>
      </div>
    </div>

    <audio id="notify-sound" src="notify.mp3" preload="auto"></audio>
    <div id="img-modal"><img id="modal-img" src=""></div>

  </div>
</div>

<script>
const chatBox = document.getElementById("chat-box");
const doctorSelect = document.getElementById("doctor-select");
const msgInput = document.getElementById("msg");
const fileInput = document.getElementById("fileInput");
const sendBtn = document.getElementById("sendBtn");
const modal = document.getElementById("img-modal");
const modalImg = document.getElementById("modal-img");
const sound = document.getElementById("notify-sound");
let lastCount = 0;

// Show image modal
function showImage(src){ modalImg.src = src; modal.style.display="flex"; }
modal.addEventListener("click",()=>{ modal.style.display="none"; });

// Load messages
function loadMessages(){
    const doctorId = doctorSelect.value;
    if(!doctorId) return;
    fetch("fetch_messages.php?id="+doctorId)
    .then(res=>res.json())
    .then(data=>{
        if(data.length>lastCount){ sound.play(); lastCount=data.length; }
        chatBox.innerHTML="";
        data.forEach(m=>{
            let div=document.createElement("div");
            div.classList.add("msg");
            div.classList.add(m.sender_id==<?= $patient_id ?>?"me":"them");
            div.innerHTML=`<b>${m.sender_name}</b>: ${m.message||""}`;
            if(m.file_path){
                let img=document.createElement("img");
                img.src=m.file_path;
                img.style.maxWidth="150px"; img.style.marginTop="5px"; img.style.borderRadius="6px"; img.style.cursor="pointer";
                img.addEventListener("click",()=>showImage(m.file_path));
                div.appendChild(img);
            }
            chatBox.appendChild(div);
        });
        chatBox.scrollTop = chatBox.scrollHeight;
    });
}

// Send message
sendBtn.addEventListener("click",()=>{
    const doctorId = doctorSelect.value;
    const msg = msgInput.value.trim();
    const file = fileInput.files[0];
    if(!doctorId || (!msg && !file)) return;
    const formData = new FormData();
    formData.append("receiver_id", doctorId);
    formData.append("message", msg);
    if(file) formData.append("file", file);
    fetch("send_message.php",{method:"POST",body:formData})
    .then(res=>res.text())
    .then(r=>{
        if(r.trim()==="success"){ msgInput.value=""; fileInput.value=""; lastCount=0; loadMessages(); }
        else alert("Message not sent: "+r);
    });
});

// Auto-refresh chat every 3s
setInterval(loadMessages,3000);
doctorSelect.addEventListener("change",()=>{ lastCount=0; loadMessages(); });
</script>

</body>
</html>
