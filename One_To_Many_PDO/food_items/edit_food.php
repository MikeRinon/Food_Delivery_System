<?php
include '../config/db.php';

$id = $_GET['id'];

$restaurants = $pdo->query("SELECT * FROM restaurants");

$sql = "SELECT * FROM food_items WHERE food_id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$row = $stmt->fetch();

if(isset($_POST['update'])) {

    $restaurant_id = $_POST['restaurant_id'];
    $food_name = $_POST['food_name'];
    $price = $_POST['price'];

    $update = "UPDATE food_items
               SET restaurant_id=?,
                   food_name=?,
                   price=?
               WHERE food_id=?";

    $stmt = $pdo->prepare($update);
    $stmt->execute([
        $restaurant_id,
        $food_name,
        $price,
        $id
    ]);

    header("Location: view_food.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Food Item</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <div class="form-container">

        <h1 class="form-title">Edit Food Item</h1>

        <form method="POST">

            <div class="input-group">
                <label>Restaurant</label>

                <select name="restaurant_id">

                    <?php while($restaurant = $restaurants->fetch()) { ?>

                    <option value="<?= $restaurant['restaurant_id']; ?>"
                    <?= ($restaurant['restaurant_id'] == $row['restaurant_id']) ? 'selected' : ''; ?>>

                        <?= $restaurant['restaurant_name']; ?>

                    </option>

                    <?php } ?>

                </select>
            </div>

            <div class="input-group">
                <label>Food Name</label>
                <input type="text"
                       name="food_name"
                       value="<?= $row['food_name']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Price</label>
                <input type="number"
                       step="0.01"
                       name="price"
                       value="<?= $row['price']; ?>"
                       required>
            </div>

            <button type="submit" name="update" class="btn">
                Update Food Item
            </button>

        </form>

        <a href="view_food.php" class="back-link">← Back to Food Items</a>
        <a href="../index.php" class="home-link">🏠 Home</a>

    </div>

</div>

</body>
</html>