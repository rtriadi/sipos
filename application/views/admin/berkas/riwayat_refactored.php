<!-- Berkas Information Summary -->
<div class="card content-card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="mb-1">
                    <i class="bi bi-folder me-2 text-primary"></i>
                    <?php echo $berkas->nomor_perkara; ?>
                </h5>
                <p class="mb-0 text-muted">
                    <span class="badge bg-primary me-2"><?php echo $berkas->nama_jenis; ?></span>
                    Dibuat: <?php echo date('d F Y', strtotime($berkas->tanggal_masuk)); ?>
                </p>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?php echo site_url('admin/berkas/detail/' . $berkas->id_berkas); ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye me-1"></i>Detail Berkas
                    </a>
                    <a href="<?php echo site_url('admin/berkas'); ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Complete Tracking History -->
<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-clock-history me-2"></i>
            Riwayat Lengkap Perpindahan Berkas
            <span class="badge bg-primary ms-2"><?php echo count($riwayat_list); ?> aktivitas</span>
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($riwayat_list)): ?>
            <div class="timeline">
                <?php foreach ($riwayat_list as $index => $riwayat): ?>
                    <div class="timeline-item">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <i class="bi bi-arrow-right-circle me-2 text-primary"></i>
                                            <?php echo $riwayat->tahap_info->nama_tahap; ?>
                                            <small class="text-muted">(Urutan: <?php echo $riwayat->tahap_info->urutan; ?>)</small>
                                        </h6>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1 small">
                                                    <i class="bi bi-person-check me-2 text-success"></i>
                                                    <strong>Penerima:</strong> <?php echo $riwayat->penerima_info->nama_lengkap; ?>
                                                </p>
                                                <?php if ($riwayat->user_penyerah): ?>
                                                    <p class="mb-1 small">
                                                        <i class="bi bi-person-dash me-2 text-info"></i>
                                                        <strong>Penyerah:</strong> <?php echo $riwayat->penyerah_info->nama_lengkap; ?>
                                                    </p>
                                                <?php else: ?>
                                                    <p class="mb-1 small">
                                                        <i class="bi bi-plus-circle me-2 text-primary"></i>
                                                        <strong>Berkas Baru:</strong> Pencatatan awal sistem
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 small">
                                                    <i class="bi bi-calendar-event me-2 text-warning"></i>
                                                    <strong>Waktu:</strong> <?php echo date('d F Y, H:i:s', strtotime($riwayat->waktu_serah_terima)); ?>
                                                </p>
                                                <p class="mb-1 small">
                                                    <i class="bi bi-clock me-2 text-muted"></i>
                                                    <strong>Durasi:</strong>
                                                    <?php
                                                    if ($index > 0) {
                                                        $prev_time = strtotime($riwayat_list[$index - 1]->waktu_serah_terima);
                                                        $current_time = strtotime($riwayat->waktu_serah_terima);
                                                        $duration = $current_time - $prev_time;

                                                        $days = floor($duration / (60 * 60 * 24));
                                                        $hours = floor(($duration % (60 * 60 * 24)) / (60 * 60));
                                                        $minutes = floor(($duration % (60 * 60)) / 60);

                                                        if ($days > 0) {
                                                            echo $days . ' hari, ' . $hours . ' jam';
                                                        } elseif ($hours > 0) {
                                                            echo $hours . ' jam, ' . $minutes . ' menit';
                                                        } else {
                                                            echo $minutes . ' menit';
                                                        }
                                                        echo ' dari tahap sebelumnya';
                                                    } else {
                                                        echo 'Tahap awal';
                                                    }
                                                    ?>
                                                </p>
                                            </div>
                                        </div>

                                        <?php if (!empty($riwayat->catatan)): ?>
                                            <div class="mt-2 p-2 bg-light rounded">
                                                <p class="mb-0 small">
                                                    <i class="bi bi-chat-quote me-1 text-muted"></i>
                                                    <strong>Catatan:</strong> <?php echo htmlspecialchars($riwayat->catatan); ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="text-end">
                                        <span class="badge bg-secondary fs-6">
                                            #<?php echo $riwayat->id_riwayat; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Summary Statistics -->
            <div class="mt-4 pt-3 border-top">
                <h6 class="text-muted mb-3">
                    <i class="bi bi-bar-chart me-2"></i>Ringkasan Proses
                </h6>
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="p-2 bg-light rounded">
                            <div class="h5 mb-0 text-primary"><?php echo count($riwayat_list); ?></div>
                            <small class="text-muted">Total Tahap</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 bg-light rounded">
                            <div class="h5 mb-0 text-success">
                                <?php
                                $first_time = strtotime($riwayat_list[0]->waktu_serah_terima);
                                $last_time = strtotime(end($riwayat_list)->waktu_serah_terima);
                                $total_duration = $last_time - $first_time;
                                $total_days = floor($total_duration / (60 * 60 * 24));
                                echo $total_days;
                                ?>
                            </div>
                            <small class="text-muted">Hari Proses</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 bg-light rounded">
                            <div class="h5 mb-0 text-info">
                                <?php
                                $avg_duration = count($riwayat_list) > 1 ? $total_duration / (count($riwayat_list) - 1) : 0;
                                $avg_days = floor($avg_duration / (60 * 60 * 24));
                                echo $avg_days;
                                ?>
                            </div>
                            <small class="text-muted">Rata-rata/Hari</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 bg-light rounded">
                            <div class="h5 mb-0 text-warning">
                                <?php
                                $unique_users = array_unique(array_column($riwayat_list, 'user_bertanggung_jawab'));
                                echo count($unique_users);
                                ?>
                            </div>
                            <small class="text-muted">Pegawai Terlibat</small>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-info-circle display-4 text-muted mb-3"></i>
                <h5 class="text-muted mb-2">Belum Ada Riwayat</h5>
                <p class="text-muted mb-0">Berkas ini belum memiliki riwayat perpindahan.</p>
                <small class="text-muted">Riwayat akan muncul setelah berkas mulai diproses oleh pegawai.</small>
            </div>
        <?php endif; ?>
    </div>
</div>