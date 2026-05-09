<?php
include '../config/db.php';

$sql = "SELECT food_items.*, restaurants.restaurant_name
        FROM food_items
        INNER JOIN restaurants
        ON food_items.restaurant_id = restaurants.restaurant_id";

$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Items</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <div class="table-container">

        <div class="header-controls">
            <h1 class="table-title">Food Items Management</h1>
            <a href="../index.php" class="home-link">🏠 Home</a>
        </div>

        <a href="add_food.php" class="btn">
            + Add Food Item
        </a>

        <br><br>

        <table>
            <tr>
                <th>ID</th>
                <th>Restaurant</th>
                <th>Food Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $stmt->fetch()) { ?>

            <tr>
                <td><?= $row['food_id']; ?></td>
                <td><?= $row['restaurant_name']; ?></td>
                <td><?= $row['food_name']; ?></td>
                <td>₱<?= number_format($row['price'], 2); ?></td>

                <td>
                    <a class="action-btn edit-btn"
                    href="edit_food.php?id=<?= $row['food_id']; ?>">
                    Edit
                    </a>

                    <a class="action-btn delete-btn"
                    href="delete_food.php?id=<?= $row['food_id']; ?>"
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