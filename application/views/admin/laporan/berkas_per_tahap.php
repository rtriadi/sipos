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
        }

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .progress-custom {
            height: 20px;
            border-radius: 10px;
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
                                <i class="bi bi-list-ol me-2 text-info"></i>
                                Laporan Berkas per Tahap
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('admin/dashboard'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('admin/laporan'); ?>" class="text-decoration-none">Laporan</a>
                                    </li>
                                    <li class="breadcrumb-item active">Berkas per Tahap</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="btn-group" role="group">
                            <a href="<?php echo site_url('admin/laporan'); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>
                            <a href="<?php echo site_url('admin/laporan/export_pdf/berkas_per_tahap'); ?>" class="btn btn-outline-danger">
                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                Export PDF
                            </a>
                            <a href="<?php echo site_url('admin/laporan/export_excel/berkas_per_tahap'); ?>" class="btn btn-outline-success">
                                <i class="bi bi-file-earmark-excel me-1"></i>
                                Export Excel
                            </a>
                        </div>
                    </div>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <?php
                        $total_all = 0;
                        $total_aktif = 0;
                        $total_selesai = 0;
                        foreach ($tahap_stats as $stat) {
                            $total_all += $stat['total_berkas'];
                            $total_aktif += $stat['berkas_aktif'];
                            $total_selesai += $stat['berkas_selesai'];
                        }
                        ?>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-file-earmark-text-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Total Berkas</div>
                                        <div class="h4 mb-0"><?php echo $total_all; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-check-circle-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Berkas Aktif</div>
                                        <div class="h4 mb-0"><?php echo $total_aktif; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card stats-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-archive-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Berkas Selesai</div>
                                        <div class="h4 mb-0"><?php echo $total_selesai; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tahap Statistics Table -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-table me-2"></i>
                                Distribusi Berkas berdasarkan Tahap Proses
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tahapTable" class="table table-striped table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Tahap</th>
                                            <th>Urutan</th>
                                            <th>Total Berkas</th>
                                            <th>Berkas Aktif</th>
                                            <th>Berkas Selesai</th>
                                            <th>Persentase</th>
                                            <th>Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($tahap_stats)): ?>
                                            <?php $no = 1;
                                            foreach ($tahap_stats as $stat): ?>
                                                <?php
                                                $percentage = $total_all > 0 ? round(($stat['total_berkas'] / $total_all) * 100, 1) : 0;
                                                $aktif_percentage = $stat['total_berkas'] > 0 ? round(($stat['berkas_aktif'] / $stat['total_berkas']) * 100, 1) : 0;
                                                ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td>
                                                        <strong><?php echo $stat['nama_tahap']; ?></strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary"><?php echo $stat['urutan']; ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo $stat['total_berkas']; ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success"><?php echo $stat['berkas_aktif']; ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info"><?php echo $stat['berkas_selesai']; ?></span>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $percentage; ?>%</strong>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress flex-grow-1 me-2 progress-custom">
                                                                <div class="progress-bar bg-success" role="progressbar"
                                                                    style="width: <?php echo $aktif_percentage; ?>%"
                                                                    aria-valuenow="<?php echo $aktif_percentage; ?>"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                            <small class="text-muted"><?php echo $aktif_percentage; ?>%</small>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">
                                                    <i class="bi bi-list-ol display-4 mb-3"></i>
                                                    <p>Belum ada data tahap proses</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Insights -->
                    <?php if (!empty($tahap_stats)): ?>
                        <div class="row mt-4">
                            <div class="col-lg-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">
                                            <i class="bi bi-lightbulb me-2"></i>
                                            Insight Tahap
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        // Find tahap with most berkas
                                        $max_tahap = array_reduce($tahap_stats, function ($carry, $item) {
                                            return ($carry === null || $item['total_berkas'] > $carry['total_berkas']) ? $item : $carry;
                                        });

                                        // Find tahap with least berkas
                                        $min_tahap = array_reduce($tahap_stats, function ($carry, $item) {
                                            return ($carry === null || $item['total_berkas'] < $carry['total_berkas']) ? $item : $carry;
                                        });
                                        ?>
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <i class="bi bi-trophy text-warning me-2"></i>
                                                <strong>Tahap tersibuk:</strong> <?php echo $max_tahap['nama_tahap']; ?> (<?php echo $max_tahap['total_berkas']; ?> berkas)
                                            </li>
                                            <li class="mb-2">
                                                <i class="bi bi-clock text-info me-2"></i>
                                                <strong>Tahap paling sedikit:</strong> <?php echo $min_tahap['nama_tahap']; ?> (<?php echo $min_tahap['total_berkas']; ?> berkas)
                                            </li>
                                            <li class="mb-2">
                                                <i class="bi bi-check-circle text-success me-2"></i>
                                                <strong>Rata-rata penyelesaian:</strong> <?php echo round($total_selesai / max(1, count($tahap_stats)), 1); ?> berkas per tahap
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">
                                            <i class="bi bi-graph-up me-2"></i>
                                            Tren Perpindahan
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="tahapTrendChart" width="100%" height="200"></canvas>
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
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function() {
            $('#tahapTable').DataTable({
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
                "columnDefs": [{
                    "orderable": false,
                    "targets": [7]
                }]
            });
        });

        // Tahap Trend Chart
        <?php if (!empty($tahap_stats)): ?>
            const tahapTrendCtx = document.getElementById('tahapTrendChart').getContext('2d');
            const tahapTrendChart = new Chart(tahapTrendCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($tahap_stats, 'nama_tahap')); ?>,
                    datasets: [{
                        label: 'Berkas Aktif',
                        data: <?php echo json_encode(array_column($tahap_stats, 'berkas_aktif')); ?>,
                        backgroundColor: '#28a745',
                        borderColor: '#1e7e34',
                        borderWidth: 1
                    }, {
                        label: 'Berkas Selesai',
                        data: <?php echo json_encode(array_column($tahap_stats, 'berkas_selesai')); ?>,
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
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    }
                }
            });
        <?php endif; ?>
    </script>
</body>

</html>