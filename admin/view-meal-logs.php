<?php
include '../includes/db_connect.php';

$sql = "SELECT users.name, meals.food_name, meals.calories, meals.date_time FROM meals JOIN users ON meals.user_id = users.id ORDER BY meals.date_time DESC";
$result = $conn->query($sql);
?>

<h2>User Meal Logs</h2>
<table border="1">
    <tr><th>User</th><th>Food</th><th>Calories</th><th>Date</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['food_name']; ?></td>
            <td><?php echo $row['calories']; ?> kcal</td>
            <td><?php echo $row['date_time']; ?></td>
        </tr>
    <?php endwhile; ?>
</table>
