<?php
require 'db_connect.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require 'db_connect.php';

// New Arrivals product list
$products = [
    ["id" => 17, "name" => "Midnight Oasis", "price" => 2199, "desc" => "Seductive dark floral with amber notes", "rating" => 5, "image" => "images/new1.jpg"],
    ["id" => 18, "name" => "Tropical Breeze", "price" => 1899, "desc" => "Exotic coconut and pineapple fusion", "rating" => 4, "image" => "images/new2.jpg"],
    ["id" => 19, "name" => "Moonlight Serenade", "price" => 2399, "desc" => "Luxurious jasmine and vanilla blend", "rating" => 5, "image" => "images/new3.jpg"],
    ["id" => 20, "name" => "Desert Rose", "price" => 1999, "desc" => "Warm spicy rose with woody undertones", "rating" => 4, "image" => "images/new4.jpg"],
    ["id" => 21, "name" => "Aqua Sapphire", "price" => 1799, "desc" => "Crisp marine notes with citrus zest", "rating" => 4, "image" => "images/new5.jpg"],
    ["id" => 22, "name" => "Velvet Orchid", "price" => 2099, "desc" => "Opulent orchid and dark chocolate", "rating" => 5, "image" => "images/new6.jpg"],
    ["id" => 23, "name" => "Sunset Boulevard", "price" => 1699, "desc" => "Sun-kissed mandarin and amber", "rating" => 4, "image" => "images/new7.jpg"],
    ["id" => 24, "name" => "Mystic Woods", "price" => 2299, "desc" => "Earthy patchouli and sandalwood", "rating" => 5, "image" => "images/new8.jpg"],
];

$user = $_SESSION['user'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>MuseMist - New Arrivals</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap & AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .card-img-top { 
            height: 250px; 
            object-fit: cover;
            transition: transform 0.3s;
        }
        .card:hover .card-img-top {
            transform: scale(1.03);
        }
        .new-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff6b6b;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1594035910387-fea47794261f');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        .cart-icon { 
            color: white; 
            font-size: 1.3rem; 
            position: relative; 
        }
        .cart-count {
            position: absolute;
            top: -8px; 
            right: -10px;
            background: red; 
            color: white;
            border-radius: 50%; 
            padding: 2px 6px;
            font-size: 12px;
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
                    <a class="nav-link dropdown-toggle active" href="main.php" role="button" aria-expanded="false">
                        Home
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item active" href="new-arrivals.php">New Arrivals</a></li>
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
        <h1 class="display-4 fw-bold">New Arrivals</h1>
        <p class="lead">Discover our latest fragrance collection</p>
    </div>
</div>

<!-- Products -->
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2>Just Added</h2>
        <div class="badge bg-dark text-white p-2">8 New Fragrances</div>
    </div>
    
    <div class="row g-4">
        <?php foreach ($products as $p): ?>
            <div class="col-md-3" data-aos="fade-up">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="<?= $p['image'] ?>" class="card-img-top" alt="<?= $p['name'] ?>">
                        <div class="new-badge">NEW</div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                        <p class="card-text text-muted"><?= htmlspecialchars($p['desc']) ?></p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong class="text-dark">PKR <?= number_format($p['price']) ?></strong>
                                <div><?= str_repeat("⭐", $p['rating']) ?></div>
                            </div>
                            <button class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#modal<?= $p['id'] ?>">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="modal<?= $p['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><?= htmlspecialchars($p['name']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <img src="<?= $p['image'] ?>" class="img-fluid" alt="<?= $p['name'] ?>">
                        <div class="modal-body">
                            <p><?= htmlspecialchars($p['desc']) ?></p>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Price: PKR <?= number_format($p['price']) ?></strong>
                                <div>Rating: <?= str_repeat("⭐", $p['rating']) ?></div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <form method="POST" action="add_to_cart.php">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <button class="btn btn-dark" type="submit">
                                        <i class="fas fa-cart-plus me-2"></i> Add to Cart
                                    </button>
                                </form>
                                <form method="POST" action="order.php">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <input type="hidden" name="product_name" value="<?= $p['name'] ?>">
                                    <input type="hidden" name="product_price" value="<?= $p['price'] ?>">
                                    <input type="hidden" name="product_image" value="<?= $p['image'] ?>">
                                    <button class="btn btn-outline-dark" type="submit">
                                        <i class="fas fa-bolt me-2"></i> Order Now
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0">&copy; 2023 MuseMist. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="privacy-policy.php" class="text-white me-3">Privacy Policy</a>
                <a href="terms.php" class="text-white me-3">Terms</a>
                <a href="contact.php" class="text-white">Contact</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out'
    });
</script>

</body>
</html>