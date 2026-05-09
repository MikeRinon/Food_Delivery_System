<?php
include '../config/db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM restaurants WHERE restaurant_id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$row = $stmt->fetch();

if(isset($_POST['update'])) {

    $restaurant_name = $_POST['restaurant_name'];
    $owner_name = $_POST['owner_name'];

    $update = "UPDATE restaurants
               SET restaurant_name=?, owner_name=?
               WHERE restaurant_id=?";

    $stmt = $pdo->prepare($update);
    $stmt->execute([$restaurant_name, $owner_name, $id]);

    header("Location: view_restaurant.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Restaurant</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <div class="form-container">

        <h1 class="form-title">Edit Restaurant</h1>

        <form method="POST">

            <div class="input-group">
                <label>Restaurant Name</label>
                <input type="text" name="restaurant_name"
                value="<?= $row['restaurant_name']; ?>" required>
            </div>

            <div class="input-group">
                <label>Owner Name</label>
                <input type="text" name="owner_name"
                value="<?= $row['owner_name']; ?>" required>
            </div>

            <button type="submit" name="update" class="btn">
                Update Restaurant
            </button>

        </form>

        <a href="view_restaurant.php" class="back-link">← Back to Restaurants</a>
        <a href="../index.php" class="home-link">🏠 Home</a>

    </div>

</div>

</body>
</html>