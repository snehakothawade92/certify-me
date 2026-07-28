<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Certify Me Admin Panel') ?></title>
    
    <!-- Bootstrap 5 CSS & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f1f5f9;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .sidebar {
            width: 260px;
            background: #0f172a;
            min-height: 100vh;
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar-brand {
            padding: 0 24px 20px 24px;
            font-size: 20px;
            font-weight: 800;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-nav {
            padding: 20px 12px;
            list-style: none;
            margin: 0;
            flex: 1;
        }
        .sidebar-nav .nav-link {
            color: #94a3b8;
            padding: 12px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
        }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active {
            color: #ffffff;
            background: rgba(212, 175, 55, 0.15);
        }
        .sidebar-nav .nav-link.active {
            color: #d4af37;
        }
        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .main-wrapper {
            margin-left: 260px;
            padding: 30px;
        }
        @media (max-width: 991px) {
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main-wrapper { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div>
            <a href="<?= base_url('admin') ?>" class="sidebar-brand">
                <i class="fa-solid fa-certificate text-warning"></i>
                <span>Certify Me</span>
            </a>
            <ul class="sidebar-nav">
                <li>
                    <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= (uri_string() === 'admin' || uri_string() === 'admin/dashboard') ? 'active' : '' ?>">
                        <i class="fa-solid fa-chart-pie"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/certificates') ?>" class="nav-link <?= (uri_string() === 'admin/certificates') ? 'active' : '' ?>">
                        <i class="fa-solid fa-list-check"></i> Certificate Registry
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/create') ?>" class="nav-link <?= (uri_string() === 'admin/create') ? 'active' : '' ?>">
                        <i class="fa-solid fa-plus-circle"></i> Issue Single Cert
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/bulk') ?>" class="nav-link <?= (uri_string() === 'admin/bulk') ? 'active' : '' ?>">
                        <i class="fa-solid fa-file-csv"></i> CSV Bulk Upload
                    </a>
                </li>
                <li class="mt-4 pt-3 border-top border-secondary">
                    <a href="<?= base_url('/') ?>" class="nav-link" target="_blank">
                        <i class="fa-solid fa-globe"></i> Public Portal
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 13px;">
                        <?= strtoupper(substr(session()->get('username') ?? 'A', 0, 1)) ?>
                    </div>
                    <div class="text-white small fw-semibold text-truncate" style="max-width: 110px;">
                        <?= esc(session()->get('username') ?? 'Admin') ?>
                    </div>
                </div>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light border-0" title="Logout">
                    <i class="fa-solid fa-right-from-bracket text-danger fs-5"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-wrapper">
        
        <!-- Flash Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
