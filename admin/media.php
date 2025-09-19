<?php
require_once __DIR__ . '/../functions.php';
require_login();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['file'])) {
    $result = upload_file($_FILES['file']);
    if ($result) {
        $message = 'Uploaded: ' . htmlspecialchars($result);
    } else {
        $message = 'Upload failed.';
    }
}
$res = mysqli_query($conn, 'SELECT * FROM media ORDER BY uploaded_at DESC');
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Media</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="container">
  <h1>Media</h1>
  <div class="admin-nav"><a class="btn" href="dashboard.php">Back</a></div>
  <?php if ($message): ?><p><?php echo $message; ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <div class="form-row"><input type="file" name="file" required></div>
    <button class="btn" type="submit">Upload</button>
  </form>
  <h3>Uploaded files</h3>
  <table>
    <tr><th>Preview</th><th>Filename</th><th>Uploaded</th></tr>
    <?php while ($m = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><img src="<?php echo UPLOAD_URL . $m['filename']; ?>" alt="" style="max-height:60px;"></td>
      <td><?php echo htmlspecialchars($m['original_name']); ?></td>
      <td><?php echo $m['uploaded_at']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
