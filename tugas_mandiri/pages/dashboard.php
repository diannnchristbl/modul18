<?php
// ambil jumlah data untuk statistik (admin saja)
if ($_SESSION['level'] == 'admin') {
    $jml_user   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
    $jml_berita = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM news"))[0];
}
?>

<?php if ($_SESSION['level'] == 'admin'): ?>

<!-- Dashboard Admin -->
<div class="stats">
    <div class="stat-card green">
        <div class="num"><?= $jml_user ?></div>
        <div class="lbl">&#128100; Total User</div>
    </div>
    <div class="stat-card blue">
        <div class="num"><?= $jml_berita ?></div>
        <div class="lbl">&#128240; Total Berita</div>
    </div>
</div>

<div class="card">
    <h3>&#128200; Selamat Datang, Admin!</h3>
    <p style="color:#666; font-size:14px;">
        Kamu login sebagai <strong>Administrator</strong>. Kamu bisa mengelola data user dan berita melalui menu di sidebar.
    </p>
    <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
        <a href="index.php?page=user"   class="btn btn-primary">&#128100; Kelola User</a>
        <a href="index.php?page=berita" class="btn btn-info">&#128240; Kelola Berita</a>
    </div>
</div>

<?php else: ?>

<!-- Dashboard User Biasa -->
<div class="card">
    <h3>&#128075; Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</h3>
    <p style="color:#666; font-size:14px; line-height:1.7;">
        Kamu login sebagai <strong>User</strong>. Kamu hanya bisa melihat daftar berita.
        Untuk mengelola data, silakan hubungi administrator.
    </p>
    <div style="margin-top:14px;">
        <a href="index.php?page=berita" class="btn btn-info">&#128240; Lihat Berita</a>
    </div>
</div>

<?php endif; ?>
