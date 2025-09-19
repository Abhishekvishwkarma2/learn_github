<?php
require_once __DIR__ . '/../config.php';
require_login();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="container">
  <h1>Admin Dashboard</h1>
  <div class="admin-nav">
    <a class="btn" href="pages.php">Pages</a>
    <a class="btn" href="posts.php">Posts</a>
    <a class="btn" href="media.php">Media</a>
    <a class="btn" href="logout.php" style="background:#b71c1c;">Logout</a>
  </div>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>. Use the links above to manage site content.</p>
</div>
</body>
</html>
