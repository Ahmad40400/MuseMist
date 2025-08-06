<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user']['id'];

// Fetch cart items
$stmt = $conn->prepare("
    SELECT c.id AS cart_id, c.quantity, p.name, p.price, p.image
    FROM cart c
    JOIN (
        SELECT 1 AS id, 'Velvet Oud' AS name, 1999 AS price, 'images/product1.jpg' AS image
        UNION SELECT 2, 'Ocean Mist', 1499, 'images/product2.jpg'
        UNION SELECT 3, 'Rose Luxe', 1899, 'images/product3.jpg'
        UNION SELECT 4, 'Amber Nights', 1599, 'images/product4.jpg'
        UNION SELECT 5, 'Citrus Vibe', 1399, 'images/product5.jpg'
        UNION SELECT 6, 'Mystic Musk', 1699, 'images/product6.jpg'
        UNION SELECT 7, 'Blush Bloom', 1299, 'images/product7.jpg'
        UNION SELECT 8, 'Spice Trail', 1499, 'images/product8.jpg'
        UNION SELECT 9, 'Jasmine Noir', 1799, 'images/product9.jpg'
        UNION SELECT 10, 'Cedar Fresh', 1399, 'images/product10.jpg'
        UNION SELECT 11, 'Vanilla Dream', 1599, 'images/product11.jpg'
        UNION SELECT 12, 'Lavender Luxe', 1499, 'images/product12.jpg'
        UNION SELECT 13, 'Golden Sand', 1899, 'images/product13.jpg'
        UNION SELECT 14, 'Black Ice', 1699, 'images/product14.jpg'
        UNION SELECT 15, 'Peach Kiss', 1499, 'images/product15.jpg'
        UNION SELECT 16, 'Royal Leather', 1999, 'images/product16.jpg'
    ) p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - MuseMist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Your Cart</h2>
    <?php if (count($items) === 0): ?>
        <p>Your cart is empty.</p>
        <a href="main.php" class="btn btn-primary">Back to Shop</a>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php $grandTotal = 0; ?>
                <?php foreach ($items as $item): 
                    $total = $item['price'] * $item['quantity'];
                    $grandTotal += $total;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><img src="<?= $item['image'] ?>" width="60"></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>PKR <?= $item['price'] ?></td>
                        <td><strong>PKR <?= $total ?></strong></td>
                        <td>
                            <a href="remove_from_cart.php?id=<?= $item['cart_id'] ?>" class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                    <td colspan="2"><strong>PKR <?= $grandTotal ?></strong></td>
                </tr>
            </tbody>
        </table>
        <a href="main.php" class="btn btn-secondary">Continue Shopping</a>
    <?php endif; ?>
</div>
</body>
</html>
