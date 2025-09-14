<?php
session_start();
require '// DEBUG: db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
  header("Location: index.php");
  exit();
}

$patient_id = $_SESSION['user_id'];

$query = $conn->prepare("
  SELECT a.*, u.name AS doctor_name
  FROM appointments a
  JOIN users u ON a.doctor_id = u.id
  WHERE a.patient_id = ?
  ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$query->bind_param("i", $patient_id);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Appointments</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard-container">
  <main class="main-content">
    <h2>My Appointments</h2>

    <?php if ($result->num_rows > 0): ?>
      <table border="1" cellpadding="10" cellspacing="0">
        <tr>
          <th>Date</th>
          <th>Time</th>
          <th>Doctor</th>
          <th>Status</th>
          <th>Notes</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['appointment_date']) ?></td>
            <td><?= htmlspecialchars($row['appointment_time']) ?></td>
            <td><?= htmlspecialchars($row['doctor_name']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['notes'])) ?></td>
            <td>
  <?= htmlspecialchars($row['status']) ?>
  <?php if ($row['status'] !== 'cancelled'): ?>
    <br><a href="cancel_appointment.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to cancel this appointment?')">Cancel</a>
  <?php endif; ?>
</td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p>No appointments found.</p>
    <?php endif; ?>
  </main>
</div>
</body>
</html>
