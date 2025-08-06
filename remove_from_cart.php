<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $cartId = $_GET['id'];
    $userId = $_SESSION['user']['id'];

    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cartId, $userId]);

    // Update cart count
    $stmt = $conn->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$userId]);
    $_SESSION['cart_count'] = $stmt->fetchColumn() ?: 0;
}

header("Location: cart.php");
exit();
