<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}
$user_id = (int) $_SESSION['user_id'];
$cart_result = mysqli_query($conn, "SELECT cart.*, products.name, products.price FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = $user_id");
$cart_items = array();
$total = 0;
while ($item = mysqli_fetch_assoc($cart_result)) {
    $cart_items[] = $item;
    $total += $item['price'] * $item['quantity'];
}
if (count($cart_items) > 0) {
    $name = $_SESSION['user_name'];
    $phone = $_SESSION['user_phone'];
    mysqli_query($conn, "INSERT INTO orders (user_id, name, phone, total, status) VALUES ($user_id, '$name', '$phone', $total, 'در انتظار بررسی')");
    $order_id = mysqli_insert_id($conn);
    foreach ($cart_items as $item) {
        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, name, price, quantity, size) VALUES ($order_id, {$item['product_id']}, '{$item['name']}', {$item['price']}, {$item['quantity']}, '{$item['size']}')");
    }
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
}
header('Location: ../user/orders.php?ordered=1');
exit;
