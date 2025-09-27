<?php

/**
 * Data Table Component (Refactored)
 * Displays data in table format with actions support
 *
 * Expected data structure:
 * $table_config = [
 *     'title' => 'Table Title',
 *     'icon' => 'bi-table',
 *     'headers' => [
 *         ['label' => 'Column 1'],
 *         ['label' => 'Column 2', 'field' => 'custom_field'],
 *         ['label' => 'Actions', 'type' => 'actions']
 *     ],
 *     'data' => [
 *         ['field1' => 'value1', 'field2' => 'value2', 'id' => 1],
 *         ['field1' => 'value3', 'field2' => 'value4', 'id' => 2]
 *     ],
 *     'actions' => [
 *         ['label' => 'Edit', 'url' => 'edit/{id}', 'icon' => 'bi-pencil', 'variant' => 'primary']
 *     ],
 *     'empty_message' => 'No data available'
 * ];
 */

// Default configuration
$table_config = isset($table_config) ? $table_config : [
    'title' => '',
    'icon' => 'bi-table',
    'headers' => [],
    'data' => [],
    'actions' => [],
    'empty_message' => 'Tidak ada data yang tersedia'
];
?>

<div class="card content-card">
    <?php if (!empty($table_config['title'])): ?>
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi <?php echo $table_config['icon']; ?> me-2"></i>
                <?php echo $table_config['title']; ?>
            </h5>
        </div>
    <?php endif; ?>

    <div class="card-body">
        <div class="table-responsive">
            <table id="dataTable" class="table table-striped table-hover mb-0">
                <?php if (!empty($table_config['headers'])): ?>
                    <thead class="table-dark">
                        <tr>
                            <?php foreach ($table_config['headers'] as $header): ?>
                                <th><?php echo isset($header['label']) ? $header['label'] : ''; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                <?php endif; ?>

                <tbody>
                    <?php if (!empty($table_config['data'])): ?>
                        <?php foreach ($table_config['data'] as $row): ?>
                            <tr>
                                <?php
                                $col_index = 0;
                                foreach ($table_config['headers'] as $header):
                                    $col_index++;
                                    $cell_value = '';
                                ?>
                                    <td>
                                        <?php
                                        // Determine cell content based on header type
                                        if (isset($header['type']) && $header['type'] === 'actions') {
                                            // Render actions
                                            if (!empty($table_config['actions'])) {
                                                foreach ($table_config['actions'] as $action) {
                                                    if (!is_array($action)) continue;

                                                    $row_id = '';
                                                    if (is_array($row) || is_object($row)) {
                                                        $row_id = (isset($row['id']) ? $row['id'] : (isset($row['id_user']) ? $row['id_user'] : (isset($row['id_berkas']) ? $row['id_berkas'] : (isset($row['id_jenis']) ? $row['id_jenis'] : ''))));
                                                    }

                                                    $url = isset($action['url']) ? str_replace('{id}', $row_id, $action['url']) : '#';
                                                    $variant = isset($action['variant']) ? $action['variant'] : 'primary';
                                                    $icon = isset($action['icon']) ? $action['icon'] : 'bi-circle';
                                                    $label = isset($action['label']) ? $action['label'] : 'Action';

                                                    echo '<a href="' . site_url($url) . '" class="btn btn-sm btn-' . $variant . ' me-1" title="' . htmlspecialchars($label) . '">';
                                                    echo '<i class="bi ' . $icon . '"></i>';
                                                    if (isset($action['show_label']) && $action['show_label']) {
                                                        echo ' ' . htmlspecialchars($label);
                                                    }
                                                    echo '</a>';
                                                }
                                            }
                                        } else {
                                            // Render regular data cell
                                            if (isset($header['field']) && is_array($row) && isset($row[$header['field']])) {
                                                $cell_value = $row[$header['field']];
                                            } elseif (is_array($row)) {
                                                // Map by position for associative arrays
                                                $keys = array_keys($row);
                                                if (isset($keys[$col_index - 1])) {
                                                    $key = $keys[$col_index - 1];
                                                    $cell_value = isset($row[$key]) ? $row[$key] : '';
                                                }
                                            } elseif (is_object($row) && isset($header['field'])) {
                                                $cell_value = isset($row->{$header['field']}) ? $row->{$header['field']} : '';
                                            }

                                            // Apply data type formatting
                                            if (isset($header['type'])) {
                                                switch ($header['type']) {
                                                    case 'date':
                                                        echo date('d/m/Y', strtotime($cell_value));
                                                        break;
                                                    case 'datetime':
                                                        echo date('d/m/Y H:i', strtotime($cell_value));
                                                        break;
                                                    case 'status':
                                                        $status_class = 'secondary';
                                                        if (stripos($cell_value, 'aktif') !== false) $status_class = 'success';
                                                        elseif (stripos($cell_value, 'selesai') !== false) $status_class = 'info';
                                                        elseif (stripos($cell_value, 'ditunda') !== false) $status_class = 'warning';
                                                        echo '<span class="badge bg-' . $status_class . '">' . ucfirst($cell_value) . '</span>';
                                                        break;
                                                    case 'html':
                                                        // Allow HTML content without escaping
                                                        echo $cell_value;
                                                        break;
                                                    default:
                                                        echo htmlspecialchars($cell_value);
                                                        break;
                                                }
                                            } else {
                                                // Check if content contains HTML tags (basic check)
                                                if (preg_match('/<[^>]*>/', $cell_value)) {
                                                    // Contains HTML, output as-is
                                                    echo $cell_value;
                                                } else {
                                                    // Plain text, escape for security
                                                    echo htmlspecialchars($cell_value);
                                                }
                                            }
                                        }
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="text-center text-muted py-4" colspan="<?php echo count($table_config['headers']); ?>">
                                <i class="bi bi-inbox display-4 mb-3"></i>
                                <p class="mb-0"><?php echo $table_config['empty_message']; ?></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>