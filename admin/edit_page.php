<?php
require_once __DIR__ . '/../functions.php';
require_login();
$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$title = $slug = $content = '';
if ($id) {
    $res = mysqli_query($conn, "SELECT * FROM pages WHERE id=$id");
    $page = mysqli_fetch_assoc($res);
    if ($page) {
        $title = $page['title'];
        $slug = $page['slug'];
        $content = $page['content'];
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $content = $_POST['content'] ?? '';
    if (empty($slug)) $slug = slugify($title);
    $title_esc = mysqli_real_escape_string($conn, $title);
    $slug_esc = mysqli_real_escape_string($conn, $slug);
    $content_esc = mysqli_real_escape_string($conn, $content);
    if ($id) {
        mysqli_query($conn, "UPDATE pages SET title='$title_esc', slug='$slug_esc', content='$content_esc', updated_at = NOW() WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO pages (title, slug, content) VALUES ('$title_esc', '$slug_esc', '$content_esc')");
        $id = mysqli_insert_id($conn);
    }
    header('Location: pages.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo $id ? 'Edit' : 'Add'; ?> Page</title>
  <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
  <script>tinymce.init({selector:'textarea#content',height:300,plugins:'link image code lists',toolbar:'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code'});</script>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="container">
  <h1><?php echo $id ? 'Edit' : 'Add'; ?> Page</h1>
  <div class="admin-nav"><a class="btn" href="pages.php">Back</a></div>
  <form method="post">
    <div class="form-row"><label>Title</label><input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required></div>
    <div class="form-row"><label>Slug (url-friendly)</label><input type="text" name="slug" value="<?php echo htmlspecialchars($slug); ?>"></div>
    <div class="form-row"><label>Content</label><textarea id="content" name="content"><?php echo htmlspecialchars($content); ?></textarea></div>
    <button class="btn" type="submit">Save</button>
  </form>
</div>
</body>
</html>
