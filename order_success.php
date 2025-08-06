<?php
session_start();
if (!isset($_SESSION['user']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: main.php");
    exit();
}

$user = $_SESSION['user'];
$productName = $_POST['product_name'] ?? 'Unknown';
$productPrice = $_POST['product_price'] ?? '0';
$paymentMethod = $_POST['payment_method'] ?? 'N/A';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Placed - MuseMist</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .confirmation-box {
            max-width: 500px;
            margin: 80px auto;
            padding: 40px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .confirmation-box i {
            font-size: 60px;
            color: #28a745;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container">
    <div class="confirmation-box">
        <i class="fas fa-check-circle"></i>
        <h3>Order Confirmed!</h3>
        <p>Thank you, <strong><?= htmlspecialchars($user['username']) ?></strong>.</p>
        <p>Your order for <strong><?= htmlspecialchars($productName) ?></strong> worth <strong>PKR <?= $productPrice ?></strong> has been successfully placed.</p>
        <p>Payment Method: <strong><?= htmlspecialchars($paymentMethod) ?></strong></p>
        <a href="main.php" class="btn btn-success mt-3">Back to Home</a>
    </div>
</div>

</body>
</html>
