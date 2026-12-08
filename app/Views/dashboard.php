<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Info boxes -->
<div class="row">
    <?php foreach ($stats as $s): ?>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-<?= esc($s['color']) ?> elevation-1"><i class="fas <?= esc($s['icon']) ?>"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text"><?= esc($s['label']) ?></span>
                    <span class="info-box-number"><?= esc($s['value']) ?></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row">
    <!-- Grafik nilai -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Grafik Nilai Mata Kuliah</h3></div>
            <div class="card-body">
                <canvas id="chartNilai" style="min-height:250px;height:250px;max-width:100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Jadwal -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Jadwal Kuliah</h3></div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr><th>Hari</th><th>Mata Kuliah</th><th>Jam</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jadwal as $j): ?>
                            <tr>
                                <td><?= esc($j['hari']) ?></td>
                                <td><?= esc($j['matkul']) ?></td>
                                <td><?= esc($j['jam']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/plugins/chart.js/Chart.min.js') ?>"></script>
<script>
    new Chart(document.getElementById('chartNilai'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Nilai',
                data: <?= json_encode($chartData) ?>,
                backgroundColor: 'rgba(60,141,188,0.8)'
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: { yAxes: [{ ticks: { beginAtZero: true, max: 100 } }] }
        }
    });
</script>
<?= $this->endSection() ?>