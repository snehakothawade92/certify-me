<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1">Certificate Registry</h2>
        <p class="text-muted small mb-0">Manage, Search, and Audit Issued Digital Credentials</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/create') ?>" class="btn btn-warning fw-bold">
            <i class="fa-solid fa-plus me-1"></i> Issue Certificate
        </a>
    </div>
</div>

<!-- Search & Status Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4">
    <form action="<?= base_url('admin/certificates') ?>" method="GET" class="row g-2">
        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="q" class="form-control bg-light border-0" placeholder="Search by Certificate ID, Recipient Name, Email or Course..." value="<?= esc($search ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select bg-light border-0">
                <option value="">All Statuses</option>
                <option value="active" <?= ($statusFilter === 'active') ? 'selected' : '' ?>>Active Only</option>
                <option value="revoked" <?= ($statusFilter === 'revoked') ? 'selected' : '' ?>>Revoked Only</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-dark w-100 fw-semibold">Filter</button>
        </div>
    </form>
</div>

<!-- Registry Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Certificate ID</th>
                    <th>Recipient Details</th>
                    <th>Course Credential</th>
                    <th>Issue & Expiry</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($certificates)): ?>
                    <?php foreach ($certificates as $cert): ?>
                        <tr>
                            <td>
                                <div class="font-monospace fw-bold text-primary mb-1"><?= esc($cert['certificate_id']) ?></div>
                                <button onclick="navigator.clipboard.writeText('<?= generate_verification_url($cert['certificate_id']) ?>'); alert('Verification URL copied!');" class="btn btn-sm btn-link text-decoration-none p-0 text-muted small">
                                    <i class="fa-solid fa-copy me-1"></i> Copy Link
                                </button>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($cert['recipient_name']) ?></div>
                                <div class="text-muted small"><?= esc($cert['recipient_email'] ?: 'No email provided') ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= esc($cert['course_title']) ?></div>
                                <div class="text-muted small"><?= esc($cert['issuer_name']) ?></div>
                            </td>
                            <td>
                                <div><i class="fa-regular fa-calendar-check text-success me-1"></i> <?= format_certificate_date($cert['issue_date']) ?></div>
                                <div class="text-muted small"><i class="fa-regular fa-calendar-xmark me-1"></i> Exp: <?= format_certificate_date($cert['expiry_date']) ?></div>
                            </td>
                            <td>
                                <?php if ($cert['status'] === 'active'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">Revoked</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= base_url('certificate/view/' . esc($cert['certificate_id'])) ?>" target="_blank" class="btn btn-sm btn-outline-dark" title="View Certificate">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('certificate/print/' . esc($cert['certificate_id'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Print PDF">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                    <?php if ($cert['status'] === 'active'): ?>
                                        <form action="<?= base_url('admin/revoke/' . esc($cert['certificate_id'])) ?>" method="POST" class="d-inline" onsubmit="return confirm('Revoke certificate #<?= esc($cert['certificate_id']) ?>?');">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Revoke Certificate">
                                                <i class="fa-solid fa-ban"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form action="<?= base_url('admin/reactivate/' . esc($cert['certificate_id'])) ?>" method="POST" class="d-inline">
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Reactivate Certificate">
                                                <i class="fa-solid fa-rotate-left"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-folder-open fs-2 mb-2 d-block text-secondary"></i>
                            No certificates matched your query.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
