<?php
require 'db_connect.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require 'db_connect.php';

$user = $_SESSION['user'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>MuseMist - Shipping Policy</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap & AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1605000797499-95a51c5269ae');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            margin-bottom: 40px;
        }
        .policy-content {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .section-title {
            color: #343a40;
            font-size: 1.3rem;
            margin: 20px 0 15px;
            border-left: 4px solid #6c757d;
            padding-left: 10px;
        }
        .info-box {
            background-color: #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }


        .dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none !important;
}

.dropdown-toggle:hover {
    text-decoration: none !important;
}

/* Profile icon styling */
.badge.bg-secondary {
    background-color: #6c757d !important;
    color: white !important;
    font-weight: normal;
    transition: all 0.3s ease;
}

/* Hover effect */
.dropdown-toggle:hover .badge.bg-secondary {
    background-color: #5a6268 !important;
}

    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="main.php">MuseMist</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item dropdown dropdown-hover">
                    <a class="nav-link dropdown-toggle" href="main.php" role="button" aria-expanded="false">
                        Home
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="new-arrivals.php">New Arrivals</a></li>
                        <li><a class="dropdown-item" href="mens-perfume.php">Men's Perfume</a></li>
                        <li><a class="dropdown-item" href="womens-perfume.php">Women's Perfume</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="shipping-policy.php">Shipping</a>
                </li>
            </ul>

            <?php if ($user): ?>
                <div class="me-3 position-relative">
                    <a href="cart.php" class="cart-icon">
                        🛒
                        <span class="cart-count"><?= $_SESSION['cart_count'] ?? 0 ?></span>
                    </a>
                </div>
               <div class="dropdown">
    <a href="#" class="dropdown-toggle text-white d-flex align-items-center" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <?= htmlspecialchars($user['username']) ?>
        <span class="badge bg-secondary rounded-circle ms-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; color: white;">
            <?= strtoupper(substr($user['username'], 0, 1)) ?>
        </span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
    </ul>
</div>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light ms-2">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Banner -->
<div class="hero-banner">
    <div class="container text-center">
        <h1 class="display-5 fw-bold">Shipping Policy</h1>
        <p class="lead">Fast and reliable delivery for your favorite fragrances</p>
    </div>
</div>

<!-- Shipping Content -->
<div class="container mb-5">
    <div class="policy-content">
        <div class="info-box">
            <h5 class="text-center mb-3"><i class="fas fa-shipping-fast me-2"></i>Standard Shipping Information</h5>
            <div class="row text-center">
                <div class="col-md-4">
                    <p><strong>Processing Time</strong><br>1-2 business days</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Delivery Time</strong><br>3-5 business days</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Shipping Cost</strong><br>PKR 250 per order</p>
                </div>
            </div>
        </div>

        <h3 class="section-title">Shipping Areas</h3>
        <p>We currently ship to all major cities in Pakistan including Karachi, Lahore, Islamabad, Rawalpindi, Faisalabad, Peshawar, and more. For remote areas, delivery may take additional 1-2 business days.</p>

        <h3 class="section-title">Order Processing</h3>
        <p>Orders placed before 2:00 PM PST are processed the same business day. Orders placed after this time or on weekends/holidays will be processed the next business day.</p>

        <h3 class="section-title">Tracking Your Order</h3>
        <p>Once your order ships, you'll receive a confirmation email with tracking information. You can track your package using our website or directly with the courier service.</p>

        <h3 class="section-title">International Shipping</h3>
        <p>We currently only ship within Pakistan. International shipping options will be available soon.</p>

        <h3 class="section-title">Undeliverable Packages</h3>
        <p>If a package is returned to us as undeliverable, we will contact you to arrange reshipment. Additional shipping fees may apply.</p>

        <h3 class="section-title">Contact Us</h3>
        <p>For any shipping inquiries, please contact our customer service at <a href="mailto:shipping@musemist.com">shipping@musemist.com</a> or call (021) 123-4567.</p>

        <p class="mt-4 text-muted text-center"><em>Last Updated: <?= date('F j, Y') ?></em></p>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0">&copy; 2023 MuseMist. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="privacy-policy.php" class="text-white me-3">Privacy Policy</a>
                <a href="terms.php" class="text-white me-3">Terms</a>
                <a href="shipping-policy.php" class="text-white">Shipping</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>

</body>
</html>