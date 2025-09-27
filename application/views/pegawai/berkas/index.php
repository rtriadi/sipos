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

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
                        <a class="nav-link" href="<?php echo site_url('pegawai/tambah_berkas'); ?>">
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
                                <i class="bi bi-folder me-2 text-primary"></i>
                                Berkas Saya
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('pegawai'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Berkas Saya</li>
                                </ol>
                            </nav>
                        </div>
                        <div>
                            <a href="<?php echo site_url('pegawai/tambah_berkas'); ?>" class="btn btn-success me-2">
                                <i class="bi bi-plus-circle me-1"></i>
                                Tambah Berkas
                            </a>
                            <a href="<?php echo site_url('pegawai/cari_berkas'); ?>" class="btn btn-outline-primary">
                                <i class="bi bi-search me-1"></i>
                                Cari Berkas
                            </a>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card berkas-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-folder-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Berkas</div>
                                        <div class="h4 mb-0"><?php echo count($berkas_list); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card berkas-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-check-circle-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Berkas Aktif</div>
                                        <div class="h4 mb-0">
                                            <?php
                                            $aktif_count = 0;
                                            foreach ($berkas_list as $berkas) {
                                                if ($berkas->status_berkas === 'aktif') $aktif_count++;
                                            }
                                            echo $aktif_count;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card berkas-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-archive-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Berkas Selesai</div>
                                        <div class="h4 mb-0">
                                            <?php
                                            $selesai_count = 0;
                                            foreach ($berkas_list as $berkas) {
                                                if ($berkas->status_berkas === 'selesai') $selesai_count++;
                                            }
                                            echo $selesai_count;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Berkas Table -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-table me-2"></i>
                                Daftar Berkas Yang Ditugaskan
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="berkasTable" class="table table-striped table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Nomor Perkara</th>
                                            <th>Jenis Berkas</th>
                                            <th>Tahap Proses</th>
                                            <th>Status</th>
                                            <th>Tanggal Masuk</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($berkas_list)): ?>
                                            <?php $no = 1;
                                            foreach ($berkas_list as $berkas): ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td>
                                                        <strong><?php echo $berkas->nomor_perkara; ?></strong>
                                                    </td>
                                                    <td><?php echo $berkas->nama_jenis; ?></td>
                                                    <td>
                                                        <span class="badge bg-secondary"><?php echo $berkas->nama_tahap; ?></span>
                                                        <small class="text-muted d-block">Urutan: <?php echo $berkas->urutan; ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $berkas->status_berkas === 'aktif' ? 'success' : ($berkas->status_berkas === 'selesai' ? 'info' : 'warning'); ?> status-badge">
                                                            <?php echo ucfirst($berkas->status_berkas); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('d/m/Y', strtotime($berkas->tanggal_masuk)); ?></td>
                                                    <td>
                                                        <a href="<?php echo site_url('pegawai/berkas_detail/' . $berkas->id_berkas); ?>"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i> Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <!-- Create proper empty rows that match table structure -->
                                            <tr>
                                                <td class="text-center text-muted py-4" style="border: none;">
                                                    <i class="bi bi-folder-x display-4 mb-3"></i>
                                                    <p>Belum ada berkas yang ditugaskan kepada Anda</p>
                                                    <small class="text-muted">Berkas akan muncul di sini setelah admin menugaskannya</small>
                                                </td>
                                                <td style="border: none;"></td>
                                                <td style="border: none;"></td>
                                                <td style="border: none;"></td>
                                                <td style="border: none;"></td>
                                                <td style="border: none;"></td>
                                                <td style="border: none;"></td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#berkasTable').DataTable({
                "pageLength": 25,
                "ordering": true,
                "searching": true,
                "paging": true,
                "info": true,
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Tidak ada data yang tersedia",
                    "infoFiltered": "(difilter dari _MAX_ total data)",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "initComplete": function() {
                    // Hide DataTable controls if only empty message row exists
                    var rowCount = $('#berkasTable tbody tr').length;
                    if (rowCount === 1) {
                        var firstCell = $('#berkasTable tbody tr:first td:first');
                        if (firstCell.hasClass('text-center') && firstCell.hasClass('text-muted')) {
                            $('.dataTables_length, .dataTables_info, .dataTables_paginate').hide();
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>