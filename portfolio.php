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
  </style>
</head>
<body>
<!-- Main Navbar -->
<?php include_once('include/navbar.php');?>
<h2>Home</h2>
<?php include_once('include/footer.php');?>
<?php include_once('include/script.php');?>
</body>
</html>
