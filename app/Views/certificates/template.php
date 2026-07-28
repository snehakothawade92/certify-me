<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - <?= esc($certificate['recipient_name']) ?> (<?= esc($certificate['certificate_id']) ?>)</title>
    
    <!-- Core Certificate CSS & Print Stylesheet -->
    <link rel="stylesheet" href="<?= base_url('assets/css/certificate.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/print.css') ?>" media="print">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="certificate-body">

    <!-- Screen Toolbar Controls -->
    <div class="cert-toolbar no-print">
        <a href="<?= base_url('admin/certificates') ?>" class="btn-cert-action btn-cert-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Registry
        </a>
        <a href="<?= base_url('verify/' . esc($certificate['certificate_id'])) ?>" class="btn-cert-action btn-cert-secondary" target="_blank">
            <i class="fa-solid fa-shield-halved"></i> Verify Online
        </a>
        <button onclick="window.print()" class="btn-cert-action btn-cert-primary">
            <i class="fa-solid fa-print"></i> Print / Save PDF
        </button>
    </div>

    <!-- Printable A4 Certificate Container -->
    <div class="certificate-container" id="certificateCanvas">
        <div class="cert-outer-border">
            
            <!-- SVG Ornamental Corner Accents -->
            <svg class="corner-svg corner-tl" viewBox="0 0 100 100" fill="#d4af37">
                <path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/>
                <circle cx="15" cy="15" r="4"/>
            </svg>
            <svg class="corner-svg corner-tr" viewBox="0 0 100 100" fill="#d4af37">
                <path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/>
                <circle cx="15" cy="15" r="4"/>
            </svg>
            <svg class="corner-svg corner-bl" viewBox="0 0 100 100" fill="#d4af37">
                <path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/>
                <circle cx="15" cy="15" r="4"/>
            </svg>
            <svg class="corner-svg corner-br" viewBox="0 0 100 100" fill="#d4af37">
                <path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/>
                <circle cx="15" cy="15" r="4"/>
            </svg>

            <div class="cert-inner-border">
                
                <!-- Certificate Header -->
                <header class="cert-header">
                    <div class="cert-logo">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="#d4af37">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-5.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                        </svg>
                        <span class="cert-logo-text"><?= esc($certificate['issuer_name']) ?></span>
                    </div>
                    <h1 class="cert-title">Certificate of Achievement</h1>
                    <p class="cert-subtitle">Official Academic & Professional Accreditation</p>
                </header>

                <!-- Certificate Body -->
                <main class="cert-body">
                    <p class="cert-presented-to">This is proudly presented to</p>
                    <h2 class="recipient-name"><?= esc($certificate['recipient_name']) ?></h2>
                    <div class="cert-line"></div>
                    <p class="cert-description">
                        for successfully completing the advanced professional curriculum and fulfilling all required competencies for
                        <span class="course-name"><?= esc($certificate['course_title']) ?></span>
                    </p>
                </main>

                <!-- Certificate Footer -->
                <footer class="cert-footer">
                    <!-- Left: Issuance Info & Date -->
                    <div class="cert-footer-col cert-footer-left">
                        <div class="signature-line"></div>
                        <div class="signature-name"><?= format_certificate_date($certificate['issue_date']) ?></div>
                        <div class="signature-title">Date of Issuance</div>
                    </div>

                    <!-- Center: Golden Seal Badge -->
                    <div class="cert-footer-col gold-seal-container">
                        <div class="gold-seal-badge">
                            <div class="gold-seal-text">OFFICIAL<br>SEAL<br>VERIFIED</div>
                        </div>
                    </div>

                    <!-- Right: Dynamic Vector QR Code & Signature -->
                    <div class="cert-footer-col cert-footer-right">
                        <div class="qr-code-box" style="float: right;">
                            <?= render_svg_qr_code(generate_verification_url($certificate['certificate_id']), 85, '#0a192f', '#ffffff') ?>
                            <div class="cert-id-badge"><?= esc($certificate['certificate_id']) ?></div>
                        </div>
                    </div>
                </footer>

            </div>
        </div>
    </div>

    <?php if (!empty($autoPrint) && $autoPrint === true): ?>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => { window.print(); }, 400);
        });
    </script>
    <?php endif; ?>

</body>
</html>
