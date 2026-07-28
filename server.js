const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');

const PORT = 8080;

// Mock session state for preview server
let isLoggedIn = true; // Default logged in for smooth local preview, toggleable via /login and /logout

// Mock database store for local preview server
const certificates = [
    {
        id: 1,
        certificate_id: 'CRT-2026-89AF-3B12',
        recipient_name: 'Sarah Jenkins',
        recipient_email: 'sarah.jenkins@example.com',
        course_title: 'Advanced Web Application Development with CodeIgniter 4',
        issuer_name: 'Certify Me EdTech Academy',
        issue_date: '2026-07-24',
        expiry_date: null,
        status: 'active',
        verification_state: 'VALID',
        verification_message: 'Official authentic certificate verified on the EdTech registry.'
    },
    {
        id: 2,
        certificate_id: 'CRT-2026-44B1-99D2',
        recipient_name: 'Marcus Vance',
        recipient_email: 'marcus.vance@example.com',
        course_title: 'Cloud Architecture & DevOps Deployment',
        issuer_name: 'Certify Me EdTech Academy',
        issue_date: '2026-07-20',
        expiry_date: '2028-07-20',
        status: 'active',
        verification_state: 'VALID',
        verification_message: 'Official authentic certificate verified on the EdTech registry.'
    },
    {
        id: 3,
        certificate_id: 'CRT-2026-12EF-88C4',
        recipient_name: 'Elena Rostova',
        recipient_email: 'elena.rostova@example.com',
        course_title: 'Cybersecurity Foundations & Threat Analysis',
        issuer_name: 'Certify Me EdTech Academy',
        issue_date: '2026-06-15',
        expiry_date: null,
        status: 'revoked',
        verification_state: 'REVOKED',
        verification_message: 'This certificate has been revoked by the issuing authority.'
    }
];

function generateSvgQrCode(data, size = 140, fgColor = '#0a192f', bgColor = '#ffffff') {
    const gridSize = 21;
    const cellSize = size / gridSize;

    let svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${size} ${size}" width="${size}" height="${size}" style="display:block;">`;
    svg += `<rect width="100%" height="100%" fill="${bgColor}" />`;

    const finderPattern = (x, y) => {
        svg += `<rect x="${x * cellSize}" y="${y * cellSize}" width="${7 * cellSize}" height="${7 * cellSize}" fill="${fgColor}" />`;
        svg += `<rect x="${(x + 1) * cellSize}" y="${(y + 1) * cellSize}" width="${5 * cellSize}" height="${5 * cellSize}" fill="${bgColor}" />`;
        svg += `<rect x="${(x + 2) * cellSize}" y="${(y + 2) * cellSize}" width="${3 * cellSize}" height="${3 * cellSize}" fill="${fgColor}" />`;
    };

    finderPattern(0, 0);
    finderPattern(gridSize - 7, 0);
    finderPattern(0, gridSize - 7);

    for (let r = 0; r < gridSize; r++) {
        for (let c = 0; c < gridSize; c++) {
            if ((r < 8 && c < 8) || (r < 8 && c >= gridSize - 8) || (r >= gridSize - 8 && c < 8)) continue;
            if (r === 6 || c === 6) {
                if ((r + c) % 2 === 0) svg += `<rect x="${c * cellSize}" y="${r * cellSize}" width="${cellSize}" height="${cellSize}" fill="${fgColor}" />`;
                continue;
            }
            let charCode = (data.charCodeAt((r + c) % data.length) + r * c) % 2;
            if (charCode === 0) {
                svg += `<rect x="${c * cellSize}" y="${r * cellSize}" width="${cellSize}" height="${cellSize}" fill="${fgColor}" />`;
            }
        }
    }
    svg += `</svg>`;
    return svg;
}

const server = http.createServer((req, res) => {
    const parsedUrl = url.parse(req.url, true);
    const pathname = parsedUrl.pathname;

    // Static Asset Serving
    if (pathname.startsWith('/assets/')) {
        const filePath = path.join(__dirname, 'public', pathname);
        fs.readFile(filePath, (err, data) => {
            if (err) {
                res.writeHead(404, { 'Content-Type': 'text/plain' });
                res.end('File Not Found');
            } else {
                let mimeType = 'text/plain';
                if (filePath.endsWith('.css')) mimeType = 'text/css';
                if (filePath.endsWith('.js')) mimeType = 'application/javascript';
                if (filePath.endsWith('.svg')) mimeType = 'image/svg+xml';
                res.writeHead(200, { 'Content-Type': mimeType });
                res.end(data);
            }
        });
        return;
    }

    // Dynamic QR Endpoint
    if (pathname.startsWith('/certificate/qr/')) {
        const certId = pathname.replace('/certificate/qr/', '');
        const verifyUrl = `http://localhost:${PORT}/verify/${certId}`;
        const svg = generateSvgQrCode(verifyUrl, 140);
        res.writeHead(200, { 'Content-Type': 'image/svg+xml' });
        res.end(svg);
        return;
    }

    // Authentication Routes
    if (pathname === '/login') {
        if (req.method === 'POST') {
            isLoggedIn = true;
            res.writeHead(302, { 'Location': '/admin' });
            res.end();
            return;
        }

        const html = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certify Me - Admin Login</title>
    <link rel="stylesheet" href="/assets/css/verification.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-card { max-width: 420px; width: 100%; margin: 0 auto; background: rgba(30, 41, 59, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; padding: 40px; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; text-transform: uppercase; color: #94a3b8; margin-bottom: 8px; }
        .form-control { width: 100%; background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 12px; padding: 14px 18px; color: #ffffff; font-size: 15px; outline: none; }
        .demo-hint { background: rgba(212, 175, 55, 0.1); border: 1px dashed rgba(212, 175, 55, 0.3); color: #fef08a; padding: 12px; border-radius: 12px; font-size: 13px; margin-top: 24px; text-align: center; }
    </style>
</head>
<body class="verify-page">
    <header class="verify-nav">
        <a href="/" class="verify-brand"><i class="fa-solid fa-certificate" style="color: #d4af37;"></i><span>Certify Me</span></a>
        <a href="/" class="btn-verify-submit" style="padding: 8px 16px; font-size: 13px; text-decoration: none;"><i class="fa-solid fa-globe"></i> Public Portal</a>
    </header>
    <main class="verify-hero">
        <div class="login-card">
            <div style="text-align: center; margin-bottom: 28px;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #d4af37, #aa7c11); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                    <i class="fa-solid fa-user-shield fs-3" style="color: #0f172a;"></i>
                </div>
                <h2 style="font-size: 24px; font-weight: 800; color: #ffffff;">Admin Portal Login</h2>
                <p style="color: #94a3b8; font-size: 14px;">Access Management Dashboard</p>
            </div>
            <form action="/login" method="POST">
                <div class="form-group">
                    <label class="form-label">Username or Email</label>
                    <input type="text" name="username" class="form-control" placeholder="admin" value="admin" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" value="admin123" required>
                </div>
                <button type="submit" class="btn-verify-submit" style="width: 100%; justify-content: center;"><i class="fa-solid fa-right-to-bracket"></i> Sign In to Dashboard</button>
            </form>
            <div class="demo-hint"><i class="fa-solid fa-key me-1"></i> <strong>Default Credentials:</strong><br>Username: <code>admin</code> | Password: <code>admin123</code></div>
        </div>
    </main>
</body>
</html>`;
        res.writeHead(200, { 'Content-Type': 'text/html' });
        res.end(html);
        return;
    }

    if (pathname === '/logout') {
        isLoggedIn = false;
        res.writeHead(302, { 'Location': '/login' });
        res.end();
        return;
    }

    // Certificate View & Print Pages
    if (pathname.startsWith('/certificate/view/') || pathname.startsWith('/certificate/print/')) {
        const certId = pathname.split('/')[3];
        const isPrint = pathname.includes('/print/');
        const cert = certificates.find(c => c.certificate_id.toLowerCase() === certId.toLowerCase()) || certificates[0];

        const html = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate - ${cert.recipient_name} (${cert.certificate_id})</title>
    <link rel="stylesheet" href="/assets/css/certificate.css">
    <link rel="stylesheet" href="/assets/css/print.css" media="print">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="certificate-body">
    <div class="cert-toolbar no-print">
        <a href="/admin/certificates" class="btn-cert-action btn-cert-secondary"><i class="fa-solid fa-arrow-left"></i> Back to Admin Registry</a>
        <a href="/verify/${cert.certificate_id}" class="btn-cert-action btn-cert-secondary" target="_blank"><i class="fa-solid fa-shield-halved"></i> Verify Online</a>
        <button onclick="window.print()" class="btn-cert-action btn-cert-primary"><i class="fa-solid fa-print"></i> Print / Save PDF</button>
    </div>
    <div class="certificate-container">
        <div class="cert-outer-border">
            <svg class="corner-svg corner-tl" viewBox="0 0 100 100" fill="#d4af37"><path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/><circle cx="15" cy="15" r="4"/></svg>
            <svg class="corner-svg corner-tr" viewBox="0 0 100 100" fill="#d4af37"><path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/><circle cx="15" cy="15" r="4"/></svg>
            <svg class="corner-svg corner-bl" viewBox="0 0 100 100" fill="#d4af37"><path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/><circle cx="15" cy="15" r="4"/></svg>
            <svg class="corner-svg corner-br" viewBox="0 0 100 100" fill="#d4af37"><path d="M0,0 L40,0 C20,20 20,20 0,40 Z M10,10 L30,10 L10,30 Z"/><circle cx="15" cy="15" r="4"/></svg>
            <div class="cert-inner-border">
                <header class="cert-header">
                    <div class="cert-logo">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="#d4af37"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-5.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                        <span class="cert-logo-text">${cert.issuer_name}</span>
                    </div>
                    <h1 class="cert-title">Certificate of Achievement</h1>
                    <p class="cert-subtitle">Official Academic & Professional Accreditation</p>
                </header>
                <main class="cert-body">
                    <p class="cert-presented-to">This is proudly presented to</p>
                    <h2 class="recipient-name">${cert.recipient_name}</h2>
                    <div class="cert-line"></div>
                    <p class="cert-description">for successfully completing the advanced professional curriculum and fulfilling all required competencies for <span class="course-name">${cert.course_title}</span></p>
                </main>
                <footer class="cert-footer">
                    <div class="cert-footer-col cert-footer-left">
                        <div class="signature-line"></div>
                        <div class="signature-name">${cert.issue_date}</div>
                        <div class="signature-title">Date of Issuance</div>
                    </div>
                    <div class="cert-footer-col gold-seal-container">
                        <div class="gold-seal-badge"><div class="gold-seal-text">OFFICIAL<br>SEAL<br>VERIFIED</div></div>
                    </div>
                    <div class="cert-footer-col cert-footer-right">
                        <div class="qr-code-box" style="float: right;">
                            ${generateSvgQrCode(`http://localhost:${PORT}/verify/${cert.certificate_id}`, 85)}
                            <div class="cert-id-badge">${cert.certificate_id}</div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    ${isPrint ? '<script>window.addEventListener("DOMContentLoaded", () => setTimeout(() => window.print(), 400));</script>' : ''}
</body>
</html>`;
        res.writeHead(200, { 'Content-Type': 'text/html' });
        res.end(html);
        return;
    }

    // Public Verification Portal Routes
    if (pathname === '/' || pathname === '/verify' || pathname.startsWith('/verify/')) {
        let certId = parsedUrl.query.cert_id || '';
        if (pathname.startsWith('/verify/')) {
            certId = pathname.replace('/verify/', '');
        }

        let searched = false;
        let foundCert = null;

        if (certId.trim() !== '') {
            searched = true;
            foundCert = certificates.find(c => c.certificate_id.toLowerCase() === certId.trim().toLowerCase()) || null;
        }

        const html = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certify Me - Online Verification Portal</title>
    <link rel="stylesheet" href="/assets/css/verification.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="verify-page">
    <header class="verify-nav">
        <a href="/" class="verify-brand">
            <i class="fa-solid fa-certificate" style="color: #d4af37;"></i>
            <span>Certify Me</span>
            <span class="verify-brand-badge">Verification</span>
        </a>
        <a href="${isLoggedIn ? '/admin' : '/login'}" class="btn-verify-submit" style="padding: 8px 16px; font-size: 13px; text-decoration: none;">
            <i class="fa-solid fa-lock"></i> Admin Panel
        </a>
    </header>
    <main class="verify-hero">
        <h1 class="verify-title">Official Certificate Verification Portal</h1>
        <p class="verify-subtitle">Instantly verify the authenticity and credential status of digital certificates issued by Certify Me EdTech Academy.</p>
        <div class="search-box-card">
            <form action="/verify" method="GET" class="search-form">
                <input type="text" name="cert_id" class="search-input" placeholder="Enter Unique Certificate ID (e.g. CRT-2026-89AF-3B12)" value="${certId}" required autocomplete="off">
                <button type="submit" class="btn-verify-submit"><i class="fa-solid fa-magnifying-glass"></i> Verify Now</button>
            </form>
        </div>

        ${searched ? (foundCert ? `
        <div class="result-card">
            <div class="status-badge ${foundCert.status === 'active' ? 'status-badge-valid' : 'status-badge-revoked'}">
                <i class="fa-solid ${foundCert.status === 'active' ? 'fa-circle-check' : 'fa-circle-xmark'}"></i>
                ${foundCert.status === 'active' ? 'AUTHENTIC & VALID' : 'REVOKED CERTIFICATE'}
            </div>
            <p style="color: #cbd5e1; font-size: 15px; margin-bottom: 20px;">${foundCert.verification_message}</p>
            <div class="detail-grid">
                <div class="detail-item"><div class="detail-label">Certificate ID</div><div class="detail-value" style="font-family: monospace; color: #d4af37;">${foundCert.certificate_id}</div></div>
                <div class="detail-item"><div class="detail-label">Recipient Name</div><div class="detail-value">${foundCert.recipient_name}</div></div>
                <div class="detail-item"><div class="detail-label">Course Credential</div><div class="detail-value">${foundCert.course_title}</div></div>
                <div class="detail-item"><div class="detail-label">Issuing Authority</div><div class="detail-value">${foundCert.issuer_name}</div></div>
                <div class="detail-item"><div class="detail-label">Issue Date</div><div class="detail-value">${foundCert.issue_date}</div></div>
            </div>
            ${foundCert.status === 'active' ? `<div style="margin-top: 28px; text-align: center;"><a href="/certificate/view/${foundCert.certificate_id}" class="btn-verify-submit" target="_blank" style="text-decoration: none; display: inline-flex;"><i class="fa-solid fa-file-pdf"></i> View & Print Full Certificate Template</a></div>` : ''}
        </div>` : `
        <div class="result-card" style="border-color: rgba(244,63,94,0.4); text-align: center;">
            <div class="status-badge status-badge-revoked" style="margin: 0 auto 16px auto;"><i class="fa-solid fa-triangle-exclamation"></i> CERTIFICATE NOT FOUND</div>
            <h3 style="font-size: 20px; font-weight: 700;">Invalid Credential Identifier</h3>
            <p style="color: #94a3b8; font-size: 14px;">No certificate record matches ID "${certId}".</p>
        </div>`) : ''}
    </main>
</body>
</html>`;
        res.writeHead(200, { 'Content-Type': 'text/html' });
        res.end(html);
        return;
    }

    // Protected Admin Panel Routes
    if (pathname.startsWith('/admin')) {
        if (!isLoggedIn) {
            res.writeHead(302, { 'Location': '/login' });
            res.end();
            return;
        }

        const isBulk = pathname === '/admin/bulk';
        const isList = pathname === '/admin/certificates';

        let bodyContent = '';
        if (isBulk) {
            bodyContent = `
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div><h2 class="fw-bold mb-1">CSV Bulk Certificate Upload</h2><p class="text-muted small">Upload CSV files to batch generate digital certificates.</p></div>
                <a href="/sample_certificates.csv" download class="btn btn-outline-primary fw-semibold"><i class="fa-solid fa-download me-1"></i> Download Sample CSV</a>
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <form action="/admin/certificates" method="GET">
                    <div class="p-5 border border-2 border-dashed rounded-4 bg-light text-center">
                        <i class="fa-solid fa-file-csv fs-1 text-primary mb-3"></i>
                        <h6 class="fw-bold">Upload CSV Certificate File</h6>
                        <input type="file" class="form-control mt-3 w-50 mx-auto" accept=".csv">
                    </div>
                    <div class="text-end mt-3"><button type="submit" class="btn btn-warning fw-bold px-4"><i class="fa-solid fa-bolt me-1"></i> Import CSV Data</button></div>
                </form>
            </div>`;
        } else if (isList) {
            bodyContent = `
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div><h2 class="fw-bold mb-1">Certificate Registry</h2><p class="text-muted small">Manage & Search All Issued Credentials</p></div>
                <a href="/admin/bulk" class="btn btn-warning fw-bold"><i class="fa-solid fa-file-csv me-1"></i> Bulk Upload</a>
            </div>
            <div class="card border-0 shadow-sm rounded-4 bg-white table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Certificate ID</th><th>Recipient</th><th>Course</th><th>Issue Date</th><th>Status</th><th class="text-end">Actions</th></tr>
                    </thead>
                    <tbody>
                        ${certificates.map(c => `
                        <tr>
                            <td class="font-monospace fw-bold text-primary">${c.certificate_id}</td>
                            <td class="fw-semibold">${c.recipient_name}</td>
                            <td>${c.course_title}</td>
                            <td>${c.issue_date}</td>
                            <td><span class="badge ${c.status === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'} px-3 py-2 rounded-pill">${c.status}</span></td>
                            <td class="text-end">
                                <a href="/certificate/view/${c.certificate_id}" target="_blank" class="btn btn-sm btn-outline-dark me-1"><i class="fa-solid fa-eye"></i> View</a>
                                <a href="/certificate/print/${c.certificate_id}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-print"></i> Print</a>
                            </td>
                        </tr>`).join('')}
                    </tbody>
                </table>
            </div>`;
        } else {
            bodyContent = `
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div><h2 class="fw-bold mb-1">Dashboard Overview</h2><p class="text-muted small mb-0">Certify Me EdTech Analytics & Control Panel</p></div>
                <a href="/admin/bulk" class="btn btn-warning fw-bold"><i class="fa-solid fa-file-csv me-1"></i> Bulk CSV Import</a>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-4"><div class="card border-0 shadow-sm p-3 bg-white rounded-4"><div class="text-uppercase text-muted fw-bold small">Total Certificates</div><div class="fs-2 fw-bold text-dark">${certificates.length}</div></div></div>
                <div class="col-md-4"><div class="card border-0 shadow-sm p-3 bg-white rounded-4"><div class="text-uppercase text-muted fw-bold small">Active Credentials</div><div class="fs-2 fw-bold text-success">${certificates.filter(c => c.status === 'active').length}</div></div></div>
                <div class="col-md-4"><div class="card border-0 shadow-sm p-3 bg-white rounded-4"><div class="text-uppercase text-muted fw-bold small">Revoked Credentials</div><div class="fs-2 fw-bold text-danger">${certificates.filter(c => c.status === 'revoked').length}</div></div></div>
            </div>
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <h5 class="fw-bold mb-3">Quick Navigation</h5>
                <div class="d-flex gap-2">
                    <a href="/admin/certificates" class="btn btn-dark"><i class="fa-solid fa-list me-1"></i> Certificate Registry</a>
                    <a href="/verify/CRT-2026-89AF-3B12" class="btn btn-outline-primary" target="_blank"><i class="fa-solid fa-shield-halved me-1"></i> Test Public Verification</a>
                </div>
            </div>`;
        }

        const html = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certify Me Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; }
        .sidebar { width: 260px; background: #0f172a; min-height: 100vh; color: #fff; position: fixed; top: 0; left: 0; padding: 20px 0; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-brand { padding: 0 24px 20px 24px; font-size: 20px; font-weight: 800; border-bottom: 1px solid rgba(255,255,255,0.1); color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .sidebar-nav { padding: 20px 12px; list-style: none; flex: 1; }
        .sidebar-nav .nav-link { color: #94a3b8; padding: 12px 16px; border-radius: 10px; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active { color: #d4af37; background: rgba(212, 175, 55, 0.15); }
        .sidebar-footer { padding: 16px 24px; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .main-wrapper { margin-left: 260px; padding: 30px; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <a href="/admin" class="sidebar-brand"><i class="fa-solid fa-certificate text-warning"></i><span>Certify Me</span></a>
            <ul class="sidebar-nav">
                <li><a href="/admin" class="nav-link ${pathname === '/admin' ? 'active' : ''}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="/admin/certificates" class="nav-link ${pathname === '/admin/certificates' ? 'active' : ''}"><i class="fa-solid fa-list-check"></i> Registry</a></li>
                <li><a href="/admin/bulk" class="nav-link ${pathname === '/admin/bulk' ? 'active' : ''}"><i class="fa-solid fa-file-csv"></i> CSV Bulk Upload</a></li>
                <li class="mt-4 pt-3 border-top border-secondary"><a href="/" class="nav-link" target="_blank"><i class="fa-solid fa-globe"></i> Public Portal</a></li>
            </ul>
        </div>
        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 13px;">A</div>
                    <div class="text-white small fw-semibold">admin</div>
                </div>
                <a href="/logout" class="btn btn-sm btn-outline-light border-0" title="Logout"><i class="fa-solid fa-right-from-bracket text-danger fs-5"></i></a>
            </div>
        </div>
    </aside>
    <main class="main-wrapper">${bodyContent}</main>
</body>
</html>`;
        res.writeHead(200, { 'Content-Type': 'text/html' });
        res.end(html);
        return;
    }

    res.writeHead(404, { 'Content-Type': 'text/plain' });
    res.end('Not Found');
});

server.listen(PORT, () => {
    console.log(`\n==================================================`);
    console.log(` Certify Me Server with Login Authentication!`);
    console.log(` Login URL:            http://localhost:${PORT}/login`);
    console.log(` Public Verification:  http://localhost:${PORT}/`);
    console.log(` Admin Control Panel:  http://localhost:${PORT}/admin`);
    console.log(` Default Credentials:  Username: admin | Password: admin123`);
    console.log(`==================================================\n`);
});
