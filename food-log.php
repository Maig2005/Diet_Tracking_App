<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_name = $conn->real_escape_string($_POST['food_name']);
    $serving_size = floatval($_POST['serving_size']);
    $calories = floatval($_POST['calories']);
    $carbs = floatval($_POST['carbs']);
    $proteins = floatval($_POST['proteins']);
    $fats = floatval($_POST['fats']);

    // Insert data into the meals table
    $sql = "INSERT INTO meals (user_id, food_name, serving_size, calories, carbs, proteins, fats, date_time) 
            VALUES ('$user_id', '$food_name', '$serving_size', '$calories', '$carbs', '$proteins', '$fats', NOW())";

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food Log</title>
    <link rel="stylesheet" href="css/food-log.css">
</head>
<body>
    <nav>
        <h2>Diet Tracker</h2>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="food-log.php" class="active">Add</a></li>
            <li><a href="edit-food-log.php">Edit</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Add Food Log</h2>

        <?php if (!empty($message)): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="food-log.php">
            <label for="food_name">Food Name:</label>
            <input type="text" name="food_name" id="food_name" required>

            <label for="serving_size">Serving Size (grams):</label>
            <input type="number" name="serving_size" id="serving_size" required>

            <label for="calories">Calories:</label>
            <input type="number" name="calories" id="calories" required>

            <label for="carbs">Carbs (g):</label>
            <input type="number" name="carbs" id="carbs" required>

            <label for="proteins">Proteins (g):</label>
            <input type="number" name="proteins" id="proteins" required>

            <label for="fats">Fats (g):</label>
            <input type="number" name="fats" id="fats" required>

            <button type="submit">Add Food</button>
        </form>
    </div>
</body>
</html>
