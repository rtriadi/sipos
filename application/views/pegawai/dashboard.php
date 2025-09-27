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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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

        .berkas-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .berkas-card:hover {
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
                        <small class="text-white-50">Pegawai Panel</small>
                    </div>

                    <div class="mb-3">
                        <small class="text-white-50 text-uppercase">Menu Utama</small>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link active" href="<?php echo site_url('pegawai'); ?>">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard
                        </a>
                        <a class="nav-link" href="<?php echo site_url('pegawai/berkas'); ?>">
                            <i class="bi bi-folder me-2"></i>
                            Berkas Saya
                        </a>
                        <a class="nav-link" href="<?php echo site_url('pegawai/cari_berkas'); ?>">
                            <i class="bi bi-search me-2"></i>
                            Cari Berkas
                        </a>
                        <a class="nav-link" href="<?php echo site_url('pegawai/riwayat'); ?>">
                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat
                        </a>
                    </nav>

                    <hr class="text-white-50">

                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i>
                            <?php echo $this->session->userdata('nama_lengkap'); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo site_url('pegawai/profil'); ?>">
                                    <i class="bi bi-person me-2"></i>Profil
                                </a></li>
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
                                <i class="bi bi-speedometer2 me-2 text-primary"></i>
                                Dashboard Pegawai
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="text-muted">
                            <i class="bi bi-calendar me-1"></i>
                            <?php echo date('l, d F Y'); ?>
                        </div>
                    </div>

                    <!-- Welcome Message -->
                    <div class="alert alert-info" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Selamat datang, <?php echo $this->session->userdata('nama_lengkap'); ?>!</strong>
                        Berikut adalah ringkasan berkas yang sedang Anda tangani.
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-folder-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Berkas</div>
                                        <div class="h4 mb-0"><?php echo $stats['total_berkas']; ?></div>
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
                                        <div class="h4 mb-0"><?php echo $stats['berkas_aktif']; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-archive-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Berkas Selesai</div>
                                        <div class="h4 mb-0"><?php echo $stats['berkas_selesai']; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-arrow-repeat fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Aktivitas</div>
                                        <div class="h4 mb-0"><?php echo $stats['total_aktivitas']; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Berkas Terbaru -->
                    <div class="row mb-4">
                        <div class="col-lg-8 mb-4">
                            <div class="card berkas-card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-folder me-2"></i>
                                        Berkas Terbaru
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($berkas_aktif)): ?>
                                        <?php
                                        $berkas_terbaru = array_slice($berkas_aktif, 0, 5);
                                        foreach ($berkas_terbaru as $berkas):
                                        ?>
                                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                                <div class="flex-grow-1">
                                                    <div class="fw-medium"><?php echo $berkas->nomor_perkara; ?></div>
                                                    <small class="text-muted">
                                                        <?php echo $berkas->nama_jenis; ?> -
                                                        <?php echo $berkas->nama_tahap; ?>
                                                    </small>
                                                </div>
                                                <div class="text-end">
                                                    <span class="badge bg-success">Aktif</span>
                                                    <br>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m/Y', strtotime($berkas->tanggal_masuk)); ?>
                                                    </small>
                                                </div>
                                                <div class="ms-3">
                                                    <a href="<?php echo site_url('pegawai/berkas_detail/' . $berkas->id_berkas); ?>"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="bi bi-folder-x display-4 text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada berkas yang ditugaskan</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($berkas_aktif) && count($berkas_aktif) > 5): ?>
                                    <div class="card-footer text-center">
                                        <a href="<?php echo site_url('pegawai/berkas'); ?>" class="btn btn-outline-primary">
                                            Lihat Semua Berkas
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="col-lg-4 mb-4">
                            <div class="card berkas-card">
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
                                                        <div class="fw-medium small"><?php echo $activity->nomor_perkara; ?></div>
                                                        <small class="text-muted">
                                                            <?php echo $activity->nama_tahap; ?>
                                                            <?php if ($activity->nama_penyerah): ?>
                                                                <br>Dari: <?php echo $activity->nama_penyerah; ?>
                                                            <?php endif; ?>
                                                        </small>
                                                    </div>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m H:i', strtotime($activity->waktu_serah_terima)); ?>
                                                    </small>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="bi bi-clock-history display-4 text-muted mb-3"></i>
                                            <p class="text-muted small">Belum ada aktivitas</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($recent_activities)): ?>
                                    <div class="card-footer text-center">
                                        <a href="<?php echo site_url('pegawai/riwayat'); ?>" class="btn btn-outline-primary btn-sm">
                                            Lihat Semua Riwayat
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card berkas-card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-lightning me-2"></i>
                                        Aksi Cepat
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3 mb-3">
                                            <a href="<?php echo site_url('pegawai/berkas'); ?>" class="text-decoration-none">
                                                <div class="p-3 border rounded berkas-card">
                                                    <i class="bi bi-folder display-4 text-primary mb-2"></i>
                                                    <div class="fw-medium">Lihat Berkas</div>
                                                    <small class="text-muted">Kelola berkas saya</small>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <a href="<?php echo site_url('pegawai/cari_berkas'); ?>" class="text-decoration-none">
                                                <div class="p-3 border rounded berkas-card">
                                                    <i class="bi bi-search display-4 text-success mb-2"></i>
                                                    <div class="fw-medium">Cari Berkas</div>
                                                    <small class="text-muted">Cari berdasarkan nomor</small>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <a href="<?php echo site_url('pegawai/riwayat'); ?>" class="text-decoration-none">
                                                <div class="p-3 border rounded berkas-card">
                                                    <i class="bi bi-clock-history display-4 text-info mb-2"></i>
                                                    <div class="fw-medium">Riwayat</div>
                                                    <small class="text-muted">Lihat aktivitas</small>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <a href="<?php echo site_url('pegawai/profil'); ?>" class="text-decoration-none">
                                                <div class="p-3 border rounded berkas-card">
                                                    <i class="bi bi-person display-4 text-warning mb-2"></i>
                                                    <div class="fw-medium">Profil</div>
                                                    <small class="text-muted">Kelola akun</small>
                                                </div>
                                            </a>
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