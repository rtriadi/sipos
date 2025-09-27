<!-- Statistics Cards -->
<?php $this->load->view('components/statistics_cards', ['stats' => $content_data['stats']]); ?>

<!-- Data Table -->
<?php $this->load->view('components/data_table_refactored', ['table_config' => $content_data['table_config']]); ?>

<!-- Pagination -->
<?php if (isset($content_data['pagination'])): ?>
    <div class="d-flex justify-content-center mt-4">
        <?php echo $content_data['pagination']; ?>
    </div>
<?php endif; ?>