<?php
session_start();

// kalau belum login, lempar ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

$page    = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$level   = $_SESSION['level'];

// halaman yang boleh diakses admin
$allowed_admin = ['dashboard', 'user', 'berita'];

// halaman yang boleh diakses user biasa (hanya lihat)
$allowed_user  = ['dashboard', 'berita'];

if ($level == 'admin') {
    if (!in_array($page, $allowed_admin)) $page = 'dashboard';
} else {
    if (!in_array($page, $allowed_user)) $page = 'dashboard';
}
?>
<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<div class="main">
    <div class="content">
        <?php include "pages/$page.php"; ?>
    </div>
    <?php include 'templates/footer.php'; ?>
</div>
