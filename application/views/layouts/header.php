<?php
// Default header configuration
$header_config = isset($header_data) ? $header_data : (isset($header_config) ? $header_config : [
    'title' => '',
    'subtitle' => '',
    'icon' => 'bi-file-earmark-text',
    'breadcrumb' => [],
    'actions' => []
]);

// Override with passed data (backward compatibility)
if (isset($title)) $header_config['title'] = $title;
if (isset($subtitle)) $header_config['subtitle'] = $subtitle;
if (isset($icon)) $header_config['icon'] = $icon;
if (isset($breadcrumb)) $header_config['breadcrumb'] = $breadcrumb;
if (isset($actions)) $header_config['actions'] = $actions;
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <?php if (!empty($header_config['title'])): ?>
            <h2 class="mb-1">
                <i class="bi <?php echo isset($header_config['icon']) ? $header_config['icon'] : 'bi-file-earmark-text'; ?> me-2 text-primary"></i>
                <?php echo $header_config['title']; ?>
            </h2>
        <?php endif; ?>

        <?php if (!empty($header_config['breadcrumb'])): ?>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom mb-0">
                    <?php foreach ($header_config['breadcrumb'] as $index => $crumb): ?>
                        <?php if ($index === count($header_config['breadcrumb']) - 1): ?>
                            <li class="breadcrumb-item active"><?php echo $crumb['label']; ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item">
                                <a href="<?php echo isset($crumb['url']) ? site_url($crumb['url']) : '#'; ?>" class="text-decoration-none">
                                    <?php echo $crumb['label']; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>

        <?php if (!empty($header_config['subtitle'])): ?>
            <p class="text-muted mt-2 mb-0"><?php echo $header_config['subtitle']; ?></p>
        <?php endif; ?>
    </div>

    <?php if (!empty($header_config['actions'])): ?>
        <div>
            <?php foreach ($header_config['actions'] as $action): ?>
                <?php if (isset($action['dropdown']) && $action['dropdown']): ?>
                    <div class="dropdown d-inline-block">
                        <button class="btn btn-<?php echo isset($action['variant']) ? $action['variant'] : 'primary'; ?> dropdown-toggle me-2" type="button" data-bs-toggle="dropdown">
                            <i class="bi <?php echo isset($action['icon']) ? $action['icon'] : 'bi-plus'; ?> me-1"></i>
                            <?php echo isset($action['label']) ? $action['label'] : 'Actions'; ?>
                        </button>
                        <ul class="dropdown-menu">
                            <?php foreach ($action['items'] as $item): ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo isset($item['url']) ? site_url($item['url']) : '#'; ?>">
                                        <i class="bi <?php echo isset($item['icon']) ? $item['icon'] : 'bi-circle'; ?> me-2"></i>
                                        <?php echo isset($item['label']) ? $item['label'] : 'Action'; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?php echo isset($action['url']) ? site_url($action['url']) : '#'; ?>"
                        class="btn btn-<?php echo isset($action['variant']) ? $action['variant'] : 'primary'; ?> me-2">
                        <i class="bi <?php echo isset($action['icon']) ? $action['icon'] : 'bi-plus'; ?> me-1"></i>
                        <?php echo isset($action['label']) ? $action['label'] : 'Action'; ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>