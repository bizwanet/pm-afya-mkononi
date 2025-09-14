<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hardcoded admin credentials
    $admin_email = "admin@hospital.com";
    $admin_pass_hashed = password_hash("12345", PASSWORD_DEFAULT); // hashed

    if ($username === $admin_email && password_verify($password, $admin_pass_hashed)) {
        // Admin login direct
        $_SESSION['username'] = "Administrator";
        $_SESSION['role'] = "admin";
        $_SESSION['id'] = 0;
        header("Location: admin_dashboard.php");
        exit;
    }

    // Normal user login
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['id'] = $user['id'];

            // Redirect by role
            if ($user['role'] === 'doctor') {
                header("Location: doctor_dashboard.php");
            } elseif ($user['role'] === 'patient') {
                header("Location: patient_dashboard.php");
            }
            exit;
        } else {
            echo "⚠️ Password is incorrect.";
        }
    } else {
        // User hayupo – peleka register
        header("Location: register.php?username=" . urlencode($username));
        exit;
    }
}
?>
