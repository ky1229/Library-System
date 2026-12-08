<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle form submission
if (isset($_POST['addFine'])) {
    $loanID = $_POST['loan_id'];
    $fineAmount = $_POST['fine_amount'];
    $paidStatus = $_POST['paid_status'];

    // Basic validation
    if (!empty($loanID) && is_numeric($fineAmount)) {
        $stmt = $conn->prepare("INSERT INTO fine (LoanID, FineAmount, PaidStatus) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $loanID, $fineAmount, $paidStatus);
        $stmt->execute();

        header("Location: fine.php"); // Redirect to fine list
        exit;
    } else {
        $error = "Please select a loan and enter a valid fine amount.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Fine (Admin)</title>
<style>
body { font-family: Arial; background: #f4f4f4; }
.container { width: 400px; margin: 50px auto; background: white; padding: 25px; border-radius: 10px; }
select,input, button { width: 90%; padding: 10px; margin-top: 15px; }
button { background: #00051b; color: white; border: none; border-radius: 5px; cursor: pointer; }
.back { display:inline-block; margin-bottom:10px; background:#00051b; color:white; text-decoration:none; padding:5px 10px; border-radius:5px; }
.error { color:red; text-align:center; margin-top:10px; }
</style>
</head>
<body>

<a href="fine.php" class="back">⇦ Back</a>

<div class="container">
<h2 style="text-align:center;">Add Fine</h2>

<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<!-- LOAN DROPDOWN -->
<select name="loan_id" required>
    <option value="">Select Loan</option>
    <?php
    $loans = $conn->query("SELECT loan.LoanID, member.FullName, book.Title 
                           FROM loan 
                           JOIN member ON loan.MemberID = member.MemberID
                           JOIN bookcopy ON loan.CopyID = bookcopy.CopyID
                           JOIN book ON bookcopy.BookID = book.BookID");
    while ($l = $loans->fetch_assoc()) {
        echo "<option value='{$l['LoanID']}'>Loan #{$l['LoanID']} - {$l['FullName']} ({$l['Title']})</option>";
    }
    ?>
</select>

<!-- FINE AMOUNT -->
<input type="number" name="fine_amount" step="0.01" placeholder="Fine Amount" required>

<!-- PAID STATUS -->
<select name="paid_status" required>
    <option value="Unpaid">Unpaid</option>
    <option value="Paid">Paid</option>
</select>

<!-- SUBMIT BUTTON -->
<button name="addFine">Add Fine</button>

</form>
</div>

</body>
</html>
