<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}

include 'db.php';

$message = "";

// Get patient ID
$patient_id = null;
$stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$stmt->bind_result($patient_id);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $doctor_id = $_POST['doctor'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $age = $_POST['age'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $location = $_POST['location'] ?? '';

    if (!$doctor_id || !$date || !$time || !$age || !$sex || !$location) {
        $message = "Please fill in all fields.";
    } else {
        $appointment_datetime = $date . ' ' . $time;

        $stmt = $conn->prepare("
            INSERT INTO appointments (patient_id, doctor_id, age, sex, location, appointment_date, status)
            VALUES (?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->bind_param("iissss", $patient_id, $doctor_id, $age, $sex, $location, $appointment_datetime);

        if ($stmt->execute()) {
            $message = "Appointment booked successfully! Awaiting doctor confirmation.";
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch upcoming appointments with doctor
$appointments_result = null;
if ($patient_id) {
    $appointments_stmt = $conn->prepare("
        SELECT a.appointment_date, a.status, a.age, a.sex, a.location, u.username AS doctor_name
        FROM appointments a
        JOIN users u ON a.doctor_id = u.id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date ASC
    ");
    $appointments_stmt->bind_param("i", $patient_id);
    $appointments_stmt->execute();
    $appointments_result = $appointments_stmt->get_result();
    $appointments_stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Segoe UI', sans-serif; background:linear-gradient(to right, #e3f2fd, #ffffff); padding:40px 20px; }
.wrapper { display:flex; justify-content:space-between; align-items:center; min-height:90vh; }
.image-left, .image-right { width:25%; max-width:300px; animation:float 3s ease-in-out infinite; }
.image-left { animation-delay:0s; }
.image-right { animation-delay:1.5s; }
.image-left img, .image-right img { width:100%; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.2); }
form { background:white; padding:30px; border-radius:12px; box-shadow:0 0 15px rgba(0,0,0,0.15); width:100%; max-width:500px; margin:auto; }
h2 { text-align:center; color:#007BFF; margin-bottom:20px; }
label { display:block; margin-top:15px; font-weight:500; }
input, select { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:8px; }
button { margin-top:25px; padding:12px 25px; background-color:#28a745; color:white; border:none; border-radius:8px; cursor:pointer; width:100%; font-size:16px; }
button:hover { background-color:#218838; }
.message { margin-top:15px; text-align:center; color:green; font-weight:bold; }
@keyframes float { 0%,100%{ transform:translateY(0px); } 50%{ transform:translateY(-20px); } }
.back-btn { display:inline-block; margin-bottom:20px; padding:10px 15px; background-color:#007BFF; color:white; text-decoration:none; border-radius:8px; }
.back-btn:hover { background-color:#0056b3; }
table { width:100%; border-collapse: collapse; margin-top:20px; }
th, td { padding:12px; border:1px solid #ddd; text-align:center; }
th { background-color:#007BFF; color:white; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="image-left"><img src="images/9.jpg" alt="Doctor Image"></div>
    <div style="width:100%; max-width:500px; margin:auto;">
        <a href="patient_dashboard.php" class="back-btn">← Back to Dashboard</a>

        <form method="POST">
            <h2>Book Appointment</h2>
            <?php if ($message): ?>
                <div class="message"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <label for="doctor">Select Doctor:</label>
            <select name="doctor" id="doctor" required>
                <option value="">-- Select Doctor --</option>
            </select>

            <label for="age">Your Age:</label>
            <input type="number" name="age" min="0" required>

            <label for="sex">Your Sex:</label>
            <select name="sex" required>
                <option value="">-- Select Sex --</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>

            <label for="location">Location:</label>
            <input type="text" name="location" required>

            <label for="date">Appointment Date:</label>
            <input type="date" name="date" required>

            <label for="time">Appointment Time:</label>
            <input type="time" name="time" required>

            <button type="submit">Book Now</button>
        </form>

        <?php if ($appointments_result && $appointments_result->num_rows > 0): ?>
            <h3 style="margin-top:40px; text-align:center; color:#007BFF;">Your Appointments</h3>
            <table>
                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Age</th>
                        <th>Sex</th>
                        <th>Location</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($appt = $appointments_result->fetch_assoc()):
                        $color = strtolower($appt['status']) === 'confirmed' ? 'green' : (strtolower($appt['status']) === 'pending' ? 'orange' : 'gray');
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($appt['doctor_name']) ?></td>
                            <td><?= htmlspecialchars($appt['age']) ?></td>
                            <td><?= htmlspecialchars($appt['sex']) ?></td>
                            <td><?= htmlspecialchars($appt['location']) ?></td>
                            <td><?= date('d M Y, H:i', strtotime($appt['appointment_date'])) ?></td>
                            <td style="color:<?= $color ?>; font-weight:bold;"><?= ucfirst($appt['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center; margin-top:20px;">You have no appointments booked yet.</p>
        <?php endif; ?>
    </div>
    <div class="image-right"><img src="images/8.jpg" alt="Patient Image"></div>
</div>

<script>
// Fetch all doctors
document.addEventListener("DOMContentLoaded", function(){
    fetch("fetch_doctors.php")
    .then(res => res.json())
    .then(data => {
        const doctorSelect = document.getElementById("doctor");
        data.forEach(doc => {
            let opt = document.createElement("option");
            opt.value = doc.id;
            opt.textContent = doc.username; // Only show doctor name, no lab
            doctorSelect.appendChild(opt);
        });
    });
});
</script>
</body>
</html>
