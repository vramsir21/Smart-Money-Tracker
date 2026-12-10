<?php
$flash_error = $this->session->flashdata('flash_error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($title ?? 'Daftar Akun'); ?> - <?= html_escape($app_name ?? 'Smart Money Tracker'); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>
<div class="auth-page">
    <div class="auth-container" style="max-width: 480px;">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Daftar Akun Baru</h1>
                <p>Lengkapi data di bawah untuk mulai mencatat keuangan Anda</p>
            </div>

            <?php
            if (!empty($flash_error))
            {
            ?>
                <div class="alert alert-error"><?= html_escape($flash_error); ?></div>
            <?php
            }
            ?>

            <form action="<?= base_url('auth/register'); ?>" method="POST" autocomplete="off">
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">

                <div class="form-group">
                    <label class="form-label" for="first_name">Nama Lengkap</label>
                    <input type="text" id="first_name" name="first_name" class="form-input" placeholder="Nama lengkap" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-input" placeholder="Minimal 4 karakter" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Nomor Telepon (Opsional)</label>
                    <input type="text" id="phone" name="phone" class="form-input" placeholder="0812xxxxxxxx">
                </div>

                <div class="form-group">
                    <label class="form-label" for="regPassword">Kata Sandi</label>
                    <div class="password-wrapper">
                        <input type="password" id="regPassword" name="password" class="form-input" placeholder="Minimal 8 karakter" required>
                        <button type="button" class="toggle-password" data-toggle-password="regPassword" aria-label="Tampilkan password">Lihat</button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="regPasswordConfirm">Konfirmasi Kata Sandi</label>
                    <div class="password-wrapper">
                        <input type="password" id="regPasswordConfirm" name="password_confirm" class="form-input" placeholder="Ulangi kata sandi" required>
                        <button type="button" class="toggle-password" data-toggle-password="regPasswordConfirm" aria-label="Tampilkan password">Lihat</button>
                    </div>
                </div>

                <div class="form-actions" style="justify-content: space-between; border-top: none; padding-top: 4px;">
                    <a href="<?= base_url('auth/login'); ?>" class="btn btn-kembali">Kembali</a>
                    <button type="submit" class="btn btn-submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
