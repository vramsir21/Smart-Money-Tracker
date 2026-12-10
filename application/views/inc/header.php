<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($title ?? 'Dashboard'); ?> - <?= html_escape($app_name ?? 'Smart Money Tracker'); ?></title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>
<div class="app-layout">
    <?php $this->load->view('inc/sidebar'); ?>
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle-btn" id="sidebarToggleBtn" aria-label="Buka menu navigasi">Menu</button>
                <div>
                    <div class="topbar-title"><?= html_escape($title ?? 'Dashboard'); ?></div>
                    <div class="topbar-subtitle">Manajemen Keuangan Pribadi &amp; Anggaran</div>
                </div>
            </div>
            <div class="topbar-actions">
                <a href="<?= base_url('transaksi/tambah'); ?>" class="btn btn-primary btn-sm">+ Catat Transaksi</a>
                <form action="<?= base_url('auth/logout'); ?>" method="POST" style="display: inline;">
                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                    <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                </form>
            </div>
        </header>
        <main class="main-content">
            <div class="container">
