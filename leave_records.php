<?php
session_start();
if(!isset($_SESSION['admin'])){
    die("Access denied");
}

$conn = new mysqli("localhost","root","","attendance_system");
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);

/* =============================
   DELETE LEAVE RECORD
============================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM attendance WHERE attendance_id=? AND leave_status!='None'");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();

    header("Location: leave_records.php");
    exit();
}

/* =============================
   FETCH LEAVE RECORDS
============================= */
$sql = "SELECT 
            a.attendance_id,
            CONCAT(e.first_name,' ',e.last_name) AS name,
            a.date,
            a.leave_status
        FROM attendance a
        JOIN Employee e ON a.employee_id = e.employee_id
        WHERE a.leave_status != 'None'
        ORDER BY a.date DESC";

$result = $conn->query($sql);
if(!$result){
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leave Management</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="print_summary.php">Attendance Records</a>
    <a href="leave_records.php">Leave Records</a>
    <a href="employee.php">Employee</a>
    <a href="payroll.php">Payroll</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
<h1>Leave Management</h1>

<table border="1" style="margin-top: 15px;">
<tr>
    <th>ID</th>
    <th>Employee</th>
    <th>Date</th>
    <th>Leave Type</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['attendance_id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= date("M d, Y", strtotime($row['date'])); ?></td>
    <td><?= $row['leave_status']; ?></td>
    <td>
        <a href="?delete=<?= $row['attendance_id']; ?>"
           onclick="return confirm('Delete this leave record?');"
           style="color:red;">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<a href="leave_add.php" class="btn">Add Leave</a>

</div>
</body>
</html>

<?php $conn->close(); ?>