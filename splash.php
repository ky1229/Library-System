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
    /* Body design*/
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
.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    width: 80%;
    margin: auto;
    margin-top:50px;
}

/* CARD STYLE */
.card {
    background-color: white;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    transition: 0.3s;
}

/* MAKE LINK LOOK LIKE CARD */
.card-link {
    text-decoration: none;
    color: black;
}
/*When hover this design will show*/
.card:hover {
    box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    transform: translateY(-5px);
}

.card h2 {
    margin: 0;
    font-size: 24px;
    color:  #00051b;
}
/*the background image serve as the profile pic of the user, covering the entire container, positioning in center */
.profile-pic {
    width: 50px;
    height: 50px;
    background-image:url('https://pic.onlinewebfonts.com/thumbnails/icons_420193.svg');
    background-size:cover;
    background-position:center;
    border-radius:25%;
    margin: 0 auto 15px;
    font-size: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}
/*the background image in here is the same but for admin only */
.admin-pic {
    width: 50px;
    height: 50px;
    background-image:url('https://pic.onlinewebfonts.com/thumbnails/icons_135214.svg');
    background-size:cover;
    background-position:center;
    border-radius: 25%;
    margin: 0 auto 15px;
    font-size: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

</style>
</head>
<body>

<div class="login-container">
    <div class="card-container">
    <h1>Are You?</h1>
<!--the href direct the user to their designated login page-->
    <a href="login.php" class="card-link">
        <div class="card">
            <div class="profile-pic"></div>
            <h2>Members</h2>
        </div>
    </a>

    <a href="AdminLogin.php" class="card-link">
        <div class="card">
            <div class="admin-pic"></div>
            <h2>Admin</h2>
        </div>
    </a>
</div>
<!--2 Member: Gmail: Jordan@gmail.com or All@gmail.com Password: jor or all
Admin: Gmail: Admin@gmail.com Password: imadmin
 -->
</div>
</div>

</body>
</html>
