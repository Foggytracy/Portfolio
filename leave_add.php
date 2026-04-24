<?php
session_start();
if(!isset($_SESSION['admin'])){
    die("Access denied.");
}

$conn = new mysqli("localhost","root","","attendance_system");
if($conn->connect_error) die("Connection failed");

if(isset($_POST['add'])){

    $employee_id = $_POST['employee_id'];
    $date = $_POST['date'];
    $leave_type = $_POST['leave_type'];

    // Insert leave record into attendance table
    $stmt = $conn->prepare("
        INSERT INTO attendance 
        (employee_id, date, time_in, time_out, leave_status)
        VALUES (?, ?, NULL, NULL, ?)
    ");

    $stmt->bind_param("iss",
        $employee_id,
        $date,
        $leave_type
    );

    $stmt->execute();
    $stmt->close();

    header("Location: leave_records.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Leave</title>
    <link rel="stylesheet" href="admin.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="container">
    <div class="form-box">
        <h2>Add Leave</h2>

        <form method="POST">

        Employee:
        <select name="employee_id" required>
            <option value="">--Select Employee--</option>
            <?php
            $emp = $conn->query("SELECT employee_id, first_name, last_name 
                                 FROM Employee 
                                 WHERE status='Active'
                                 ORDER BY last_name");

            while($row = $emp->fetch_assoc()):
            ?>
                <option value="<?= $row['employee_id']; ?>">
                    <?= $row['first_name'] . " " . $row['last_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br>

        Date:
        <input type="date" name="date" required><br>

        Leave Type:
        <select name="leave_type" required>
            <option value="">--Select Leave Type--</option>
            <option value="Sick">Sick</option>
            <option value="Vacation">Vacation</option>
            <option value="Other">Other</option>
        </select>
        <br><br>

        <button type="submit" name="add">Add Leave</button>
        <a href="leave_records.php" class="btn">Back</a>

        </form>
    </div>
</div>

</body>
</html>

<?php $conn->close(); ?>