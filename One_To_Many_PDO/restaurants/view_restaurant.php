<?php
include '../config/db.php';

$sql = "SELECT * FROM restaurants";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurants</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <div class="table-container">

        <div class="header-controls">
            <h1 class="table-title">Restaurant Management</h1>
            <a href="../index.php" class="home-link">🏠 Home</a>
        </div>

        <a href="add_restaurant.php" class="btn">
            + Add Restaurant
        </a>

        <br><br>

        <table>
            <tr>
                <th>ID</th>
                <th>Restaurant</th>
                <th>Owner</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $stmt->fetch()) { ?>

            <tr>
                <td><?= $row['restaurant_id']; ?></td>
                <td><?= $row['restaurant_name']; ?></td>
                <td><?= $row['owner_name']; ?></td>

                <td>
                    <a class="action-btn edit-btn"
                    href="edit_restaurant.php?id=<?= $row['restaurant_id']; ?>">
                    Edit
                    </a>

                    <a class="action-btn delete-btn"
                    href="delete_restaurant.php?id=<?= $row['restaurant_id']; ?>"
                    onclick="return confirm('Are you sure?')">
                    Delete
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>