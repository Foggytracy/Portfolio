<?php

$conn = new mysqli("localhost","root","","attendance_system");

if(isset($_POST['attendance_all'])){

    $date = $_POST['date'];

    // get all active employees
    $employees = $conn->query("SELECT employee_id, schedule_in, schedule_out 
                               FROM employee 
                               WHERE status='Active'");

    while($row = $employees->fetch_assoc()){

        $emp_id = $row['employee_id'];
        $time_in = $row['schedule_in'];
        $time_out = $row['schedule_out'];

        // check if attendance already exists
        $check = $conn->query("SELECT attendance_id 
                               FROM attendance 
                               WHERE employee_id='$emp_id' AND date='$date'");

        if($check->num_rows == 0){

            $conn->query("INSERT INTO attendance 
            (employee_id, date, time_in, time_out, leave_status)
            VALUES ('$emp_id','$date','$time_in','$time_out','None')");

        }

    }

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
        <h2>Auto Attendance</h2>

        <form method="POST" action="attendance_all.php">

            <label>Select Date</label>
            <input type="date" name="date" required>

            <button type="submit" name="attendance_all">
                Attendance All Employees
            </button>
            <button onclick="history.back()">Back</button>

        </form>
        </div>
        </div>
        </body>
        </html>

