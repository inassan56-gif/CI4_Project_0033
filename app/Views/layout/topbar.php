<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Tombol toggle sidebar (juga untuk layar HP) -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('/') ?>" class="nav-link">Home</a>
        </li>
    </ul>

    <!-- Profil user -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <img src="<?= base_url($user['foto']) ?>" class="img-circle elevation-1" alt="User" style="width:28px;height:28px;object-fit:cover;">
                <span class="d-none d-md-inline ml-1"><?= esc($user['nama']) ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <span class="dropdown-item-text">
                    <strong><?= esc($user['nama']) ?></strong><br>
                    <small class="text-muted">NIM <?= esc($user['nim']) ?></small>
                </span>
                <div class="dropdown-divider"></div>
                <a href="<?= base_url('profil') ?>" class="dropdown-item"><i class="fas fa-user mr-2"></i> Profil Saya</a>
            </div>
        </li>
    </ul>
</nav>