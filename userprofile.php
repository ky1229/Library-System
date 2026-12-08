<?php
//Start the session to access loggin-user data
session_start();
//include the databse connection file
require_once __DIR__ . "/db.php";

// Redirect the user to the login page if they're not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get logged-in user name and email from the session
$username = $_SESSION['fullname'];
$email = $_SESSION['email'];

//get search querry from URL if its exists
$q = $_GET['q'] ?? '';
//escape the querry to prevent SQL injection
$q = $conn->real_escape_string($q);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>

<style>
body {margin: 0;font-family: Arial, sans-serif;background-color: #f4f4f4;}

        /* Top bar */
.navbar {background-color:  #00051b; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;}
.navbar h2 { margin: 0;}
.header-title {font-size: 30px; font-weight: bold;}
.header-search {display: flex; align-items: center; gap: 8px;}
.header-search input {padding: 8px 12px; border-radius: 20px; border: none; outline: none; font-size: 14px; width: 220px; }
.header-search button { padding: 8px 16px; border-radius: 20px; border: none; background-color: white; color: #00051b; cursor: pointer; font-weight: bold; }
.header-search button:hover { background-color: #e4f1de;}
        /* Dropdown menu */
.dropdown { position: relative; }
.menu-btn { font-size: 26px; cursor: pointer; user-select: none;}
.dropdown-content {display: none; position: absolute; right: 0; background-color: white; min-width: 160px; border-radius: 5px; overflow: hidden; }
.dropdown-content a { color:  #00051b; padding: 12px; text-decoration: none; display: block; }
.dropdown-content a:hover { background-color: #555;}
.dropdown:hover .dropdown-content { display: block;}
        /* Profile card */
.profile-container { max-width: 400px; margin: 50px auto; background: white; padding: 25px; border-radius: 10px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
.profile-pic {
            width: 100px;
            height: 100px;
            background-image:url('https://cdn-icons-png.freepik.com/256/7341/7341458.png?semt=ais_white_label');
            background-size:cover;
            background-position:center;
            border-radius: 50%;
            margin: 0 auto 15px;
            font-size: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
.profile-container h3 { margin: 10px 0 5px; }
.profile-container p { color: #666; margin: 5px 0; }
.logout-btn { margin-bottom: 20px; display: inline-block; padding: 10px 20px; background-color: #e74c3c; color: white; text-decoration: none; border-radius: 5px; }
.logout-btn:hover {background-color: #c0392b; }

.card-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; width: 80%; margin: auto; margin-top:50px; }
.card { background-color: white; padding: 30px; text-align: center; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); transition: 0.3s; cursor:pointer; }

/* MAKE LINK LOOK LIKE CARD */
.card-link { text-decoration: none; color: black; }
.card:hover { box-shadow: 0 8px 16px rgba(0,0,0,0.3); transform: translateY(-5px); }
.card h2 { margin: 0;font-size: 24px; }
.card p { color: gray; }

h2 { text-align:center; margin-top:30px; }
table { width: 90%; margin: 20px auto; border-collapse: collapse; }
th, td { border: 1px solid black; padding: 8px; text-align: center; }
th { background-color: #00051b; color: white; }
.add-btn { margin-bottom: 10px; margin-left:85%;width:130px }

    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="header-title">
        🕮 Library Management System
    </div>
    <!-- same thing search form-->
     <form class="header-search" method="GET" action="search.php">
        <input type="text" name="q" placeholder="Search anything...">
        <button type="submit">Search</button>
    <!--same menu function just different content -->
    <div class="dropdown">
        <div class="menu-btn">☰</div>
        <div class="dropdown-content">
            <a href="userprofile.php">Profile</a>
            <a href="Homeuser.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>

<!-- Profile -->
<div class="profile-container">
    <!--this is the profile picture of the user -->
    <div class="profile-pic"></div>
    <!--displays user name and email safely -->
    <h3><?php echo htmlspecialchars($username); ?></h3>
<p><?php echo htmlspecialchars($email); ?></p>

</div>
<!-- dashbord cards of the user-->
<div class="card-container">
    <!--card to show Books section, which does the same thing to the other sections -->
    <div class="card" onclick="showSection('booksTable')">
        <h2>📚 Books</h2>
        <p>View Available Books</p>
    </div>

    <div class="card" onclick="showSection('loansTable')">
        <h2>📖 Loans</h2>
        <p>Borrowed books</p>
    </div>

    <div class="card" onclick="showSection('reservationTable')">
        <h2>📝 Reservations</h2>
        <p>Reserved books</p>
    </div>

    <div class="card" onclick="showSection('finesTable')">
        <h2>💰 Fines</h2>
        <p>Late return penalties</p>
    </div>
</div>

</div>

<script>
    // This function hides all sections and shows only the selected one
function showSection(id) {
    document.querySelectorAll('.section').forEach(section => {
        section.style.display = 'none';
    });

    document.getElementById(id).style.display = 'block';
}
</script>

<div id="booksTable" class="section">
<h3 style="text-align:center;">Available Books</h3>
<table>
<tr>
    <th>ID</th><th>Title</th><th>Author</th><th>Category</th>
</tr>

<?php
// Fetch all books that match the search query
$result = $conn->query("
    SELECT * FROM book
    WHERE BookID LIKE '%$q%'
       OR Title LIKE '%$q%'
       OR Author LIKE '%$q%'
       OR Category LIKE '%$q%'
");

if ($result->num_rows == 0) {
    echo "<tr><td colspan='4'>No books found</td></tr>";
}

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['BookID']}</td>
        <td>{$row['Title']}</td>
        <td>{$row['Author']}</td>
        <td>{$row['Category']}</td>
    </tr>";
}
?>
</table></div>

<!-- LOAN RESULTS -->
<div id="loansTable" class="section">
<h3 style="text-align:center;">Loans</h3>
<table>
<tr>
    <th>Loan ID</th><th>Full Name</th><th>Title</th><th>Copy ID</th><th>Loan Date</th><th>Due Date</th>
</tr>
<?php
//this querry select the loan tables details, joining 3 tables ID specially the users ID (this one is tricky)
$result = $conn->query("
SELECT loan.LoanID, member.FullName, book.Title, bookcopy.CopyID,
       loan.LoanDate, loan.DueDate
FROM loan
JOIN member ON loan.MemberID = member.MemberID
JOIN bookcopy ON loan.CopyID = bookcopy.CopyID
JOIN book ON bookcopy.BookID = book.BookID
WHERE member.MemberID = {$_SESSION['user_id']}
AND (
       loan.LoanID LIKE '%$q%'
    OR book.Title LIKE '%$q%'
    OR loan.LoanDate LIKE '%$q%'
    OR loan.DueDate LIKE '%$q%'
)
");


if ($result && $result->num_rows == 0) {
    //if the system didnt find any this message will show
    echo "<tr><td colspan='6'>No Loans found</td></tr>";
}

//otherwise this will show the users information in loans
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['LoanID']}</td>
            <td>{$row['FullName']}</td>
            <td>{$row['Title']}</td>
            <td>{$row['CopyID']}</td>
            <td>{$row['LoanDate']}</td>
            <td>{$row['DueDate']}</td>
        </tr>";
    }
}

?>
</table>
</div>

<!--Reservation-->
<div id="reservationTable" class="section">
<h3 style="text-align:center;">Reservation</h3>
<div style="text-align:center; margin-bottom: 20px;">
<!--this is the button just incase the user want to make a reseravtion for books -->
    <a href="userreservation.php" class="add-btn" style="
        display:inline-block;
        padding:10px 20px;
        background-color:#27ae60;
        color:white;
        text-decoration:none;
        border-radius:5px;
        font-weight:bold;
    ">✚ Add Reservation</a>
</div>

<table>
<tr>
    <th>ID</th><th>Book</th><th>Reservation Date</th> <th>Status</th>
</tr>

<?php
// Get the MemberID of the logged-in user
$memberStmt = $conn->prepare("SELECT MemberID FROM member WHERE FullName = ?");
$memberStmt->bind_param("s", $username);
$memberStmt->execute();
$memberResult = $memberStmt->get_result();
$memberRow = $memberResult->fetch_assoc();
$memberID = $memberRow['MemberID'] ?? 0;

// Fetch reservations for this member/user
$resStmt = $conn->prepare("
    SELECT r.ReservationID, b.Title AS BookTitle, r.ReservationDate, r.Status
    FROM reservation r
    JOIN book b ON r.BookID = b.BookID
    WHERE r.MemberID = ?
    ORDER BY r.ReservationDate DESC
");
$resStmt->bind_param("i", $memberID);
$resStmt->execute();
$reservations = $resStmt->get_result();

if ($reservations->num_rows == 0) {
    echo "<tr><td colspan='4'>No Reservations</td></tr>";
} else {
    while ($row = $reservations->fetch_assoc()) {
        echo "<tr>
            <td>{$row['ReservationID']}</td>
            <td>{$row['BookTitle']}</td>
            <td>{$row['ReservationDate']}</td>
            <td>{$row['Status']}</td>
        </tr>";
    }
}
?>
</table>
</div>

<div id="finesTable" class="section">
<h3 style="text-align:center;">Fines</h3>
<table>
<tr>
    <th>Fine ID</th><th>Loan ID</th><th>Fine Amount</th><th>Paid Status</th>
</tr>
<?php
//this querry does the same thing like loan table does, it fetch related fines of the Logged-in user 
$result = $conn->query("
SELECT fine.FineID, fine.LoanID, fine.FineAmount, fine.PaidStatus
FROM fine
JOIN loan ON fine.LoanID = loan.LoanID
JOIN member ON loan.MemberID = member.MemberID
WHERE member.MemberID = {$_SESSION['user_id']}
AND (
       fine.FineID LIKE '%$q%'
    OR fine.FineAmount LIKE '%$q%'
    OR fine.PaidStatus LIKE '%$q%'
)
");

if ($result->num_rows == 0) {
    echo "<tr><td colspan='4'>No fines</td></tr>";
}
//this displays the fines table
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['FineID']}</td>
        <td>{$row['LoanID']}</td>
        <td>{$row['FineAmount']}</td>
        <td>{$row['PaidStatus']}</td>
    </tr>";
}
?>
</table></div>