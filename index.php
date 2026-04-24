<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missile | Attendance Monitoring System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Left panel with logo -->
        <div class="left-panel">
            <img src="logo.png" alt="Missile Security Group Logo">
        </div>

        <!-- Right panel with form -->
        <div class="right-panel">
            <h1>Missile Security Group</h1>

            <form method="post" action="attendance_register.php">
                <input type="text" name="employee_ID" placeholder="Enter Employee ID" required>

                <div class="btn-row">
                    <button type="submit" name="action" value="in">Time-in</button>
                    <button type="submit" name="action" value="out">Time-out</button>
                </div>
            </form>

        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>