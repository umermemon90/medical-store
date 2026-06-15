<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Store | Sign Up</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<?php include 'include files/nav.php'; ?>

<section class="login-hero-section d-flex align-items-center" id="home">
  <div class="container ">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 text-center d-none d-lg-block">
        <img src="assets/images/hero-section.jpg" alt="Medical Store Hero Image" class="img-fluid hero-split-img">
      </div>

      <div class="col-lg-6 col-md-8 mx-auto">
        <div class="card login-card shadow border-0 mb-6 p-2 p-sm-4">
          <div class="text-center mb-1">
            <!-- <div class="login-icon-box mb-2">
              <i class="bi bi-person-plus"></i>
            </div> -->
            <h3 class="fw-bold text-dark-custom">Create Your Account</h3>
          </div>

          <form action="signup.php" method="POST">
            <div class="mb-2">
              <label class="form-label small fw-semibold">Full Name</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="bi bi-person"></i>
                </span>
                <input type="text" name="name" class="form-control bg-light border-start-0" placeholder="John Doe" required>
              </div>
            </div>

            <div class="mb-2">
              <label class="form-label small fw-semibold">Email Address</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="bi bi-envelope"></i>
                </span>
                <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="name@example.com" required>
              </div>
            </div>

            <div class="mb-2">
              <label class="form-label small fw-semibold">Password</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="bi bi-key"></i>
                </span>
                <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
              </div>
            </div>

            <div class="mb-2">
              <label class="form-label small fw-semibold">Confirm Password</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="bi bi-key-fill"></i>
                </span>
                <input type="password" name="confirm_password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
              </div>
            </div>

            <button type="submit" name="signup" class="btn btn-login-submit w-100 py-2.5 fw-semibold shadow-sm">
              Sign Up
            </button>

            <p class="text-center text-muted small mt-2 mb-0">
              Already have an account? <a href="login.php" class="signup-link fw-semibold text-decoration-none">Login here</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="footer-section pt-5 pb-3">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <h5 class="footer-title">About Us</h5>
        <p class="footer-text">
          We are committed to providing high-quality medicines and healthcare products at affordable prices. Your health is our priority.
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

<?php include 'config/dp.php'; ?>

<?php
if (isset($_POST['signup'])) {
$full_name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password === $confirm_password) {

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO sign_up (full_name, email, password) VALUES ('$full_name', '$email', '$hashed_password')";
    
    if (mysqli_query($conn, $sql)) {
       echo "
    <script>
        alert('Signup successful! You can now log in with your credentials.');
        window.location.href='login.php';
    </script>
    ";

        header('Location: login.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    echo "Passwords do not match.";

}
}

?>


