<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
    /* Body */
body { font-family: Arial, sans-serif; background: linear-gradient(to right, #00051b, #1f3c88); display: flex;
    justify-content: center; align-items: center; height: 100vh; margin: 0; color: #fff; }
    /* Container */
.login-container { background-color: rgba(255, 255, 255, 0.1); padding: 40px 30px; border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.4); width: 100%; max-width: 400px; text-align: center; backdrop-filter: blur(10px); }
    /* Title */
h1 { margin-bottom: 30px; font-size: 32px; font-weight: bold; color: #fff; }
    /* Inputs */
.login-container input[type="email"],
.login-container input[type="password"] { width: 90%; padding: 12px 15px; margin: 10px 0; border: none; border-radius: 10px; font-size: 16px; }
    /* Checkbox */
.form-check { display: flex; align-items: center; margin: 15px 0; font-size: 14px; }
.form-check input { margin-right: 10px; }
    /* Buttons */
.login-container button { width: 100%; padding: 12px; border: none; border-radius: 10px; background-color: #00051b; color: white;
        font-size: 16px; cursor: pointer; transition: 0.3s; }
.login-container button:hover { background-color: #1f3c88;}
    /* Links */
.login-container a { display: block; margin: 10px 0; font-size: 14px; color: #fff; text-decoration: none; }
.login-container a:hover { text-decoration: underline; }
.btn { display: inline-block; padding: 12px 25px; background-color: #00051b; color: white; text-decoration: none; border-radius: 10px; font-size: 16px; transition: 0.3s; }
.btn:hover { background-color: #1f3c88; }

</style>
</head>
<body>

<!--this whole code below is for the admin login, in form structure with button -->
<div class="login-container">
    <h1>Login</h1>
    <form method="POST">
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="form-check">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember me</label>
        </div>

        <a href= "home.php" class="btn">Sign In</a>
    </form>

    <a href="#">New around here? Sign up</a>
    <a href="#">Forgot password?</a>

</div>

</body>
</html>
