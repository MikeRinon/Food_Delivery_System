<!DOCTYPE html>
<html>
<head>
    <title>Food Delivery System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">

    <div class="navbar">
        <div class="logo">FoodExpress</div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="restaurants/view_restaurant.php">Restaurants</a>
            <a href="food_items/view_food.php">Food Items</a>
        </div>
    </div>

    <h1 class="title">Modern Food Delivery System</h1>
    <p class="subtitle">
      One-To-Many Relationship Project using PHP & MySQL
    </p>

    <div class="card-grid">

        <div class="card">
            <h2>Add Restaurant</h2>
            <p>Create and manage restaurant records.</p>

            <a href="restaurants/add_restaurant.php" class="btn">
                Open
            </a>
        </div>

        <div class="card">
            <h2>View Restaurants</h2>
            <p>Manage all registered restaurants.</p>

            <a href="restaurants/view_restaurant.php" class="btn">
                Open
            </a>
        </div>

        <div class="card">
            <h2>Add Food Item</h2>
            <p>Add products linked to restaurants.</p>

            <a href="food_items/add_food.php" class="btn">
                Open
            </a>
        </div>

        <div class="card">
            <h2>Food Management</h2>
            <p>Edit and delete food records instantly.</p>

            <a href="food_items/view_food.php" class="btn">
                Open
            </a>
        </div>

    </div>

</div>

</body>
</html>