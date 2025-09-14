<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["photo"]["name"]);
    $targetFile = $targetDir . time() . "_" . $fileName;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("UPDATE users SET photo = ? WHERE username = ?");
        $stmt->bind_param("ss", $fileName, $username);
        $stmt->execute();
        echo "<script>alert('Profile photo updated successfully'); window.location.href='patient_dashboard.php';</script>";
    } else {
        echo "Error uploading file.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Upload Photo</title></head>
<body>
<h2>Upload Profile Photo</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="photo" required>
    <button type="submit">Upload</button>
</form>
</body>
</html>
