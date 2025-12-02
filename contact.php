<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - E-Garage and Auto Parts Portal for Two-Wheeler Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .social-icons a {
      margin: 0 10px;
      font-size: 24px;
      color: #333;
    }
    .social-icons a:hover {
      color: #007bff;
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

  <!-- Contact Section -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Get in Touch</h2>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <form action="submit_contact.php" method="POST">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" name="name" required />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="text" class="form-control" name="email" required />
            </div>
            <div class="mb-3">
              <label for="mobile" class="form-label">Mobile</label>
              <input type="text" class="form-control" name="mobile" required />
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea type="text" class="form-control" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
          </form>
        </div>
        <div class="col-md-6">
        <h3 class="text-success">Contact Information</h3>
        <p><strong>Email:</strong> support@yourautomotivegarage.com</p>
        <p><strong>Phone:</strong> +91 89698 16579</p>
        <p><strong>Location:</strong> RAMGARH, JHARKHAND, INDIA</p>
        <p>Feel free to reach out with any questions, suggestions, or collaboration ideas. We’d love to hear from you!</p>
      </div>
      </div>
    </div>
  </section>

   <!-- Footer -->
   <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2025 E-Garage and Auto Parts Portal for Two-Wheeler Management. All Rights Reserved.</p>
  </footer>
</body>
</html>