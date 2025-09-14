<?php
session_start();
include 'db.php';

// Check admin login
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Handle status update
if(isset($_POST['update_status'])){
    $app_id = intval($_POST['appointment_id']);
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=?");
    $stmt->bind_param("si",$new_status,$app_id);
    $stmt->execute();
}

// Handle role update
if(isset($_POST['update_role'])){
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['role'];
    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si",$new_role,$user_id);
    $stmt->execute();
}

// Handle delete appointment
if(isset($_POST['delete_appointment'])){
    $app_id = intval($_POST['appointment_id']);
    $conn->query("DELETE FROM appointments WHERE id=$app_id");
}

// Handle delete user
if(isset($_POST['delete_user'])){
    $user_id = intval($_POST['user_id']);
    $conn->query("DELETE FROM users WHERE id=$user_id");
}

// Fetch users
$users = $conn->query("SELECT id, username, role, email FROM users ORDER BY role, username");

// Fetch appointments
$appointments = $conn->query("
    SELECT a.id, a.appointment_date, a.status,
           u1.username AS patient, u2.username AS doctor
    FROM appointments a
    INNER JOIN users u1 ON a.patient_id=u1.id
    INNER JOIN users u2 ON a.doctor_id=u2.id
    ORDER BY a.appointment_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Afya Mkononi</title>
<link rel="stylesheet" href="styles.css">
<style>
body { font-family: Arial,sans-serif; background:#f4f6f9; margin:0; color:#333; }
.container { display:flex; min-height:100vh; }
.sidebar { width:250px; background:#2c3e50; color:white; padding:25px; display:flex; flex-direction:column; gap:15px; }
.sidebar h3 { text-align:center; color:#1abc9c; }
.sidebar a { color:white; text-decoration:none; padding:12px 15px; display:block; border-radius:6px; }
.sidebar a:hover { background: rgba(26,188,156,0.15); color:#1abc9c; }
.main { flex:1; padding:25px; }
.card { background:white; padding:20px; border-radius:12px; box-shadow:0 3px 8px rgba(0,0,0,0.08); margin-bottom:20px; }
table { width:100%; border-collapse:collapse; }
table th, table td { padding:12px; border-bottom:1px solid #ddd; text-align:left; }
table th { background:#1abc9c; color:white; }
.status-pending { color:orange; font-weight:600; }
.status-confirmed { color:blue; font-weight:600; }
.status-done { color:green; font-weight:600; }
button, select { padding:5px 10px; border-radius:6px; border:1px solid #ccc; cursor:pointer; }
button:hover { background:#1abc9c; color:white; border:none; }
</style>
</head>
<body>
<div class="container">
  <div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="main">
    <h2>Welcome Admin</h2>

    <!-- Users Section -->
    <div class="card">
      <h3>Users</h3>
      <table>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Role</th>
          <th>Action</th>
        </tr>
        <?php while($u = $users->fetch_assoc()): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['username']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
              <select name="role" onchange="this.form.submit()">
                <option value="patient" <?= $u['role']=='patient'?'selected':'' ?>>Patient</option>
                <option value="doctor" <?= $u['role']=='doctor'?'selected':'' ?>>Doctor</option>
                <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
              </select>
              <input type="hidden" name="update_role">
            </form>
          </td>
          <td>
            <form method="POST" style="display:inline" onsubmit="return confirm('Are you sure?')">
              <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
              <button type="submit" name="delete_user">Delete</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <!-- Appointments Section -->
    <div class="card">
      <h3>Appointments</h3>
      <table>
        <tr>
          <th>ID</th>
          <th>Patient</th>
          <th>Doctor</th>
          <th>Date & Time</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
        <?php while($a = $appointments->fetch_assoc()): ?>
        <tr>
          <td><?= $a['id'] ?></td>
          <td><?= htmlspecialchars($a['patient']) ?></td>
          <td><?= htmlspecialchars($a['doctor']) ?></td>
          <td><?= date('d M Y H:i', strtotime($a['appointment_date'])) ?></td>
          <td class="status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></td>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>">
              <select name="status" onchange="this.form.submit()">
                <option value="pending" <?= $a['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="confirmed" <?= $a['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
                <option value="done" <?= $a['status']=='done'?'selected':'' ?>>Done</option>
              </select>
              <input type="hidden" name="update_status">
            </form>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete appointment?')">
              <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>">
              <button type="submit" name="delete_appointment">Delete</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>

  </div>
</div>
</body>
</html>
