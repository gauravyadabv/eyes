<?php
// includes/header.php
require_once __DIR__ . '/../config.php';

$currentPage = basename($_SERVER['PHP_SELF']);

function isActive($pageName, $currentPage) {
    return ($pageName === $currentPage) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ramlal Gholcha Eyes Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
            <div class="contact-info">
                <span><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars(getSetting($pdo, 'contact_phone')); ?></span>
                <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars(getSetting($pdo, 'contact_email')); ?></span>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="logo">
                <img src="https://placehold.co/60x60/1b6dbb/FFF?text=Logo" alt="Logo">
                <div class="logo-text">
                    <h1>Ramlal Gholcha Eyes Hospital</h1>
                    <p>ASARWA | ODHAV | NARODA</p>
                </div>
            </a>
            <div class="nav-menu">
                <a href="index.php" class="<?php echo isActive('index.php', $currentPage); ?>">Home</a>
                <a href="about.php" class="<?php echo isActive('about.php', $currentPage); ?>">About Us</a>
                <a href="services.php" class="<?php echo isActive('services.php', $currentPage); ?>">Facilities & Services</a>
                <a href="blogs.php" class="<?php echo isActive('blogs.php', $currentPage); ?>">Blogs</a>
                <a href="appointment.php" class="<?php echo isActive('appointment.php', $currentPage); ?>">Book Appointment</a>
                <a href="career.php" class="<?php echo isActive('career.php', $currentPage); ?>">Career</a>
                <a href="contact.php" class="<?php echo isActive('contact.php', $currentPage); ?>">Contact Us</a>
                <a href="#" class="btn-download">Download Report</a>
            </div>
            <button class="hamburger" aria-label="Toggle navigation menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
    <div class="nav-overlay" id="navOverlay"></div>
