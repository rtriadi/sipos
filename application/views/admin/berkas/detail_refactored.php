<!-- Berkas Information -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card content-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Berkas
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Perkara</label>
                            <p class="mb-0"><?php echo $berkas->nomor_perkara; ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Berkas</label>
                            <p class="mb-0">
                                <span class="badge bg-primary"><?php echo isset($berkas->jenis_info) && $berkas->jenis_info ? $berkas->jenis_info->nama_jenis : 'Jenis Tidak Ditemukan'; ?></span>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <p class="mb-0"><?php echo date('d F Y', strtotime($berkas->tanggal_masuk)); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status Berkas</label>
                            <p class="mb-0">
                                <?php
                                $status_class = 'secondary';
                                if ($berkas->status_berkas === 'aktif') $status_class = 'success';
                                elseif ($berkas->status_berkas === 'selesai') $status_class = 'info';
                                elseif ($berkas->status_berkas === 'ditunda') $status_class = 'warning';
                                ?>
                                <span class="badge bg-<?php echo $status_class; ?> fs-6">
                                    <?php echo ucfirst($berkas->status_berkas); ?>
                                </span>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tahap Proses Saat Ini</label>
                            <p class="mb-0">
                                <?php if (isset($berkas->tahap_info) && $berkas->tahap_info): ?>
                                    <span class="badge bg-secondary"><?php echo $berkas->tahap_info->nama_tahap; ?></span>
                                    <small class="text-muted d-block">Urutan: <?php echo $berkas->tahap_info->urutan; ?></small>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tahap Tidak Ditemukan</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Penanggung Jawab</label>
                            <p class="mb-0">
                                <i class="bi bi-person-circle me-1"></i>
                                <?php echo isset($berkas->user_info) && $berkas->user_info ? $berkas->user_info->nama_lengkap : 'Tidak Ditemukan'; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card content-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-bar-chart me-2"></i>
                    Statistik Berkas
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="h1 text-primary mb-0"><?php echo count($riwayat); ?></div>
                    <small class="text-muted">Total Perpindahan</small>
                </div>
                <hr>
                <div class="small">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Berkas dibuat:</span>
                        <span><?php echo date('d/m/Y H:i', strtotime($berkas->tanggal_masuk)); ?></span>
                    </div>
                    <?php if (!empty($riwayat)): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Terakhir diperbarui:</span>
                            <span><?php echo date('d/m/Y H:i', strtotime(end($riwayat)->waktu_serah_terima)); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Lama proses:</span>
                            <span><?php
                                    $start = strtotime($berkas->tanggal_masuk);
                                    $end = strtotime(end($riwayat)->waktu_serah_terima);
                                    $days = floor(($end - $start) / (60 * 60 * 24));
                                    echo $days . ' hari';
                                    ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Tracking History -->
<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-clock-history me-2"></i>
            Riwayat Perpindahan Terbaru
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($riwayat)): ?>
            <div class="timeline">
                <?php
                // Show only last 5 activities
                $recent_riwayat = array_slice($riwayat, -5);
                foreach ($recent_riwayat as $index => $item):
                    $is_last = ($index === count($recent_riwayat) - 1);
                ?>
                    <div class="timeline-item <?php echo $is_last ? 'success' : ''; ?>">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <?php echo isset($item->tahap_info) && $item->tahap_info ? $item->tahap_info->nama_tahap : 'Tahap Tidak Ditemukan'; ?>
                                            <small class="text-muted">(Urutan: <?php echo isset($item->tahap_info) && $item->tahap_info ? $item->tahap_info->urutan : '-'; ?>)</small>
                                        </h6>
                                        <p class="mb-1 small text-muted">
                                            <i class="bi bi-person me-1"></i>
                                            Diterima oleh: <?php echo isset($item->penerima_info) && $item->penerima_info ? $item->penerima_info->nama_lengkap : 'Tidak Ditemukan'; ?>
                                            <?php if ($item->user_penyerah): ?>
                                                | Diserahkan oleh: <?php echo isset($item->penyerah_info) && $item->penyerah_info ? $item->penyerah_info->nama_lengkap : 'Tidak Ditemukan'; ?>
                                            <?php endif; ?>
                                        </p>
                                        <?php if (!empty($item->catatan)): ?>
                                            <p class="mb-1 small">
                                                <i class="bi bi-chat-quote me-1"></i>
                                                "<?php echo htmlspecialchars($item->catatan); ?>"
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <small class="text-muted">
                                        <?php echo date('d/m/Y H:i', strtotime($item->waktu_serah_terima)); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($riwayat) > 5): ?>
                <div class="text-center mt-3">
                    <a href="<?php echo site_url('admin/berkas/riwayat/' . $berkas->id_berkas); ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-clock-history me-1"></i>
                        Lihat Riwayat Lengkap (<?php echo count($riwayat); ?> aktivitas)
                    </a>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="text-center py-4">
                <i class="bi bi-info-circle display-4 text-muted mb-3"></i>
                <p class="text-muted mb-0">Belum ada riwayat perpindahan untuk berkas ini.</p>
                <small class="text-muted">Riwayat akan muncul setelah berkas mulai diproses.</small>
            </div>
        <?php endif; ?>
    </div>
</div>