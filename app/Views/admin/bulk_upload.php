<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1">CSV Bulk Certificate Issuance</h2>
        <p class="text-muted small mb-0">Upload CSV file to issue dozens or hundreds of digital certificates in one step.</p>
    </div>
    <a href="<?= base_url('admin/sample-csv') ?>" class="btn btn-outline-primary fw-semibold">
        <i class="fa-solid fa-download me-1"></i> Download Sample CSV Template
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-cloud-arrow-up text-warning me-2"></i> Select CSV File</h5>

            <form action="<?= base_url('admin/bulk') ?>" method="POST" enctype="multipart/form-data">
                
                <div class="mb-4 text-center p-5 border border-2 border-dashed rounded-4 bg-light">
                    <i class="fa-solid fa-file-csv fs-1 text-primary mb-3"></i>
                    <h6 class="fw-bold">Drag & Drop your CSV file here</h6>
                    <p class="text-muted small mb-3">Only .csv spreadsheet files are accepted</p>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/certificates') ?>" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-warning fw-bold px-4">
                        <i class="fa-solid fa-bolt me-1"></i> Process Bulk Import
                    </button>
                </div>

            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-info me-2"></i> CSV Column Schema</h5>
            <p class="text-muted small">Ensure your CSV header row matches the following column names exact order:</p>

            <ul class="list-group list-group-flush mb-3 small">
                <li class="list-group-item d-flex justify-content-between">
                    <span class="fw-mono font-monospace fw-bold text-dark">recipient_name</span>
                    <span class="badge bg-danger-subtle text-danger">Required</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="fw-mono font-monospace fw-bold text-dark">course_title</span>
                    <span class="badge bg-danger-subtle text-danger">Required</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="fw-mono font-monospace fw-bold text-dark">recipient_email</span>
                    <span class="badge bg-secondary-subtle text-secondary">Optional</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="fw-mono font-monospace fw-bold text-dark">issue_date</span>
                    <span class="badge bg-secondary-subtle text-secondary">YYYY-MM-DD</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="fw-mono font-monospace fw-bold text-dark">expiry_date</span>
                    <span class="badge bg-secondary-subtle text-secondary">YYYY-MM-DD</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="fw-mono font-monospace fw-bold text-dark">issuer_name</span>
                    <span class="badge bg-secondary-subtle text-secondary">Optional</span>
                </li>
            </ul>

            <div class="alert alert-warning small mb-0">
                <i class="fa-solid fa-shield-halved me-1"></i> Unique Certificate IDs will be automatically generated and assigned to each row during processing.
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
