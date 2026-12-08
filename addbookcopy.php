<?php
//connect to the database datas
$conn = new mysqli("localhost", "root", "", "library_db");
//cheking if the database connection failed
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (isset($_POST['addBookCopy'])) { // Check if the form was submitted using the Add Book Copy button
    $bookID = $_POST['book_id']; // Get the selected Book ID from the form
    $status = $_POST['status']; // Get the selected status from the form

    // Insert a new book copy record into the bookcopy table
    $conn->query("
        INSERT INTO bookcopy (BookID, Status)
        VALUES ('$bookID', '$status')
    ");

    // Redirect back to the books page after insertion
    header("Location: books.php"); // change if needed
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Book Copy (Admin)</title>
<style>
body {
    font-family: Arial;
    background: #f4f4f4;
}
.container {
    width: 400px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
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
}
.back{
    background: #00051b;
    color: white;
    border-radius: 5px;
    width:30px;
    text-decoration:none;
    font-size:25px;
    padding: 5px 10px;
}
</style>
</head>

<body>
<!--this is the back link to the book.php -->
<a href="books.php" class="back">⇦</a>

<div class="container">
<h2 style="text-align:center;">Add Book Copy</h2>

<form method="POST">

<!-- BOOK DROPDOWN -->
<select name="book_id" required>
    <option value="">Select Book</option>
    <?php
    //this fecth the data under the book table
    $books = $conn->query("SELECT BookID, Title FROM book");
    // Loop through books and add them as dropdown options
    while ($b = $books->fetch_assoc()) {
        echo "<option value='{$b['BookID']}'>{$b['Title']}</option>";
    }
    ?>
</select>

<!-- STATUS -->
<select name="status" required>
    <option value="Available">Available</option>
    <option value="Borrowed">Borrowed</option>
    <option value="Reserved">Reserved</option>
</select>

<button type="submit" name="addBookCopy">Add Book Copy</button>

</form>
</div>

</body>
</html>
