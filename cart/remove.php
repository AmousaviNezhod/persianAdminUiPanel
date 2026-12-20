<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$id = (int) $_GET['id'];
mysqli_query($conn, "DELETE FROM cart WHERE id = $id AND user_id = $user_id");
header('Location: ../user/cart.php');
exit;
