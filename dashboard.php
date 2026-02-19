<?php
include 'includes/db_connect.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$sql = "SELECT username FROM users WHERE id=$user_id";
$user = $conn->query($sql)->fetch_assoc();
$username = $user['username'];

// Handle search query
$search_query = "";
$search_type = "id"; // Default search type
$where_clause = "WHERE user_id=$user_id"; // Default condition

if (isset($_GET['search'])) {
    $search_query = trim($_GET['search']);
    $search_type = $_GET['search_type'] ?? "id";

    if (!empty($search_query)) {
        if ($search_type == "id") {
            $where_clause .= " AND id = " . intval($search_query);
        } elseif ($search_type == "name") {
            $where_clause .= " AND food_name LIKE '%" . $conn->real_escape_string($search_query) . "%'";
        }
    }
}

// Fetch filtered food logs
$sql = "SELECT * FROM meals $where_clause ORDER BY date_time DESC";
$meals = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <nav>
        <h2>Diet Tracker</h2>
        <span>Welcome, <?php echo $username; ?></span>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="food-log.php">Add Food</a></li>
            <li><a href="edit-food-log.php">Edit Food</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Food Details</h2>

        <!-- Search Section -->
        <form method="GET" action="dashboard.php" class="search-bar">
            <select name="search_type">
                <option value="id" <?php if ($search_type == "id") echo "selected"; ?>>Search by ID</option>
                <option value="name" <?php if ($search_type == "name") echo "selected"; ?>>Search by Name</option>
            </select>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Enter search term...">
            <button type="submit">Search</button>
            <a href="dashboard.php" class="reset-btn">Reset</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Food Name</th>
                    <th>Serving Size</th>
                    <th>Calories</th>
                    <th>Carbs</th>
                    <th>Proteins</th>
                    <th>Fats</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $meals->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['food_name']; ?></td>
                        <td><?php echo $row['serving_size']; ?>g</td>
                        <td><?php echo $row['calories']; ?></td>
                        <td><?php echo $row['carbs']; ?></td>
                        <td><?php echo $row['proteins']; ?></td>
                        <td><?php echo $row['fats']; ?></td>
                        <td><a href="delete-meal.php?id=<?php echo $row['id']; ?>" class="delete-btn">Delete</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
