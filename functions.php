<?php
// functions.php - procedural helper functions
require_once __DIR__ . '/config.php';

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) return 'n-a';
    return $text;
}

function get_page_by_slug($slug) {
    global $conn;
    $slug = mysqli_real_escape_string($conn, $slug);
    $res = mysqli_query($conn, "SELECT * FROM pages WHERE slug='$slug' LIMIT 1");
    return mysqli_fetch_assoc($res);
}

function get_post_by_slug($slug) {
    global $conn;
    $slug = mysqli_real_escape_string($conn, $slug);
    $res = mysqli_query($conn, "SELECT * FROM posts WHERE slug='$slug' LIMIT 1");
    return mysqli_fetch_assoc($res);
}

function get_all_pages() {
    global $conn;
    $res = mysqli_query($conn, "SELECT * FROM pages ORDER BY created_at DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    return $rows;
}

function get_recent_posts($limit = 5) {
    global $conn;
    $limit = (int)$limit;
    $res = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC LIMIT $limit");
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    return $rows;
}

function upload_file($file) {
    global $conn;
    if (empty($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $ext;
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $destination = UPLOAD_DIR . $filename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $orig = mysqli_real_escape_string($conn, $file['name']);
        $filename_db = mysqli_real_escape_string($conn, $filename);
        mysqli_query($conn, "INSERT INTO media (filename, original_name) VALUES ('$filename_db', '$orig')");
        return $filename;
    }
    return false;
}
?>