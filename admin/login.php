<?php
require_once __DIR__ . '/../config.php';
// If user is already logged in, redirect
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $username_esc = mysqli_real_escape_string($conn, $username);
    // check if any users exist
    $res = mysqli_query($conn, 'SELECT COUNT(*) as cnt FROM users');
    $row = mysqli_fetch_assoc($res);
    $count = $row['cnt'] ?? 0;
    if ($count == 0 && $username === 'admin' && $password === 'admin123') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $hash_esc = mysqli_real_escape_string($conn, $hash);
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username_esc', '$hash_esc')");
        $_SESSION['user'] = array('username'=>$username);
        header('Location: dashboard.php');
        exit;
    } else {
        $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$username_esc' LIMIT 1");
        $user = mysqli_fetch_assoc($res);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = array('id'=>$user['id'], 'username'=>$user['username']);
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="container" style="max-width:480px; margin-top:40px;">
  <h2>Admin Login</h2>
  <?php if ($error): ?><p style="color:red;"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
  <form method="post">
    <div class="form-row"><label>Username</label><input type="text" name="username" required></div>
    <div class="form-row"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn" type="submit">Login</button>
  </form>
  <p style="margin-top:12px;"><strong>Default account</strong>: If there are no users yet, login with <code>admin / admin123</code> to create the first admin user.</p>
</div>
</body>
</html>
