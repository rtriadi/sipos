<?php
// Default stats configuration
$stats_config = isset($stats_config) ? $stats_config : [];

// Override with passed data
if (isset($stats)) $stats_config = $stats;
?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <?php foreach ($stats_config as $stat): ?>
        <div class="col-xl-<?php echo isset($stat['col']) ? $stat['col'] : '4'; ?> col-md-6 mb-3">
            <div class="card stats-card">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-<?php echo isset($stat['color']) ? $stat['color'] : 'primary'; ?> text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                        style="width: 50px; height: 50px;">
                        <i class="bi <?php echo isset($stat['icon']) ? $stat['icon'] : 'bi-bar-chart'; ?> fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small"><?php echo isset($stat['label']) ? $stat['label'] : 'Stat'; ?></div>
                        <div class="h4 mb-0"><?php echo isset($stat['value']) ? $stat['value'] : '0'; ?></div>
                        <?php if (isset($stat['subtitle'])): ?>
                            <small class="text-muted"><?php echo $stat['subtitle']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>