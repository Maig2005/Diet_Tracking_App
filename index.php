<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diet Tracking App</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="box">
            <h1>Welcome to the Diet Tracking App</h1>
            <p>Track your meals, monitor your weight, and achieve your fitness goals!</p>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <p>You are logged in. <a href="dashboard.php">Go to Dashboard</a></p>
                <a href="logout.php" class="btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn">Register</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
