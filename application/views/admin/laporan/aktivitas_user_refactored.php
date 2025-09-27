<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pegawai</div>
                    <div class="h4 mb-0"><?php echo count($user_activities); ?></div>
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
                    <div class="h4 mb-0"><?php echo array_sum(array_column($user_activities, 'total_berkas')); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-activity fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Aktivitas</div>
                    <div class="h4 mb-0"><?php echo array_sum(array_column($user_activities, 'total_aktivitas')); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 50px; height: 50px;">
                    <i class="bi bi-trophy fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Pegawai Teraktif</div>
                    <div class="h4 mb-0">
                        <?php
                        $max_activities = max(array_column($user_activities, 'total_aktivitas'));
                        echo $max_activities;
                        ?>
                    </div>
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
            Laporan Aktivitas User
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="dataTable" class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Total Berkas</th>
                        <th>Total Aktivitas</th>
                        <th>Aktivitas Terakhir</th>
                        <th>Level Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($user_activities)): ?>
                        <?php foreach ($user_activities as $index => $user): ?>
                            <tr>
                                <td><?php echo ($index + 1); ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                            style="width: 35px; height: 35px; font-size: 14px; font-weight: bold;">
                                            <?php echo strtoupper(substr($user['nama_lengkap'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?php echo $user['nama_lengkap']; ?></div>
                                            <small class="text-muted">@<?php echo $user['username']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <code><?php echo $user['username']; ?></code>
                                </td>
                                <td>
                                    <span class="badge bg-info fs-6"><?php echo $user['total_berkas']; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success fs-6"><?php echo $user['total_aktivitas']; ?></span>
                                </td>
                                <td>
                                    <?php if ($user['aktivitas_terakhir']): ?>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            <?php echo date('d/m/Y H:i', strtotime($user['aktivitas_terakhir'])); ?>
                                        </small>
                                    <?php else: ?>
                                        <small class="text-muted">-</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $activities = $user['total_aktivitas'];
                                    if ($activities >= 50) {
                                        $level = 'Expert';
                                        $color = 'danger';
                                        $icon = 'bi-star-fill';
                                    } elseif ($activities >= 25) {
                                        $level = 'Advanced';
                                        $color = 'warning';
                                        $icon = 'bi-star-half';
                                    } elseif ($activities >= 10) {
                                        $level = 'Intermediate';
                                        $color = 'info';
                                        $icon = 'bi-star';
                                    } elseif ($activities >= 1) {
                                        $level = 'Beginner';
                                        $color = 'secondary';
                                        $icon = 'bi-star';
                                    } else {
                                        $level = 'Inactive';
                                        $color = 'light text-dark';
                                        $icon = 'bi-dash-circle';
                                    }
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?>">
                                        <i class="bi <?php echo $icon; ?> me-1"></i>
                                        <?php echo $level; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="text-center text-muted py-4" colspan="7">
                                <i class="bi bi-inbox display-4 mb-3"></i>
                                <p class="mb-0">Belum ada data aktivitas user</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>