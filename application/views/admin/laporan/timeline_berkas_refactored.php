<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-folder fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Berkas</div>
                    <div class="h4 mb-0"><?php echo count($timeline_data); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Perpindahan</div>
                    <div class="h4 mb-0"><?php echo array_sum(array_column($timeline_data, 'total_perpindahan')); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-calendar-event fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Rata-rata Durasi</div>
                    <div class="h4 mb-0">
                        <?php
                        $durations = array_filter(array_column($timeline_data, 'durasi_proses'));
                        $avg_duration = !empty($durations) ? round(array_sum($durations) / count($durations), 1) : 0;
                        echo $avg_duration;
                        ?>
                    </div>
                    <small class="text-muted">hari</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-lightning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Proses Tercepat</div>
                    <div class="h4 mb-0">
                        <?php
                        $durations = array_filter(array_column($timeline_data, 'durasi_proses'));
                        $min_duration = !empty($durations) ? min($durations) : 0;
                        echo $min_duration;
                        ?>
                    </div>
                    <small class="text-muted">hari</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Timeline Data -->
<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-timeline me-2"></i>
            Timeline Perpindahan Berkas
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($timeline_data)): ?>
            <div class="timeline">
                <?php foreach ($timeline_data as $index => $item): ?>
                    <div class="timeline-item">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <i class="bi bi-folder me-2 text-primary"></i>
                                            <?php echo $item['berkas']->nomor_perkara; ?>
                                            <small class="text-muted">(<?php echo $item['total_perpindahan']; ?> perpindahan)</small>
                                        </h6>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <p class="mb-1 small">
                                                    <i class="bi bi-tags me-2 text-info"></i>
                                                    <strong>Jenis:</strong> <?php echo $item['berkas']->nama_jenis; ?>
                                                </p>
                                                <p class="mb-1 small">
                                                    <i class="bi bi-calendar-plus me-2 text-success"></i>
                                                    <strong>Dibuat:</strong> <?php echo date('d F Y', strtotime($item['berkas']->tanggal_masuk)); ?>
                                                </p>
                                            </div>
                                            <div class="col-md-4">
                                                <p class="mb-1 small">
                                                    <i class="bi bi-person-circle me-2 text-warning"></i>
                                                    <strong>Penanggung Jawab:</strong> <?php echo $item['berkas']->penanggung_jawab ?? 'Tidak ada'; ?>
                                                </p>
                                                <p class="mb-1 small">
                                                    <i class="bi bi-flag me-2 text-danger"></i>
                                                    <strong>Status:</strong>
                                                    <span class="badge bg-<?php echo $item['berkas']->status_berkas === 'aktif' ? 'success' : 'secondary'; ?>">
                                                        <?php echo ucfirst($item['berkas']->status_berkas); ?>
                                                    </span>
                                                </p>
                                            </div>
                                            <div class="col-md-4">
                                                <p class="mb-1 small">
                                                    <i class="bi bi-clock me-2 text-primary"></i>
                                                    <strong>Durasi Proses:</strong>
                                                    <?php if ($item['durasi_proses']): ?>
                                                        <span class="badge bg-info"><?php echo $item['durasi_proses']; ?> hari</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Belum selesai</span>
                                                    <?php endif; ?>
                                                </p>
                                                <p class="mb-1 small">
                                                    <i class="bi bi-activity me-2 text-success"></i>
                                                    <strong>Tahap Saat Ini:</strong> <?php echo $item['berkas']->nama_tahap; ?>
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Recent Activities -->
                                        <?php if (!empty($item['riwayat'])): ?>
                                            <div class="mt-2">
                                                <small class="text-muted fw-bold">Aktivitas Terbaru:</small>
                                                <div class="mt-1">
                                                    <?php
                                                    $recent_activities = array_slice($item['riwayat'], -3); // Last 3 activities
                                                    foreach ($recent_activities as $activity):
                                                    ?>
                                                        <div class="d-flex align-items-center mb-1">
                                                            <i class="bi bi-arrow-right-circle text-primary me-1" style="font-size: 10px;"></i>
                                                            <small class="text-muted">
                                                                <?php echo date('d/m H:i', strtotime($activity->waktu_serah_terima)); ?> -
                                                                <?php echo $activity->user_penyerah ? 'Diserahkan' : 'Dicatat'; ?>
                                                                ke <?php echo $activity->nama_tahap; ?>
                                                            </small>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="text-end">
                                        <a href="<?php echo site_url('admin/berkas/detail/' . $item['berkas']->id_berkas); ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-timeline display-4 text-muted mb-3"></i>
                <h5 class="text-muted mb-2">Belum Ada Timeline</h5>
                <p class="text-muted mb-0">Belum ada berkas yang memiliki riwayat perpindahan.</p>
                <small class="text-muted">Timeline akan muncul setelah berkas mulai diproses oleh pegawai.</small>
            </div>
        <?php endif; ?>
    </div>
</div>