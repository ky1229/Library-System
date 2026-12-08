<?php
session_start(); // Start the session to access logged-in user data
require_once __DIR__ . "/db.php"; //include the database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); //if not login it will direct to the login page
    exit;
}

// Get logged-in user info
$userID = $_SESSION['user_id'];
$fullName = $_SESSION['fullname'];

// Get the MemberID for this user
$memberResult = $conn->prepare("SELECT MemberID FROM member WHERE FullName = ?");
$memberResult->bind_param("s", $fullName);
$memberResult->execute();
$memberRes = $memberResult->get_result();
$memberRow = $memberRes->fetch_assoc();
$memberID = $memberRow['MemberID'] ?? null; //stored memberID if not it will display the null

// Handle reservation form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookID = $_POST['book_id']; // Get selected BookID from the form

    // Insert a new reservation for the logged-in user
    $stmt = $conn->prepare("
        INSERT INTO reservation (MemberID, BookID, ReservationDate, Status)
        VALUES (?, ?, CURDATE(), 'Pending')
    ");
    $stmt->bind_param("ii", $memberID, $bookID);
    $stmt->execute();

    // Reload the page after submission
    header("Location: userreservation.php"); // stay on the same page
    exit;
}

// Get books for dropdown list
$books = $conn->query("SELECT BookID, Title FROM book");

// Fetch reservations belonging to the logged-in user
$reservations = $conn->prepare("
    SELECT r.ReservationID, b.Title, r.ReservationDate, r.Status
    FROM reservation r
    JOIN book b ON r.BookID = b.BookID
    WHERE r.MemberID = ?
    ORDER BY r.ReservationDate DESC
");
$reservations->bind_param("i", $memberID);
$reservations->execute();
$resResults = $reservations->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Reservations</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
}
.container {
    width: 400px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    border-color: #00051b;
}
select, button {
    width: 100%;
    padding: 10px;
    margin-top: 15px;
}
button {
    background: #00051b;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #1f3c88;
}
.back{
    display: inline-block;
    margin: 20px;
    background: #00051b;
    color: white;
    border: none;
    border-radius: 5px;  
    text-decoration:none;
    padding:5px 12px;
    font-size:18px;
}
table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #00051b;
    padding: 8px;
    text-align: center;
}
th {
    background-color: #00051b;
    color: white;
}
</style>
</head>
<body>

<!--Back button to userprofile -->
<a href="userprofile.php" class="back">⇦ Back</a>

<div class="container">
<!--greet the logged-in user -->
    <h2>Welcome, <?php echo htmlspecialchars($fullName); ?></h2>

    <!-- Reservation form -->
    <form method="POST">

    <!-- Book selection dropdown -->
        <label for="book_id">Select a book to reserve:</label>
        <select name="book_id" id="book_id" required>
            <option value="">-- Select a Book --</option>

            <!-- Populate dropdown with books from database -->
            <?php while ($book = $books->fetch_assoc()): ?>
                <option value="<?php echo $book['BookID']; ?>">
                    <?php echo htmlspecialchars($book['Title']); ?>
                </option>
            <?php endwhile; ?>
        </select>

            <!--Submit reservation  -->
        <button type="submit">Submit Reservation</button>
    </form>

    <!-- Reservation list -->
    <h3 style="text-align:center; margin-top:30px;">Your Reservations</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Book</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <!-- Show reservations -->
        <?php if ($resResults->num_rows > 0): ?>
            <?php while ($res = $resResults->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $res['ReservationID']; ?></td>
                    <td><?php echo htmlspecialchars($res['Title']); ?></td>
                    <td><?php echo $res['ReservationDate']; ?></td>
                    <td><?php echo $res['Status']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
             <!-- Message if no reservations exist -->
            <tr>
                <td colspan="4">No reservations yet.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
