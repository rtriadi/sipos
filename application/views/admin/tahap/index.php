<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SIPOS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.css" rel="stylesheet">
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

        .tahap-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .tahap-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .tahap-card.sortable-ghost {
            opacity: 0.4;
        }

        .tahap-card.sortable-chosen {
            transform: rotate(5deg);
        }

        .drag-handle {
            cursor: grab;
            color: #6c757d;
        }

        .drag-handle:active {
            cursor: grabbing;
        }

        .urutan-badge {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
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
                                <i class="bi bi-list-ol me-2 text-info"></i>
                                Manajemen Tahap Proses
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="<?php echo site_url('admin/dashboard'); ?>" class="text-decoration-none">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Tahap Proses</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="<?php echo site_url('admin/tahap/create'); ?>" class="btn btn-info">
                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah Tahap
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

                    <!-- Info Alert -->
                    <div class="alert alert-info" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Informasi:</strong> Drag & drop tahap untuk mengubah urutan. Urutan menentukan alur proses berkas perkara.
                    </div>

                    <!-- Tahap List -->
                    <div id="tahapList">
                        <?php if (!empty($tahap_list)): ?>
                            <?php foreach ($tahap_list as $tahap): ?>
                                <div class="tahap-card card mb-3" data-id="<?php echo $tahap->id_tahap; ?>">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="drag-handle me-3">
                                            <i class="bi bi-grip-vertical fs-4"></i>
                                        </div>

                                        <div class="urutan-badge bg-primary me-3">
                                            <?php echo $tahap->urutan; ?>
                                        </div>

                                        <div class="flex-grow-1">
                                            <h5 class="card-title mb-1"><?php echo $tahap->nama_tahap; ?></h5>
                                            <small class="text-muted">ID: <?php echo $tahap->id_tahap; ?></small>
                                        </div>

                                        <div class="btn-group" role="group">
                                            <a href="<?php echo site_url('admin/tahap/edit/' . $tahap->id_tahap); ?>"
                                                class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete(<?php echo $tahap->id_tahap; ?>, '<?php echo $tahap->nama_tahap; ?>')"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-list-ol display-4 text-muted mb-3"></i>
                                <h4 class="text-muted">Belum ada tahap proses</h4>
                                <p class="text-muted">Tambahkan tahap proses pertama untuk memulai</p>
                                <a href="<?php echo site_url('admin/tahap/create'); ?>" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Tambah Tahap Pertama
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Statistics -->
                    <?php if (!empty($tahap_list)): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="bi bi-bar-chart me-2"></i>
                                            Ringkasan Tahap Proses
                                        </h6>
                                        <div class="row text-center">
                                            <div class="col-md-4">
                                                <div class="border-end">
                                                    <div class="h4 text-primary"><?php echo count($tahap_list); ?></div>
                                                    <div class="small text-muted">Total Tahap</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="border-end">
                                                    <div class="h4 text-success">
                                                        <?php
                                                        $total_berkas = 0;
                                                        foreach ($tahap_list as $tahap) {
                                                            $this->db->where('posisi_tahap_id', $tahap->id_tahap);
                                                            $total_berkas += $this->db->count_all_results('berkas_perkara');
                                                        }
                                                        echo $total_berkas;
                                                        ?>
                                                    </div>
                                                    <div class="small text-muted">Total Berkas</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="h4 text-info">
                                                    <?php echo end($tahap_list)->nama_tahap; ?>
                                                </div>
                                                <div class="small text-muted">Tahap Akhir</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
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
                    <p>Apakah Anda yakin ingin menghapus tahap <strong id="deleteTahapName"></strong>?</p>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Tahap yang masih digunakan oleh berkas tidak dapat dihapus.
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
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        // Initialize sortable
        const tahapList = document.getElementById('tahapList');
        let sortable = null;

        if (tahapList) {
            sortable = new Sortable(tahapList, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                onEnd: function(evt) {
                    // Update urutan badges
                    const cards = tahapList.querySelectorAll('.tahap-card');
                    cards.forEach((card, index) => {
                        const badge = card.querySelector('.urutan-badge');
                        if (badge) {
                            badge.textContent = index + 1;
                        }
                    });

                    // Send new order to server
                    const tahapOrder = [];
                    cards.forEach(card => {
                        tahapOrder.push(card.dataset.id);
                    });

                    // AJAX request to update order
                    fetch('<?php echo site_url('admin/tahap/reorder'); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'tahap_order=' + JSON.stringify(tahapOrder)
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                // Show success message
                                showAlert('success', data.message);
                            } else {
                                showAlert('danger', data.message);
                                // Reload page to revert changes
                                location.reload();
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showAlert('danger', 'Terjadi kesalahan saat menyimpan urutan!');
                            location.reload();
                        });
                }
            });
        }

        function confirmDelete(tahapId, tahapName) {
            document.getElementById('deleteTahapName').textContent = tahapName;
            document.getElementById('deleteLink').href = '<?php echo site_url('admin/tahap/delete/'); ?>' + tahapId;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        function showAlert(type, message) {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;

            // Insert alert at the top of the main content
            const mainContent = document.querySelector('.col-md-9');
            const firstElement = mainContent.querySelector('.p-4 > *:first-child');
            firstElement.insertAdjacentHTML('beforebegin', alertHtml);

            // Auto dismiss after 5 seconds
            setTimeout(() => {
                const alert = mainContent.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
    </script>
</body>

</html>