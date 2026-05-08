<?php
// hanya admin yang boleh akses halaman ini
if ($_SESSION['level'] != 'admin') {
    echo '<div class="alert alert-danger">Akses ditolak! Hanya admin yang bisa mengakses halaman ini.</div>';
    return;
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';

// ===== INSERT =====
if ($aksi == 'simpan') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $level    = mysqli_real_escape_string($conn, $_POST['level']);
    mysqli_query($conn, "INSERT INTO users (username, password, level) VALUES ('$username', '$password', '$level')");
    header("Location: index.php?page=user&msg=tambah");
    exit;
}

// ===== UPDATE =====
if ($aksi == 'update') {
    $id       = (int)$_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $level    = mysqli_real_escape_string($conn, $_POST['level']);
    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        mysqli_query($conn, "UPDATE users SET username='$username', password='$password', level='$level' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE users SET username='$username', level='$level' WHERE id=$id");
    }
    header("Location: index.php?page=user&msg=edit");
    exit;
}

// ===== DELETE =====
if ($aksi == 'hapus') {
    $id = (int)$_GET['id'];
    if ($id != $_SESSION['id']) { // tidak bisa hapus diri sendiri
        mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    }
    header("Location: index.php?page=user&msg=hapus");
    exit;
}

// ===== FORM TAMBAH =====
if ($aksi == 'tambah'): ?>

<div class="card">
    <h3>&#128100; Tambah User Baru</h3>
    <form method="POST" action="index.php?page=user&aksi=simpan">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required placeholder="Masukkan username">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Masukkan password">
        </div>
        <div class="form-group">
            <label>Level</label>
            <select name="level">
                <option value="admin">Admin</option>
                <option value="user" selected>User</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php?page=user" class="btn btn-warning">Batal</a>
    </form>
</div>

<?php
// ===== FORM EDIT =====
elseif ($aksi == 'edit'):
    $id   = (int)$_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
?>

<div class="card">
    <h3>&#9998; Edit User</h3>
    <form method="POST" action="index.php?page=user&aksi=update">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" required>
        </div>
        <div class="form-group">
            <label>Password Baru <small style="color:#aaa;">(kosongkan jika tidak diubah)</small></label>
            <input type="password" name="password" placeholder="Password baru...">
        </div>
        <div class="form-group">
            <label>Level</label>
            <select name="level">
                <option value="admin"  <?= $data['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user"   <?= $data['level'] == 'user'  ? 'selected' : '' ?>>User</option>
            </select>
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php?page=user" class="btn" style="background:#eee; color:#555;">Batal</a>
    </form>
</div>

<?php
// ===== DETAIL =====
elseif ($aksi == 'detail'):
    $id   = (int)$_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
?>

<div class="card">
    <h3>&#128065; Detail User</h3>
    <div class="detail-box">
        <div class="row"><span class="lbl">ID</span><span class="val"><?= $data['id'] ?></span></div>
        <div class="row"><span class="lbl">Username</span><span class="val"><?= htmlspecialchars($data['username']) ?></span></div>
        <div class="row"><span class="lbl">Level</span>
            <span class="val"><span class="badge <?= $data['level'] == 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= $data['level'] ?></span></span>
        </div>
    </div>
    <div style="margin-top:14px;">
        <a href="index.php?page=user&aksi=edit&id=<?= $data['id'] ?>" class="btn btn-warning">Edit</a>
        <a href="index.php?page=user" class="btn" style="background:#eee;color:#555;">Kembali</a>
    </div>
</div>

<?php
// ===== LIST / DAFTAR USER =====
else:
    $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php
        $msgs = ['tambah'=>'User berhasil ditambahkan!','edit'=>'User berhasil diupdate!','hapus'=>'User berhasil dihapus!'];
        echo $msgs[$_GET['msg']] ?? 'Berhasil!';
        ?>
    </div>
<?php endif; ?>

<div class="card">
    <h3>&#128100; Manajemen User
        <a href="index.php?page=user&aksi=tambah" class="btn btn-primary btn-sm" style="float:right;">+ Tambah User</a>
    </h3>
    <table>
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Username</th>
                <th width="100">Level</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($u = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><span class="badge <?= $u['level'] == 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= $u['level'] ?></span></td>
                <td>
                    <a href="index.php?page=user&aksi=detail&id=<?= $u['id'] ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="index.php?page=user&aksi=edit&id=<?= $u['id'] ?>"   class="btn btn-warning btn-sm">Edit</a>
                    <?php if ($u['id'] != $_SESSION['id']): ?>
                    <a href="index.php?page=user&aksi=hapus&id=<?= $u['id'] ?>"  class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php endif; ?>
