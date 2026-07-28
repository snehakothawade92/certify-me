<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Certify Me - Admin Login') ?></title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/verification.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .login-card {
            max-width: 440px;
            width: 100%;
            margin: 0 auto;
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 14px 18px;
            color: #ffffff;
            font-size: 15px;
            outline: none;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.25);
        }
        .alert-error {
            background: rgba(244, 63, 94, 0.15);
            border: 1px solid rgba(244, 63, 94, 0.3);
            color: #fb7185;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .demo-hint {
            background: rgba(212, 175, 55, 0.1);
            border: 1px dashed rgba(212, 175, 55, 0.3);
            color: #fef08a;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            margin-top: 24px;
            text-align: center;
        }
    </style>
</head>
<body class="verify-page">

    <header class="verify-nav">
        <a href="<?= base_url('/') ?>" class="verify-brand">
            <i class="fa-solid fa-certificate" style="color: #d4af37;"></i>
            <span>Certify Me</span>
        </a>
        <a href="<?= base_url('/') ?>" class="btn-verify-submit" style="padding: 8px 16px; font-size: 13px; text-decoration: none;">
            <i class="fa-solid fa-globe"></i> Public Portal
        </a>
    </header>

    <main class="verify-hero">
        
        <div class="login-card">
            
            <div style="text-align: center; margin-bottom: 28px;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #d4af37, #aa7c11); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);">
                    <i class="fa-solid fa-user-shield fs-3" style="color: #0f172a;"></i>
                </div>
                <h2 style="font-size: 24px; font-weight: 800; color: #ffffff; margin-bottom: 4px;">Admin Portal Login</h2>
                <p style="color: #94a3b8; font-size: 14px;">Access Certify Me Management Dashboard</p>
            </div>

            <!-- Flash Error Message -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Flash Success Message -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="POST">
                
                <div class="form-group">
                    <label class="form-label">Username or Email</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter username or email" value="<?= esc(old('username') ?? '') ?>" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <button type="submit" class="btn-verify-submit" style="width: 100%; justify-content: center; margin-top: 10px;">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In to Dashboard
                </button>

            </form>

            <div class="demo-hint">
                <i class="fa-solid fa-key me-1"></i> <strong>Default Credentials:</strong><br>
                Username: <code>admin</code> | Password: <code>admin123</code>
            </div>

        </div>

    </main>

</body>
</html>
