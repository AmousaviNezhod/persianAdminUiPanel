<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if (isset($_GET['add'])) {
    $slug = $_GET['add'];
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

    $back = isset($_GET['back']) && $_GET['back'] != '' ? $_GET['back'] : 'index.php';
    header('Location: ' . $back);
    exit;
}

if (isset($_GET['increase'])) {
    $id = (int) $_GET['increase'];
    $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT cart.*, products.stock FROM cart JOIN products ON cart.product_id = products.id WHERE cart.id = $id AND cart.user_id = $user_id"));
    if ($item && $item['quantity'] < $item['stock']) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE id = $id AND user_id = $user_id");
    }
    header('Location: panel.php#cart');
    exit;
}

if (isset($_GET['decrease'])) {
    $id = (int) $_GET['decrease'];
    $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cart WHERE id = $id AND user_id = $user_id"));
    if ($item) {
        if ($item['quantity'] <= 1) {
            mysqli_query($conn, "DELETE FROM cart WHERE id = $id AND user_id = $user_id");
        } else {
            mysqli_query($conn, "UPDATE cart SET quantity = quantity - 1 WHERE id = $id AND user_id = $user_id");
        }
    }
    header('Location: panel.php#cart');
    exit;
}

if (isset($_GET['remove'])) {
    $id = (int) $_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id = $id AND user_id = $user_id");
    header('Location: panel.php#cart');
    exit;
}

if (isset($_GET['checkout'])) {
    $cart_result = mysqli_query($conn, "SELECT cart.*, products.name, products.price FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = $user_id");
    $cart_items = array();
    $total = 0;
    while ($item = mysqli_fetch_assoc($cart_result)) {
        $cart_items[] = $item;
        $total += $item['price'] * $item['quantity'];
    }

    if (count($cart_items) > 0) {
        $name = $_SESSION['user_name'];
        $phone = $_SESSION['user_phone'] ?? '';
        $status = 'در انتظار بررسی';
        mysqli_query($conn, "INSERT INTO orders (user_id, name, phone, total, status) VALUES ($user_id, '$name', '$phone', $total, '$status')");
        $order_id = mysqli_insert_id($conn);
        foreach ($cart_items as $item) {
            $product_id = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];
            $price = (int) $item['price'];
            $item_name = $item['name'];
            $item_size = $item['size'];
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, name, price, quantity, size) VALUES ($order_id, $product_id, '$item_name', $price, $quantity, '$item_size')");
        }
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
    }
    header('Location: panel.php?ordered=1#orders');
    exit;
}

header('Location: panel.php');
exit;
