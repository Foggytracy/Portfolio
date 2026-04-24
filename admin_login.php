<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-container">
        <h1 class="admin-title">Missile Security Group</h1>

        <div class="admin-box">
            <h2>Admin Login</h2>

            <?php if(isset($_GET['error'])): ?>
                <div class="error-msg">Invalid username or password.</div>
            <?php endif; ?>

            <form method="post" action="admin_process.php">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="login-btn">Login</button>
            </form>
        </div>

        <p class="back-link"><a href="index.php">Back to Attendance</a></p>
    </div>
</body>
</html>