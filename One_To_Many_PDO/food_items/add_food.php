<?php
include '../config/db.php';

$restaurants = $pdo->query("SELECT * FROM restaurants");

if(isset($_POST['submit'])) {

    $restaurant_id = $_POST['restaurant_id'];
    $food_name = $_POST['food_name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO food_items
            (restaurant_id, food_name, price)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$restaurant_id, $food_name, $price]);

    header("Location: view_food.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <div class="form-container">

        <h1 class="form-title">Add Food Item</h1>

        <form method="POST">

            <div class="input-group">
                <label>Restaurant</label>

                <select name="restaurant_id" required>
                    <option value="">-- Select Restaurant --</option>

                    <?php while($row = $restaurants->fetch()) { ?>

                    <option value="<?= $row['restaurant_id']; ?>">
                        <?= $row['restaurant_name']; ?>
                    </option>

                    <?php } ?>

                </select>
            </div>

            <div class="input-group">
                <label>Food Name</label>
                <input type="text" name="food_name" required>
            </div>

            <div class="input-group">
                <label>Price</label>
                <input type="number" step="0.01" name="price" min="0" required>
            </div>

            <button type="submit" name="submit" class="btn">
                Add Food Item
            </button>

        </form>

        <a href="view_food.php" class="back-link">← Back to Food Items</a>
        <a href="../index.php" class="home-link">Home</a>

    </div>

</div>

</body>
</html>