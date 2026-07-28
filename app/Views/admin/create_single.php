<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h2 class="fw-bold mb-1">Issue Single Certificate</h2>
    <p class="text-muted small mb-0">Fill out credential details to generate a unique verifiable certificate.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            
            <form action="<?= base_url('admin/create') ?>" method="POST">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Recipient Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="recipient_name" class="form-control" placeholder="e.g. Eleanor Vance" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Recipient Email</label>
                        <input type="email" name="recipient_email" class="form-control" placeholder="e.g. eleanor@example.com">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Course or Credential Title <span class="text-danger">*</span></label>
                        <input type="text" name="course_title" class="form-control" placeholder="e.g. Full Stack Web Development & CodeIgniter 4 Architecture" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Issuing Organization / Academy</label>
                        <input type="text" name="issuer_name" class="form-control" value="Certify Me EdTech Academy">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Issue Date</label>
                        <input type="date" name="issue_date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Expiry Date (Optional)</label>
                        <input type="date" name="expiry_date" class="form-control">
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/certificates') ?>" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-warning fw-bold px-4">
                        <i class="fa-solid fa-certificate me-1"></i> Issue Certificate Now
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
