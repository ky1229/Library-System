<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (isset($_POST['addReservation'])) {
    $memberID = $_POST['member_id'];
    $bookID = $_POST['book_id'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    $conn->query("
        INSERT INTO reservation (MemberID, BookID, ReservationDate, Status)
        VALUES ('$memberID', '$bookID', '$date', '$status')
    ");

    header("Location: admin_reservation.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Reservation (Admin)</title>
<style>
body { font-family: Arial; background: #f4f4f4; }
.container { width: 400px; margin: 50px auto; background: white; padding: 25px; border-radius: 10px; }
select, button { width: 100%; padding: 10px; margin-top: 15px; }
button { background: #00051b; color: white; border: none; border-radius: 5px; }
.back{ background: #00051b; color: white; border: none; border-radius: 5px; left:0%; width:30px; text-decoration:none; font-size:25px; }
</style>
</head>
<body>
 <a href="reservation.php" class="back">⇦</a>

<div class="container">
<h2 style="text-align:center;">Add Reservation</h2>

<form method="POST">

<!-- MEMBER DROPDOWN -->
<select name="member_id" required>
    <option value="">Select Member</option>
    <?php
    $members = $conn->query("SELECT MemberID, FullName FROM member");
    while ($m = $members->fetch_assoc()) {
        echo "<option value='{$m['MemberID']}'>{$m['FullName']}</option>";
    }
    ?>
</select>

<!-- BOOK DROPDOWN -->
<select name="book_id" required>
    <option value="">Select Book</option>
    <?php
    $books = $conn->query("SELECT BookID, Title FROM book");
    while ($b = $books->fetch_assoc()) {
        echo "<option value='{$b['BookID']}'>{$b['Title']}</option>";
    }
    ?>
</select>

<!-- STATUS -->
<select name="status" required>
    <option value="Approved">Approved</option>
    <option value="Pending">Pending</option>
</select>

<a href="manage.php?table=member&action=add"><button class="add-btn">Add Reservation</button></a>


</form>
</div>

</body>
</html>
