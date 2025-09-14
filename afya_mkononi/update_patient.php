<?php
session_start();
include 'db.php';

// Ensure only doctors or admins access this
if (!isset($_SESSION['username']) || ($_SESSION['role'] !== 'doctor' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['username'])) {
    echo "No patient specified.";
    exit;
}

$patientUsername = $_GET['username'];

// Fetch existing patient details
$stmt = $conn->prepare("SELECT username, email, fullname, role FROM users WHERE username = ?");
$stmt->bind_param("s", $patientUsername);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Patient not found.";
    exit;
}

$patient = $result->fetch_assoc();
$stmt->close();

// Update process
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET email = ?, fullname = ?, role = ? WHERE username = ?");
    $stmt->bind_param("ssss", $email, $fullname, $role, $patientUsername);

    if ($stmt->execute()) {
        echo "<script>alert('Patient updated successfully.'); window.location='doctor_dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Patient</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #004080;
            margin-bottom: 20px;
        }
        input[type=text], input[type=email], select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        input[type=submit] {
            background: #004080;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background: #0050a0;
        }
        a {
            text-decoration: none;
            color: #004080;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Patient: <?php echo htmlspecialchars($patientUsername); ?></h2>
    <form method="POST">
        <label>Full Name:</label>
        <input type="text" name="fullname" required value="<?php echo htmlspecialchars($patient['fullname']); ?>">

        <label>Email:</label>
        <input type="email" name="email" required value="<?php echo htmlspecialchars($patient['email']); ?>">

        <label>Role:</label>
        <select name="role">
            <option value="patient" <?php if ($patient['role'] === 'patient') echo 'selected'; ?>>Patient</option>
            <option value="doctor" <?php if ($patient['role'] === 'doctor') echo 'selected'; ?>>Doctor</option>
        </select>

        <input type="submit" value="Update Patient">
    </form>
    <br>
    <a href="doctor_dashboard.php">← Back to Dashboard</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
