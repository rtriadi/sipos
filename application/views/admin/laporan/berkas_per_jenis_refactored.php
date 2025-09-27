<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Jenis</div>
                    <div class="h4 mb-0"><?php echo count($jenis_stats); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-folder fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Berkas</div>
                    <div class="h4 mb-0"><?php echo array_sum(array_column($jenis_stats, 'total_berkas')); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Berkas Aktif</div>
                    <div class="h4 mb-0"><?php echo array_sum(array_column($jenis_stats, 'berkas_aktif')); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-archive fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Berkas Selesai</div>
                    <div class="h4 mb-0"><?php echo array_sum(array_column($jenis_stats, 'berkas_selesai')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-table me-2"></i>
            Laporan Berkas per Jenis Perkara
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="dataTable" class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Jenis</th>
                        <th>Keterangan</th>
                        <th>Total Berkas</th>
                        <th>Berkas Aktif</th>
                        <th>Berkas Selesai</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jenis_stats)): ?>
                        <?php foreach ($jenis_stats as $index => $jenis): ?>
                            <tr>
                                <td><?php echo ($index + 1); ?></td>
                                <td>
                                    <span class="badge bg-primary"><?php echo $jenis['nama_jenis']; ?></span>
                                </td>
                                <td><?php echo $jenis['keterangan'] ?: '-'; ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo $jenis['total_berkas']; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?php echo $jenis['berkas_aktif']; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo $jenis['berkas_selesai']; ?></span>
                                </td>
                                <td>
                                    <?php
                                    $total = $jenis['total_berkas'];
                                    $percentage = $total > 0 ? round(($jenis['berkas_selesai'] / $total) * 100, 1) : 0;
                                    ?>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: <?php echo $percentage; ?>%"
                                                aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                        <small class="text-muted"><?php echo $percentage; ?>%</small>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="text-center text-muted py-4" colspan="7">
                                <i class="bi bi-inbox display-4 mb-3"></i>
                                <p class="mb-0">Belum ada data jenis berkas</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>