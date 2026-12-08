<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Management System</title>

<style>
body { font-family: Arial; background-color: #e4f1de; }
h1{ text-align:center;}
.title { font-size: 48px; font-weight: bold; margin-bottom: 30px; text-align:center; }
table { width: 90%; margin: 20px auto; border-collapse: collapse; }
th, td { border: 1px solid black; padding: 8px; text-align: center; }
th { background-color: #00051b; color: white; }
button { background-color: #00051b; color: white; padding: 5px 10px; border-radius: 5px; cursor: pointer; width:50px; }
.add-btn { margin-bottom: 10px; margin-left:87%; width:100px }
.header { background-color: #00051b; color: white; display: flex; align-items: center; justify-content: space-between; padding: 15px 40px; margin-top:0%; }
.header-title {font-size: 30px; font-weight: bold; color:white; text-decoration:none; }
.header-search { display: flex; align-items: center; gap: 8px; }
.header-search input { padding: 8px 12px; border-radius: 20px; border: none; outline: none; font-size: 14px; width: 220px; }
.header-search button { padding: 8px 16px; border-radius: 20px; border: none; background-color: white; color: #00051b; cursor: pointer; font-weight: bold; width:auto; }
.header-search button:hover { background-color: #e4f1de; }
.dropdown { position: right; display: inline-block; }
/* Menu button */
.dropdown a.menu-btn { color: white; text-decoration: none; font-size: 25px; cursor: pointer; }
/* Dropdown content */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #ffffffff;
  width: 120px;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
  z-index: 1;
  border-radius:5px;
  right:20px;
  text-align:center;
  font-size:20px;
}
/* Links inside dropdown */
.dropdown-content a { color: #00051b ; padding: 10px; text-decoration: none; display: block; }
.dropdown-content a:hover { background-color: #fffdfdff; }
/* Show dropdown on hover */
.dropdown:hover .dropdown-content { display: block; }

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-title">
        🕮 Library Management System
    </div>

    <form class="header-search" method="GET" action="search.php">
        <input type="text" name="q" placeholder="Search anything...">
        <button type="submit">Search</button>
       <div class="dropdown">
  <a class="menu-btn">☰</a>
  <div class="dropdown-content">
    <a href="home.php">Home</a>
    <a href="books.php">Books</a>
    <a href="members.php">Member</a>
    <a href="reservation.php">Reservation</a>
    <a href="loans.php">Loans</a>
    <a href="fine.php">Fines</a>
    <a href="index.php">Library List</a>
  </div>
</div>
    </form>
</div>

<inpu type="search">

<!-- BOOKS TABLE -->
<h1>Available Books</h1>
<!--this one connected to the function of manage.php for add book button, including the edit and delete button -->
<a href="manage.php?table=book&action=add"><button class="add-btn">✚ Add Book</button></a>
<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Actions</th>
</tr>
<?php
//this fetch the data from the book table in the DB and display it in table form
$result = $conn->query("SELECT * FROM book");
while ($row = $result->fetch_assoc()) {
    $id = $row['BookID'];
    echo "<tr>
        <td>{$id}</td>
        <td>{$row['Title']}</td>
        <td>{$row['Author']}</td>
        <td>{$row['Category']}</td>
        <td>
            <a href='manage.php?table=book&action=edit&id={$id}'><button>✎</button></a>
            <a href='manage.php?table=book&action=delete&id={$id}' onclick='return confirm(\"Delete this book?\")'><button>🗑</button></a>
        </td>
    </tr>";
}
?>
</table>

<table>
    <h1>Available Books Copy</h1>
<!--this one has its own direction for adding new book (addbookcopy.php) -->
<a href="addbookcopy.php?table=book&action=add"><button class="add-btn">✚ Add Book Copy</button></a>
<table>
<tr>
    <th>Copy ID</th>
    <th>BookID</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php
//fetch the data from the table name Bookcopy
$result = $conn->query("SELECT * FROM bookcopy");
//loop through the rows
while ($row = $result->fetch_assoc()) {
    //stored the id
    $id = $row['CopyID'];
    echo "<tr>
        <td>{$id}</td>
        <td>{$row['BookID']}</td>
        <td>{$row['Status']}</td>
        <td>
            <a href='manage.php?table=book&action=edit&id={$id}'><button>✎</button></a>
            <a href='manage.php?table=book&action=delete&id={$id}' onclick='return confirm(\"Delete this book?\")'><button>🗑</button></a>
        </td>
    </tr>";
}
?>
</table>
</body>
</html>

<?php $conn->close(); ?>
