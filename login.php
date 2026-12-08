<?php
session_start();
require_once __DIR__ . "/db.php";

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, FullName, Email, Password FROM login WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['Password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['FullName'];
            $_SESSION['email'] = $row['Email'];

            header("Location: Homeuser.php");
            exit;
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
    /* Body */
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #00051b, #1f3c88);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        color: #fff;
    }

    /* Container */
    .login-container {
        background-color: rgba(255, 255, 255, 0.1);
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        width: 100%;
        max-width: 400px;
        text-align: center;
        backdrop-filter: blur(10px);
    }

    /* Title */
    h1 {
        margin-bottom: 30px;
        font-size: 32px;
        font-weight: bold;
        color: #fff;
    }

    /* Inputs */
    .login-container input[type="email"],
    .login-container input[type="password"] {
        width: 90%;
        padding: 12px 15px;
        margin: 10px 0;
        border: none;
        border-radius: 10px;
        font-size: 16px;
    }

    /* Checkbox */
    .form-check {
        display: flex;
        align-items: center;
        margin: 15px 0;
        font-size: 14px;
    }

    .form-check input {
        margin-right: 10px;
    }

    /* Buttons */
    .login-container button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        background-color: #00051b;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-container button:hover {
        background-color: #1f3c88;
    }

    /* Links */
    .login-container a {
        display: block;
        margin: 10px 0;
        font-size: 14px;
        color: #fff;
        text-decoration: none;
    }

    .login-container a:hover {
        text-decoration: underline;
    }

.btn {
    display: inline-block;
    padding: 12px 25px;
    background-color: #00051b;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-size: 16px;
    transition: 0.3s;
}

.btn:hover {
    background-color: #1f3c88;
}

</style>
</head>
<body>

<div class="login-container">
    <h1>Login</h1>
<!-- this is the form for the user to fill up before signing in -->
    <form method="POST">
    <input type="email" name="email" placeholder="Email address" required>
    <input type="password" name="password" placeholder="Password" required>
<!--this is a form for the user to click whether they want the system to remember their account -->
    <div class="form-check">
        <input type="checkbox" name="remember" id="remember">
        <label for="remember">Remember me</label>
    </div>

    <!-- sign in button will direct to the Homeuser.php-->
    <button type="submit" name="login">Sign In</button>
</form>

<!-- once the sign up is being click it will direct the user to the signup.php, while the forgot password has no any-->
    <a href="SignUp.php">New around here? Sign up</a>
    <a href="#">Forgot password?</a>

</div>

</body>
</html>
<?php if (!empty($error)): ?>
    <p style="color: #ff6b6b; margin-bottom: 15px;">
        <?php echo $error; ?>
    </p>
<?php endif; ?>
