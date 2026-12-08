<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <style>
body { font-family: Arial, sans-serif; background: #f4f4f4; }
.signup-box { width: 350px; margin: 80px auto; padding: 20px; background: white; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
h2 {text-align: center;}
input { width: 100%; padding: 10px; margin: 8px 0; }
button { width: 100%; padding: 10px; background: #2c7be5; color: white; border: none; cursor: pointer; }
button:hover { background: #1a5fc4; }
.msg { text-align: center; margin-top: 10px; color: green; }
.error { color: red; }
input{ width: 325px; }
    </style>
</head>
<body>
<!--href will use "back words to go back in the login.php" -->
<a href="login.php">back</a>
<div class="signup-box">
    <h2>Sign Up</h2>
<!--Form for user to fill in -->
    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup">Register</button>
    </form>

<!--this will fetch the data sent from the signup form using POST -->
    <?php
    if (isset($_POST['signup'])) {
        //include the database connection file
        include "db.php";

        //get the values from the form input fields
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        //this hash the password for security before storing it
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Create a Prepared SQL statement to prevent sql injection (secure)
        $stmt = $conn->prepare(
            "INSERT INTO login (Email, Password, FullName) VALUES (?, ?, ?)"
        );
        //bind the form values to the SQL query (sss = 3 strings: this are the email,password, and fullname)
        $stmt->bind_param("sss", $email, $password, $fullname);

        //execute the query
        if ($stmt->execute()) {
            //the echo will show if its registered succesfully
            echo "<p class='msg'>Registration successful!</p>";
        } else {
            //if theres an error, this message will show
            echo "<p class='error'>Error: Email already exists.</p>";
        }

        //this close the prepared statement
        $stmt->close();

        //thi close the database connection
        $conn->close();
    }
    ?>
</div>

</body>
</html>
