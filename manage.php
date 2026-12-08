<?php
///connect to the database
$conn = new mysqli("localhost", "root", "", "library_db");
//stop the script if connection fails
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

//GET Method, get the values from url 
$table  = $_GET['table']  ?? '';
$action = $_GET['action'] ?? '';
$id     = $_GET['id']     ?? null;

// Only allow specific tables for security
$allowed = ['member','book','loan','reservation','fine'];
if (!in_array($table, $allowed)) die("Invalid table");

// PRIMARY KEYS for each table
$primaryKeys = [
    'member'      => 'MemberID',
    'book'        => 'BookID',
    'loan'        => 'LoanID',
    'reservation' => 'ReservationID',
    'fine'        => 'FineID'
];

// FIELDS: define editable fields for each table
$fields = [
    'member'      => ['FullName','Email','Status'],
    'book'        => ['Title','Author','Category'],
    'reservation' => ['MemberID','BookID','Status'],
    'fine'        => ['LoanID','FineAmount','PaidStatus']
];

// FETCH DATA (EDIT)
$data = [];
if ($action === 'edit' && $id) {
    $pk = $primaryKeys[$table];
    $res = $conn->query("SELECT * FROM $table WHERE $pk=$id");
    $data = $res->fetch_assoc();
}

// HANDLE FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Special handling for loan table (uses dropdowns and dates)
    if ($table === 'loan') {
        //get loan from data
        $MemberID = $_POST['MemberID'];
        $CopyID   = $_POST['CopyID'];
        $LoanDate = $_POST['LoanDate'];
        $DueDate  = $_POST['DueDate'];

        //add new loan 
        if ($action === 'add') {
            $conn->query("INSERT INTO loan (MemberID, CopyID, LoanDate, DueDate)
                          VALUES ('$MemberID','$CopyID','$LoanDate','$DueDate')");
        //edit existing loan
        } else {
            $conn->query("UPDATE loan SET
                          MemberID='$MemberID',
                          CopyID='$CopyID',
                          LoanDate='$LoanDate',
                          DueDate='$DueDate'
                          WHERE LoanID=$id");
        }

    } else {
        //ADD operation for other tables
        if ($action === 'add') {
            $cols = implode(',', $fields[$table]);
            $vals = implode("','", array_map(fn($f)=>$_POST[$f], $fields[$table]));
            $conn->query("INSERT INTO $table ($cols) VALUES ('$vals')");
        }

        //EDIT operations for other tables
        if ($action === 'edit') {
            $pk = $primaryKeys[$table];
            $updates = [];
            foreach ($fields[$table] as $f) {
                $updates[] = "$f='{$_POST[$f]}'";
            }
            $conn->query("UPDATE $table SET ".implode(',', $updates)." WHERE $pk=$id");
        }
    }

    //Delete operation
    if ($action === 'delete' && $id) {
        $pk = $primaryKeys[$table];
        $conn->query("DELETE FROM $table WHERE $pk=$id");
    }

    //redirect after operation
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<!-- Dynamic page title -->
<title><?= ucfirst($action)." ".ucfirst($table) ?></title>
<!--Back button -->
<a href="home.php" style= "background-color:#00051b;; text-align:left; color:white; text-decoration:none; margin:10px; padding:5px; border-radius:2px;">Back</a>
<style>
body { font-family: Arial; background:#e4f1de; text-align:center; }
input, select { padding:10px; margin:5px; border-radius:5px; }
button { background:#00051b; color:white; padding:10px 20px; border-radius:20px; border:none; cursor:pointer; }
</style>
</head>

<body>

<!-- Page heading -->
<h2><?= ucfirst($action)." ".ucfirst($table) ?></h2>

<?php if ($action !== 'delete'): ?>
<form method="POST">

<!-- Loan form (special case) -->
<?php if ($table === 'loan'): ?>

    <!-- Member dropdown -->
    <select name="MemberID" required>
        <option value="">Select Member</option>
        <?php
        $members = $conn->query("SELECT MemberID, FullName FROM member");
        while ($m = $members->fetch_assoc()) {
            $sel = ($data['MemberID'] ?? '') == $m['MemberID'] ? 'selected' : '';
            echo "<option value='{$m['MemberID']}' $sel>{$m['FullName']}</option>";
        }
        ?>
    </select>

    <!--Book Copy Dropdown -->
    <select name="CopyID" required>
        <option value="">Select Copy</option>
        <?php
        $copies = $conn->query("SELECT CopyID FROM bookcopy");
        while ($c = $copies->fetch_assoc()) {
            $sel = ($data['CopyID'] ?? '') == $c['CopyID'] ? 'selected' : '';
            echo "<option value='{$c['CopyID']}' $sel>Copy #{$c['CopyID']}</option>";
        }
        ?>
    </select>

    <!-- Loan dates -->
    <input type="date" name="LoanDate" value="<?= $data['LoanDate'] ?? '' ?>" required>
    <input type="date" name="DueDate" value="<?= $data['DueDate'] ?? '' ?>" required>

<?php else: ?>

    <!-- Generic form for other tables -->
    <?php foreach ($fields[$table] as $f): ?>
        <div>
            <label><?= $f ?>:</label>
            <input type="text" name="<?= $f ?>" value="<?= $data[$f] ?? '' ?>" required>
        </div>
    <?php endforeach; ?>

<?php endif; ?>

    <!--Submit button -->
<button type="submit"><?= ucfirst($action) ?></button>
</form>

<?php endif; ?>

</body>
</html>
