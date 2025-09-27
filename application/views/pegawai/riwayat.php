<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SIPOS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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

        .riwayat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .riwayat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -22px;
            top: 8px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #007bff;
            border: 2px solid white;
            box-shadow: 0 0 0 2px #007bff;
        }

        .timeline-item.success::before {
            background: #28a745;
            box-shadow: 0 0 0 2px #28a745;
        }

        .timeline-item.warning::before {
            background: #ffc107;
            box-shadow: 0 0 0 2px #ffc107;
        }

        .timeline-item.info::before {
            background: #17a2b8;
            box-shadow: 0 0 0 2px #17a2b8;
        }

        .activity-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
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
                        <a class="nav-link" href="<?php echo site_url('pegawai'); ?>">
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
                        <a class="nav-link active" href="<?php echo site_url('pegawai/riwayat'); ?>">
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
                                <i class="bi bi-clock-history me-2 text-info"></i>
                                Riwayat Aktivitas
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Riwayat</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="<?php echo site_url('pegawai/berkas'); ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card riwayat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-clock-history fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Aktivitas</div>
                                        <div class="h4 mb-0"><?php echo count($riwayat_list); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card riwayat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-arrow-right-circle fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Serah Terima</div>
                                        <div class="h4 mb-0">
                                            <?php
                                            $serah_terima_count = 0;
                                            foreach ($riwayat_list as $riwayat) {
                                                if ($riwayat->user_penyerah) $serah_terima_count++;
                                            }
                                            echo $serah_terima_count;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card riwayat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-calendar-event fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Aktivitas Hari Ini</div>
                                        <div class="h4 mb-0">
                                            <?php
                                            $today_count = 0;
                                            $today = date('Y-m-d');
                                            foreach ($riwayat_list as $riwayat) {
                                                if (date('Y-m-d', strtotime($riwayat->waktu_serah_terima)) === $today) {
                                                    $today_count++;
                                                }
                                            }
                                            echo $today_count;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Riwayat Timeline -->
                    <div class="card riwayat-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-timeline me-2"></i>
                                Timeline Aktivitas Anda
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($riwayat_list)): ?>
                                <div class="timeline">
                                    <?php
                                    // Group by date for better organization
                                    $grouped_riwayat = array();
                                    foreach ($riwayat_list as $riwayat) {
                                        $date = date('Y-m-d', strtotime($riwayat->waktu_serah_terima));
                                        $grouped_riwayat[$date][] = $riwayat;
                                    }

                                    foreach ($grouped_riwayat as $date => $activities):
                                        $date_display = date('l, d F Y', strtotime($date));
                                        $is_today = $date === date('Y-m-d');
                                        $is_yesterday = $date === date('Y-m-d', strtotime('-1 day'));
                                    ?>
                                        <div class="mb-4">
                                            <h6 class="text-muted mb-3">
                                                <i class="bi bi-calendar me-2"></i>
                                                <?php
                                                if ($is_today) echo 'Hari Ini';
                                                elseif ($is_yesterday) echo 'Kemarin';
                                                else echo $date_display;
                                                ?>
                                                <span class="badge bg-secondary ms-2"><?php echo count($activities); ?> aktivitas</span>
                                            </h6>

                                            <?php foreach ($activities as $riwayat): ?>
                                                <div class="timeline-item <?php echo $riwayat->nama_tahap === 'Arsip' ? 'success' : 'info'; ?>">
                                                    <div class="card border-0 shadow-sm">
                                                        <div class="card-body p-3">
                                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                                <div class="flex-grow-1">
                                                                    <h6 class="card-title mb-1">
                                                                        <i class="bi bi-file-earmark-text me-2"></i>
                                                                        <?php echo $riwayat->berkas_info->nomor_perkara; ?>
                                                                        <span class="badge bg-secondary ms-1"><?php echo $riwayat->nama_tahap; ?></span>
                                                                    </h6>
                                                                    <small class="text-muted">
                                                                        <?php echo date('H:i:s', strtotime($riwayat->waktu_serah_terima)); ?>
                                                                    </small>
                                                                </div>
                                                                <div class="text-end">
                                                                    <div class="small text-muted">Jenis Berkas</div>
                                                                    <div class="fw-medium"><?php echo $riwayat->berkas_info->nama_jenis; ?></div>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-2">
                                                                <div class="col-md-6">
                                                                    <small class="text-muted">Status:</small>
                                                                    <span class="badge bg-<?php echo $riwayat->berkas_info->status_berkas === 'aktif' ? 'success' : ($riwayat->berkas_info->status_berkas === 'selesai' ? 'info' : 'warning'); ?> activity-badge ms-1">
                                                                        <?php echo ucfirst($riwayat->berkas_info->status_berkas); ?>
                                                                    </span>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <small class="text-muted">Tanggal Masuk:</small>
                                                                    <span class="ms-1"><?php echo date('d/m/Y', strtotime($riwayat->berkas_info->tanggal_masuk)); ?></span>
                                                                </div>
                                                            </div>

                                                            <?php if ($riwayat->user_penyerah): ?>
                                                                <div class="mb-2">
                                                                    <small class="text-muted">
                                                                        <i class="bi bi-arrow-right me-1"></i>
                                                                        Diterima dari: <strong><?php echo $riwayat->penyerah_info->nama_lengkap; ?></strong>
                                                                    </small>
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="mb-2">
                                                                    <small class="text-muted">
                                                                        <i class="bi bi-plus-circle me-1"></i>
                                                                        Berkas pertama kali ditugaskan
                                                                    </small>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if (!empty($riwayat->catatan)): ?>
                                                                <div class="alert alert-light border p-2 mb-0">
                                                                    <small class="text-muted">
                                                                        <i class="bi bi-chat-quote me-1"></i>
                                                                        <?php echo $riwayat->catatan; ?>
                                                                    </small>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-clock-history display-4 text-muted mb-3"></i>
                                    <h4 class="text-muted">Belum ada riwayat aktivitas</h4>
                                    <p class="text-muted">Aktivitas Anda akan muncul di sini setelah melakukan serah terima berkas</p>
                                    <a href="<?php echo site_url('pegawai/berkas'); ?>" class="btn btn-primary mt-3">
                                        <i class="bi bi-folder me-1"></i>
                                        Lihat Berkas Saya
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Activity Summary -->
                    <?php if (!empty($riwayat_list)): ?>
                        <div class="row mt-4">
                            <div class="col-lg-6 mb-4">
                                <div class="card riwayat-card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">
                                            <i class="bi bi-bar-chart me-2"></i>
                                            Ringkasan Aktivitas
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $total_berkas = count(array_unique(array_column($riwayat_list, 'id_berkas')));
                                        $total_handovers = 0;
                                        $total_initial = 0;

                                        foreach ($riwayat_list as $riwayat) {
                                            if ($riwayat->user_penyerah) {
                                                $total_handovers++;
                                            } else {
                                                $total_initial++;
                                            }
                                        }
                                        ?>
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="p-2">
                                                    <div class="h5 text-primary"><?php echo $total_berkas; ?></div>
                                                    <small class="text-muted">Berkas Unik</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="p-2">
                                                    <div class="h5 text-success"><?php echo $total_handovers; ?></div>
                                                    <small class="text-muted">Serah Terima</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="p-2">
                                                    <div class="h5 text-info"><?php echo $total_initial; ?></div>
                                                    <small class="text-muted">Penugasan Awal</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-4">
                                <div class="card riwayat-card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">
                                            <i class="bi bi-calendar-week me-2"></i>
                                            Aktivitas Terbaru
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $recent_activities = array_slice($riwayat_list, 0, 5);
                                        if (!empty($recent_activities)):
                                        ?>
                                            <div class="list-group list-group-flush">
                                                <?php foreach ($recent_activities as $activity): ?>
                                                    <div class="list-group-item px-0">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <div class="fw-medium small">
                                                                    <?php echo $activity->berkas_info->nomor_perkara; ?>
                                                                </div>
                                                                <small class="text-muted">
                                                                    <?php echo $activity->nama_tahap; ?> -
                                                                    <?php echo date('d/m H:i', strtotime($activity->waktu_serah_terima)); ?>
                                                                </small>
                                                            </div>
                                                            <span class="badge bg-primary">Baru</span>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center py-3">
                                                <small class="text-muted">Belum ada aktivitas terbaru</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>