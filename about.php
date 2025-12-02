<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - E-Garage and Auto Parts Portal for Two-Wheeler Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .hero {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1581304093172-5a6c6d1d6bd6') center/cover;
      color: white;
      padding: 100px 0;
      text-align: center;
    }
    .section-title {
      margin-top: 60px;
      margin-bottom: 40px;
    }
    .icon-card i {
      font-size: 40px;
      color: #007bff;
      margin-bottom: 15px;
    }
    .timeline::before {
      content: '';
      position: absolute;
      left: 50%;
      top: 0;
      bottom: 0;
      width: 2px;
      background: #007bff;
    }
    .timeline-item {
      position: relative;
      padding: 20px 40px;
      width: 50%;
    }
    .timeline-item.left {
      left: 0;
      text-align: right;
    }
    .timeline-item.right {
      left: 50%;
    }
    @media(max-width: 768px) {
      .timeline::before {
        left: 10px;
      }
      .timeline-item {
        width: 100%;
        padding-left: 30px;
        text-align: left !important;
      }
      .timeline-item.left,
      .timeline-item.right {
        left: 0;
      }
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
  <div class="hero">
    <h1 class="display-4 fw-bold">About</h1>
    <h1><b>E-Garage and Auto Parts Portal for Two-Wheeler Management</b></h1>
    <p class="lead">Quality. Trust. Performance.</p>
  </div>

  <!-- About Section -->
  <section class="container section-title text-center">
    <h2 class="fw-bold">Who We Are</h2>
    <p class="text-muted">
      E-Garage and Auto Parts Portal for Two-Wheeler Management has been serving motorcycle and vehicle owners with premium parts and trusted garage service since [1990]. 
      Our mission is simple: provide reliable products and quality repairs at fair prices.
    </p>
  </section>

  <!-- Special Features -->
  <section class="container my-5">
    <div class="row text-center">
      <div class="col-md-4 icon-card">
        <i class="fas fa-tools"></i>
        <h5>Expert Mechanics</h5>
        <p>Our certified professionals offer top-notch repair services with years of experience.</p>
      </div>
      <div class="col-md-4 icon-card">
        <i class="fas fa-motorcycle"></i>
        <h5>Genuine Parts</h5>
        <p>We stock only the best quality parts for two-wheelers, ensuring safety and performance.</p>
      </div>
      <div class="col-md-4 icon-card">
        <i class="fas fa-headset"></i>
        <h5>Customer Support</h5>
        <p>We’re here to help you with expert advice, product selection, and post-service support.</p>
      </div>
    </div>
  </section>

  <!-- Timeline Section -->
  <section class="position-relative bg-light py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-5">Our Journey</h2>
      <div class="timeline position-relative">
        <div class="timeline-item left">
          <h5>1990 - Foundation</h5>
          <p>We started as a small bike repair shop with a passion for motors and helping riders.</p>
        </div>
        <div class="timeline-item right">
          <h5>2015 - Expanding Inventory</h5>
          <p>Introduced a full range of genuine motorcycle parts and accessories.</p>
        </div>
        <div class="timeline-item left">
          <h5>2020 - Digital Presence</h5>
          <p>Launched our website and began online part sales and booking service appointments.</p>
        </div>
        <div class="timeline-item right">
          <h5>2024 - Customer First</h5>
          <p>Improved service experience, added online support, and social media outreach.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Social Links -->
  <section class="bg-white py-4 text-center">
    <h5>Connect with Us</h5>
    <div class="social-icons mt-2">
      <a href="https://youtube.com/@RealAutoSantosh49?si=5_ufkLcoLtqYsmoT" target="_blank"><i class="fab fa-youtube"></i></a>
      <a href="https://www.facebook.com/SantoshAutoParts" target="_blank"><i class="fab fa-facebook"></i></a>
      <a href="https://www.instagram.com/SantoshAutoParts" target="_blank"><i class="fab fa-instagram"></i></a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2025 E-Garage and Auto Parts Portal for Two-Wheeler Management. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
