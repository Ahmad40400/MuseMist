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
    <title>MuseMist - About Us</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap & AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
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
        .about-img {
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .mission-card {
            border-left: 5px solid #0d6efd;
            transition: all 0.3s;
        }
        .mission-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .team-member {
            transition: all 0.3s;
        }
        .team-member:hover {
            transform: translateY(-10px);
        }
        .team-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
                <li class="nav-item">
                    <a class="nav-link" href="main.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="about.php">About</a>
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
        <h1 class="display-4 fw-bold">Our Story</h1>
        <p class="lead">Discover the passion behind MuseMist's exquisite fragrances</p>
    </div>
</div>

<!-- About Section -->
<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4" data-aos="fade-right">
            <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f" class="about-img w-100" alt="Perfume Making">
        </div>
        <div class="col-lg-6 mb-4" data-aos="fade-left">
            <h2 class="mb-4">About MuseMist</h2>
            <p>Founded in 2010, MuseMist began as a small artisan perfumery in Karachi with a vision to create fragrances that tell a story. Our founder, Ayesha Khan, combined her passion for traditional Pakistani scents with modern perfumery techniques to craft unique, long-lasting fragrances.</p>
            <p>Today, we're proud to be one of Pakistan's leading perfume brands, with our products gracing dressing tables across the country. Each MuseMist fragrance is carefully crafted using the finest ingredients sourced from around the world, blended with our signature Pakistani essence.</p>
            <p>We believe that a fragrance should be as unique as the person wearing it. That's why we offer a diverse range of scents to suit every personality and occasion.</p>
        </div>
    </div>
</div>

<!-- Mission Section -->
<div class="container my-5 py-5">
    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up">
            <div class="card h-100 mission-card p-4">
                <div class="card-body text-center">
                    <i class="fas fa-leaf fa-3x mb-3 text-primary"></i>
                    <h4 class="card-title">Sustainability</h4>
                    <p class="card-text">We're committed to eco-friendly practices, from sustainable sourcing to recyclable packaging.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 mission-card p-4">
                <div class="card-body text-center">
                    <i class="fas fa-star fa-3x mb-3 text-primary"></i>
                    <h4 class="card-title">Quality</h4>
                    <p class="card-text">Only the finest ingredients make it into our perfumes, ensuring exceptional quality and longevity.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 mission-card p-4">
                <div class="card-body text-center">
                    <i class="fas fa-heart fa-3x mb-3 text-primary"></i>
                    <h4 class="card-title">Passion</h4>
                    <p class="card-text">Every bottle is crafted with love and attention to detail, honoring traditional perfumery arts.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Team Section -->
<div class="container my-5 py-5">
    <h2 class="text-center mb-5">Meet Our Master Perfumers</h2>
    <div class="row g-4 justify-content-center">
        <div class="col-md-4 col-lg-3" data-aos="zoom-in">
            <div class="text-center team-member">
                <img src="https://randomuser.me/api/portraits/women/43.jpg" class="team-img mb-3" alt="Ayesha Khan">
                <h5>Ayesha Khan</h5>
                <p class="text-muted">Founder & Lead Perfumer</p>
            </div>
        </div>
        <div class="col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="text-center team-member">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" class="team-img mb-3" alt="Ali Ahmed">
                <h5>Ali Ahmed</h5>
                <p class="text-muted">Master Blender</p>
            </div>
        </div>
        <div class="col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="text-center team-member">
                <img src="https://randomuser.me/api/portraits/women/65.jpg" class="team-img mb-3" alt="Fatima Riaz">
                <h5>Fatima Riaz</h5>
                <p class="text-muted">Fragrance Designer</p>
            </div>
        </div>
        <div class="col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="text-center team-member">
                <img src="https://randomuser.me/api/portraits/men/75.jpg" class="team-img mb-3" alt="Bilal Shah">
                <h5>Bilal Shah</h5>
                <p class="text-muted">Quality Control</p>
            </div>
        </div>
    </div>
</div>

<!-- Process Section -->
<div class="bg-light py-5 my-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Craftsmanship Process</h2>
        <div class="row g-4">
            <div class="col-md-3" data-aos="fade-up">
                <div class="text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; margin-bottom: 1rem;">1</div>
                    <h5>Ingredient Selection</h5>
                    <p>We source only the highest quality raw materials from ethical suppliers worldwide.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; margin-bottom: 1rem;">2</div>
                    <h5>Formula Creation</h5>
                    <p>Our perfumers spend months perfecting each fragrance formula.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; margin-bottom: 1rem;">3</div>
                    <h5>Blending</h5>
                    <p>Precise measurements and careful blending create our signature scents.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; margin-bottom: 1rem;">4</div>
                    <h5>Aging & Testing</h5>
                    <p>Each fragrance is aged to perfection and rigorously tested before release.</p>
                </div>
            </div>
        </div>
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
                    <li><a href="#">New Arrivals</a></li>
                    <li><a href="#">Best Sellers</a></li>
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
                    <li><i class="fas fa-phone me-2"></i> (+92) XXXXXXXXXX</li>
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