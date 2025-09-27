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

        .search-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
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
                        <a class="nav-link" href="<?php echo site_url('pegawai/berkas'); ?>">
                            <i class="bi bi-folder me-2"></i>
                            Berkas Saya
                        </a>
                        <a class="nav-link active" href="<?php echo site_url('pegawai/cari_berkas'); ?>">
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
                                <i class="bi bi-search me-2 text-success"></i>
                                Cari Berkas
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Cari Berkas</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="<?php echo site_url('pegawai/berkas'); ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Search Form -->
                    <div class="card search-card mb-4">
                        <div class="card-body p-4">
                            <form method="get" action="<?php echo site_url('pegawai/cari_berkas'); ?>">
                                <div class="row">
                                    <div class="col-lg-8 mb-3">
                                        <label for="keyword" class="form-label">
                                            <i class="bi bi-search me-1"></i>
                                            Kata Kunci Pencarian
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="keyword" name="keyword"
                                            value="<?php echo isset($keyword) ? $keyword : ''; ?>"
                                            placeholder="Masukkan nomor perkara..."
                                            required>
                                        <div class="form-text">
                                            Cari berdasarkan nomor perkara yang ditugaskan kepada Anda
                                        </div>
                                    </div>
                                    <div class="col-lg-4 mb-3 d-flex align-items-end">
                                        <div class="d-grid w-100">
                                            <button type="submit" class="btn btn-success btn-lg">
                                                <i class="bi bi-search me-2"></i>
                                                Cari Berkas
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Search Results -->
                    <?php if (isset($berkas_list)): ?>
                        <div class="card berkas-card">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Hasil Pencarian
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($berkas_list)): ?>
                                    <div class="alert alert-success">
                                        <i class="bi bi-info-circle me-2"></i>
                                        <strong>Ditemukan <?php echo count($berkas_list); ?> berkas</strong>
                                        dengan kata kunci "<strong><?php echo $keyword; ?></strong>"
                                    </div>

                                    <div class="row">
                                        <?php foreach ($berkas_list as $berkas): ?>
                                            <div class="col-lg-6 mb-4">
                                                <div class="card berkas-card h-100">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                                            <div class="flex-grow-1">
                                                                <h5 class="card-title mb-1">
                                                                    <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                                                    <?php echo $berkas->nomor_perkara; ?>
                                                                </h5>
                                                                <small class="text-muted">
                                                                    <?php echo $berkas->nama_jenis; ?> -
                                                                    <?php echo $berkas->nama_tahap; ?>
                                                                </small>
                                                            </div>
                                                            <span class="badge bg-<?php echo $berkas->status_berkas === 'aktif' ? 'success' : ($berkas->status_berkas === 'selesai' ? 'info' : 'warning'); ?> status-badge">
                                                                <?php echo ucfirst($berkas->status_berkas); ?>
                                                            </span>
                                                        </div>

                                                        <div class="row text-center mb-3">
                                                            <div class="col-6">
                                                                <small class="text-muted d-block">Tanggal Masuk</small>
                                                                <strong><?php echo date('d/m/Y', strtotime($berkas->tanggal_masuk)); ?></strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-muted d-block">Urutan Tahap</small>
                                                                <strong><?php echo $berkas->urutan; ?></strong>
                                                            </div>
                                                        </div>

                                                        <div class="d-grid">
                                                            <a href="<?php echo site_url('pegawai/berkas_detail/' . $berkas->id_berkas); ?>"
                                                                class="btn btn-primary">
                                                                <i class="bi bi-eye me-1"></i>
                                                                Lihat Detail
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-search display-4 text-muted mb-3"></i>
                                        <h4 class="text-muted">Berkas Tidak Ditemukan</h4>
                                        <p class="text-muted">
                                            Tidak ada berkas dengan nomor perkara "<strong><?php echo $keyword; ?></strong>"
                                            yang ditugaskan kepada Anda.
                                        </p>
                                        <div class="mt-4">
                                            <a href="<?php echo site_url('pegawai/cari_berkas'); ?>" class="btn btn-outline-primary me-2">
                                                <i class="bi bi-arrow-repeat me-1"></i>
                                                Cari Lagi
                                            </a>
                                            <a href="<?php echo site_url('pegawai/berkas'); ?>" class="btn btn-primary">
                                                <i class="bi bi-folder me-1"></i>
                                                Lihat Semua Berkas
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Initial Search State -->
                        <div class="card berkas-card">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-search display-4 text-muted mb-3"></i>
                                <h4 class="text-muted">Cari Berkas Anda</h4>
                                <p class="text-muted">
                                    Masukkan nomor perkara untuk mencari berkas yang ditugaskan kepada Anda.
                                    <br>
                                    <small class="text-muted">Hanya berkas yang ditugaskan kepada Anda yang akan muncul dalam hasil pencarian.</small>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Search Tips -->
                    <div class="card berkas-card mt-4">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bi bi-lightbulb me-2"></i>
                                Tips Pencarian
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="bi bi-check-circle text-success me-2"></i>Cara Pencarian:</h6>
                                    <ul class="mb-0">
                                        <li>Masukkan nomor perkara lengkap</li>
                                        <li>Pencarian berdasarkan nomor perkara saja</li>
                                        <li>Hanya berkas yang ditugaskan kepada Anda</li>
                                        <li>Tidak case-sensitive</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="bi bi-info-circle text-info me-2"></i>Informasi:</h6>
                                    <ul class="mb-0">
                                        <li>Pencarian real-time</li>
                                        <li>Hasil langsung dari database</li>
                                        <li>Tidak ada batas waktu</li>
                                        <li>Data selalu terupdate</li>
                                    </ul>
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