<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Store | Home</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>

  
  <?php include 'include files/nav.php'; ?>
  <section class="hero-section d-flex align-items-center pt-5 mt-5" id="home">
    <div class="container py-4 py-lg-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-6 text-center text-lg-start hero-text">
          <h1 class="display-5 fw-bold mb-3">
            Welcome to Our <span class="text-primary-custom">Medical Store</span>
          </h1>
          <p class="text-muted leading-relaxed mb-4">
            We provide quality medicines and healthcare products at affordable prices.
            Your health is always our top priority.
          </p>
          <div class="d-flex justify-content-center justify-content-lg-start gap-3">
            <a href="#" class="btn btn-shop px-4 py-2.5 shadow-sm">Shop Now</a>
            <a href="#" class="btn btn-more px-4 py-2.5">Learn More</a>
          </div>
        </div>

        <div class="col-lg-6 text-center">
          <img src="assets/images/hero-section.jpg" alt="Hero Image" class="img-fluid hero-img">
        </div>
      </div>
    </div>
  </section>

  
  <?php include 'include files/hero.php'; ?>

  
  <footer class="footer-section pt-5 pb-3">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <h5 class="footer-title">About Us</h5>
          <p class="footer-text">
            We are committed to providing high-quality medicines and healthcare products at affordable prices. Your
            health is our priority.
          </p>
        </div>

        <div class="col-lg-2 col-md-6">
          <h5 class="footer-title">Quick Links</h5>
          <ul class="footer-links list-unstyled">
            <li><a href="#home">Home</a></li>
            <li><a href="#">Products</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h5 class="footer-title">Support</h5>
          <ul class="footer-links list-unstyled">
            <li><a href="#">FAQs</a></li>
            <li><a href="#">Shipping</a></li>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h5 class="footer-title">Contact</h5>
          <p class="footer-text">
            Karachi, Pakistan<br>
            +92 300 1234567<br>
            info@medicalstore.com
          </p>
        </div>
      </div>

      <hr class="footer-line my-4">

      <div class="text-center footer-bottom">
        © 2026 Medical Store. All Rights Reserved.
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

