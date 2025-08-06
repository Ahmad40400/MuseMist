<?php
require 'db_connect.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require 'db_connect.php';

$user = $_SESSION['user'] ?? null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Basic validation
    if (!empty($name) && !empty($email) && !empty($message)) {
        // Process the form (in a real app, you'd save to database or send email)
        $success = true;
    } else {
        $error = "Please fill in all fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>MuseMist - Contact Us</title>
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
        .contact-form {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .contact-info {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            height: 100%;
        }
        .contact-icon {
            font-size: 2rem;
            color: #0d6efd;
            margin-bottom: 15px;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }


        .footer-links a {
    color: #adb5bd; /* Light gray color matching main.php */
    text-decoration: none;
    transition: all 0.3s;
}

.footer-links a:hover {
    color: white; /* White on hover matching main.php */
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
        .cart-icon { 
            color: white; 
            font-size: 1.3rem; 
            position: relative; 
        }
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
                    <a class="nav-link active" href="contact.php">Contact</a>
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
        <h1 class="display-4 fw-bold">Contact MuseMist</h1>
        <p class="lead">We'd love to hear from you! Reach out with any questions or feedback</p>
    </div>
</div>

<!-- Contact Section -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-7" data-aos="fade-right">
            <div class="contact-form">
                <h3 class="mb-4">Send Us a Message</h3>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success">
                        Thank you for your message! We'll get back to you soon.
                    </div>
                <?php elseif (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name" required 
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required><?= 
                            htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
        
        <div class="col-lg-5" data-aos="fade-left">
            <div class="contact-info">
                <h3 class="mb-4">Contact Information</h3>
                
                <div class="text-center mb-5">
                    <i class="fas fa-map-marker-alt contact-icon"></i>
                    <h5>Our Location</h5>
                    <p>123 Perfume Street<br>Karachi, Pakistan</p>
                </div>
                
                <div class="text-center mb-5">
                    <i class="fas fa-phone contact-icon"></i>
                    <h5>Phone Numbers</h5>
                    <p>+92 21 1234567<br>+92 300 1234567</p>
                </div>
                
                <div class="text-center">
                    <i class="fas fa-envelope contact-icon"></i>
                    <h5>Email Address</h5>
                    <p>info@musemist.com<br>support@musemist.com</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="container my-5">
    <div class="ratio ratio-16x9">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.798748768752!2d67.0288463150001!3d24.8418229840618!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33c5360ffb85b%3A0x2401821560d53462!2sKarachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1684320000000!5m2!1sen!2s" 
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
                    <li><a href="new-arrival.php">New Arrivals</a></li>
                    <li><a href="mens-perfume.php">Men's Perfume</a></li>
                    <li><a href="womens-perfume.php">Women's Perfume</a></li>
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
                    <li><i class="fas fa-phone me-2"></i> (021) XXXXXXXXXX</li>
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