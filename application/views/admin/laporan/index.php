<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SIPOS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            margin: 2px 0;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .report-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .report-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .activity-item {
            border-left: 4px solid #007bff;
            padding-left: 15px;
            margin-bottom: 15px;
        }

        .activity-item.success {
            border-left-color: #28a745;
        }

        .activity-item.warning {
            border-left-color: #ffc107;
        }

        .activity-item.info {
            border-left-color: #17a2b8;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar p-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            SIPOS
                        </h4>
                        <small class="text-white-50">Admin Panel</small>
                    </div>

                    <div class="mb-3">
                        <small class="text-white-50 text-uppercase">Menu Utama</small>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link" href="<?php echo site_url('admin/dashboard'); ?>">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard
                        </a>
                        <a class="nav-link" href="<?php echo site_url('admin/users'); ?>">
                            <i class="bi bi-people me-2"></i>
                            Kelola Pegawai
                        </a>
                        <a class="nav-link" href="<?php echo site_url('admin/tahap'); ?>">
                            <i class="bi bi-list-ol me-2"></i>
                            Tahap Proses
                        </a>
                        <a class="nav-link" href="<?php echo site_url('admin/jenis'); ?>">
                            <i class="bi bi-tags me-2"></i>
                            Jenis Berkas
                        </a>
                        <a class="nav-link active" href="<?php echo site_url('admin/laporan'); ?>">
                            <i class="bi bi-graph-up me-2"></i>
                            Laporan
                        </a>
                    </nav>

                    <hr class="text-white-50">

                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i>
                            <?php echo $this->session->userdata('nama_lengkap'); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo site_url('auth/logout'); ?>">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="mb-1">
                                <i class="bi bi-graph-up me-2 text-primary"></i>
                                Laporan & Statistik
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('admin/dashboard'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Laporan & Statistik</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="btn-group" role="group">
                            <a href="<?php echo site_url('admin/laporan/export_pdf'); ?>" class="btn btn-outline-danger">
                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                Export PDF
                            </a>
                            <a href="<?php echo site_url('admin/laporan/export_excel'); ?>" class="btn btn-outline-success">
                                <i class="bi bi-file-earmark-excel me-1"></i>
                                Export Excel
                            </a>
                        </div>
                    </div>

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
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
            type: 'horizontalBar',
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
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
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
</body>

</html>