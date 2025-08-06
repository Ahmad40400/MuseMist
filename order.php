<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user      = $_SESSION['user'];
$orderDone = false;

// Phase 1: Show form if product posted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && !isset($_POST['submit_order'])) {
    $productId    = (int)$_POST['product_id'];
    $productName  = $_POST['product_name'];
    $productPrice = (int)$_POST['product_price'];
    $quantity     = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

// Phase 2: Process form submission
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    // gather form data
    $productId    = (int)$_POST['product_id'];
    $productName  = $_POST['product_name'];
    $productPrice = (int)$_POST['product_price'];
    $quantity     = max(1, (int)$_POST['quantity']);
    $phone        = trim($_POST['phone']);
    $address      = trim($_POST['address']);
    $payment      = $_POST['payment_method'];
    $totalPrice   = $productPrice * $quantity;

    // 1) Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
    $stmt->execute([$user['id'], $totalPrice]);
    $orderId = $conn->lastInsertId();

    // 2) Insert into order_items
    $stmt = $conn->prepare(
      "INSERT INTO order_items (order_id, product_id, quantity, price) 
       VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$orderId, $productId, $quantity, $productPrice]);

    $orderDone = true;
} else {
    header("Location: main.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order – MuseMist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    .quantity-control {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
    }
    .quantity-btn {
      width: 40px;
      height: 40px;
      border: 1px solid #dee2e6;
      background: #f8f9fa;
      font-size: 1.2rem;
    }
    .quantity-input {
      width: 60px;
      text-align: center;
      height: 40px;
      margin: 0 5px;
    }
    #totalPrice {
      font-size: 1.2rem;
      font-weight: bold;
      color: #198754;
    }
  </style>
</head>
<body class="bg-light">

<div class="container my-5">
  <?php if (!$orderDone): ?>
    <div class="card mx-auto p-4" style="max-width:500px">
      <div class="text-center mb-4">
        <i class="fas fa-box fa-2x text-success"></i>
        <h4 class="mt-2">Order: <?=htmlspecialchars($productName)?></h4>
        <p class="text-muted">Unit Price: PKR <?= $productPrice ?></p>
      </div>

      <form method="POST" id="orderForm">
        <!-- carry forward -->
        <input type="hidden" name="product_id"    value="<?=$productId?>">
        <input type="hidden" name="product_name"  value="<?=htmlspecialchars($productName)?>">
        <input type="hidden" name="product_price" value="<?=$productPrice?>">
        <input type="hidden" name="submit_order"  value="1">

        <div class="mb-3">
          <label class="form-label">Quantity</label>
          <div class="quantity-control">
            <button type="button" class="quantity-btn minus" onclick="updateQuantity(-1)">-</button>
            <input type="number" name="quantity" class="form-control quantity-input" 
                   value="<?= $quantity ?? 1 ?>" min="1" max="100" onchange="calculateTotal()">
            <button type="button" class="quantity-btn plus" onclick="updateQuantity(1)">+</button>
          </div>
          <div class="text-end">
            <span>Total: </span>
            <span id="totalPrice">PKR <?= ($productPrice * ($quantity ?? 1)) ?></span>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Shipping Address</label>
          <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-4">
          <label class="form-label">Payment Method</label>
          <select name="payment_method" class="form-select" required>
            <option value="">Select one</option>
            <option>JazzCash</option>
            <option>EasyPaisa</option>
            <option>PayPal</option>
            <option>Credit/Debit Card</option>
            <option>Cash on Delivery</option>
          </select>
        </div>

        <button type="submit" class="btn btn-success w-100">Place Order</button>
      </form>
    </div>
  <?php else: ?>
    <!-- trigger modal -->
    <script>
      document.addEventListener('DOMContentLoaded', ()=> {
        new bootstrap.Modal(
          document.getElementById('orderSuccessModal')
        ).show();
      });
    </script>
  <?php endif; ?>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
      <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
      <h4>Order Confirmed!</h4>
      <p>Thank you, <strong><?=htmlspecialchars($user['username'])?></strong>.</p>
      <p>Your order for <strong><?=htmlspecialchars($productName)?></strong> 
         (<?= $quantity ?> x PKR <?=$productPrice?> = PKR <?= $productPrice * $quantity ?>) is now placed.</p>
      <a href="main.php" class="btn btn-primary mt-3">Back to Home</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const unitPrice = <?= $productPrice ?>;
  
  function updateQuantity(change) {
    const input = document.querySelector('input[name="quantity"]');
    let newValue = parseInt(input.value) + change;
    if (newValue < 1) newValue = 1;
    if (newValue > 100) newValue = 100;
    input.value = newValue;
    calculateTotal();
  }
  
  function calculateTotal() {
    const quantity = document.querySelector('input[name="quantity"]').value;
    const total = unitPrice * quantity;
    document.getElementById('totalPrice').textContent = 'PKR ' + total;
  }
  
  // Initialize on page load
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('input[name="quantity"]').addEventListener('input', function() {
      if (this.value < 1) this.value = 1;
      if (this.value > 100) this.value = 100;
      calculateTotal();
    });
  });
</script>
</body>
</html>