<footer class="main-footer">
    <strong>Copyright &copy; <?= date('Y') ?> <a href="<?= base_url('profil') ?>"><?= esc($user['nama']) ?></a>.</strong>
    NIM <?= esc($user['nim']) ?> &mdash; Dibuat dengan CodeIgniter 4 &amp; AdminLTE.
    <div class="float-right d-none d-sm-inline-block">
        <b>CI</b> <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?>
    </div>
</footer>

<!-- Script: jQuery, Bootstrap 4 bundle, AdminLTE -->
<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/dist/js/adminlte.min.js') ?>"></script>