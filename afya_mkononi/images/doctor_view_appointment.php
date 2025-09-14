<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role']!=='doctor'){
    header('Location: login.php'); exit;
}

// Pata doctor ID
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows===0){ die("Doctor not found"); }
$doctor = $result->fetch_assoc();
$doctor_id = $doctor['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patients List</title>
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
table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 3px 8px rgba(0,0,0,0.08); }
table th, table td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
table th { background:#1abc9c; color:white; }
tr:hover { background:#f1f1f1; }
.btn { background:#1abc9c; color:white; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; transition:0.2s; }
.btn:hover { background:#16a085; }
.status { padding:4px 8px; border-radius:4px; color:white; font-weight:500; }
.status.pending { background:orange; }
.status.confirmed { background:green; }
.status.done { background:gray; }
</style>
</head>
<body>
<div class="container">
<div class="sidebar">
<h3>Doctor Panel</h3>
<a href="doctor_dashboard.php">Dashboard</a>
<a href="view_patients.php" class="active">Patients</a>
<a href="doctor_view_appointment.php">Appointments</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>Patients Booked Appointments</h2>
<table>
<thead>
<tr>
<th>#</th>
<th>Patient Name</th>
<th>Email</th>
<th>Appointment Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
// Pata list ya patients walio book appointment kwa doctor huyu
$sql = "SELECT a.id AS appointment_id, u.username, u.email, a.appointment_date, a.status
        FROM appointments a
        INNER JOIN users u ON a.patient_id = u.id
        WHERE a.doctor_id = ?
        ORDER BY a.appointment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$i = 1;
while($row = $result->fetch_assoc()){
    echo "<tr>";
    echo "<td>{$i}</td>";
    echo "<td>".htmlspecialchars($row['username'])."</td>";
    echo "<td>".htmlspecialchars($row['email'])."</td>";
    echo "<td>".htmlspecialchars($row['appointment_date'])."</td>";
    echo "<td><span class='status {$row['status']}'>".ucfirst($row['status'])."</span></td>";
    echo "<td><a href='doctor_view_appointment_detail.php?id={$row['appointment_id']}' class='btn'>View</a></td>";
    echo "</tr>";
    $i++;
}
?>
</tbody>
</table>
</div>
</div>
</body>
</html>
