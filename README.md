# 🎓 Certify Me — Digital Certificate Issuance & Verification Portal

[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Framework](https://img.shields.io/badge/Framework-CodeIgniter%204-EF4223?style=flat-square&logo=codeigniter&logoColor=white)](https://codeigniter.com)
[![Database](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com)
[![Node.js Preview](https://img.shields.io/badge/Preview%20Server-Node.js%20(Zero%20Dep)-339933?style=flat-square&logo=node.js&logoColor=white)](https://nodejs.org)
[![License](https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square)](LICENSE)

**Certify Me** is an enterprise-grade digital certificate issuance and online verification system. Built for educational institutions, academies, bootcamps, and certification bodies, it enables automated certificate generation, QR code verification, single/bulk certificate management, credential revocation, and seamless public verification.

---

## ✨ Key Features

- 🔍 **Public Online Verification Portal**: Real-time validation of certificate credentials using unique Certificate IDs (e.g. `CRT-2026-89AF-3B12`).
- 📜 **Printable & Shareable Digital Certificates**: High-resolution, responsive certificate renderer equipped with print-optimized CSS (`@media print`) for PDF downloads and physical printing.
- 📱 **Automated SVG QR Code Generation**: Instant QR code generation linking straight to the certificate's live online verification page.
- ⚡ **Bulk Certificate Issuance (CSV)**: Batch processing engine to issue hundreds of certificates in seconds via CSV import.
- 🛡️ **Admin Control Panel**: Comprehensive dashboard to manage, issue, search, filter, and revoke certificates.
- 🔐 **Secure Authentication**: Built-in authentication system with password hashing (`Bcrypt`) and protected session middleware.
- 🚀 **Dual Execution Mode**:
  - **Full Production Stack**: PHP 8.1+ & CodeIgniter 4 MVC framework powered by MySQL/MariaDB.
  - **Zero-Dependency Preview Server**: Standalone Node.js server (`server.js`) for instant local testing and preview without PHP/MySQL prerequisites.
- 🌐 **Hostinger & Shared Hosting Ready**: Built-in root `.htaccess` rewrites and dedicated deployment documentation.

---

## 📁 Project Structure

```
certify-me/
├── app/
│   ├── Config/              # CodeIgniter 4 Configuration Files
│   ├── Controllers/         # Application Controllers
│   │   ├── AdminController.php         # Admin Dashboard & Management
│   │   ├── AuthController.php          # Admin Login / Logout Actions
│   │   ├── BulkIssuanceController.php  # CSV Import Processing
│   │   ├── CertificateController.php   # Single Issuance & Viewing
│   │   └── VerificationController.php # Public Search & Verification
│   ├── Filters/             # Authentication & Request Filters
│   ├── Helpers/             # Helper Functions (QR generator, formatting)
│   ├── Models/              # Data Models (CertificateModel, UserModel)
│   └── Views/               # HTML5 Templates & Glassmorphism UI
│       ├── admin/           # Admin Dashboard Views
│       ├── auth/            # Login Interface
│       ├── certificates/    # Certificate Rendering Layouts
│       ├── layouts/         # Base Master Views
│       └── verification/    # Public Verification Portal Views
├── database/
│   └── schema.sql           # Complete Database Schema & Initial Seeders
├── public/                  # Public Web Root (CSS, JS, Assets, index.php)
├── .env                     # Environment Configuration Settings
├── .htaccess                # Apache Rewrite Rules for Subfolder Transparent Forwarding
├── HOSTINGER_DEPLOYMENT.md  # Step-by-Step Hosting Deployment Guide
├── package.json             # Node.js Server Command Configuration
├── sample_certificates.csv  # Template CSV File for Bulk Import
├── server.js                # Standalone Node.js Preview Server
└── spark                    # CodeIgniter 4 CLI Utility
```

---

## ⚡ Quick Start

### Option 1: Standalone Node.js Preview Server (No PHP/MySQL Required)

For rapid demonstration and UI evaluation, launch the zero-dependency Node.js mock server:

```bash
# 1. Clone the repository
git clone https://github.com/your-repo/certify-me.git
cd certify-me

# 2. Run the preview server
npm start
# or: node server.js
```

Open your browser and navigate to **`http://localhost:8080`**.

---

### Option 2: Full Production Setup (PHP 8.1+ CodeIgniter 4 & MySQL)

#### 1. Requirements
- **PHP**: 8.1 or higher (with `intl`, `mbstring`, `mysqli` extensions enabled)
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Composer**: (Optional for package management)

#### 2. Database Initialization
1. Create a MySQL database (e.g. `certify_me_db`).
2. Import `database/schema.sql` using phpMyAdmin or MySQL CLI:

```bash
mysql -u root -p certify_me_db < database/schema.sql
```

#### 3. Environment Configuration
Copy `.env` (or configure existing `.env`) with your local environment settings:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = certify_me_db
database.default.username = root
database.default.password = 

database.default.DBDriver = MySQLi
```

#### 4. Launch Application
Run the built-in CodeIgniter CLI development server:

```bash
php spark serve --port 8080
```

Visit **`http://localhost:8080`** in your web browser.

---

## 🔑 Default Credentials & Test Data

### Admin Login
- **Login URL**: `/admin/login` (or `/login`)
- **Username**: `admin`
- **Password**: `admin123`

### Sample Verification Certificate IDs
Use these pre-seeded IDs on the public verification portal:

| Certificate ID | Recipient | Course Title | Status |
| :--- | :--- | :--- | :--- |
| `CRT-2026-89AF-3B12` | Sarah Jenkins | Advanced Web Application Development with CodeIgniter 4 | ✅ **Valid** |
| `CRT-2026-44B1-99D2` | Marcus Vance | Cloud Architecture & DevOps Deployment | ✅ **Valid** |
| `CRT-2026-12EF-88C4` | Elena Rostova | Cybersecurity Foundations & Threat Analysis | ❌ **Revoked** |

---

## 📥 Bulk CSV Issuance Format

To issue certificates in bulk via the Admin Panel (`/admin/bulk-issuance`), upload a CSV file following this structure:

```csv
recipient_name,recipient_email,course_title,issuer_name,issue_date,expiry_date
John Doe,john.doe@example.com,Full-Stack Web Development,Certify Me Academy,2026-07-25,
Jane Smith,jane.smith@example.com,Data Science & AI Engineering,Certify Me Academy,2026-07-20,2028-07-20
```

> 💡 Refer to [`sample_certificates.csv`](file:///c:/Users/acer/Desktop/project/certify%20me/sample_certificates.csv) included in the root directory for a ready-to-use template.

---

## 🚀 Deployment Guide (Hostinger / Apache)

Deploying on shared hosting like **Hostinger**?

1. Refer to the comprehensive step-by-step deployment guide in [`HOSTINGER_DEPLOYMENT.md`](file:///c:/Users/acer/Desktop/project/certify%20me/HOSTINGER_DEPLOYMENT.md).
2. The root `.htaccess` is pre-configured to handle document root forwarding transparently to `/public`.

---

## 🛠️ Security Features

- **XSS & SQL Injection Defense**: Built-in query binding and HTML escaping helper across all views.
- **CSRF Protection**: Native CSRF token verification enabled on input forms.
- **Credential Integrity**: Secure password verification via PHP `password_hash()` and `password_verify()` (`Bcrypt`).
- **Access Control**: Session-based `AuthFilter` enforcing administrator authorization across administrative routes.

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).

---

<p align="center">
  Made with ❤️ by <strong>Certify Me Team</strong>
</p>
