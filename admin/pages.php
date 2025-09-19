<?php
require_once __DIR__ . '/../functions.php';
require_login();
if (!empty($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM pages WHERE id=$id");
    header('Location: pages.php');
    exit;
}
$res = mysqli_query($conn, 'SELECT * FROM pages ORDER BY created_at DESC');
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Manage Pages</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="container">
  <h1>Pages</h1>
  <div class="admin-nav"><a class="btn" href="dashboard.php">Back</a> <a class="btn" href="edit_page.php">Add New Page</a></div>
  <table>
    <tr><th>Title</th><th>Slug</th><th>Actions</th></tr>
    <?php while ($p = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><?php echo htmlspecialchars($p['title']); ?></td>
      <td><?php echo htmlspecialchars($p['slug']); ?></td>
      <td>
        <a class="btn" href="edit_page.php?id=<?php echo $p['id']; ?>">Edit</a>
        <a class="btn btn-danger" href="pages.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Delete this page?');">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
