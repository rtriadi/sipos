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

        .jenis-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .jenis-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .stats-badge {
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
                        <a class="nav-link active" href="<?php echo site_url('admin/jenis'); ?>">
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
                                <i class="bi bi-tags me-2 text-primary"></i>
                                Manajemen Jenis Berkas
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('admin/dashboard'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Jenis Berkas</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="<?php echo site_url('admin/jenis/create'); ?>" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah Jenis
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

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-tags-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Jenis Berkas</div>
                                        <div class="h4 mb-0"><?php echo count($jenis_list); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-file-earmark-text-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Berkas</div>
                                        <div class="h4 mb-0">
                                            <?php
                                            $total_berkas = 0;
                                            foreach ($jenis_list as $jenis) {
                                                $total_berkas += $jenis->total_berkas;
                                            }
                                            echo $total_berkas;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-check-circle-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Berkas Aktif</div>
                                        <div class="h4 mb-0">
                                            <?php
                                            $berkas_aktif = 0;
                                            foreach ($jenis_list as $jenis) {
                                                $berkas_aktif += $jenis->berkas_aktif;
                                            }
                                            echo $berkas_aktif;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jenis List -->
                    <div class="row">
                        <?php if (!empty($jenis_list)): ?>
                            <?php foreach ($jenis_list as $jenis): ?>
                                <div class="col-xl-4 col-md-6 mb-4">
                                    <div class="card jenis-card h-100">
                                        <div class="card-body d-flex flex-column">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div class="flex-grow-1">
                                                    <h5 class="card-title mb-1">
                                                        <i class="bi bi-tag me-2 text-primary"></i>
                                                        <?php echo $jenis->nama_jenis; ?>
                                                    </h5>
                                                    <small class="text-muted">ID: <?php echo $jenis->id_jenis; ?></small>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary" type="button"
                                                        data-bs-toggle="dropdown">
                                                        <i class="bi bi-three-dots"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="<?php echo site_url('admin/jenis/edit/' . $jenis->id_jenis); ?>">
                                                                <i class="bi bi-pencil me-2"></i>Edit
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item text-danger" onclick="confirmDelete(<?php echo $jenis->id_jenis; ?>, '<?php echo $jenis->nama_jenis; ?>')">
                                                                <i class="bi bi-trash me-2"></i>Hapus
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <?php if (!empty($jenis->keterangan)): ?>
                                                <p class="card-text text-muted small mb-3">
                                                    <?php echo character_limiter($jenis->keterangan, 100); ?>
                                                </p>
                                            <?php endif; ?>

                                            <div class="mt-auto">
                                                <div class="row text-center">
                                                    <div class="col-6">
                                                        <div class="stats-badge badge bg-primary">
                                                            <?php echo $jenis->total_berkas; ?> Total
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="stats-badge badge bg-success">
                                                            <?php echo $jenis->berkas_aktif; ?> Aktif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="bi bi-tags display-4 text-muted mb-3"></i>
                                    <h4 class="text-muted">Belum ada jenis berkas</h4>
                                    <p class="text-muted">Tambahkan jenis berkas pertama untuk mengkategorikan perkara</p>
                                    <a href="<?php echo site_url('admin/jenis/create'); ?>" class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Tambah Jenis Pertama
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus jenis berkas <strong id="deleteJenisName"></strong>?</p>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Jenis berkas yang masih digunakan oleh berkas perkara tidak dapat dihapus.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a id="deleteLink" href="#" class="btn btn-danger">Hapus</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function confirmDelete(jenisId, jenisName) {
            document.getElementById('deleteJenisName').textContent = jenisName;
            document.getElementById('deleteLink').href = '<?php echo site_url('admin/jenis/delete/'); ?>' + jenisId;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
</body>

</html>