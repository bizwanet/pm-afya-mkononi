<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role']!=='doctor'){
    header('Location: login.php'); exit;
}

if(!isset($_GET['id'])){
    die("Appointment ID missing");
}

$appointment_id = (int)$_GET['id'];

// Pata doctor id
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
$doctor = $res->fetch_assoc();
$doctor_id = $doctor['id'];

// Update status if form submitted
if(isset($_POST['status'])){
    $new_status = $_POST['status'];
    $update = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?");
    $update->bind_param("sii",$new_status, $appointment_id, $doctor_id);
    $update->execute();
    header("Location: doctor_view_appointment_detail.php?id=$appointment_id&updated=1");
    exit;
}

// Get appointment details
$sql = "SELECT a.id AS appointment_id, a.appointment_date, a.status,
               u.username, u.email
        FROM appointments a
        INNER JOIN users u ON a.patient_id = u.id
        WHERE a.id=? AND a.doctor_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii",$appointment_id, $doctor_id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows===0){ die("Appointment not found"); }
$app = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointment Details</title>
<link rel="stylesheet" href="styles.css">
<style>
body { font-family: Arial, sans-serif; margin:0; background:#f4f6f9; }
.container { display:flex; min-height:100vh; }
.sidebar { width:240px; background:#2c3e50; color:white; padding:25px 20px; display:flex; flex-direction:column; gap:18px; }
.sidebar h3 { text-align:center; color:#1abc9c; margin-bottom:20px; }
.sidebar a { display:flex; align-items:center; gap:12px; color:#ecf0f1; padding:12px 15px; border-radius:8px; text-decoration:none; transition:0.25s; }
.sidebar a:hover { background: rgba(26,188,156,0.15); color:#1abc9c; }
.sidebar a.active { background: rgba(26,188,156,0.25); color:#1abc9c; font-weight:600; }
.main { flex:1; padding:25px; }
.card { background:#fff; padding:20px; border-radius:12px; box-shadow:0 3px 8px rgba(0,0,0,0.08); margin-bottom:20px; }
label { font-weight:600; }
input, select { padding:8px; width:100%; margin-top:6px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; }
.btn { background:#1abc9c; color:white; border:none; padding:8px 14px; border-radius:6px; cursor:pointer; transition:0.2s; }
.btn:hover { background:#16a085; }
.status { padding:4px 8px; border-radius:4px; color:white; font-weight:500; }
.status.pending { background:orange; }
.status.confirmed { background:green; }
.status.done { background:gray; }
.success { color:green; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
<div class="sidebar">
<h3>Doctor Panel</h3>
<a href="doctor_dashboard.php">Dashboard</a>
<a href="view_patients.php">Patients</a>
<a href="doctor_view_appointment.php" class="active">Appointments</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>Appointment Details</h2>

<?php if(isset($_GET['updated'])): ?>
<p class="success">Status updated successfully!</p>
<?php endif; ?>

<div class="card">
<h3>Patient Info</h3>
<p><strong>Name:</strong> <?= htmlspecialchars($app['username']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($app['email']) ?></p>
</div>

<div class="card">
<h3>Appointment Info</h3>
<p><strong>Date:</strong> <?= htmlspecialchars($app['appointment_date']) ?></p>
<p><strong>Status:</strong>
<span class="status <?= $app['status'] ?>"><?= ucfirst($app['status']) ?></span></p>

<form method="POST">
<label for="status">Update Status</label>
<select name="status" id="status">
<option value="pending" <?= $app['status']==='pending'?'selected':'' ?>>Pending</option>
<option value="confirmed" <?= $app['status']==='confirmed'?'selected':'' ?>>Confirmed</option>
<option value="done" <?= $app['status']==='done'?'selected':'' ?>>Done</option>
</select>
<button type="submit" class="btn">Update</button>
</form>
</div>

</div>
</div>
</body>
</html>
