<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Certify Me - Online Verification Portal') ?></title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/verification.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="verify-page">

    <!-- Top Navigation Bar -->
    <header class="verify-nav">
        <a href="<?= base_url('/') ?>" class="verify-brand">
            <i class="fa-solid fa-certificate" style="color: #d4af37;"></i>
            <span>Certify Me</span>
            <span class="verify-brand-badge">Verification</span>
        </a>
        <div>
            <a href="<?= base_url('admin') ?>" class="btn-verify-submit" style="padding: 8px 16px; font-size: 13px; text-decoration: none;">
                <i class="fa-solid fa-lock"></i> Admin Panel
            </a>
        </div>
    </header>

    <!-- Main Hero & Search Box -->
    <main class="verify-hero">
        <h1 class="verify-title">Official Certificate Verification Portal</h1>
        <p class="verify-subtitle">Instantly verify the authenticity and credential status of digital certificates issued by Certify Me EdTech Academy.</p>

        <!-- Search Form Card -->
        <div class="search-box-card">
            <form action="<?= base_url('verify') ?>" method="GET" class="search-form">
                <input type="text" 
                       name="cert_id" 
                       class="search-input" 
                       placeholder="Enter Unique Certificate ID (e.g. CRT-2026-9B4F-82D1)" 
                       value="<?= esc($searchQuery ?? '') ?>"
                       required
                       autocomplete="off">
                <button type="submit" class="btn-verify-submit">
                    <i class="fa-solid fa-magnifying-glass"></i> Verify Now
                </button>
            </form>
        </div>

        <!-- Verification Results Render -->
        <?php if (!empty($searched)): ?>
            <?php if (!empty($certificate)): ?>
                <div class="result-card">
                    
                    <?php if ($certificate['verification_state'] === 'VALID'): ?>
                        <div class="status-badge status-badge-valid">
                            <i class="fa-solid fa-circle-check"></i> AUTHENTIC & VALID
                        </div>
                    <?php elseif ($certificate['verification_state'] === 'REVOKED'): ?>
                        <div class="status-badge status-badge-revoked">
                            <i class="fa-solid fa-circle-xmark"></i> REVOKED CERTIFICATE
                        </div>
                    <?php else: ?>
                        <div class="status-badge status-badge-expired">
                            <i class="fa-solid fa-triangle-exclamation"></i> EXPIRED CREDENTIAL
                        </div>
                    <?php endif; ?>

                    <p style="color: #cbd5e1; font-size: 15px; margin-bottom: 20px; line-height: 1.5;">
                        <?= esc($certificate['verification_message']) ?>
                    </p>

                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">Certificate ID</div>
                            <div class="detail-value" style="font-family: monospace; color: #d4af37;"><?= esc($certificate['certificate_id']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Recipient Name</div>
                            <div class="detail-value"><?= esc($certificate['recipient_name']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Course / Credential</div>
                            <div class="detail-value"><?= esc($certificate['course_title']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Issuing Authority</div>
                            <div class="detail-value"><?= esc($certificate['issuer_name']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Issue Date</div>
                            <div class="detail-value"><?= format_certificate_date($certificate['issue_date']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Expiration Date</div>
                            <div class="detail-value"><?= format_certificate_date($certificate['expiry_date']) ?></div>
                        </div>
                    </div>

                    <?php if ($certificate['verification_state'] === 'VALID'): ?>
                    <div style="margin-top: 28px; text-align: center;">
                        <a href="<?= base_url('certificate/view/' . esc($certificate['certificate_id'])) ?>" 
                           class="btn-verify-submit" 
                           target="_blank" 
                           style="text-decoration: none; display: inline-flex;">
                            <i class="fa-solid fa-file-pdf"></i> View & Print Full Certificate Template
                        </a>
                    </div>
                    <?php endif; ?>

                </div>
            <?php else: ?>
                <div class="result-card" style="border-color: rgba(244, 63, 94, 0.4); text-align: center;">
                    <div class="status-badge status-badge-revoked" style="margin: 0 auto 16px auto;">
                        <i class="fa-solid fa-triangle-exclamation"></i> CERTIFICATE NOT FOUND
                    </div>
                    <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 8px;">Invalid Credential Identifier</h3>
                    <p style="color: #94a3b8; font-size: 14px; max-width: 480px; margin: 0 auto;">
                        No certificate record matches ID "<strong><?= esc($searchQuery) ?></strong>". Please check for typos or contact the issuing authority.
                    </p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </main>

    <footer style="text-align: center; padding: 20px; color: #64748b; font-size: 13px;">
        &copy; <?= date('Y') ?> Certify Me EdTech Portal. All rights reserved. Secured with cryptographic verification.
    </footer>

</body>
</html>
