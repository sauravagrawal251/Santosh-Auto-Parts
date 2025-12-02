<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Products - E-Garage and Auto Parts Portal for Two-Wheeler Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background-color: #fff;
      color: #333;
    }
    .navbar {
      background-color: #b71c1c !important;
    }
    .navbar-brand,
    .nav-link {
      color: white !important;
    }
    .product-card {
      border: 2px solid #f44336;
      border-radius: 15px;
      padding: 20px;
      transition: all 0.3s ease;
      background-color: #fff;
    }
    .product-card:hover {
      background-color: #ffe5e5;
      transform: scale(1.03);
    }
    .product-img {
      height: 150px;
      object-fit: contain;
    }
    .section-title {
      text-align: center;
      color: #b71c1c;
      font-weight: bold;
      margin-top: 40px;
      margin-bottom: 30px;
    }
    .btn-buy {
      background-color: #d32f2f;
      color: white;
    }
    .btn-buy:hover {
      background-color: #b71c1c;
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
<!-- Products Section -->
<div class="container">
  <h2 class="section-title">Our Motorcycle Products</h2>
  <div class="row g-4">

    <!-- Product Cards -->
    <?php
      $products = [
        ["Chain Kit", "images/Chain kit.jpg", "Smooth ride guaranteed"],
        ["Lubricants", "images/lubricant.jpg", "Premium engine oils"],
        ["Brake Shoes", "images/Brake Shoe.jpg", "Precision braking power"],
        ["Spark Plug", "images/spark plug.jpg", "Better ignition & mileage"],
        ["Headlight Bulbs", "images/headlight bulb.jpg", "Bright & durable"],
        ["Tyres", "images/tyre.jpg", "High performance tyres"],
        ["Clutch Plates", "images/clutch plate.jpg", "Reliable grip & torque"],
        ["Suspensions", "images/suspension.jpg", "Smooth and Flexible"],
        ["Disc Pads", "images/disc pad.jpg", "Precision Stopping Power for Every Ride"],
        ["Battery", "images/battery.jpg", "When Reliability Matters, We Deliver Power."],
        ["Engine", "images/engine.jpg", "Precision. Performance. Passion"],
        ["Piston", "images/piston.jpg", "Ride Hard. Ride True. Ride Our Pistons"],
        ["Silencer", "images/silencer.jpg", "Silencers That Speak Performance"],
        ["Gear Box", "images/gearbox.jpg", "Unleash Power with Every Gear Change"],
        ["Headlight", "images/Headlight.jpg", "Headlights That Lead the Way"],
        ["Visor", "images/visor.jpg", "Defend Your Headlight, Define Your Ride"],
        ["Indicators", "images/indicator.jpg", "Signal Your Move, Safely and Clearly"],
        ["Horn", "images/horn.jpg", "The Sound of Safety, The Power of Ride!"],
        ["Mudguard", "images/mudguard.jpg", "Ride Strong. Stay Clean"],
        ["Tank", "images/tank.jpg", "Tank Full, Heart Strong, Road Ready"],
        ["Seat", "images/seat.jpg", "Upgrade Your Ride, Elevate Your Comfort"],
        ["Meter Case", "images/meter case.jpg", "Ride with Precision, Track Every Mile"],
        ["Disc Plates", "images/disc plates.jpg", "Precision Stopping, Every Time"],
        ["Lever", "images/lever.jpg", "Grip the Road, Control the Ride"],
        ["Cables", "images/cables.jpg", "Quality Motorcycle Cables for Every Journey"],
        ["Handles", "images/handles.jpg", "Handles Built for the Bold"],
        ["leg guard", "images/leg guard.jpg", "Protect Your Ride, Guard Your Legs, Ride Safe with Our Motor Cycle Leg Guards!"],
        ["Wheel", "images/wheel.jpg", "Wheels That Keep You Rolling, No Matter the Journey"],
        ["Chassis", "images/chassis.jpg", "Built for Speed, Engineered for Strength"],
        ["Helmet", "images/helmet.jpg", "Helmets That Protect. Designs That Impress"],
      ];
      
      foreach ($products as $item) {
        echo '
        <div class="col-md-4">
          <div class="product-card shadow-sm text-center">
            <img src="'.$item[1].'" class="img-fluid product-img mb-3" alt="'.$item[0].'">
            <h5 class="fw-bold">'.$item[0].'</h5>
            <p class="text-muted">'.$item[2].'</p>
            <a href="contact.php" class="btn btn-buy"><b>BUY NOW</b></a>
          </div>
        </div>';
      }
      
    ?>

  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 E-Garage and Auto Parts Portal for Two-Wheeler Management. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
