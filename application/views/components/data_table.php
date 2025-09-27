<?php
// Default table configuration
$table_config = isset($table_config) ? $table_config : [
    'id' => 'dataTable',
    'class' => 'table table-striped table-hover mb-0',
    'headers' => [],
    'data' => [],
    'empty_message' => 'Tidak ada data yang tersedia',
    'actions' => []
];

// Override with passed data
if (isset($table_id)) $table_config['id'] = $table_id;
if (isset($table_class)) $table_config['class'] = $table_class;
if (isset($headers)) $table_config['headers'] = $headers;
if (isset($table_data)) $table_config['data'] = $table_data;
if (isset($empty_message)) $table_config['empty_message'] = $empty_message;
if (isset($table_actions)) $table_config['actions'] = $table_actions;
?>

<div class="card content-card">
    <?php if (isset($table_config['title'])): ?>
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi <?php echo isset($table_config['icon']) ? $table_config['icon'] : 'bi-table'; ?> me-2"></i>
                <?php echo $table_config['title']; ?>
            </h5>
        </div>
    <?php endif; ?>

    <div class="card-body">
        <div class="table-responsive">
            <table id="<?php echo $table_config['id']; ?>" class="<?php echo $table_config['class']; ?>">
                <?php if (!empty($table_config['headers'])): ?>
                    <thead class="table-dark">
                        <tr>
                            <?php foreach ($table_config['headers'] as $header): ?>
                                <th><?php echo isset($header['label']) ? $header['label'] : $header; ?></th>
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
                                ?>
                                    <td>
                                        <?php
                                        // Get value based on header type
                                        if (isset($header['type']) && $header['type'] === 'actions') {
                                            // Handle actions column
                                            if (!empty($table_config['actions'])) {
                                                foreach ($table_config['actions'] as $action) {
                                                    if (!is_array($action)) continue;

                                                    // Get ID from row - try different field names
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
                                            // Handle regular data columns
                                            $value = '';

                                            if (isset($header['field']) && is_array($row) && isset($row[$header['field']])) {
                                                $value = $row[$header['field']];
                                            } elseif (is_array($row)) {
                                                // Try to map by position for associative arrays
                                                $keys = array_keys($row);
                                                if (isset($keys[$col_index - 1])) {
                                                    $key = $keys[$col_index - 1];
                                                    $value = isset($row[$key]) ? $row[$key] : '';
                                                }
                                            } elseif (is_object($row)) {
                                                // Handle object data
                                                if (isset($header['field']) && isset($row->{$header['field']})) {
                                                    $value = $row->{$header['field']};
                                                }
                                            }

                                            // Handle special data types
                                            if (isset($header['type'])) {
                                                switch ($header['type']) {
                                                    case 'date':
                                                        echo date('d/m/Y', strtotime($value));
                                                        break;
                                                    case 'datetime':
                                                        echo date('d/m/Y H:i', strtotime($value));
                                                        break;
                                                    case 'status':
                                                        $status_class = 'secondary';
                                                        if (stripos($value, 'aktif') !== false) $status_class = 'success';
                                                        elseif (stripos($value, 'selesai') !== false) $status_class = 'info';
                                                        elseif (stripos($value, 'ditunda') !== false) $status_class = 'warning';
                                                        echo '<span class="badge bg-' . $status_class . '">' . ucfirst($value) . '</span>';
                                                        break;
                                                    default:
                                                        echo htmlspecialchars($value);
                                                        break;
                                                }
                                            } else {
                                                echo htmlspecialchars($value);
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