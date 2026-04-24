<?php
date_default_timezone_set('Asia/Manila');

$conn = new mysqli("localhost","root","", "attendance_system");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$employee_ID = $_POST['employee_ID'];
$action = $_POST['action']; 
$date = date('Y-m-d');
$time = date('H:i:s');

$stmt = $conn->prepare("SELECT * FROM Employee WHERE employee_id = ?");
$stmt->bind_param("i", $employee_ID);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    $error = "Employee not found.";
}
$stmt->close();

if(!isset($error)){
    $stmt = $conn->prepare("SELECT * FROM Attendance WHERE employee_id = ? AND date = ?");
    $stmt->bind_param("is", $employee_ID, $date);
    $stmt->execute();
    $result = $stmt->get_result();

    if($action == 'in') {
        if($result->num_rows > 0){
            $error = "Already timed in today.";
        } else {
            $stmt = $conn->prepare("INSERT INTO Attendance (employee_id, date, time_in) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $employee_ID, $date, $time);
        }
    } else if($action == 'out') {
        if($result->num_rows == 0){
            $error = "No time-in record found for today.";
        } else {
            $stmt = $conn->prepare("UPDATE Attendance SET time_out = ? WHERE employee_id = ? AND date = ?");
            $stmt->bind_param("sis", $time, $employee_ID, $date);
        }
    } else {
        $error = "Invalid action.";
    }

    if(!isset($error)){
        if(!$stmt->execute()){
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missile | Attendance</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="result-container">
        <div class="result-box">

            <?php if(isset($error)): ?>
                <div class="error-icon">
                    <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </div>
                <h2 class="error-title"><?= htmlspecialchars($error) ?></h2>

            <?php else: ?>
                <div class="checkmark">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <h2>Attendance Recorded!</h2>
                <div class="info">
                    <p>Employee ID: <?= htmlspecialchars($employee_ID) ?></p>
                    <p>Action: Time-<?= htmlspecialchars($action) ?></p>
                    <p>Time: <?= date("h:i:s A", strtotime($time)) ?></p>
                </div>

            <?php endif; ?>

            <a href="index.php" class="back-btn">Back</a>
        </div>
    </div>
</body>
</html>