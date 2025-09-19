<?php
require_once __DIR__ . '/../functions.php';
require_login();
$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$title = $slug = $excerpt = $content = '';
if ($id) {
    $res = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
    $post = mysqli_fetch_assoc($res);
    if ($post) {
        $title = $post['title'];
        $slug = $post['slug'];
        $excerpt = $post['excerpt'];
        $content = $post['content'];
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $excerpt = $_POST['excerpt'] ?? '';
    $content = $_POST['content'] ?? '';
    if (empty($slug)) $slug = slugify($title);
    $title_esc = mysqli_real_escape_string($conn, $title);
    $slug_esc = mysqli_real_escape_string($conn, $slug);
    $excerpt_esc = mysqli_real_escape_string($conn, $excerpt);
    $content_esc = mysqli_real_escape_string($conn, $content);
    if ($id) {
        mysqli_query($conn, "UPDATE posts SET title='$title_esc', slug='$slug_esc', excerpt='$excerpt_esc', content='$content_esc', updated_at = NOW() WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO posts (title, slug, excerpt, content) VALUES ('$title_esc', '$slug_esc', '$excerpt_esc', '$content_esc')");
        $id = mysqli_insert_id($conn);
    }
    header('Location: posts.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo $id ? 'Edit' : 'Add'; ?> Post</title>
  <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
  <script>tinymce.init({selector:'textarea#content',height:300,plugins:'link image code lists',toolbar:'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code'});</script>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="container">
  <h1><?php echo $id ? 'Edit' : 'Add'; ?> Post</h1>
  <div class="admin-nav"><a class="btn" href="posts.php">Back</a></div>
  <form method="post">
    <div class="form-row"><label>Title</label><input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required></div>
    <div class="form-row"><label>Slug</label><input type="text" name="slug" value="<?php echo htmlspecialchars($slug); ?>"></div>
    <div class="form-row"><label>Excerpt</label><textarea name="excerpt"><?php echo htmlspecialchars($excerpt); ?></textarea></div>
    <div class="form-row"><label>Content</label><textarea id="content" name="content"><?php echo htmlspecialchars($content); ?></textarea></div>
    <button class="btn" type="submit">Save</button>
  </form>
</div>
</body>
</html>
