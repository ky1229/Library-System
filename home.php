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
body { font-family: Arial; background-color: #e4f1de; margin: 0; padding: 0; }
.title { font-size: 48px; font-weight: bold; text-align: left; margin: 30px 0; }
/* CARD LAYOUT */
.card-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; width: 80%; margin: auto; margin-top:50px; }
/* CARD STYLE */
.card { background-color: white; padding: 30px; text-align: center; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); transition: 0.3s; }
/* MAKE LINK LOOK LIKE CARD */
.card-link { text-decoration: none; color: black; }
.card:hover { box-shadow: 0 8px 16px rgba(0,0,0,0.3); transform: translateY(-5px); }
.card h2 { margin: 0; font-size: 24px; }
.card p { color: gray;}
.header { background-color: #00051b; color: white; display: flex; align-items: center; justify-content: space-between; padding: 15px 40px; }
.header-title { font-size: 30px; font-weight: bold; }
.header-search { display: flex; align-items: center; gap: 8px; }
.header-search input { padding: 8px 12px; border-radius: 20px; border: none; outline: none; font-size: 14px; width: 220px; }
.header-search button { padding: 8px 16px; border-radius: 20px; border: none; background-color: white; color: #00051b; cursor: pointer; font-weight: bold; }
.header-search button:hover {background-color: #e4f1de;}
/*Drop down menu*/
.dropdown { position: right; display: inline-block; }
/* Menu button */
.dropdown a.menu-btn { color: white; text-decoration: none; font-size: 25px; cursor: pointer; }
/* Dropdown content */
.dropdown-content { display: none; position: absolute; background-color: #ffffffff; width: 120px; box-shadow: 0px 4px 8px rgba(0,0,0,0.2); z-index: 1; border-radius:5px; right:20px; text-align:center; font-size:20px; }
/* Links inside dropdown */
.dropdown-content a { color: #00051b ; padding: 10px; text-decoration: none; display: block; }
.dropdown-content a:hover { background-color: #fffdfdff; }
/* Show dropdown on hover */
.dropdown:hover .dropdown-content { display: block;}
.rights{ text-align:center; bottom:0%; position:absolute; margin-left:43%; }

</style>
</head>

<body>

<!-- HEADER all headers, menu and search are the same in the public user just different in the content of menu-->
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

<div class="card-container">

<!--this will show the book section in card form, link it to it designated page (every card is the same) -->
    <a href="members.php" class="card-link">
        <div class="card">
            <h2>👥 Members</h2>
            <p>Manage library members</p>
        </div>
    </a>

    <a href="books.php" class="card-link">
        <div class="card">
            <h2>📚 Books</h2>
            <p>View and manage books</p>
        </div>
    </a>

    <a href="loans.php" class="card-link">
        <div class="card">
            <h2>📖 Loans</h2>
            <p>Borrowed books</p>
        </div>
    </a>

    <a href="reservation.php" class="card-link">
        <div class="card">
            <h2>📝 Reservations</h2>
            <p>Reserved books</p>
        </div>
    </a>

    <a href="fine.php" class="card-link">
        <div class="card">
            <h2>💰 Fines</h2>
            <p>Late return penalties</p>
        </div>
    </a>

</div>

<p class="rights">@All Rights Reserve 2026</p>
</body>
</html>
