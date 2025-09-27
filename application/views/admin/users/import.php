<!-- Instructions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card content-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Instruksi Import
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="bi bi-lightbulb me-2"></i>Panduan Import Data Pegawai</h6>
                    <ul class="mb-0">
                        <?php foreach ($content_data['instructions'] as $instruction): ?>
                            <li><?php echo $instruction; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <h6 class="mt-3">Contoh Format Excel:</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role (Opsional)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($content_data['sample_data'] as $sample): ?>
                                <tr>
                                    <td><?php echo $sample[0]; ?></td>
                                    <td><?php echo $sample[1]; ?></td>
                                    <td><?php echo $sample[2] ?: '<em class="text-muted">kosong = pegawai</em>'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Peringatan:</strong> Pastikan file Excel tidak memiliki baris kosong di antara data. Username yang sudah ada akan dilewati.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card content-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-upload me-2"></i>
                    Upload File Excel
                </h5>
            </div>
            <div class="card-body">
                <form action="<?php echo site_url('admin/users/import'); ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="excel_file" class="form-label">Pilih File Excel</label>
                        <input type="file" class="form-control" id="excel_file" name="excel_file"
                            accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">
                            Format yang didukung: .xlsx, .xls, .csv (Max: 2MB)
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-upload me-2"></i>
                            Import Data
                        </button>
                        <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card content-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-download me-2"></i>
                    Download Template
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Download template Excel untuk memudahkan pengisian data pegawai.
                </p>
                <a href="<?php echo site_url('admin/users/download_template'); ?>" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-file-earmark-spreadsheet me-2"></i>
                    Download Template
                </a>
            </div>
        </div>

        <div class="card content-card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-shield-check me-2"></i>
                    Default Password
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info py-2">
                    <strong>Password Default:</strong><br>
                    <code>password123</code>
                </div>
                <p class="text-muted small mb-0">
                    Semua user baru akan menggunakan password default ini. Mereka dapat mengubahnya setelah login pertama.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    // File validation
    document.getElementById('excel_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const allowedTypes = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel',
                'text/csv'
            ];
            const maxSize = 2 * 1024 * 1024; // 2MB

            if (!allowedTypes.includes(file.type)) {
                alert('Format file tidak didukung. Gunakan file Excel (.xlsx, .xls) atau CSV.');
                e.target.value = '';
                return;
            }

            if (file.size > maxSize) {
                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                e.target.value = '';
                return;
            }
        }
    });
</script>