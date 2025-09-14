<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
  header("Location: index.php");
  exit();
}

// Fetch all doctors
$result = $conn->query("SELECT id, name FROM users WHERE role = 'doctor'");
$doctors = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Book Appointment</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Back to Dashboard link -->
<div style="margin-bottom: 20px;">
  <a href="patient_dashboard.php" style="text-decoration:none; color:white; background:#007BFF; padding:10px 15px; border-radius:5px;">Back to Dashboard</a>
</div>
<div class="form-container">
  <form action="submit_appointment.php" method="POST">
    <h2>Book Appointment</h2>
    <label>Choose Doctor:</label>
    <select name="doctor_id" required>
      <?php foreach ($doctors as $doc): ?>
        <option value="<?= $doc['id'] ?>"><?= $doc['name'] ?></option>
      <?php endforeach; ?>
    </select>

    <label>Appointment Date:</label>
    <input type="date" name="appointment_date" required>

    <label>Appointment Time:</label>
    <input type="time" name="appointment_time" required>

    <label>Notes (optional):</label>
    <textarea name="notes"></textarea>

    <button type="submit">Submit</button>
  </form>
</div>
</body>
</html>
