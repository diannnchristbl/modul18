<?php
$aksi    = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';
$isAdmin = ($_SESSION['level'] == 'admin');

// ===== INSERT =====
if ($aksi == 'simpan' && $isAdmin) {
    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $author  = mysqli_real_escape_string($conn, $_SESSION['username']);
    $date    = date('Y-m-d H:i:s');
    $image   = '';

    // upload gambar ke folder modul17
    $upload_dir = "../../file_image/modul17/upload/";
    if (!empty($_FILES['image']['name'])) {
        $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);
        $image = $filename;
    }

    mysqli_query($conn, "INSERT INTO news (title, content, author, image, date) VALUES ('$title','$content','$author','$image','$date')");
    header("Location: index.php?page=berita&msg=tambah");
    exit;
}

// ===== UPDATE =====
if ($aksi == 'update' && $isAdmin) {
    $id      = (int)$_POST['id'];
    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $old     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM news WHERE id=$id"));
    $image   = $old['image'];

    $upload_dir = "../../file_image/modul17/upload/";
    if (!empty($_FILES['image']['name'])) {
        if ($image && file_exists($upload_dir . $image)) unlink($upload_dir . $image);
        $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);
        $image = $filename;
    }

    mysqli_query($conn, "UPDATE news SET title='$title', content='$content', image='$image' WHERE id=$id");
    header("Location: index.php?page=berita&msg=edit");
    exit;
}

// ===== DELETE =====
if ($aksi == 'hapus' && $isAdmin) {
    $id  = (int)$_GET['id'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM news WHERE id=$id"));
    $upload_dir = "../../file_image/modul17/upload/";
    if ($row['image'] && file_exists($upload_dir . $row['image'])) unlink($upload_dir . $row['image']);
    mysqli_query($conn, "DELETE FROM news WHERE id=$id");
    header("Location: index.php?page=berita&msg=hapus");
    exit;
}

// ===== FORM TAMBAH =====
if ($aksi == 'tambah' && $isAdmin): ?>

<div class="card">
    <h3>&#128240; Tambah Berita</h3>
    <form method="POST" action="index.php?page=berita&aksi=simpan" enctype="multipart/form-data">
        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" required placeholder="Judul berita...">
        </div>
        <div class="form-group">
            <label>Konten</label>
            <textarea name="content" required placeholder="Isi berita..."></textarea>
        </div>
        <div class="form-group">
            <label>Gambar <small style="color:#aaa;">(opsional)</small></label>
            <input type="file" name="image" accept="image/*" style="padding:6px 0;">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php?page=berita" class="btn btn-warning">Batal</a>
    </form>
</div>

<?php
// ===== FORM EDIT =====
elseif ($aksi == 'edit' && $isAdmin):
    $id   = (int)$_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM news WHERE id=$id"));
?>

<div class="card">
    <h3>&#9998; Edit Berita</h3>
    <form method="POST" action="index.php?page=berita&aksi=update" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" value="<?= htmlspecialchars($data['title']) ?>" required>
        </div>
        <div class="form-group">
            <label>Konten</label>
            <textarea name="content"><?= htmlspecialchars($data['content']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Gambar Baru <small style="color:#aaa;">(kosongkan jika tidak diubah)</small></label>
            <?php if ($data['image']): ?>
                <div style="margin-bottom:8px;">
                    <img src="/file_image/modul17/upload/<?= $data['image'] ?>" style="max-height:80px; border-radius:6px;">
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" style="padding:6px 0;">
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php?page=berita" class="btn" style="background:#eee;color:#555;">Batal</a>
    </form>
</div>

<?php
// ===== DETAIL =====
elseif ($aksi == 'detail'):
    $id   = (int)$_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM news WHERE id=$id"));
?>

<div class="card">
    <h3>&#128065; Detail Berita</h3>
    <?php if ($data['image']): ?>
        <img src="/file_image/modul17/upload/<?= $data['image'] ?>" style="max-width:100%; max-height:220px; border-radius:8px; margin-bottom:14px; object-fit:cover;">
    <?php endif; ?>
    <div class="detail-box">
        <div class="row"><span class="lbl">Judul</span><span class="val"><strong><?= htmlspecialchars($data['title']) ?></strong></span></div>
        <div class="row"><span class="lbl">Penulis</span><span class="val"><?= htmlspecialchars($data['author']) ?></span></div>
        <div class="row"><span class="lbl">Tanggal</span><span class="val"><?= $data['date'] ?></span></div>
        <div class="row"><span class="lbl">Konten</span><span class="val" style="line-height:1.6;"><?= nl2br(htmlspecialchars($data['content'])) ?></span></div>
    </div>
    <div style="margin-top:14px;">
        <?php if ($isAdmin): ?>
        <a href="index.php?page=berita&aksi=edit&id=<?= $data['id'] ?>" class="btn btn-warning">Edit</a>
        <?php endif; ?>
        <a href="index.php?page=berita" class="btn" style="background:#eee;color:#555;">Kembali</a>
    </div>
</div>

<?php
// ===== LIST BERITA =====
else:
    $berita = mysqli_query($conn, "SELECT * FROM news ORDER BY date DESC");
?>

<?php if (isset($_GET['msg']) && $isAdmin): ?>
    <div class="alert alert-success">
        <?php
        $msgs = ['tambah'=>'Berita berhasil ditambahkan!','edit'=>'Berita berhasil diupdate!','hapus'=>'Berita berhasil dihapus!'];
        echo $msgs[$_GET['msg']] ?? 'Berhasil!';
        ?>
    </div>
<?php endif; ?>

<div class="card">
    <h3>&#128240; Daftar Berita
        <?php if ($isAdmin): ?>
        <a href="index.php?page=berita&aksi=tambah" class="btn btn-primary btn-sm" style="float:right;">+ Tambah Berita</a>
        <?php endif; ?>
    </h3>
    <table>
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Judul</th>
                <th width="110">Penulis</th>
                <th width="140">Tanggal</th>
                <th width="<?= $isAdmin ? '190' : '90' ?>">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($b = mysqli_fetch_assoc($berita)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td style="font-size:12px; color:#888;"><?= $b['date'] ?></td>
                <td>
                    <a href="index.php?page=berita&aksi=detail&id=<?= $b['id'] ?>" class="btn btn-info btn-sm">Detail</a>
                    <?php if ($isAdmin): ?>
                    <a href="index.php?page=berita&aksi=edit&id=<?= $b['id'] ?>"   class="btn btn-warning btn-sm">Edit</a>
                    <a href="index.php?page=berita&aksi=hapus&id=<?= $b['id'] ?>"  class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus berita ini?')">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php endif; ?>
