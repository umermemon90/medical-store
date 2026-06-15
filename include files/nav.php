<style>
  
  .navbar {
    background-color: #ffffff !important;
    box-shadow: 0 4px 25px rgba(10, 133, 133, 0.06);
    border-bottom: 1px solid rgba(10, 133, 133, 0.08);
  }

  .navbar-brand img {
    height: 3.5rem;
    width: auto;
    object-fit: contain;
  }

  .navbar-nav .nav-link {
    color: var(--text-muted) !important;
    font-weight: 500;
    font-size: 0.95rem;
    padding: 8px 16px !important;
    border-radius: 8px;
    transition: all 0.25s ease;
  }

  .navbar-nav .nav-link i {
    color: var(--medical-dark);
  }

  .navbar-nav .nav-link:hover,
  .navbar-nav .nav-link.active {
    color: var(--medical-primary) !important;
    background-color: rgba(10, 133, 133, 0.05);
  }

  
  .btn-custom-login,
  .btn-custom-signup {
    font-weight: 500;
    border-radius: 30px;
    padding: 8px 24px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
  }

  .btn-custom-login {
    border: 1.5px solid var(--medical-dark);
    color: var(--medical-dark);
  }

  .btn-custom-login:hover {
    background-color: var(--medical-dark);
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(13, 92, 117, 0.2);
  }

  .btn-custom-signup {
    background-color: var(--medical-dark);
    border: 1.5px solid var(--medical-dark);
    color: #ffffff;
  }

  .btn-custom-signup:hover {
    background-color: var(--medical-primary);
    border-color: var(--medical-primary);
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(10, 133, 133, 0.2);
  }
</style>

<nav class="navbar navbar-expand-lg navbar-light fixed-top py-2">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="assets/images/medicalls.png" alt="Medical Store Logo">
    </a>

    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item">
          <a class="nav-link" href="index.php">
            <i class="bi bi-house-door d-block d-lg-inline mb-1 mb-lg-0 me-lg-1"></i> Home
          </a>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link" href="#about">
            <i class="bi bi-info-circle d-block d-lg-inline mb-1 mb-lg-0 me-lg-1"></i> About
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#services">
            <i class="bi bi-capsule d-block d-lg-inline mb-1 mb-lg-0 me-lg-1"></i> Services
          </a>
        </li> -->
      </ul>

      <div class="nav-buttons d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
        <a class="btn btn-custom-login" href="login.php">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
        <a class="btn btn-custom-signup" href="signup.php">
          <i class="bi bi-person-plus"></i> Sign Up
        </a>
         <a class="btn btn-custom-signup" href="logout.php">
          <i class="bi bi-box-arrow-left"></i> Logout
        </a>
      </div>
    </div>
  </div>
</nav>

