<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        /* Your existing CSS */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(to right, #e0f7fa, #ffffff); display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { background-color: #007BFF; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; color: white; font-size: 20px; font-weight: bold; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; font-size: 16px; transition: color 0.3s ease; }
        .navbar a:hover { color: #ffeb3b; }
        .main { flex: 1; display: flex; justify-content: center; align-items: center; padding: 40px; }
        .register-box { display: flex; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; animation: fadeIn 1s ease-in-out; max-width: 1000px; width: 100%; }
        .side-image { width: 30%; background-size: cover; background-position: center; animation: float 6s ease-in-out infinite; }
        .side-image.left { background-image: url('https://images.unsplash.com/photo-1588776814546-ec7e7b6badd3?auto=format&fit=crop&w=800&q=80'); }
        .side-image.right { background-image: url('https://images.unsplash.com/photo-1606761568499-6e93bfbf7b87?auto=format&fit=crop&w=800&q=80'); }
        .form-section { flex: 1; padding: 40px; }
        form { display: flex; flex-direction: column; }
        h2 { margin-bottom: 20px; color: #333; }
        label { margin-top: 10px; color: #444; }
        input[type="text"], input[type="password"], select { padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; }
        input[type="submit"] { margin-top: 20px; padding: 12px; background-color: #007BFF; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: background-color 0.3s ease; }
        input[type="submit"]:hover { background-color: #0056b3; }
        .footer { background-color: #007BFF; color: white; text-align: center; padding: 25px 15px; font-size: 16px; font-weight: bold; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 768px) { .register-box { flex-direction: column; } .side-image { display: none; } .form-section { padding: 20px; } }
    </style>
</head>
<body>

<div class="navbar">
    Health Portal
    <div>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </div>
</div>

<div class="main">
    <div class="register-box">
        <div class="side-image left"></div>

        <div class="form-section">
          <?php
          include 'db.php';

          // Define secret code for doctors
          $secret_code_required = "DOC123";

          // Initialize variables
          $username = $email = $role = '';

          if ($_SERVER['REQUEST_METHOD'] == 'POST') {
              $username = trim($_POST['username']);
              $email = trim($_POST['email'] ?? '');
              $role = $_POST['role'] ?? '';
              $raw_password = $_POST['password'] ?? '';
              $password = password_hash($raw_password, PASSWORD_DEFAULT);
              $doctor_code = trim($_POST['doctor_code'] ?? '');

              // Validate email format
              if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                  echo "<p style='color:red;'>Invalid email format.</p>";
              }
              // Check secret code if role is doctor
              elseif ($role === 'doctor' && $doctor_code !== $secret_code_required) {
                  echo "<p style='color:red;'>Invalid doctor secret code.</p>";
              }
              else {
                  // Check for existing username or email
                  $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
                  $check_stmt = $conn->prepare($check_sql);
                  $check_stmt->bind_param("ss", $username, $email);
                  $check_stmt->execute();
                  $check_stmt->store_result();

                  if ($check_stmt->num_rows > 0) {
                      echo "<p style='color:red;'>Username or email already exists.</p>";
                  } else {
                      // Insert into database
                      $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
                      $stmt = $conn->prepare($sql);
                      $stmt->bind_param("ssss", $username, $email, $password, $role);

                      if ($stmt->execute()) {
                          echo "<p style='color:green;'>Registration successful. <a href='login.php'>Login here</a></p>";
                          // Clear form values
                          $username = $email = $role = '';
                      } else {
                          echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
                      }
                  }
              }
          } else {
              $username = isset($_GET['username']) ? $_GET['username'] : '';
          ?>
          <?php } ?>

          <h2>Register</h2>
          <form method="post" action="register.php">
              <label>Email:</label>
              <input type="text" name="email" required value="<?= htmlspecialchars($email) ?>">

              <label>Username:</label>
              <input type="text" name="username" required value="<?= htmlspecialchars($username) ?>">

              <label>Password:</label>
              <input type="password" name="password" required>

              <label>Role:</label>
              <select name="role" id="role" onchange="toggleDoctorCode()">
                  <option value="patient" <?= $role==='patient'?'selected':'' ?>>Patient</option>
                  <option value="doctor" <?= $role==='doctor'?'selected':'' ?>>Doctor</option>
              </select>

              <div id="doctor-code-div" style="display:<?= $role==='doctor'?'block':'none' ?>; margin-top:10px;">
                  <label>Doctor Secret Code:</label>
                  <input type="text" name="doctor_code" id="doctor_code">
              </div>

              <input type="submit" value="Register">
          </form>

          <script>
          function toggleDoctorCode() {
              const roleSelect = document.getElementById('role');
              const codeDiv = document.getElementById('doctor-code-div');
              if(roleSelect.value === 'doctor'){
                  codeDiv.style.display = 'block';
              } else {
                  codeDiv.style.display = 'none';
              }
          }
          </script>
        </div>

        <div class="side-image right"></div>
    </div>
</div>

<div class="footer">
    &copy; <?php echo date("Y"); ?> Health Portal. All rights reserved.
</div>

</body>
</html>
