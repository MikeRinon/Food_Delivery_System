<?php
include '../config/db.php';

if(isset($_POST['submit'])) {

    $restaurant_name = $_POST['restaurant_name'];
    $owner_name = $_POST['owner_name'];

    $sql = "INSERT INTO restaurants (restaurant_name, owner_name)
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$restaurant_name, $owner_name]);

    header("Location: view_restaurant.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Restaurant</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <div class="form-container">

        <h1 class="form-title">Add Restaurant</h1>

        <form method="POST">

            <div class="input-group">
                <label>Restaurant Name</label>
                <input type="text" name="restaurant_name" required>
            </div>

            <div class="input-group">
                <label>Owner Name</label>
                <input type="text" name="owner_name" required>
            </div>

            <button type="submit" name="submit" class="btn">
                Add Restaurant
            </button>

        </form>

        <a href="view_restaurant.php" class="back-link">← Back to Restaurants</a>
        <a href="../index.php" class="home-link">🏠 Home</a>

    </div>

</div>

</body>
</html>