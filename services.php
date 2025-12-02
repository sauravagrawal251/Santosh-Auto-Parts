<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Services - E-Garage and Auto Parts Portal for Two-Wheeler Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background-color: #fff;
      color: #333;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background-color: #b71c1c;
    }
    .navbar-brand,
    .nav-link {
      color: #fff !important;
    }
    .banner {
      background: #fce4ec;
      padding: 50px 20px;
      text-align: center;
    }
    .banner img {
      height: 100px;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    .banner h1 {
      color: #b71c1c;
      font-weight: bold;
    }
    .service-box {
      background-color: #fff;
      border: 2px solid #f44336;
      border-radius: 10px;
      padding: 30px;
      transition: transform 0.3s ease;
      text-align: center;
    }
    .service-box:hover {
      background-color: #fff3f3;
      transform: translateY(-5px);
    }
    .service-box i {
      font-size: 2rem;
      color: #d32f2f;
      margin-bottom: 15px;
    }
    .section-title {
      text-align: center;
      margin-top: 40px;
      margin-bottom: 30px;
      color: #b71c1c;
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <i class="fas fa-motorcycle me-2"></i><b>E-GARAGE AND AUTOMOTIVE SHOP</b>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-cogs me-1"></i>Products</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php"><i class="fas fa-tools me-1"></i>Services</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php"><i class="fas fa-info-circle me-1"></i>About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php"><i class="fas fa-envelope me-1"></i>Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Store Banner -->
<section class="banner">
  <!-- Replace the src below with your actual store logo -->
  <img src="images/image 3.jpg" alt="Santosh Auto Parts Logo"img width=25% img length=50% >
  <h1>Our Garage & Service Center</h1>
  <p class="lead text-muted">Reliable Two-Wheeler Maintenance, Repairs, and Installation</p>
</section>

<!-- Services Section -->
<section class="container">
  <h2 class="section-title">Our Services</h2>
  <div class="row g-4">

    <div class="col-md-4">
      <div class="service-box shadow-sm">
        <i class="fas fa-tools"></i>
        <h5>Engine Overhaul</h5>
        <p>Full inspection and rebuild of bike engines for optimum performance.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-box shadow-sm">
        <i class="fas fa-oil-can"></i>
        <h5>Oil Change</h5>
        <p>Use of premium oils and lubricants to keep your engine running smoothly.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-box shadow-sm">
        <i class="fas fa-bolt"></i>
        <h5>Electrical Work</h5>
        <p>From bulbs to wiring, we handle all bike electrical repairs and upgrades.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-box shadow-sm">
        <i class="fas fa-motorcycle"></i>
        <h5>Brake & Clutch Repair</h5>
        <p>Inspection, replacement and tuning for safe and responsive control.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-box shadow-sm">
        <i class="fas fa-tachometer-alt"></i>
        <h5>Performance Tuning</h5>
        <p>Boost your ride's power and speed with our expert tuning service.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-box shadow-sm">
        <i class="fas fa-battery-full"></i>
        <h5>Battery & Starter</h5>
        <p>Installation and testing of batteries, starter motors, and wiring systems.</p>
      </div>
    </div>

  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 E-Garage and Auto Parts Portal for Two-Wheeler Management. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
