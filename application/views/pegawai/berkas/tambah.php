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

        .form-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 500;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-1px);
        }

        .info-box {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border: 1px solid rgba(102, 126, 234, 0.2);
            border-radius: 10px;
            padding: 1rem;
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
                        <a class="nav-link active" href="<?php echo site_url('pegawai/tambah_berkas'); ?>">
                            <i class="bi bi-plus-circle me-2"></i>
                            Tambah Berkas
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
                                <i class="bi bi-plus-circle me-2 text-success"></i>
                                Tambah Berkas Baru
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai/berkas'); ?>" class="text-decoration-none">Berkas Saya</a>
                                    </li>
                                    <li class="breadcrumb-item active">Tambah Berkas</li>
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

                    <!-- Info Box -->
                    <div class="info-box mb-4">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="mb-2">
                                    <i class="bi bi-info-circle text-primary me-2"></i>
                                    Petunjuk Pencatatan Berkas Baru
                                </h6>
                                <ul class="mb-0 small">
                                    <li>Masukkan nomor perkara yang unik dan belum terdaftar</li>
                                    <li>Pilih jenis berkas sesuai dengan kategori perkara</li>
                                    <li>Tanggal masuk adalah tanggal berkas pertama kali diterima</li>
                                    <li>Berkas akan otomatis ditugaskan kepada Anda sebagai pencatat awal</li>
                                    <li>Berkas akan dimulai dari tahap proses pertama</li>
                                </ul>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="bi bi-file-earmark-plus display-4 text-primary"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="form-card">
                                <div class="card-header bg-success text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        Form Pencatatan Berkas Baru
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <form method="post" action="<?php echo site_url('pegawai/tambah_berkas'); ?>">
                                        <!-- Nomor Perkara -->
                                        <div class="mb-4">
                                            <label for="nomor_perkara" class="form-label">
                                                <i class="bi bi-hash me-1"></i>
                                                Nomor Perkara *
                                            </label>
                                            <input type="text" class="form-control form-control-lg" id="nomor_perkara"
                                                name="nomor_perkara" value="<?php echo set_value('nomor_perkara'); ?>"
                                                placeholder="Contoh: 123/Pdt.G/2024/PA.Mks" required>
                                            <div class="form-text">
                                                Masukkan nomor perkara lengkap sesuai format pengadilan
                                            </div>
                                            <?php echo form_error('nomor_perkara', '<div class="text-danger small mt-1">', '</div>'); ?>
                                        </div>

                                        <!-- Jenis Berkas -->
                                        <div class="mb-4">
                                            <label for="id_jenis" class="form-label">
                                                <i class="bi bi-tags me-1"></i>
                                                Jenis Berkas *
                                            </label>
                                            <select class="form-select form-select-lg" id="id_jenis" name="id_jenis" required>
                                                <option value="">Pilih Jenis Berkas</option>
                                                <?php if (!empty($jenis_list)): ?>
                                                    <?php foreach ($jenis_list as $jenis): ?>
                                                        <option value="<?php echo $jenis->id_jenis; ?>"
                                                            <?php echo set_select('id_jenis', $jenis->id_jenis); ?>>
                                                            <?php echo $jenis->nama_jenis; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <option value="" disabled>Tidak ada jenis berkas tersedia</option>
                                                <?php endif; ?>
                                            </select>
                                            <div class="form-text">
                                                Pilih kategori perkara sesuai dengan jenis berkas
                                            </div>
                                            <?php echo form_error('id_jenis', '<div class="text-danger small mt-1">', '</div>'); ?>
                                        </div>

                                        <!-- Tanggal Masuk -->
                                        <div class="mb-4">
                                            <label for="tanggal_masuk" class="form-label">
                                                <i class="bi bi-calendar me-1"></i>
                                                Tanggal Masuk *
                                            </label>
                                            <input type="date" class="form-control form-control-lg" id="tanggal_masuk"
                                                name="tanggal_masuk" value="<?php echo set_value('tanggal_masuk', date('Y-m-d')); ?>"
                                                max="<?php echo date('Y-m-d'); ?>" required>
                                            <div class="form-text">
                                                Tanggal berkas pertama kali diterima/dicatat
                                            </div>
                                            <?php echo form_error('tanggal_masuk', '<div class="text-danger small mt-1">', '</div>'); ?>
                                        </div>

                                        <!-- Preview Info -->
                                        <div class="mb-4 p-3 bg-light rounded">
                                            <h6 class="mb-2">
                                                <i class="bi bi-eye me-2"></i>
                                                Informasi Berkas
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small class="text-muted">Status Awal:</small>
                                                    <div class="fw-medium text-success">Aktif</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">Tahap Awal:</small>
                                                    <div class="fw-medium">
                                                        <?php
                                                        if (!empty($tahap_list)) {
                                                            $first_tahap = array_filter($tahap_list, function ($t) {
                                                                return $t->urutan == 1;
                                                            });
                                                            if (!empty($first_tahap)) {
                                                                $tahap = reset($first_tahap);
                                                                echo $tahap->nama_tahap;
                                                            } else {
                                                                echo $tahap_list[0]->nama_tahap;
                                                            }
                                                        } else {
                                                            echo 'Tahap pertama';
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <small class="text-muted">Penanggung Jawab:</small>
                                                <div class="fw-medium"><?php echo $this->session->userdata('nama_lengkap'); ?> (Anda)</div>
                                            </div>
                                        </div>

                                        <!-- Submit Buttons -->
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="<?php echo site_url('pegawai/berkas'); ?>" class="btn btn-outline-secondary">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Batal
                                            </a>
                                            <button type="submit" class="btn btn-submit">
                                                <i class="bi bi-check-circle me-2"></i>
                                                Simpan Berkas
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Help Section -->
                    <div class="row mt-4">
                        <div class="col-lg-8 mx-auto">
                            <div class="card form-card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="bi bi-question-circle me-2"></i>
                                        Bantuan
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-success">
                                                <i class="bi bi-check-circle me-2"></i>
                                                Setelah Menyimpan:
                                            </h6>
                                            <ul class="small mb-0">
                                                <li>Berkas akan muncul di daftar "Berkas Saya"</li>
                                                <li>Anda dapat melihat detail berkas</li>
                                                <li>Berkas siap untuk diserahkan ke tahap berikutnya</li>
                                                <li>Riwayat pencatatan akan tercatat otomatis</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-info">
                                                <i class="bi bi-info-circle me-2"></i>
                                                Tips:
                                            </h6>
                                            <ul class="small mb-0">
                                                <li>Pastikan nomor perkara belum pernah digunakan</li>
                                                <li>Periksa kembali data sebelum menyimpan</li>
                                                <li>Tanggal masuk tidak boleh di masa depan</li>
                                                <li>Jika ada kesalahan, hubungi admin untuk perbaikan</li>
                                            </ul>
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