<?php
$conn = new mysqli("localhost", "root", "", "library_db");// connection to the database
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error); //error message display if connection fails

$q = $_GET['q'] ?? ''; // Get the search keyword from the URL (GET request)
$q = $conn->real_escape_string($q); // Escape the search keyword to prevent SQL injection
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Search Results</title>

<style>
body { font-family: Arial; background-color: #e4f1de; }
h2 { text-align:center; margin-top:30px; }
table { width: 90%; margin: 20px auto; border-collapse: collapse; }
th, td { border: 1px solid black; padding: 8px; text-align: center; }
th { background-color: #00051b; color: white; }
.back { text-align:center; margin-top:20px; }
button { background:#00051b; color:white; padding:6px 14px; border-radius:20px; border:none; cursor:pointer; }
</style>
</head>

<body>

<!--display the search keyword -->
<h2>Search Results for "<b><?= htmlspecialchars($q) ?></b>"</h2>

<!-- MEMBERS RESULTS -->
<h3 style="text-align:center;">Members</h3>
<table>
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Status</th>
</tr>
<?php
// Search the member table using the keyword
$result = $conn->query("
    SELECT * FROM member
    WHERE MemberID LIKE '%$q%'
       OR FullName LIKE '%$q%'
       OR Email LIKE '%$q%'
       OR Status LIKE '%$q%'
");

// Show message if no members are found
if ($result->num_rows == 0) {
    echo "<tr><td colspan='4'>No members found</td></tr>";
}

// Display each matching member in the table
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['MemberID']}</td>
        <td>{$row['FullName']}</td>
        <td>{$row['Email']}</td>
        <td>{$row['Status']}</td>
    </tr>";
}
?>
</table>

<!-- BOOK RESULTS: this follows the same approch in member table-->
<h3 style="text-align:center;">Books</h3>
<table>
<tr>
    <th>ID</th><th>Title</th><th>Author</th><th>Category</th>
</tr>
<?php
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
</table>

<!-- LOAN RESULTS -->
<h3 style="text-align:center;">Loans</h3>
<table>
<tr>
    <th>Loan ID</th><th>Member</th><th>Book</th><th>Copy ID</th><th>Loan Date</th><th>Due Date</th>
</tr>
<?php
$result = $conn->query("
SELECT loan.LoanID, member.FullName, book.Title, bookcopy.CopyID,
       loan.LoanDate, loan.DueDate
FROM loan
JOIN member ON loan.MemberID = member.MemberID
JOIN bookcopy ON loan.CopyID = bookcopy.CopyID
JOIN book ON bookcopy.BookID = book.BookID
WHERE loan.LoanID LIKE '%$q%'
   OR member.FullName LIKE '%$q%'
   OR book.Title LIKE '%$q%'
   OR bookcopy.CopyID LIKE '%$q%'
   OR loan.LoanDate LIKE '%$q%'
   OR loan.DueDate LIKE '%$q%'
");

if ($result->num_rows == 0) {
    echo "<tr><td colspan='6'>No loans found</td></tr>";
}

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
?>
</table>
<div class="back">
    <a href="home.php"><button>⬅