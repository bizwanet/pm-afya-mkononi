<?php
session_start();
include 'db.php';

// Hakikisha doctor ameingia
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Hakikisha appointment_id imetumwa
if (!isset($_GET['appointment_id'])) {
    header("Location: booked_patients.php");
    exit;
}

$appointment_id = $_GET['appointment_id'];

// Pata appointment info na info ya mgonjwa
$stmt = $conn->prepare("
    SELECT a.id, a.appointment_date, a.status, a.notes,
           u.username AS patient_username, u.email AS patient_email
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    WHERE a.id = (?)
      AND a.doctor_id = (SELECT id FROM users WHERE username = ?)
");
$stmt->bind_param("is", $appointment_id, $username);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Kama appointment haipo
if (!$appointment) {
    echo "<p>Appointment not found or you don't have permission to access it.</p>";
    echo '<a href="booked_patients.php" class="button">Back to Booked Patients</a>';
    exit;
}

// Handle update notes / status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notes = $_POST['notes'] ?? '';
    $status = $_POST['status'] ?? $appointment['status'];

    $update = $conn->prepare("UPDATE appointments SET notes = ?, status = ? WHERE id = ?");
    $update->bind_param("ssi", $notes, $status, $appointment_id);
    $update->execute();
    $update->close();

    header("Location: handle_patient.php?appointment_id=$appointment_id");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Handle Patient</title>
<style>
body { font-family: Arial, sans-serif; background: #f5f8ff; padding: 20px; }
h2 { color: #007BFF; }
p { margin: 5px 0; }
form { margin-top: 20px; }
textarea { width: 100%; height: 120px; padding: 10px; border-radius: 5px; border: 1px solid #ccc; }
select { padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-top: 10px; }
.button, .save-button { display: inline-block; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 15px; }
.button { background-color: #28a745; color: white; }
.button:hover { background-color: #218838; }
.save-button { background-color: #007BFF; color: white; border: none; cursor: pointer; }
.save-button:hover { background-color: #0056b3; }
label { font-weight: bold; display: block; margin-top: 15px; }
</style>
</head>
<body>

<h2>Handle Patient Appointment</h2>

<p><strong>Patient:</strong> <?php echo htmlspecialchars($appointment['patient_username']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($appointment['patient_email']); ?></p>
<p><strong>Appointment Date:</strong> <?php echo htmlspecialchars($appointment['appointment_date']); ?></p>
<p><strong>Status:</strong> <?php echo htmlspecialchars($appointment['status']); ?></p>

<form method="post">
    <label for="notes">Notes / Conversation / Medical Advice:</label>
    <textarea name="notes" id="notes"><?php echo htmlspecialchars($appointment['notes']); ?></textarea>

    <label for="status">Update Status:</label>
    <select name="status" id="status">
        <option value="Scheduled" <?php if($appointment['status']=='Scheduled') echo 'selected'; ?>>Scheduled</option>
        <option value="Completed" <?php if($appointment['status']=='Completed') echo 'selected'; ?>>Completed</option>
        <option value="Cancelled" <?php if($appointment['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
    </select>

    <br>
    <button type="submit" class="save-button">Save Changes</button>
</form>

<a href="doctor_view_appointment.php" class="button">Back to Booked Patients</a>

</body>
</html>
