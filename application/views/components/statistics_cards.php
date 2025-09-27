<?php

/**
 * Statistics Cards Component
 * Displays statistics in card format
 *
 * Expected data structure:
 * $stats = [
 *     [
 *         'label' => 'Total Items',
 *         'value' => 100,
 *         'icon' => 'bi-graph-up',
 *         'color' => 'primary',
 *         'col' => '3' // Bootstrap column size
 *     ]
 * ];
 */

// Default configuration
$stats = isset($stats) ? $stats : [];
$container_class = isset($container_class) ? $container_class : 'row mb-4';
?>

<?php if (!empty($stats)): ?>
    <div class="<?php echo $container_class; ?>">
        <?php foreach ($stats as $stat): ?>
            <div class="col-md-<?php echo isset($stat['col']) ? $stat['col'] : '3'; ?>">
                <div class="card stats-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-<?php echo isset($stat['color']) ? $stat['color'] : 'primary'; ?> text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                            style="width: 50px; height: 50px;">
                            <i class="bi <?php echo isset($stat['icon']) ? $stat['icon'] : 'bi-bar-chart'; ?> fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small"><?php echo isset($stat['label']) ? $stat['label'] : 'Statistic'; ?></div>
                            <div class="h4 mb-0"><?php echo isset($stat['value']) ? number_format($stat['value']) : '0'; ?></div>
                            <?php if (isset($stat['subtitle'])): ?>
                                <small class="text-muted"><?php echo $stat['subtitle']; ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>