<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
  header("Location: index.php");
  exit();
}

$result = $conn->query("
  SELECT a.*, u.name as doctor_name
  FROM announcements a
  JOIN users u ON a.doctor_id = u.id
  ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Announcements</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard-container">
  <main class="main-content">
    <h2>Doctor Announcements</h2>

    <?php if ($result->num_rows > 0): ?>
      <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
          <li>
            <strong><?= htmlspecialchars($row['title']) ?></strong><br>
            <small>From: Dr. <?= htmlspecialchars($row['doctor_name']) ?> on <?= $row['created_at'] ?></small><br>
            <?= nl2br(htmlspecialchars($row['content'])) ?>
            <hr>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php else: ?>
      <p>No announcements at the moment.</p>
    <?php endif; ?>
  </main>
</div>
</body>
</html>
