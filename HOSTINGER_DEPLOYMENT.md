# Hostinger Deployment Guide - Certify Me

This guide provides step-by-step instructions to deploy the **Certify Me** CodeIgniter 4 application on Hostinger Shared Hosting or Cloud Hosting.

---

## Step 1: Database Setup on Hostinger hPanel

1. Log into your **Hostinger hPanel** dashboard.
2. Go to **Databases** -> **Management** (or MySQL Databases).
3. Create a new MySQL Database:
   - **Database Name**: e.g., `u123456789_certify`
   - **Username**: e.g., `u123456789_admin`
   - **Password**: `YourStrongPasswordHere`
4. Click **Create**. Note down these database credentials.
5. Click **Enter phpMyAdmin** next to your new database.
6. In phpMyAdmin, click **Import** tab on the top menu.
7. Click **Choose File**, select `database/schema.sql` from this project folder, and click **Go** to create the tables and seed initial data.

---

## Step 2: Upload Application Files

1. Compress all files in `certify me` directory into a `.zip` archive (e.g. `certify_me.zip`).
2. In Hostinger hPanel, go to **Files** -> **File Manager**.
3. Open `public_html` directory for your target domain (or subdomain `certify.yourdomain.com`).
4. Upload `certify_me.zip` and extract it directly into `public_html`.

---

## Step 3: Configure Public Web Root & `.htaccess`

Hostinger serves content from `public_html`. Since CodeIgniter 4 uses a `/public` subfolder for security, choose one of two options:

### Recommended Option A: Use Root `.htaccess` (Already Included!)
The included root `.htaccess` automatically forwards requests from `public_html` into `public_html/public/` transparently:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### Option B: Point Domain Document Root in Hostinger
If your Hostinger plan allows changing document root:
- Go to **Domains** -> **Subdomains / Domains** -> Edit Document Root to point to `public_html/public`.

---

## Step 4: Update Production `.env` File

1. In Hostinger File Manager, open the `.env` file (or rename `.env.example` to `.env`).
2. Update the environment and database settings:

```ini
CI_ENVIRONMENT = production

# Your Hostinger Domain URL
app.baseURL = 'https://yourdomain.com/'

# Hostinger Database Connection
database.default.hostname = localhost
database.default.database = u123456789_certify
database.default.username = u123456789_admin
database.default.password = YourStrongPasswordHere
database.default.DBDriver = MySQLi
```

---

## Step 5: Test & Verify Deployment

1. Visit `https://yourdomain.com/` -> Public Verification Portal page will render.
2. Enter sample Certificate ID: `CRT-2026-89AF-3B12`.
3. Verify status output and view full printable HTML5 certificate template!
4. Visit `https://yourdomain.com/admin` to access the Admin Panel.
