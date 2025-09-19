<?php
  include_once('include/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include_once('include/topbar.php');?>
  <style>
    .card {
  border-radius: 10px;
  overflow: hidden;
}
.card img {
  border-bottom: 1px solid #eee;
}

  </style>
</head>
<body>
<!-- Main Navbar -->
<?php include_once('include/navbar.php');?>
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 text-center">Latest Blogs</h2>
    <div class="row g-4">
      
      <!-- Blog Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="images/blog1.jpg" class="card-img-top" alt="Blog 1">
          <div class="card-body">
            <h5 class="card-title">Immersive Outsourcing: The Future of VR in CAD and BIM</h5>
            <p class="card-text small text-muted">In our previous blog, we explored the fundamental concepts of immersive outsourcing...</p>
            <p class="small mb-2"><i class="far fa-calendar-alt me-1"></i> September 9, 2025</p>
            <a href="#" class="btn btn-sm btn-primary">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Card 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="images/blog2.jpg" class="card-img-top" alt="Blog 2">
          <div class="card-body">
            <h5 class="card-title">BIM Outsourcing: Benefits & Challenges Explained</h5>
            <p class="card-text small text-muted">Discover why companies are turning to BIM outsourcing for better efficiency and cost savings...</p>
            <p class="small mb-2"><i class="far fa-calendar-alt me-1"></i> September 5, 2025</p>
            <a href="#" class="btn btn-sm btn-primary">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Card 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="images/blog3.jpg" class="card-img-top" alt="Blog 3">
          <div class="card-body">
            <h5 class="card-title">Top 5 BIM Trends Transforming Architecture in 2025</h5>
            <p class="card-text small text-muted">Learn about the latest BIM trends that are revolutionizing the construction industry in 2025...</p>
            <p class="small mb-2"><i class="far fa-calendar-alt me-1"></i> August 30, 2025</p>
            <a href="#" class="btn btn-sm btn-primary">Read More</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
</div>
<?php include_once('include/footer.php');?>
<?php include_once('include/script.php');?>
</body>
</html>
