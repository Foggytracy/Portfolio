<?php
session_start();
if(!isset($_SESSION['admin'])){
    die("Access denied.");
}

$conn = new mysqli("localhost","root","","attendance_system");
if($conn->connect_error) die("Connection failed");

// Handle manual update
if(isset($_POST['update'])){
    $employee_id = $_POST['employee_id'];
    $date = $_POST['date'];
    $time_in = $_POST['time_in'];
    $time_out = $_POST['time_out'];
    $reason = $_POST['reason'];

    // Check if record exists
    $check = $conn->prepare("SELECT attendance_id FROM attendance WHERE employee_id=? AND date=?");
    $check->bind_param("is", $employee_id, $date);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        // Update existing record
        $stmt = $conn->prepare("UPDATE attendance SET time_in=?, time_out=? WHERE employee_id=? AND date=?");
        $stmt->bind_param("ssis", $time_in, $time_out, $employee_id, $date);
    } else {
        // Insert new record
        $stmt = $conn->prepare("INSERT INTO attendance (employee_id, date, time_in, time_out) VALUES (?,?,?,?)");
        $stmt->bind_param("isss", $employee_id, $date, $time_in, $time_out);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: print_summary.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendance Record </title>
    <link rel="stylesheet" href="admin.css?v=<?php echo time(); ?>">
</head>
<body>
<div class="container">
<div class="form-box">
<h2>Edit Attendance Record</h2>
<form method="POST">
    Employee:
    <select name="employee_id" required>
        <?php
        $emp = $conn->query("SELECT employee_id, first_name, last_name FROM Employee WHERE status='Active'");
        while($row = $emp->fetch_assoc()):
            echo "<option value='{$row['employee_id']}'>{$row['first_name']} {$row['last_name']}</option>";
        endwhile;
        ?>
    </select><br>

    Date: <input type="date" name="date" required><br>
    Time In: <input type="time" name="time_in" required><br>
    Time Out: <input type="time" name="time_out" required><br>
    Reason (optional): <textarea name="reason"></textarea><br>

    <button type="submit" name="update">Save</button>
    <button onclick="history.back()">Back</button>
</form>
</div>
</div>
</body>
</html>

<?php $conn->close(); ?>