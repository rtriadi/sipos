<!-- Statistics Cards -->
<?php $this->load->view('components/statistics_cards', ['stats' => $content_data['stats']]); ?>

<!-- Data Table -->
<?php $this->load->view('components/data_table_refactored', ['table_config' => $content_data['table_config']]); ?>

<!-- Drag & Drop Reorder Section -->
<div class="card content-card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-arrows-move me-2"></i>
            Urutkan Tahap Proses
        </h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Petunjuk:</strong> Seret dan jatuhkan tahap untuk mengubah urutan proses.
        </div>

        <div id="sortable-tahap" class="list-group">
            <?php foreach ($content_data['tahap_list'] as $tahap): ?>
                <div class="list-group-item d-flex align-items-center" data-id="<?php echo $tahap->id_tahap; ?>">
                    <i class="bi bi-grip-vertical me-3 text-muted" style="cursor: move;"></i>
                    <div class="flex-grow-1">
                        <strong><?php echo $tahap->nama_tahap; ?></strong>
                        <br>
                        <small class="text-muted">Urutan: <?php echo $tahap->urutan; ?> | Berkas: <?php echo $tahap->total_berkas ?? 0; ?></small>
                    </div>
                    <span class="badge bg-primary"><?php echo $tahap->urutan; ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-3">
            <button type="button" id="save-order" class="btn btn-success">
                <i class="bi bi-check-circle me-2"></i>
                Simpan Urutan
            </button>
        </div>
    </div>
</div>