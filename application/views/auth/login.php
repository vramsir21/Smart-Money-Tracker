<?php
$flash_error = $this->session->flashdata('flash_error');
$flash_success = $this->session->flashdata('flash_success');
$identity_val = isset($identity_value) ? (string)$identity_value : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($title ?? 'Masuk'); ?> - <?= html_escape($app_name ?? 'Smart Money Tracker'); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Smart Money Tracker</h1>
                <p>Masuk untuk mengelola dompet, transaksi, dan anggaran Anda</p>
            </div>

            <?php
            if (!empty($flash_error))
            {
            ?>
                <div class="alert alert-error"><?= html_escape($flash_error); ?></div>
            <?php
            }
            if (!empty($flash_success))
            {
            ?>
                <div class="alert alert-success"><?= html_escape($flash_success); ?></div>
            <?php
            }
            ?>

            <form action="<?= base_url('auth/login'); ?>" method="POST" autocomplete="off">
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">

                <div class="form-group">
                    <label class="form-label" for="identity">Alamat Email</label>
                    <input type="email" id="identity" name="identity" class="form-input" value="<?= html_escape($identity_val); ?>" placeholder="admin@example.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="loginPassword">Kata Sandi</label>
                    <div class="password-wrapper">
                        <input type="password" id="loginPassword" name="password" class="form-input" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="toggle-password" data-toggle-password="loginPassword" aria-label="Tampilkan password">Lihat</button>
                    </div>
                </div>

                <div class="form-group" style="display: flex; align-items: center; justify-content: space-between; font-size: 13px;">
                    <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1"> Ingat saya
                    </label>
                    <a href="<?= base_url('auth/register'); ?>">Daftar akun baru</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px 16px;">Masuk</button>
            </form>

            <div class="demo-credentials">
                <div><strong>Akun Demo Bawaan:</strong></div>
                <div>Admin: <code>admin@example.com</code> / <code>password</code></div>
                <div>Member: <code>budi@example.com</code> / <code>password</code></div>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
