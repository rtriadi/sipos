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

        .berkas-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .info-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

        .status-badge {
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
                        <a class="nav-link active" href="<?php echo site_url('pegawai/berkas'); ?>">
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
                                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                Detail Berkas
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai/berkas'); ?>" class="text-decoration-none">Berkas Saya</a>
                                    </li>
                                    <li class="breadcrumb-item active"><?php echo $berkas->nomor_perkara; ?></li>
                                </ol>
                            </nav>
                        </div>
                        <a href="<?php echo site_url('pegawai/berkas'); ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Flash Messages -->
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Berkas Information -->
                    <div class="row mb-4">
                        <div class="col-lg-8 mb-4">
                            <div class="card berkas-card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Informasi Berkas
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium">Nomor Perkara</label>
                                                <div class="fs-5 text-primary"><?php echo $berkas->nomor_perkara; ?></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium">Status</label>
                                                <div>
                                                    <span class="badge bg-<?php echo $berkas->status_berkas === 'aktif' ? 'success' : ($berkas->status_berkas === 'selesai' ? 'info' : 'warning'); ?> status-badge">
                                                        <?php echo ucfirst($berkas->status_berkas); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium">Jenis Berkas</label>
                                                <div><?php echo $berkas->jenis_info->nama_jenis; ?></div>
                                                <?php if (!empty($berkas->jenis_info->keterangan)): ?>
                                                    <small class="text-muted"><?php echo $berkas->jenis_info->keterangan; ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium">Tahap Proses</label>
                                                <div><?php echo $berkas->tahap_info->nama_tahap; ?> (Urutan: <?php echo $berkas->tahap_info->urutan; ?>)</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium">Tanggal Masuk</label>
                                                <div><?php echo date('d F Y', strtotime($berkas->tanggal_masuk)); ?></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium">Penanggung Jawab</label>
                                                <div><?php echo $berkas->user_info->nama_lengkap; ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-lg-4 mb-4">
                            <div class="card info-card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="bi bi-lightning me-2"></i>
                                        Aksi Cepat
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <?php if ($berkas->status_berkas === 'aktif' && $next_tahap && stripos(strtolower($berkas->tahap_info->nama_tahap), 'arsip') === false): ?>
                                        <button type="button" class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#serahTerimaModal">
                                            <i class="bi bi-arrow-right-circle me-1"></i>
                                            Serah Terima Berkas
                                        </button>
                                        <div class="small text-muted text-center mb-3">
                                            Ke: <?php echo $next_tahap->nama_tahap; ?>
                                        </div>
                                    <?php elseif ($berkas->status_berkas === 'aktif' && stripos(strtolower($berkas->tahap_info->nama_tahap), 'arsip') !== false): ?>
                                        <button type="button" class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#selesaikanModal">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Selesaikan Berkas
                                        </button>
                                        <div class="small text-muted text-center mb-3">
                                            Tandai berkas sebagai selesai diproses
                                        </div>
                                    <?php elseif ($berkas->status_berkas === 'aktif'): ?>
                                        <div class="alert alert-info mb-0">
                                            <i class="bi bi-info-circle me-2"></i>
                                            Berkas sudah dalam tahap akhir
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-success mb-0">
                                            <i class="bi bi-check-circle me-2"></i>
                                            Berkas sudah selesai diproses
                                        </div>
                                    <?php endif; ?>

                                    <hr>

                                    <div class="d-grid gap-2">
                                        <a href="<?php echo site_url('pegawai/riwayat'); ?>" class="btn btn-outline-info btn-sm">
                                            <i class="bi bi-clock-history me-1"></i>
                                            Lihat Riwayat Lengkap
                                        </a>
                                        <a href="<?php echo site_url('pegawai/cari_berkas'); ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-search me-1"></i>
                                            Cari Berkas Lain
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking History -->
                    <div class="card berkas-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-timeline me-2"></i>
                                Riwayat Perpindahan Berkas
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($riwayat)): ?>
                                <div class="timeline">
                                    <?php foreach ($riwayat as $item): ?>
                                        <div class="timeline-item <?php echo $item->nama_tahap === 'Arsip' ? 'success' : 'info'; ?>">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <div>
                                                            <h6 class="card-title mb-1">
                                                                <?php echo $item->nama_tahap; ?>
                                                                <span class="badge bg-secondary ms-1">Urutan <?php echo $item->urutan; ?></span>
                                                            </h6>
                                                            <small class="text-muted">
                                                                <?php echo date('d F Y H:i', strtotime($item->waktu_serah_terima)); ?>
                                                            </small>
                                                        </div>
                                                        <div class="text-end">
                                                            <div class="small text-muted">Penanggung Jawab</div>
                                                            <div class="fw-medium"><?php echo $item->nama_penerima; ?></div>
                                                        </div>
                                                    </div>

                                                    <?php if ($item->nama_penyerah): ?>
                                                        <div class="mb-2">
                                                            <small class="text-muted">
                                                                <i class="bi bi-arrow-right me-1"></i>
                                                                Diserahkan oleh: <?php echo $item->nama_penyerah; ?>
                                                            </small>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($item->catatan)): ?>
                                                        <div class="alert alert-light border p-2 mb-0">
                                                            <small class="text-muted">
                                                                <i class="bi bi-chat-quote me-1"></i>
                                                                <?php echo $item->catatan; ?>
                                                            </small>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-timeline display-4 text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada riwayat perpindahan</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Serah Terima Modal -->
    <?php if ($berkas->status_berkas === 'aktif' && $next_tahap): ?>
        <div class="modal fade" id="serahTerimaModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-arrow-right-circle me-2"></i>
                            Serah Terima Berkas
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="post" action="<?php echo site_url('pegawai/serah_terima/' . $berkas->id_berkas); ?>" id="serahTerimaForm">
                        <div class="modal-body">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Informasi:</strong> Berkas <strong><?php echo $berkas->nomor_perkara; ?></strong>
                                akan dipindahkan ke tahap <strong><?php echo $next_tahap->nama_tahap; ?></strong>.
                            </div>

                            <div class="mb-3">
                                <label for="user_penerima" class="form-label">
                                    <i class="bi bi-person me-1"></i>
                                    Pegawai Penerima <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="user_penerima" name="user_penerima" required>
                                    <option value="">Pilih Pegawai Penerima</option>
                                    <?php foreach ($pegawai_list as $pegawai): ?>
                                        <option value="<?php echo $pegawai->id_user; ?>">
                                            <?php echo $pegawai->nama_lengkap; ?> (<?php echo $pegawai->username; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="catatan" class="form-label">
                                    <i class="bi bi-chat-quote me-1"></i>
                                    Catatan (Opsional)
                                </label>
                                <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                    placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                            </div>

                            <input type="hidden" name="id_tahap_baru" value="<?php echo $next_tahap->id_tahap; ?>">

                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Perhatian:</strong> Setelah diserahkan, Anda tidak akan lagi bertanggung jawab atas berkas ini.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Serahkan Berkas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Selesaikan Berkas Modal -->
    <?php if ($berkas->status_berkas === 'aktif' && stripos(strtolower($berkas->tahap_info->nama_tahap), 'arsip') !== false): ?>
        <div class="modal fade" id="selesaikanModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Selesaikan Berkas
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="post" action="<?php echo site_url('pegawai/selesaikan_berkas/' . $berkas->id_berkas); ?>" id="selesaikanForm">
                        <div class="modal-body">
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle me-2"></i>
                                <strong>Konfirmasi:</strong> Berkas <strong><?php echo $berkas->nomor_perkara; ?></strong>
                                sudah mencapai tahap akhir (Arsip) dan siap diselesaikan.
                            </div>

                            <div class="mb-3">
                                <label for="catatan_selesai" class="form-label">
                                    <i class="bi bi-chat-quote me-1"></i>
                                    Catatan Penyelesaian (Opsional)
                                </label>
                                <textarea class="form-control" id="catatan_selesai" name="catatan_selesai" rows="3"
                                    placeholder="Tambahkan catatan akhir jika diperlukan..."></textarea>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Informasi:</strong> Setelah diselesaikan, berkas akan ditandai sebagai selesai diproses
                                dan tidak dapat diubah lagi. Berkas akan tetap tersimpan dalam sistem untuk referensi.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Selesaikan Berkas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>