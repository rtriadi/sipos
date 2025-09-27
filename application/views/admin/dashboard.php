<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SIPOS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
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

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .bg-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-success-gradient {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .bg-warning-gradient {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .bg-info-gradient {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
                        <a class="nav-link active" href="<?php echo site_url('admin/dashboard'); ?>">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard
                        </a>
                        <a class="nav-link" href="<?php echo site_url('admin/berkas'); ?>">
                            <i class="bi bi-file-earmark me-2"></i>
                            Kelola Berkas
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
                        <a class="nav-link" href="<?php echo site_url('admin/laporan'); ?>">
                            <i class="bi bi-graph-up me-2"></i>
                            Laporan
                        </a>
                    </nav>

                    <hr class="text-white-50">

                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i>
                            <?php echo $user['nama_lengkap']; ?>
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
                            <h2 class="mb-1">Dashboard Admin</h2>
                            <p class="text-muted mb-0">Selamat datang, <?php echo $user['nama_lengkap']; ?></p>
                        </div>
                        <div class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?php echo date('d F Y'); ?>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stats-icon bg-primary-gradient me-3">
                                        <i class="bi bi-file-earmark-text"></i>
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
                                    <div class="stats-icon bg-success-gradient me-3">
                                        <i class="bi bi-check-circle"></i>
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
                                    <div class="stats-icon bg-warning-gradient me-3">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Pegawai</div>
                                        <div class="h4 mb-0"><?php echo $total_pegawai; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stats-icon bg-info-gradient me-3">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Perpindahan Hari Ini</div>
                                        <div class="h4 mb-0"><?php echo $tracking_stats['perpindahan_hari_ini']; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Berkas by Stage Chart -->
                        <div class="col-lg-8 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-bar-chart me-2"></i>
                                        Distribusi Berkas per Tahap
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($berkas_by_tahap)): ?>
                                        <?php foreach ($berkas_by_tahap as $tahap => $count): ?>
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <span class="fw-medium"><?php echo $tahap; ?></span>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <div class="progress me-3" style="width: 200px; height: 8px;">
                                                        <div class="progress-bar" role="progressbar"
                                                            style="width: <?php echo $berkas_stats['total'] > 0 ? ($count / $berkas_stats['total']) * 100 : 0; ?>%">
                                                        </div>
                                                    </div>
                                                    <span class="badge bg-primary"><?php echo $count; ?></span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted text-center">Belum ada data berkas</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="col-lg-4 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-clock-history me-2"></i>
                                        Aktivitas Terbaru
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($recent_activities)): ?>
                                        <?php foreach ($recent_activities as $activity): ?>
                                            <div class="d-flex mb-3">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;">
                                                        <i class="bi bi-arrow-right text-white small"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <div class="small fw-medium">
                                                        <?php echo $activity->nomor_perkara; ?>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <?php echo $activity->nama_tahap; ?>
                                                        <?php if ($activity->nama_penyerah): ?>
                                                            <br>dari <?php echo $activity->nama_penyerah; ?>
                                                        <?php endif; ?>
                                                        ke <?php echo $activity->nama_penerima; ?>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <?php echo date('d/m/Y H:i', strtotime($activity->waktu_serah_terima)); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted text-center">Belum ada aktivitas</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Ringkasan Sistem
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-2">
                                            <div class="border-end">
                                                <div class="h4 text-primary"><?php echo $berkas_stats['selesai']; ?></div>
                                                <div class="small text-muted">Berkas Selesai</div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border-end">
                                                <div class="h4 text-warning"><?php echo $berkas_stats['ditunda']; ?></div>
                                                <div class="small text-muted">Berkas Ditunda</div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border-end">
                                                <div class="h4 text-info"><?php echo $total_users; ?></div>
                                                <div class="small text-muted">Total User</div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border-end">
                                                <div class="h4 text-success"><?php echo $total_tahap; ?></div>
                                                <div class="small text-muted">Tahap Proses</div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border-end">
                                                <div class="h4 text-primary"><?php echo $total_jenis; ?></div>
                                                <div class="small text-muted">Jenis Berkas</div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="h4 text-secondary"><?php echo $tracking_stats['total_perpindahan']; ?></div>
                                            <div class="small text-muted">Total Perpindahan</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>