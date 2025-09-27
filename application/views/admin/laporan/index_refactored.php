<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-file-earmark-text-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Berkas</div>
                    <div class="h4 mb-0"><?php echo $berkas_stats['total']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Berkas Aktif</div>
                    <div class="h4 mb-0"><?php echo $berkas_stats['aktif']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-arrow-repeat fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Perpindahan</div>
                    <div class="h4 mb-0"><?php echo $tracking_stats['total_perpindahan']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pegawai</div>
                    <div class="h4 mb-0"><?php echo $user_stats['total_pegawai']; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Berkas by Status Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card report-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pie-chart me-2"></i>
                    Distribusi Berkas berdasarkan Status
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="berkasStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Berkas by Tahap Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card report-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-bar-chart me-2"></i>
                    Berkas berdasarkan Tahap Proses
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="berkasTahapChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Charts Row -->
<div class="row mb-4">
    <!-- Berkas by Jenis Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card report-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    Berkas berdasarkan Jenis Perkara
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="berkasJenisChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Statistics Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card report-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-week me-2"></i>
                    Statistik Bulanan (12 Bulan Terakhir)
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="monthlyStatsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Report Links -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card report-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>
                    Laporan Detail
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo site_url('admin/laporan/berkas_per_tahap'); ?>" class="text-decoration-none">
                            <div class="p-3 border rounded report-card">
                                <i class="bi bi-list-ol display-4 text-info mb-2"></i>
                                <div class="fw-medium">Berkas per Tahap</div>
                                <small class="text-muted">Detail distribusi berkas</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo site_url('admin/laporan/berkas_per_jenis'); ?>" class="text-decoration-none">
                            <div class="p-3 border rounded report-card">
                                <i class="bi bi-tags display-4 text-success mb-2"></i>
                                <div class="fw-medium">Berkas per Jenis</div>
                                <small class="text-muted">Kategorisasi perkara</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo site_url('admin/laporan/aktivitas_user'); ?>" class="text-decoration-none">
                            <div class="p-3 border rounded report-card">
                                <i class="bi bi-person-lines-fill display-4 text-warning mb-2"></i>
                                <div class="fw-medium">Aktivitas User</div>
                                <small class="text-muted">Performa pegawai</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo site_url('admin/laporan/timeline_berkas'); ?>" class="text-decoration-none">
                            <div class="p-3 border rounded report-card">
                                <i class="bi bi-timeline display-4 text-primary mb-2"></i>
                                <div class="fw-medium">Timeline Berkas</div>
                                <small class="text-muted">Jejak perpindahan</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-12">
        <div class="card report-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Aktivitas Terbaru
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_activities)): ?>
                    <?php foreach ($recent_activities as $activity): ?>
                        <div class="activity-item <?php echo $activity->nama_tahap === 'Arsip' ? 'success' : 'info'; ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="fw-medium">
                                        <?php echo $activity->nomor_perkara; ?>
                                    </div>
                                    <small class="text-muted">
                                        <?php echo $activity->nama_tahap; ?>
                                        <?php if ($activity->nama_penyerah): ?>
                                            <br>Dari: <?php echo $activity->nama_penyerah; ?> → Ke: <?php echo $activity->nama_penerima; ?>
                                        <?php else: ?>
                                            <br>Penerima: <?php echo $activity->nama_penerima; ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                                <small class="text-muted">
                                    <?php echo date('d/m/Y H:i', strtotime($activity->waktu_serah_terima)); ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-clock-history display-4 text-muted mb-3"></i>
                        <p class="text-muted">Belum ada aktivitas terbaru</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Berkas by Status Chart
    const berkasStatusCtx = document.getElementById('berkasStatusChart').getContext('2d');
    const berkasStatusChart = new Chart(berkasStatusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Selesai', 'Ditunda'],
            datasets: [{
                data: [
                    <?php echo $berkas_by_status['aktif']; ?>,
                    <?php echo $berkas_by_status['selesai']; ?>,
                    <?php echo $berkas_by_status['ditunda']; ?>
                ],
                backgroundColor: [
                    '#007bff',
                    '#28a745',
                    '#ffc107'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Berkas by Tahap Chart
    const berkasTahapCtx = document.getElementById('berkasTahapChart').getContext('2d');
    const berkasTahapChart = new Chart(berkasTahapCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($berkas_by_tahap)); ?>,
            datasets: [{
                label: 'Jumlah Berkas',
                data: <?php echo json_encode(array_values($berkas_by_tahap)); ?>,
                backgroundColor: '#007bff',
                borderColor: '#0056b3',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Berkas by Jenis Chart
    const berkasJenisCtx = document.getElementById('berkasJenisChart').getContext('2d');
    const berkasJenisChart = new Chart(berkasJenisCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($berkas_by_jenis)); ?>,
            datasets: [{
                label: 'Jumlah Berkas',
                data: <?php echo json_encode(array_values($berkas_by_jenis)); ?>,
                backgroundColor: '#28a745',
                borderColor: '#1e7e34',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Monthly Statistics Chart
    const monthlyStatsCtx = document.getElementById('monthlyStatsChart').getContext('2d');
    const monthlyStatsChart = new Chart(monthlyStatsCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_column($monthly_stats, 'month')); ?>,
            datasets: [{
                label: 'Berkas Baru',
                data: <?php echo json_encode(array_column($monthly_stats, 'berkas_baru')); ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4
            }, {
                label: 'Aktivitas',
                data: <?php echo json_encode(array_column($monthly_stats, 'aktivitas')); ?>,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>