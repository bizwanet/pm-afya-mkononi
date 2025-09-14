<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role']!=='patient') {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['id'];

if(!isset($_GET['id'])) {
    header("Location: patient_dashboard.php");
    exit;
}

$appointment_id = (int)$_GET['id'];

// Fetch appointment
$stmt = $conn->prepare("SELECT * FROM appointments WHERE id=? AND patient_id=?");
$stmt->bind_param("ii", $appointment_id, $patient_id);
$stmt->execute();
$appt = $stmt->get_result()->fetch_assoc();

if(!$appt) {
    die("Appointment not found.");
}

// Fetch all doctors
$doctors_result = $conn->query("SELECT id, username FROM users WHERE role='doctor'");

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_date = $_POST['appointment_date'];
    $new_time = $_POST['appointment_time'];
    $new_doctor = (int)$_POST['doctor_id'];
    $new_datetime = $new_date . ' ' . $new_time;

    $update_stmt = $conn->prepare("
        UPDATE appointments
        SET appointment_date=?, doctor_id=?
        WHERE id=? AND patient_id=?
    ");
    $update_stmt->bind_param("siii", $new_datetime, $new_doctor, $appointment_id, $patient_id);

    if($update_stmt->execute()) {
        header("Location: patient_dashboard.php");
        exit;
    } else {
        $error = "Failed to update appointment.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Appointment</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f9; padding:40px; }
form { background:#fff; padding:20px; border-radius:10px; max-width:400px; margin:auto; box-shadow:0 3px 8px rgba(0,0,0,0.1); }
label { display:block; margin-top:10px; font-weight:bold; }
input, select { width:100%; padding:8px; margin-top:5px; border-radius:6px; border:1px solid #ccc; }
button { margin-top:20px; padding:10px 15px; background:#1abc9c; color:white; border:none; border-radius:6px; cursor:pointer; }
button:hover { background:#16a085; }
a { display:inline-block; margin-top:10px; text-decoration:none; color:#007BFF; }
</style>
</head>
<body>

<h2>Edit Appointment</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post">
    <label>Doctor:</label>
    <select name="doctor_id" required>
        <?php while($doc=$doctors_result->fetch_assoc()): ?>
            <option value="<?= $doc['id'] ?>" <?= $doc['id']==$appt['doctor_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($doc['username']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Date:</label>
    <input type="date" name="appointment_date" required value="<?= date('Y-m-d', strtotime($appt['appointment_date'])) ?>">

    <label>Time:</label>
    <input type="time" name="appointment_time" required value="<?= date('H:i', strtotime($appt['appointment_date'])) ?>">

    <button type="submit">Update Appointment</button>
    <a href="patient_dashboard.php">Cancel</a>
</form>

</body>
</html>
