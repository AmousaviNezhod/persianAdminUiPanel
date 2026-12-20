<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$size = isset($_GET['size']) ? $_GET['size'] : '';
$quantity = isset($_GET['quantity']) ? (int) $_GET['quantity'] : 1;
if ($quantity < 1) {
    $quantity = 1;
}

$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE slug = '$slug'"));
if ($product && $product['stock'] > 0) {
    $existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = " . (int) $product['id'] . " AND size = '$size'"));
    if ($existing) {
        $new_quantity = $existing['quantity'] + $quantity;
        if ($new_quantity > $product['stock']) {
            $new_quantity = $product['stock'];
        }
        mysqli_query($conn, "UPDATE cart SET quantity = $new_quantity WHERE id = " . (int) $existing['id']);
    } else {
        if ($quantity > $product['stock']) {
            $quantity = $product['stock'];
        }
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, size) VALUES ($user_id, " . (int) $product['id'] . ", $quantity, '$size')");
    }
}

$back = isset($_GET['back']) && $_GET['back'] != '' ? $_GET['back'] : '../index.php';
header('Location: ' . $back);
exit;
