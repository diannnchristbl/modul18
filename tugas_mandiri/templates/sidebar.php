<div class="sidebar">
    <div class="sidebar-header">
        <h2>&#9881; Admin Panel</h2>
        <p>Halo, <?= htmlspecialchars($_SESSION['username']) ?> 
           <span class="badge <?= $_SESSION['level'] == 'admin' ? 'badge-admin' : 'badge-user' ?>">
               <?= $_SESSION['level'] ?>
           </span>
        </p>
    </div>

    <div class="sidebar-section">Menu</div>

    <a href="index.php?page=dashboard" class="<?= ($page == 'dashboard') ? 'active' : '' ?>">
        &#128200; Dashboard
    </a>

    <?php if ($_SESSION['level'] == 'admin'): ?>
    <a href="index.php?page=user" class="<?= ($page == 'user') ? 'active' : '' ?>">
        &#128100; Manajemen User
    </a>
    <?php endif; ?>

    <a href="index.php?page=berita" class="<?= ($page == 'berita') ? 'active' : '' ?>">
        &#128240; Berita
    </a>

    <hr>
    <a href="logout.php" class="logout">&#128682; Logout</a>
</div>
