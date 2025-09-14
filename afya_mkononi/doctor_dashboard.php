<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='doctor') {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Get doctor info
$stmt = $conn->prepare("SELECT id, username FROM users WHERE username=?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$stmt->bind_result($doctor_id, $doctor_username);
$stmt->fetch();
$stmt->close();

// Fetch patients assigned to this doctor
$stmt = $conn->prepare("
    SELECT a.id AS appointment_id, u.id AS patient_id, u.username AS patient_name,
           a.age, a.sex, a.location, a.status, a.appointment_date
    FROM appointments a
    JOIN users u ON a.patient_id=u.id
    WHERE a.doctor_id=?
    ORDER BY a.appointment_date ASC
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$patients = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Dashboard</title>
<style>
body { margin:0; font-family: "Segoe UI", Arial, sans-serif; background:#f4f6f9; color:#333; }
a { text-decoration:none; }

/* Navbar */
.navbar { background:#1abc9c; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
.navbar h1 { margin:0; font-size:20px; }
.navbar a { color:white; font-weight:500; margin-left:20px; }

/* Layout */
.container { display:flex; min-height:calc(100vh - 50px); }

/* Sidebar */
.sidebar { width:220px; background:#2c3e50; color:white; padding:20px 15px; display:flex; flex-direction:column; gap:12px; }
.sidebar h3 { margin:0 0 15px 0; font-size:18px; text-transform:uppercase; color:#1abc9c; }
.sidebar a { padding:10px 12px; border-radius:8px; color:#ecf0f1; transition:all 0.25s; font-size:15px; }
.sidebar a:hover, .sidebar a.active { background:#1abc9c; color:white; }

/* Main content */
.main { flex:1; padding:25px; }
.section { margin-bottom:30px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
.section h3 { margin-top:0; margin-bottom:15px; }

/* Patient table */
table { width:100%; border-collapse: collapse; }
th, td { padding:12px; border:1px solid #ddd; text-align:center; }
th { background:#1abc9c; color:white; }
.delete-btn, .done-btn, .confirm-btn { padding:6px 10px; border:none; border-radius:6px; cursor:pointer; font-size:13px; }
.delete-btn { background:#e74c3c; color:white; }
.delete-btn:hover { background:#c0392b; }
.done-btn { background:#2ecc71; color:white; }
.done-btn:hover { background:#27ae60; }
.confirm-btn { background:#f39c12; color:white; }
.confirm-btn:hover { background:#d35400; }

/* Chat */
.chat-panel { margin-top:10px; }
.chat-box { height:300px; overflow-y:auto; border:1px solid #ddd; padding:12px; border-radius:8px; background:#fafafa; margin-bottom:10px; }
.chat-input { display:flex; gap:8px; }
.chat-input textarea { flex:1; padding:10px; border-radius:6px; border:1px solid #ccc; resize:none; }
.chat-input input[type="file"] { border-radius:6px; }
.chat-input button { padding:10px 16px; border:none; background:#1abc9c; color:white; border-radius:6px; cursor:pointer; }
.msg { padding:8px 12px; border-radius:12px; margin-bottom:8px; max-width:70%; word-wrap:break-word; }
.msg.me { background:#1abc9c; color:white; margin-left:auto; text-align:right; }
.msg.them { background:#ecf0f1; color:#333; margin-right:auto; text-align:left; }

/* Image modal */
#img-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:999; }
#img-modal img { max-width:90%; max-height:90%; border-radius:10px; }
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h1>Doctor Dashboard</h1>
    <div>
        <span>Welcome, Dr. <?= htmlspecialchars($doctor_username) ?></span>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Menu</h3>
        <a href="doctor_dashboard.php" class="active">Dashboard</a>
        <a href="#">Appointments</a>
        <a href="#">Reports</a>
    </div>

    <!-- Main -->
    <div class="main">

        <!-- Patients -->
        <div class="section">
            <h3>Assigned Patients</h3>
            <?php if($patients->num_rows>0): ?>
            <table>
            <tr>
                <th>Patient</th>
                <th>Age</th>
                <th>Sex</th>
                <th>Location</th>
                <th>Appointment</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($p=$patients->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($p['patient_name']) ?></td>
                <td><?= htmlspecialchars($p['age']) ?></td>
                <td><?= htmlspecialchars($p['sex']) ?></td>
                <td><?= htmlspecialchars($p['location']) ?></td>
                <td><?= date("d M Y h:i A", strtotime($p['appointment_date'])) ?></td>
                <td>
                    <?php
                        if($p['status']=="done") echo "<span style='color:green;font-weight:bold;'>Done</span>";
                        elseif($p['status']=="confirmed") echo "<span style='color:blue;font-weight:bold;'>Confirmed</span>";
                        else echo "<span style='color:orange;font-weight:bold;'>Pending</span>";
                    ?>
                </td>
                <td>
                    <?php if($p['status']=="pending"): ?>
                        <a href="confirm_appointment.php?id=<?= $p['appointment_id'] ?>" class="confirm-btn"
                           onclick="return confirm('Confirm this appointment?');">Confirm</a>
                    <?php elseif($p['status']=="confirmed"): ?>
                        <a href="mark_done.php?id=<?= $p['appointment_id'] ?>" class="done-btn"
                           onclick="return confirm('Mark this appointment as done?');">Mark Done</a>
                    <?php endif; ?>
                    <a href="delete_patient.php?id=<?= $p['patient_id'] ?>" class="delete-btn"
                       onclick="return confirm('Delete this patient permanently?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </table>
            <?php else: ?>
            <p>No patients assigned yet.</p>
            <?php endif; ?>
        </div>

        <!-- Chat -->
        <div class="section">
            <h3>Chat with Patient</h3>
            <div class="chat-panel">
                <select id="patient-select">
                    <option value="">-- Select Patient --</option>
                    <?php
                    $stmt = $conn->prepare("
                        SELECT DISTINCT u.id AS patient_id, u.username AS patient_name
                        FROM appointments a
                        JOIN users u ON a.patient_id=u.id
                        WHERE a.doctor_id=?
                    ");
                    $stmt->bind_param("i", $doctor_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    while($p=$result->fetch_assoc()){
                        echo '<option value="'.$p['patient_id'].'">'.htmlspecialchars($p['patient_name']).'</option>';
                    }
                    $stmt->close();
                    ?>
                </select>
                <div id="chat-box" class="chat-box"></div>
                <div class="chat-input">
                    <textarea id="msg" placeholder="Type a message..."></textarea>
                    <input type="file" id="fileInput" accept="image/*">
                    <button id="sendBtn">Send</button>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Image modal -->
<div id="img-modal"><img id="modal-img" src=""></div>

<script>
const chatBox = document.getElementById("chat-box");
const sendBtn = document.getElementById("sendBtn");
const patientSelect = document.getElementById("patient-select");
const msgInput = document.getElementById("msg");
const fileInput = document.getElementById("fileInput");
const imgModal = document.getElementById("img-modal");
const modalImg = document.getElementById("modal-img");

function showImage(src){ modalImg.src=src; imgModal.style.display="flex"; }
imgModal.addEventListener("click", ()=> imgModal.style.display="none");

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
            let html='';
            if(m.message) html+= `<b>${m.sender_name}</b>: ${m.message}`;
            if(m.file_path && m.file_path!=="") html+= `<br><img src="${m.file_path}" style="max-width:150px; margin-top:5px; cursor:pointer;" onclick="showImage('${m.file_path}')">`;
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

    fetch("send_message.php",{method:"POST", body:formData})
    .then(res=>res.text())
    .then(r=>{
        if(r.trim()==="success"){ msgInput.value=""; fileInput.value=""; loadMessages(); }
        else alert("Message not sent: "+r);
    });
});

patientSelect.addEventListener("change", loadMessages);
setInterval(loadMessages,3000);
</script>
</body>
</html>
