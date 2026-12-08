<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Kartu profil -->
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle" src="<?= base_url($user['foto']) ?>" alt="Foto profil">
                </div>
                <h3 class="profile-username text-center"><?= esc($user['nama']) ?></h3>
                <p class="text-muted text-center">Mahasiswa <?= esc($user['prodi']) ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item"><b>NIM</b> <span class="float-right"><?= esc($user['nim']) ?></span></li>
                    <li class="list-group-item"><b>Kelas</b> <span class="float-right"><?= esc($user['kelas']) ?></span></li>
                    <li class="list-group-item"><b>Semester</b> <span class="float-right"><?= esc($user['semester']) ?></span></li>
                </ul>
            </div>
        </div>

        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Keahlian</h3></div>
            <div class="card-body">
                <?php foreach ($user['skills'] as $skill): ?>
                    <span class="badge badge-info p-2 mb-1"><?= esc($skill) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Detail biodata -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Biodata Mahasiswa</h3></div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <tbody>
                        <tr><th style="width:35%">Nama Lengkap</th><td><?= esc($user['nama']) ?></td></tr>
                        <tr><th>NIM</th><td><?= esc($user['nim']) ?></td></tr>
                        <tr><th>Program Studi</th><td><?= esc($user['prodi']) ?></td></tr>
                        <tr><th>Kampus</th><td><?= esc($user['kampus']) ?></td></tr>
                        <tr><th>Angkatan</th><td><?= esc($user['angkatan']) ?></td></tr>
                        <tr><th>Email</th><td><?= esc($user['email']) ?></td></tr>
                        <tr><th>No. Telepon</th><td><?= esc($user['telepon']) ?></td></tr>
                        <tr><th>Alamat</th><td><?= esc($user['alamat']) ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>