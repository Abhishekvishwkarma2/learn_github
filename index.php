<?php
  include_once('include/topbar.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include_once('include/topbar.php');?>
  <style>
    .top-bar {
      background: #f8f9fa;
      padding: 4px 0;
      font-size: 14px;
    }
    .top-bar a {
      color: #000;
      text-decoration: none;
      margin-left: 15px;
    }
    .main-navbar .navbar-nav .nav-link {
      color: #000;
      font-weight: 500;
      margin-left: 20px;
    }
    .main-navbar .navbar-nav .nav-link:hover {
      color: #007bff;
    }
    .navbar-brand img {
      height: 40px;
    }
     .hero-carousel .carousel-item {
      height: 100vh;
      min-height: 500px;
      background-size: cover;
      background-position: center;
      position: relative;
    }

    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 115, 230, 0.6); /* blue overlay */
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      padding: 0 20px;
    }

    .hero-overlay h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .hero-overlay p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .hero-overlay .btn {
      margin: 5px;
    }
    section .col-md-3:hover {
  transform: translateY(-5px);
  transition: 0.3s;
}

  </style>
</head>
<body>
<!-- Main Navbar -->
<?php include_once('include/navbar.php');?>
<!-- Carousel -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000">
  <div class="carousel-inner">
    <div class="carousel-item active" style="background-image: url('https://files.tryflowdrive.com/623/file-d33d1ad3-5406-442a-940a-adee8a869ff3_slider-1.avif');">
      <div class="hero-overlay">
        <div>
          <h1>Transform Your Projects with Advanced BIM Services</h1>
          <p>Leading worldwide BIM & VDC service provider for the AEC industry.</p>
          <a href="#" class="btn btn-light btn-lg">Contact Us</a>
          <a href="#" class="btn btn-outline-light btn-lg">Schedule a Call</a>
        </div>
      </div>
    </div>
    <div class="carousel-item" style="background-image: url('https://cdn.prod.website-files.com/625d3d5eb58c49ef730ac32b/68a44ab0d9bad9ab6f647a57_Group%201%20(7).jpg');">
      <div class="hero-overlay">
        <div>
          <h1>Innovative Virtual Designs for the Future</h1>
          <p>Engineering modern solutions for global projects.</p>
          <a href="#" class="btn btn-light btn-lg">Contact Us</a>
          <a href="#" class="btn btn-outline-light btn-lg">Schedule a Call</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Carousel Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<section class="py-5 bg-light">
  <div class="container text-center">
    <div class="row g-4">
      <!-- Projects Completed -->
      <div class="col-6 col-md-3">
        <img src="https://cdn.prod.website-files.com/625d3d5eb58c49ef730ac32b/6266694c8e039c0b01551ef8_project-complet13%201.svg" alt="Projects" class="mb-2" style="height:50px;">
        <h3 class="fw-bold">1100+</h3>
        <p class="mb-0">Projects Completed</p>
      </div>

      <!-- Architects and Engineers -->
      <div class="col-6 col-md-3">
        <img src="https://cdn.prod.website-files.com/625d3d5eb58c49ef730ac32b/6266694b732d38144b31d57f_project-complet13%201%20(1).svg" alt="Engineers" class="mb-2" style="height:50px;">
        <h3 class="fw-bold">270+</h3>
        <p class="mb-0">Architects and Engineers</p>
      </div>

      <!-- Clients Worldwide -->
      <div class="col-6 col-md-3">
        <img src="https://cdn.prod.website-files.com/625d3d5eb58c49ef730ac32b/6266694b8d38bc2b42653156_project-complet13%201%20(2).svg" alt="Clients" class="mb-2" style="height:50px;">
        <h3 class="fw-bold">350+</h3>
        <p class="mb-0">Clients Worldwide</p>
      </div>

      <!-- Countries -->
      <div class="col-6 col-md-3">
        <img src="https://cdn.prod.website-files.com/625d3d5eb58c49ef730ac32b/6266694b8d38bc2b42653156_project-complet13%201%20(2).svg" alt="Countries" class="mb-2" style="height:50px;">
        <h3 class="fw-bold">15+</h3>
        <p class="mb-0">Countries</p>
      </div>
    </div>
  </div>
</section>


<?php include_once('include/footer.php');?>
<?php include_once('include/script.php');?>
</body>
</html>
