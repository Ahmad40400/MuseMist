<?php
require 'db_connect.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require 'db_connect.php';

// Filtered product list - only men's perfumes
$products = [
    ["id" => 1, "name" => "Velvet Oud", "price" => 1999, "desc" => "Rich oriental fragrance", "rating" => 5, "image" => "images/product1.jpg"],
    ["id" => 2, "name" => "Ocean Mist", "price" => 1499, "desc" => "Fresh aquatic scent", "rating" => 4, "image" => "images/product2.jpg"],
    ["id" => 4, "name" => "Amber Nights", "price" => 1599, "desc" => "Warm spicy scent", "rating" => 5, "image" => "images/product4.jpg"],
    ["id" => 6, "name" => "Mystic Musk", "price" => 1699, "desc" => "Deep musky feel", "rating" => 5, "image" => "images/product6.jpg"],
    ["id" => 8, "name" => "Spice Trail", "price" => 1499, "desc" => "Exotic spice mix", "rating" => 5, "image" => "images/product8.jpg"],
    ["id" => 10, "name" => "Cedar Fresh", "price" => 1399, "desc" => "Earthy clean scent", "rating" => 4, "image" => "images/product10.jpg"],
    ["id" => 14, "name" => "Black Ice", "price" => 1699, "desc" => "Bold icy freshness", "rating" => 5, "image" => "images/product14.jpg"],
    ["id" => 16, "name" => "Royal Leather", "price" => 1999, "desc" => "Strong leather base", "rating" => 5, "image" => "images/product16.jpg"],
];

$user = $_SESSION['user'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>MuseMist - Men's Perfumes</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap & AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .card-img-top { height: 250px; object-fit: cover; }
        .cart-icon { color: white; font-size: 1.3rem; position: relative; }
        .cart-count {
            position: absolute;
            top: -8px; right: -10px;
            background: red; color: white;
            border-radius: 50%; padding: 2px 6px;
            font-size: 12px;
        }
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1592945403244-b3fbafd7f539');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
        .social-icons a {
            color: white;
            font-size: 1.5rem;
            margin-right: 15px;
            transition: all 0.3s;
        }
        .social-icons a:hover {
            color: #f8f9fa;
            transform: translateY(-3px);
        }
        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
            transition: all 0.3s;
        }
        .footer-links a:hover {
            color: white;
        }
        .modal-img {
            max-height: 300px;
            object-fit: cover;
            width: 100%;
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
                        <li><a class="dropdown-item active" href="mens-perfume.php">Men's Perfume</a></li>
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
        <h1 class="display-4 fw-bold">Men's Fragrance Collection</h1>
        <p class="lead">Bold, sophisticated scents crafted for the modern man</p>
    </div>
</div>

<!-- Products -->
<div class="container my-5">
    <h2 class="text-center mb-5">Premium Men's Perfumes</h2>
    <div class="row g-4">
        <?php foreach ($products as $p): ?>
            <div class="col-md-3" data-aos="zoom-in">
                <div class="card h-100">
                    <img src="<?= $p['image'] ?>" class="card-img-top" alt="<?= $p['name'] ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($p['desc']) ?></p>
                        <p><strong>PKR <?= $p['price'] ?></strong></p>
                        <p><?= str_repeat("⭐", $p['rating']) ?></p>
                        <div class="mt-auto">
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
                        <img src="<?= $p['image'] ?>" class="modal-img" alt="<?= $p['name'] ?>">
                        <div class="modal-body">
                            <p><?= htmlspecialchars($p['desc']) ?></p>
                            <p><strong>Price: PKR <?= $p['price'] ?></strong></p>
                            <p>Rating: <?= str_repeat("⭐", $p['rating']) ?></p>
                            
                            <div class="d-grid gap-2 mt-4">
                                <form method="POST" action="add_to_cart.php">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <button class="btn btn-success" type="submit">
                                        <i class="fas fa-cart-plus me-2 px-4"></i> Add to Cart
                                    </button>
                                </form>
                                <form method="POST" action="order.php">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <input type="hidden" name="product_name" value="<?= $p['name'] ?>">
                                    <input type="hidden" name="product_price" value="<?= $p['price'] ?>">
                                    <input type="hidden" name="product_image" value="<?= $p['image'] ?>">
                                    <button class="btn btn-success" type="submit">
                                        <i class="fas fa-bolt me-2 px-4"></i> Order Now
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
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>MuseMist</h5>
                <p>Premium perfumes for every occasion. Discover your signature scent with our exquisite collection.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <h5>Shop</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="main.php">All Products</a></li>
                    <li><a href="mens-perfume.php">Men's Perfume</a></li>
                    <li><a href="womens-perfume.php">Women's Perfume</a></li>
                    <li><a href="#">Special Offers</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4">
                <h5>About</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="about.php">Our Story</a></li>
                    <li><a href="about.php">Ingredients</a></li>
                    <li><a href="about.php">Sustainability</a></li>
                    <li><a href="about.php">Testimonials</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Contact</h5>
                <ul class="list-unstyled footer-links">
                    <li><i class="fas fa-map-marker-alt me-2"></i> 123 Perfume St, Karachi, Pakistan</li>
                    <li><i class="fas fa-phone me-2"></i> (+92) XXXXXXXXX</li>
                    <li><i class="fas fa-envelope me-2"></i> info@musemist.com</li>
                </ul>
            </div>
        </div>
        <hr class="my-4 bg-secondary">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0">&copy; 2023 MuseMist. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="privacy-policy.php" class="text-white me-3">Privacy Policy</a>
                <a href="terms.php" class="text-white me-3">Terms of Service</a>
                <a href="shipping-policy.php" class="text-white">Shipping Policy</a>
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