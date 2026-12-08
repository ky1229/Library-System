<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
//this is for connection to the database named "library_db"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home user</title>
<style>
.header { background-color: #00051b; color: white; display: flex; align-items: center; justify-content: space-between; padding: 15px 40px; }
.header-title { font-size: 30px; font-weight: bold; }
.header-search { display: flex; align-items: center; gap: 8px; }
.header-search input { padding: 8px 12px; border-radius: 20px; border: none; outline: none; font-size: 14px; width: 220px; }
.header-search button { padding: 8px 16px; border-radius: 20px; border: none; background-color: white; color: #00051b; cursor: pointer; font-weight: bold; }
.header-search button:hover { background-color: #e4f1de;}
/*Dropdown menu*/
.dropdown { position: right; display: inline-block; }
.dropdown a.menu-btn { color: white; text-decoration: none; font-size: 25px; cursor: pointer; }
/* Dropdown content */
.dropdown-content { display: none; position: absolute; background-color: #ffffffff; width: 120px; box-shadow: 0px 4px 8px rgba(0,0,0,0.2); z-index: 1; border-radius:5px; right:20px; text-align:center; font-size:20px; }
/* Links inside dropdown */
.dropdown-content a { color: #00051b ; padding: 10px; text-decoration: none; display: block; }
.dropdown-content a:hover { background-color: #fffdfdff; }
/* Show dropdown on hover */
.dropdown:hover .dropdown-content { display: block; }
/*this is design for table*/
table { width: 90%; margin: 20px auto; border-collapse: collapse; }
th, td { border: 1px solid black; padding: 8px; text-align: center; }
th { background-color: #00051b; color: white; }
h2{ text-align:center; color: #00051b; font-family:Arial;}
h1{
    font-size:40px;
    text-align:center;
    font-family:Arial;
    color:white;
    margin:0px;
    background-image:url("https://miro.medium.com/v2/da:true/resize:fit:1200/0*cqPWt_uqeZgPWRby");
    background-repeat:no-prepeat;
    background-size:cover;
    height: 60px;
}
p{ text-align:center; margin-top:20px;bottom:0%;}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-title">
        🕮 Library Management System
    </div>

<!--this is for the search input and serach button- allows the user to search anything related to the content of the system -->
    <form class="header-search" method="GET" action="search.php">
        <input type="text" name="q" placeholder="Search anything...">
        <button type="submit">Search</button>
<!--this is the dropdown menu and its content that has href helping the user to direct in other pages -->
       <div class="dropdown">
  <a class="menu-btn">☰</a>
  <div class="dropdown-content">
    <a href="userprofile.php">Profile</a>
    <a href="Homeuser.php">Home</a>
    <a href="logout.php">Logout</a>
  </div>
</div>
    </form>
</div>

<inpu type="search">
</head>
<body>
    <h1>WELCOME TO OUR LIBRARY</h1>
    <h2>Available Books</h2>

    <table>
<tr>
<!--this are just table headings -->
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Actions</th>
</tr>
    <?php
    //this will fetch all the data under the book table 
$result = $conn->query("SELECT * FROM book");
//this loop through each row returened from the query
while ($row = $result->fetch_assoc()) {
    // this stored the BookID from the current row
    $id = $row['BookID'];
    //this displays the books details inside the HTML table row
    echo "<tr>
        <td>{$id}</td>
        <td>{$row['Title']}</td>
        <td>{$row['Author']}</td>
        <td>{$row['Category']}</td>
        <td>
            <a href='userreservation.php?table=book&action=edit&id={$id}'><button>Add Reservation</button></a>
        </td>
    </tr>";
}
?>
</table>

<!--the code above about the book table does the same thing on the reservation and book copy -->
<h2>Books on Reserve</h2>
<table>
<tr>
    <th>ID</th>
    <th>Member ID</th>
    <th>Book ID</th>
    <th>Reservation Date</th>
    <th>Status</th>
</tr>
<?php
$result = $conn->query("SELECT * FROM reservation");
while ($row = $result->fetch_assoc()) {
    $id = $row['ReservationID'];
    echo "<tr>
        <td>{$id}</td>
        <td>{$row['MemberID']}</td>
        <td>{$row['BookID']}</td>
        <td>{$row['ReservationDate']}</td>
        <td>{$row['Status']}</td>
    </tr>";
}
?>
</table>

<table>
    <h2>Available Books Copy</h2>
<table>
<tr>
    <th>Copy ID</th>
    <th>BookID</th>
    <th>Status</th>
</tr>
<?php
$result = $conn->query("SELECT * FROM bookcopy");
while ($row = $result->fetch_assoc()) {
    $id = $row['CopyID'];
    echo "<tr>
        <td>{$id}</td>
        <td>{$row['BookID']}</td>
        <td>{$row['Status']}</td>
    </tr>";
}
?>
</table>

<p>@All Rights Reserve 2026</p>
</body>
</html>