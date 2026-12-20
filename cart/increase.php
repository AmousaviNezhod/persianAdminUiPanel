<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}
$user_id = (int) $_SESSION['user_id'];
$id = (int) $_GET['id'];
$item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT cart.quantity, products.stock FROM cart JOIN products ON cart.product_id = products.id WHERE cart.id = $id AND cart.user_id = $user_id"));
if ($item && $item['quantity'] < $item['stock']) {
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE id = $id AND user_id = $user_id");
}
header('Location: ../user/cart.php');
exit;
