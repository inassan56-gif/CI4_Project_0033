<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand -->
    <a href="<?= base_url('/') ?>" class="brand-link">
        <img src="<?= base_url('assets/dist/img/AdminLTELogo.png') ?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
        <span class="brand-text font-weight-light">CI4 Project</span>
    </a>

    <div class="sidebar">
        <!-- Panel user -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url($user['foto']) ?>" class="img-circle elevation-2" alt="User">
            </div>
            <div class="info">
                <a href="<?= base_url('profil') ?>" class="d-block"><?= esc($user['nama']) ?></a>
            </div>
        </div>

        <!-- Menu navigasi -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">MENU UTAMA</li>
                <li class="nav-item">
                    <a href="<?= base_url('/') ?>" class="nav-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('profil') ?>" class="nav-link <?= ($active ?? '') === 'profil' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>