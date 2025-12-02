<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Home - E-Garage and Auto Parts Portal for Two-Wheeler Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background-color: #b71c1c !important;
    }
    .navbar-brand,
    .nav-link {
      color: white !important;
    }
    .hero-banner {
      background: url('images/image 0.jpg') center center/cover no-repeat;
      height: 100vh;
      color: white;
      display: flex ;
      align-items: left;
      justify-content: left;
      text-align: left;
      background-attachment: fixed;
    }
    .hero-banner h1 {
      font-size: 6rem;
      font-weight: bold;
      text-shadow: 2px 2px 5px #000;
    }
    .hero-banner p {
      font-size: 1.5rem;
      text-shadow: 1px 1px 4px #000;
    }
    .section-title {
      margin-top: 60px;
      margin-bottom: 30px;
    }
    .feature-box {
      background-color: #f8f9fa;
      border-radius: 10px;
      padding: 30px;
      transition: transform 0.3s ease;
    }
    .feature-box:hover {
      transform: translateY(-10px);
      background-color: #e3f2fd;
    }
    .cta-banner {
      background: linear-gradient(135deg, #2196f3, #1a237e);
      color: white;
      padding: 60px 0;
      text-align: center;
    }
    .cta-banner h2 {
      font-size: 2.5rem;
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

<!-- Hero Banner -->
<header class="hero-banner">
  <div class="container">
  <h1></h1>
  <h1>E-Garage and Auto </h1>
  <h1> Parts Portal</h1>
  <h1>for Two-Wheeler Management </h1>
  <p>Your One-Stop Shop for Bike Parts & Garage Service.</p>
  <p>Your Ride, Our Priority: Parts & Service You Can Trust.</p>
  <p>Elevate Your Riding Experience.</p>
  <a href="products.php" class="btn btn-primary btn-lg mt-4">Explore Products</a>
  </div>
</header>

<!-- Welcome Section -->
<section class="text-center my-5 px-3">
  <h2 class="section-title">Welcome to E-Garage and Auto Parts Portal for Two-Wheeler Management</h2>
  <p class="lead text-muted">Delivering premium quality parts and expert service for all two wheeler automobiles.</p>
</section>

<!-- Features -->
<section class="container my-5">
  <div class="row text-center">
    <div class="col-md-4">
      <div class="feature-box shadow">
      <a href="services.php">
        <i class="fas fa-tools fa-2x mb-3 text-primary"></i>
        <h5>Professional Garage</h5>
        <p>We repair all two-wheelers with certified mechanics and top-grade equipment.</p></a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box shadow">
      <a href="products.php">
        <i class="fas fa-motorcycle fa-2x mb-3 text-success"></i>
        <h5>Wide Range of Parts</h5>
        <p>From engine parts to accessories, we stock it all — genuine and affordable.</p></a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box shadow">
      <a href="contact.php">
        <i class="fas fa-headset fa-2x mb-3 text-danger"></i>
        <h5>Support & Booking</h5>
        <p>Call or book services online — we’re always here to assist you on the go!</p></a>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="cta-banner">
  <div class="container">
    <h2>Need a Quick Fix or Spare Part?</h2>
    <p class="lead">Visit our garage or shop online. Fast, Friendly, and Reliable.</p>
    <p class="lead">Location:- At Giddi 'A' Main Gate Near Petrolpump, Ramgarh, Jharkhand, 829108</p>
    <a href="contact.php" class="btn btn-light btn-lg mt-3">Get in Touch</a>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
  <p class="mb-0">&copy; 2025 E-Garage and Auto Parts Portal for Two-Wheeler Management. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
