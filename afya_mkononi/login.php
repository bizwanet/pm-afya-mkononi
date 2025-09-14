<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Patient & Doctor Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(to right, #f0f4ff, #ffffff); min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background-color: #007BFF; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; margin-left: 20px; text-decoration: none; font-weight: bold; }
        .main-container { flex: 1; display: flex; justify-content: center; align-items: center; padding: 40px; }
        .login-wrapper { display: flex; max-width: 900px; width: 100%; background-color: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; position: relative; animation: slideUp 0.7s ease-in-out; }
        .login-image { width: 50%; background: url('https://images.unsplash.com/photo-1606208225783-5504e8b87859?auto=format&fit=crop&w=900&q=80') no-repeat center; background-size: cover; }
        .login-form { width: 50%; padding: 80px 40px 40px 40px; position: relative; }
        .login-form h2 { margin-bottom: 20px; color: #333; }
        .login-form label { display: block; margin: 10px 0 5px; color: #555; }
        .login-form input[type="text"], .login-form input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px; transition: 0.3s ease; }
        .login-form input[type="text"]:focus, .login-form input[type="password"]:focus { border-color: #007BFF; outline: none; }
        .login-form input[type="submit"] { width: 100%; padding: 12px; background-color: #007BFF; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s ease; }
        .login-form input[type="submit"]:hover { background-color: #0056b3; }

        /* Floating/overlapping logo */
        .overlap-logo { position: absolute; top: 50%; left: 35%; transform: translate(-50%, -50%); width: 160px; height: 160px; border-radius: 50%; background-color: white; display: flex; justify-content: center; align-items: center; box-shadow: 0 10px 25px rgba(0,0,0,0.3); z-index: 10; }
        .overlap-logo img { width: 85%; height: 85%; border-radius: 50%; }

        /* Footer */
        .footer { text-align: center; background-color: #007BFF; color: white; padding: 15px; font-size: 14px; }

        @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* Responsive */
        @media (max-width: 768px) {
            .login-wrapper { flex-direction: column; }
            .login-image, .login-form { width: 100%; padding: 80px 20px 20px 20px; }
            .overlap-logo { top: 40px; transform: translateX(-50%); }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <div class="navbar">
        <div><strong>Health Portal</strong></div>
        <div>
            <a href="index.php">Home</a>
            <a href="#">About</a>
            <a href="#">Help</a>
        </div>
    </div>

    <!-- Main Login Area -->
    <div class="main-container">
        <div class="login-wrapper">
            <div class="login-image"></div>

            <div class="login-form">
                <h2>Login</h2>
                <form action="process_login.php" method="post">
                    <label>Username:</label>
                    <input type="text" name="username" required>

                    <label>Password:</label>
                    <input type="password" name="password" required>

                    <input type="submit" value="Login">
                </form>

                <!-- "Don't have account?" link -->
                <p style="margin-top: 15px; text-align: center;">
                    Don't have an account? <a href="register.php" style="color: #007BFF; text-decoration: underline;">Register here</a>
                </p>
            </div>

            <!-- Floating logo overlapping both sections -->
            <div class="overlap-logo">
                <img src="images/potentil.png" alt="Logo">
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; <?php echo date("Y"); ?> Health Portal. All rights reserved.
    </div>

</body>
</html>
