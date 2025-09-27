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

        .form-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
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
                        <a class="nav-link active" href="<?php echo site_url('admin/tahap'); ?>">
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
                                <i class="bi bi-plus-circle me-2 text-success"></i>
                                Tambah Tahap Proses
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('admin/dashboard'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('admin/tahap'); ?>" class="text-decoration-none">Tahap Proses</a>
                                    </li>
                                    <li class="breadcrumb-item active">Tambah Tahap</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="<?php echo site_url('admin/tahap'); ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Form Card -->
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card form-card">
                                <div class="card-header form-header text-center py-4">
                                    <h4 class="mb-0">
                                        <i class="bi bi-plus-circle-fill me-2"></i>
                                        Form Tambah Tahap Proses
                                    </h4>
                                    <p class="mb-0 mt-2 opacity-75">Masukkan data tahap proses baru</p>
                                </div>
                                <div class="card-body p-4">
                                    <?php if ($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            <?php echo $this->session->flashdata('error'); ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (validation_errors()): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            <?php echo validation_errors(); ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    <?php endif; ?>

                                    <form method="post" action="<?php echo site_url('admin/tahap/create'); ?>">
                                        <div class="row">
                                            <div class="col-md-8 mb-3">
                                                <label for="nama_tahap" class="form-label">
                                                    <i class="bi bi-tag me-1"></i>
                                                    Nama Tahap <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" class="form-control" id="nama_tahap" name="nama_tahap"
                                                    value="<?php echo set_value('nama_tahap'); ?>" required>
                                                <div class="form-text">Contoh: Pendaftaran, Sidang Pertama, Putusan, dll.</div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="urutan" class="form-label">
                                                    <i class="bi bi-hash me-1"></i>
                                                    Urutan <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control" id="urutan" name="urutan"
                                                    value="<?php echo set_value('urutan'); ?>" min="1" required>
                                                <div class="form-text">Urutan dalam alur proses</div>
                                            </div>
                                        </div>

                                        <div class="alert alert-info" role="alert">
                                            <i class="bi bi-info-circle me-2"></i>
                                            <strong>Informasi:</strong>
                                            <ul class="mb-0 mt-2">
                                                <li>Urutan menentukan alur proses berkas perkara</li>
                                                <li>Tahap dengan urutan 1 akan menjadi tahap awal</li>
                                                <li>Urutan harus unik dan tidak boleh sama dengan tahap lain</li>
                                                <li>Nama tahap harus unik di seluruh sistem</li>
                                            </ul>
                                        </div>

                                        <div class="alert alert-warning" role="alert">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            <strong>Perhatian:</strong> Pastikan urutan sudah benar karena akan mempengaruhi alur proses berkas.
                                            Urutan dapat diubah nanti melalui fitur drag & drop di halaman daftar tahap.
                                        </div>

                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                            <a href="<?php echo site_url('admin/tahap'); ?>" class="btn btn-outline-secondary me-md-2">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Batal
                                            </a>
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Simpan Tahap
                                            </button>
                                        </div>
                                    </form>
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