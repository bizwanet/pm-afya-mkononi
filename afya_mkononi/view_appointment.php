<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Fetch appointments for this patient with doctor reaction/status
$stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.status, u.username AS doctor
                        FROM appointments a
                        JOIN users u ON a.doctor_id = u.id
                        JOIN users p ON a.patient_id = p.id
                        WHERE p.username = ?
                        ORDER BY a.appointment_date DESC");
$stmt->bind_param("s", $username);
$stmt->execute();
$appointments = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Appointments</title>
<style>
body { margin:0; font-family: 'Segoe UI', sans-serif; background:#f5f8ff; }
.navbar { background-color:#007BFF; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
.navbar a { color:white; margin:0 15px; text-decoration:none; font-weight:bold; }
.container { padding:20px; }
.appointments table { width:100%; border-collapse:collapse; margin-top:20px; }
.appointments th, .appointments td { border:1px solid #ccc; padding:10px; text-align:left; }
.appointments th { background-color:#f0f0f0; }
.status { padding:4px 8px; border-radius:4px; color:white; font-weight:500; text-transform:capitalize; }
.status.pending { background:orange; }
.status.confirmed { background:green; }
.status.done { background:gray; }
.btn { padding:5px 10px; background-color:#28a745; color:white; border:none; text-decoration:none; margin-right:5px; border-radius:5px; }
.btn-delete { background-color:#dc3545; }
</style>
</head>
<body>

<div class="navbar">
    <div><strong>Patient Portal</strong></div>
    <div>
        <a href="patient_dashboard.php">Dashboard</a>
        <a href="book_appointment.php">Book Appointment</a>
        <a href="chat.php">Chat</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
<h2>Your Appointments</h2>
<div class="appointments">
<table>
<tr>
    <th>#</th>
    <th>Date</th>
    <th>Time</th>
    <th>Doctor</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
<?php if ($appointments->num_rows > 0): ?>
    <?php $i=1; while($row = $appointments->fetch_assoc()): ?>
    <tr>
        <td><?= $i++; ?></td>
        <td><?= date("Y-m-d", strtotime($row['appointment_date'])) ?></td>
        <td><?= date("H:i", strtotime($row['appointment_date'])) ?></td>
        <td><?= htmlspecialchars($row['doctor']) ?></td>
        <td>
            <span class="status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
        </td>
        <td>
            <a href="edit_appointment.php?id=<?= $row['id'] ?>" class="btn">Update</a>
            <a href="delete_appointment.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6">No appointments found.</td></tr>
<?php endif; ?>
</table>
</div>
</div>

</body>
</html>
