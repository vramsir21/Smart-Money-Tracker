<?php
$active = isset($active_menu) ? strtolower((string)$active_menu) : 'dashboard';
$user_info = isset($current_user) ? $current_user : array('name' => 'Pengguna', 'role' => 'Member');
?>
<aside class="sidebar" id="appSidebar">
    <a href="<?= base_url('dashboard'); ?>" class="sidebar-brand">
        <span class="sidebar-brand-icon" aria-hidden="true">Rp</span>
        <span>Smart Money</span>
    </a>
    <nav class="sidebar-nav" aria-label="Navigasi Utama">
        <div class="sidebar-section-label">Ringkasan</div>
        <a href="<?= base_url('dashboard'); ?>" class="sidebar-link <?= $active === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>

        <div class="sidebar-section-label">Keuangan</div>
        <a href="<?= base_url('transaksi'); ?>" class="sidebar-link <?= $active === 'transaksi' ? 'active' : ''; ?>">Transaksi</a>
        <a href="<?= base_url('dompet'); ?>" class="sidebar-link <?= $active === 'dompet' ? 'active' : ''; ?>">Dompet &amp; Rekening</a>
        <a href="<?= base_url('kategori'); ?>" class="sidebar-link <?= $active === 'kategori' ? 'active' : ''; ?>">Kategori</a>
        <a href="<?= base_url('anggaran'); ?>" class="sidebar-link <?= $active === 'anggaran' ? 'active' : ''; ?>">Anggaran Bulanan</a>

        <div class="sidebar-section-label">Laporan &amp; Data</div>
        <a href="<?= base_url('export'); ?>" class="sidebar-link <?= $active === 'export' ? 'active' : ''; ?>">Ekspor Laporan</a>
        <a href="<?= base_url('import'); ?>" class="sidebar-link <?= $active === 'import' ? 'active' : ''; ?>">Impor Mutasi CSV</a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user-name"><?= html_escape($user_info['name']); ?></div>
        <div class="sidebar-user-role"><?= html_escape($user_info['role']); ?></div>
    </div>
</aside>
