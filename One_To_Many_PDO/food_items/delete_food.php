<?php
include '../config/db.php';

$id = $_GET['id'];

$sql = "DELETE FROM food_items WHERE food_id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: view_food.php");

?>