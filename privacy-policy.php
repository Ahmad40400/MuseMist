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
    <title>MuseMist - Privacy Policy</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap & AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1556740738-b6a63e27c4df');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        .privacy-content {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .section-title {
            color: #343a40;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
        .cart-icon { color: white; font-size: 1.3rem; position: relative; }
        .cart-count {
            position: absolute;
            top: -8px; right: -10px;
            background: red; color: white;
            border-radius: 50%; padding: 2px 6px;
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
                    <a class="nav-link active" href="privacy-policy.php">Privacy Policy</a>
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
        <h1 class="display-4 fw-bold">Privacy Policy</h1>
        <p class="lead">Your trust and privacy are important to us</p>
    </div>
</div>

<!-- Privacy Policy Content -->
<div class="container my-5">
    <div class="privacy-content">
        <h2 class="section-title">1. Information We Collect</h2>
        <p>When you use our website, we may collect the following types of information:</p>
        <ul>
            <li><strong>Personal Information:</strong> Name, email address, phone number, shipping/billing address when you create an account or place an order.</li>
            <li><strong>Payment Information:</strong> Credit card details processed through secure payment gateways (we don't store full credit card numbers).</li>
            <li><strong>Browsing Information:</strong> IP address, browser type, device information, pages visited, and time spent on our site.</li>
            <li><strong>Cookies:</strong> Small data files stored on your device to enhance your shopping experience.</li>
        </ul>

        <h2 class="section-title">2. How We Use Your Information</h2>
        <p>We use the information we collect for the following purposes:</p>
        <ul>
            <li>To process and fulfill your orders</li>
            <li>To communicate with you about your orders and account</li>
            <li>To improve our website and customer service</li>
            <li>To send promotional emails (only with your consent)</li>
            <li>To prevent fraud and enhance security</li>
            <li>To comply with legal obligations</li>
        </ul>

        <h2 class="section-title">3. Data Protection</h2>
        <p>We implement appropriate security measures to protect your personal information:</p>
        <ul>
            <li>SSL encryption for all data transmissions</li>
            <li>Secure storage of sensitive information</li>
            <li>Regular security audits</li>
            <li>Limited access to personal data for authorized personnel only</li>
        </ul>

        <h2 class="section-title">4. Third-Party Services</h2>
        <p>We may share information with trusted third parties to provide services such as:</p>
        <ul>
            <li>Payment processors (e.g., PayPal, Stripe)</li>
            <li>Shipping carriers (e.g., FedEx, DHL)</li>
            <li>Marketing and analytics providers (e.g., Google Analytics)</li>
        </ul>
        <p>These third parties are contractually obligated to protect your data and use it only for the services they provide.</p>

        <h2 class="section-title">5. Your Rights</h2>
        <p>You have the right to:</p>
        <ul>
            <li>Access the personal information we hold about you</li>
            <li>Request correction of inaccurate information</li>
            <li>Request deletion of your personal data (subject to legal requirements)</li>
            <li>Opt-out of marketing communications</li>
            <li>Withdraw consent for data processing</li>
        </ul>
        <p>To exercise these rights, please contact us at privacy@musemist.com.</p>

        <h2 class="section-title">6. Cookies</h2>
        <p>Our website uses cookies to:</p>
        <ul>
            <li>Remember your preferences</li>
            <li>Analyze site traffic</li>
            <li>Improve user experience</li>
            <li>Enable shopping cart functionality</li>
        </ul>
        <p>You can control cookies through your browser settings, but disabling them may affect website functionality.</p>

        <h2 class="section-title">7. Policy Changes</h2>
        <p>We may update this privacy policy periodically. Significant changes will be communicated through our website or email. The "Last Updated" date at the bottom of this page indicates when the policy was last revised.</p>

        <h2 class="section-title">8. Contact Us</h2>
        <p>If you have any questions about this privacy policy or our data practices, please contact us:</p>
        <ul>
            <li>Email: privacy@musemist.com</li>
            <li>Phone: (021) 123-4567</li>
            <li>Address: 123 Perfume St, Karachi, Pakistan</li>
        </ul>

        <p class="mt-4 text-muted"><em>Last Updated: <?= date('F j, Y') ?></em></p>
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
                <h5>Legal</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="privacy-policy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms of Service</a></li>
                    <li><a href="shipping-policy.php">Shipping Policy</a></li>
                    <!-- <li><a href="returns.php">Return Policy</a></li> -->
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
                <a href="shipping.php" class="text-white">Shipping Policy</a>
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