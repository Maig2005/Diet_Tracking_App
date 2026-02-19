<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch food logs
$sql = "SELECT id, food_name, serving_size, calories, carbs, proteins, fats, date_time 
        FROM meals 
        WHERE user_id = $user_id 
        ORDER BY date_time DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food Log</title>
    <link rel="stylesheet" href="css/edit-food-log.css">
</head>
<body>
    <nav>
        <h2>Diet Tracker</h2>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="food-log.php">Add</a></li>
            <li><a href="edit-food-log.php" class="active">Edit</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Edit Food Log</h2>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Food Name</th>
                    <th>Serving Size</th>
                    <th>Calories</th>
                    <th>Carbs</th>
                    <th>Proteins</th>
                    <th>Fats</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['food_name']); ?></td>
                        <td><?php echo $row['serving_size']; ?> g</td>
                        <td><?php echo $row['calories']; ?> kcal</td>
                        <td><?php echo $row['carbs']; ?> g</td>
                        <td><?php echo $row['proteins']; ?> g</td>
                        <td><?php echo $row['fats']; ?> g</td>
                        <td>
                            <a href="update-food-log.php?id=<?php echo $row['id']; ?>">Edit</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No food logs found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
