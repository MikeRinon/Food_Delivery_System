<?php
include '../config/db.php';

$id = $_GET['id'];

$sql = "DELETE FROM restaurants WHERE restaurant_id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: view_restaurant.php");

?>