<div class="card-box">
    <div class="card-header-bar">
        <div>
            <h2>Kategori Transaksi</h2>
            <p>Kelola kategori pemasukan dan pengeluaran Anda</p>
        </div>
        <a href="<?= base_url('kategori/tambah'); ?>" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="data-table datatable" data-dt-length="10">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jenis</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($categories as $kat)
                {
                    $hash = encode_id($kat->id);
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <span class="wallet-dot" style="background-color: <?= html_escape($kat->warna_label ?: '#64748b'); ?>;"></span>
                            <strong><?= html_escape(format_nama($kat->nama_kategori)); ?></strong>
                        </td>
                        <td>
                            <span class="badge <?= $kat->jenis === 'pemasukan' ? 'badge-green' : 'badge-red'; ?>">
                                <?= $kat->jenis === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?>
                            </span>
                        </td>
                        <td><?= html_escape(format_kalimat($kat->deskripsi)); ?></td>
                        <td>
                            <div class="btn-group-inline">
                                <a href="<?= base_url('kategori/edit/' . $hash); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="<?= base_url('kategori/hapus/' . $hash); ?>" method="POST" data-confirm="Yakin ingin menghapus kategori ini?" style="display: inline;">
                                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
