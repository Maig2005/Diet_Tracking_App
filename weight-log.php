<?php
include 'includes/db_connect.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle weight input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $weight = $_POST['weight'];
    $date = date('Y-m-d');

    $sql = "INSERT INTO weight_logs (user_id, date, weight) VALUES ($user_id, '$date', $weight)";
    $conn->query($sql);
}

// Fetch last 7 weight logs
$sql = "SELECT date, weight FROM weight_logs WHERE user_id=$user_id ORDER BY date DESC LIMIT 7";
$weights = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weight Tracker</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav>
        <h2>Diet Tracker</h2>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="food-log.php">Add Food</a></li>
            <li><a href="edit-food-log.php">Edit Food</a></li>
            <li><a href="weight-log.php" class="active">Weight Tracker</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Weight Tracker</h2>

        <!-- Weight Input Box -->
        <div class="weight-box">
            <h3>Enter Your Weight</h3>
            <form method="POST" action="weight-log.php">
                <input type="number" name="weight" placeholder="Enter weight (kg)" required>
                <button type="submit">Submit</button>
            </form>
        </div>

        <!-- Weight Table -->
        <h3>Last 7 Records</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Weight (kg)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($weights as $w): ?>
                    <tr>
                        <td><?php echo $w['date']; ?></td>
                        <td><?php echo $w['weight']; ?> kg</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Weight Progress Chart -->
        <h3>Weight Progress (Last 7 Days)</h3>
        <canvas id="weightChart"></canvas>
    </div>

    <script>
        let labels = [<?php foreach ($weights as $w) echo '"' . $w['date'] . '",'; ?>];
        let data = [<?php foreach ($weights as $w) echo $w['weight'] . ','; ?>];

        new Chart(document.getElementById('weightChart'), {
            type: 'line',
            data: { 
                labels: labels, 
                datasets: [{ 
                    label: 'Weight (kg)', 
                    data: data, 
                    borderColor: 'blue', 
                    backgroundColor: 'rgba(0, 0, 255, 0.2)', 
                    fill: true 
                }] 
            },
            options: { responsive: true }
        });
    </script>

    <style>
        .weight-box {
            width: 300px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            background: #f4f4f4;
            text-align: center;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
        }
        .weight-box input {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .weight-box button {
            background: blue;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .weight-box button:hover {
            background: darkblue;
        }
    </style>
</body>
</html>
