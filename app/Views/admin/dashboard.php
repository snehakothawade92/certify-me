<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Overview</h2>
        <p class="text-muted small mb-0">Certify Me EdTech System Analytics & Issuance Control</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/create') ?>" class="btn btn-warning fw-bold">
            <i class="fa-solid fa-plus me-1"></i> New Certificate
        </a>
        <a href="<?= base_url('admin/bulk') ?>" class="btn btn-outline-dark fw-semibold">
            <i class="fa-solid fa-file-csv me-1"></i> Bulk Upload
        </a>
    </div>
</div>

<!-- Stats Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Total Issued</div>
                    <div class="fs-3 fw-bold text-dark mt-1"><?= esc($analytics['total_issued'] ?? 0) ?></div>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                    <i class="fa-solid fa-award fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Active Valid</div>
                    <div class="fs-3 fw-bold text-success mt-1"><?= esc($analytics['active_valid'] ?? 0) ?></div>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle">
                    <i class="fa-solid fa-circle-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Revoked</div>
                    <div class="fs-3 fw-bold text-danger mt-1"><?= esc($analytics['revoked'] ?? 0) ?></div>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-circle">
                    <i class="fa-solid fa-ban fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Expired</div>
                    <div class="fs-3 fw-bold text-warning mt-1"><?= esc($analytics['expired'] ?? 0) ?></div>
                </div>
                <div class="bg-warning-subtle text-warning p-3 rounded-circle">
                    <i class="fa-solid fa-clock fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Certificates Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
        <h5 class="fw-bold mb-0">Recently Issued Certificates</h5>
        <a href="<?= base_url('admin/certificates') ?>" class="btn btn-sm btn-light">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Certificate ID</th>
                    <th>Recipient</th>
                    <th>Course Title</th>
                    <th>Issue Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentCertificates)): ?>
                    <?php foreach ($recentCertificates as $cert): ?>
                        <tr>
                            <td class="font-monospace fw-bold text-primary"><?= esc($cert['certificate_id']) ?></td>
                            <td class="fw-semibold"><?= esc($cert['recipient_name']) ?></td>
                            <td><?= esc($cert['course_title']) ?></td>
                            <td><?= format_certificate_date($cert['issue_date']) ?></td>
                            <td>
                                <?php if ($cert['status'] === 'active'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">Revoked</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('certificate/view/' . esc($cert['certificate_id'])) ?>" target="_blank" class="btn btn-sm btn-outline-dark me-1" title="View Certificate">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="<?= base_url('certificate/print/' . esc($cert['certificate_id'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Print PDF">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No certificates issued yet. Create or import your first record!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
