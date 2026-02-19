<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if (isset($_GET['id'])) {
    $log_id = intval($_GET['id']);

    // Fetch specific food entry
    $sql = "SELECT * FROM meals WHERE id = $log_id AND user_id = $user_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $log = $result->fetch_assoc();
    } else {
        die("Invalid food log ID.");
    }
}

// Handle form update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_name = $conn->real_escape_string($_POST['food_name']);
    $serving_size = floatval($_POST['serving_size']);
    $calories = floatval($_POST['calories']);
    $carbs = floatval($_POST['carbs']);
    $proteins = floatval($_POST['proteins']);
    $fats = floatval($_POST['fats']);

    $update_sql = "UPDATE meals 
                   SET food_name='$food_name', serving_size='$serving_size', calories='$calories', 
                       carbs='$carbs', proteins='$proteins', fats='$fats' 
                   WHERE id=$log_id AND user_id=$user_id";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: edit-food-log.php");
        exit();
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food Entry</title>
    <link rel="stylesheet" href="css/edit-food-log.css">
</head>
<body>
    <div class="container">
        <h2>Edit Food Entry</h2>

        <?php if (!empty($message)): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="food_name">Food Name:</label>
            <input type="text" name="food_name" id="food_name" value="<?php echo htmlspecialchars($log['food_name']); ?>" required>

            <label for="serving_size">Serving Size (grams):</label>
            <input type="number" name="serving_size" id="serving_size" value="<?php echo $log['serving_size']; ?>" required>

            <label for="calories">Calories:</label>
            <input type="number" name="calories" id="calories" value="<?php echo $log['calories']; ?>" required>

            <label for="carbs">Carbs (g):</label>
            <input type="number" name="carbs" id="carbs" value="<?php echo $log['carbs']; ?>" required>

            <label for="proteins">Proteins (g):</label>
            <input type="number" name="proteins" id="proteins" value="<?php echo $log['proteins']; ?>" required>

            <label for="fats">Fats (g):</label>
            <input type="number" name="fats" id="fats" value="<?php echo $log['fats']; ?>" required>

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
