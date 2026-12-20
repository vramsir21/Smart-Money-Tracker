<div class="card-box">
    <div class="card-header-bar">
        <div>
            <h2>Daftar Transaksi</h2>
            <p>
                Pemasukan: <strong class="text-success"><?= format_rupiah($total_masuk); ?></strong> |
                Pengeluaran: <strong class="text-danger"><?= format_rupiah($total_keluar); ?></strong>
            </p>
        </div>
        <div class="btn-group-inline">
            <a href="<?= base_url('import'); ?>" class="btn btn-secondary">Impor CSV</a>
            <a href="<?= base_url('transaksi/tambah'); ?>" class="btn btn-primary">+ Catat Transaksi</a>
        </div>
    </div>

    <form method="GET" action="<?= base_url('transaksi'); ?>" class="filter-bar">
        <div class="filter-item">
            <label for="fBulan">Bulan</label>
            <select name="bulan" id="fBulan" class="form-select">
                <option value="0" <?= (int)$filters['bulan'] === 0 ? 'selected' : ''; ?>>Semua Bulan</option>
                <?php
                for ($m = 1; $m <= 12; $m++)
                {
                ?>
                    <option value="<?= $m; ?>" <?= (int)$filters['bulan'] === $m ? 'selected' : ''; ?>><?= html_escape(nama_bulan_id($m)); ?></option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="filter-item">
            <label for="fTahun">Tahun</label>
            <select name="tahun" id="fTahun" class="form-select">
                <?php
                $cur_y = (int)date('Y');
                for ($y = $cur_y - 2; $y <= $cur_y + 1; $y++)
                {
                ?>
                    <option value="<?= $y; ?>" <?= (int)$filters['tahun'] === $y ? 'selected' : ''; ?>><?= $y; ?></option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="filter-item">
            <label for="fJenis">Jenis</label>
            <select name="jenis" id="fJenis" class="form-select">
                <option value="">Semua Jenis</option>
                <option value="pemasukan" <?= $filters['jenis'] === 'pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                <option value="pengeluaran" <?= $filters['jenis'] === 'pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
            </select>
        </div>
        <div class="filter-item">
            <label for="fDompet">Dompet</label>
            <select name="dompet" id="fDompet" class="form-select">
                <option value="">Semua Dompet</option>
                <?php
                foreach ($wallets as $w)
                {
                    $w_hash = encode_id($w->id);
                ?>
                    <option value="<?= html_escape($w_hash); ?>" <?= $dompet_hash === $w_hash ? 'selected' : ''; ?>><?= html_escape(format_nama($w->nama_dompet)); ?></option>
                <?php
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="data-table datatable" data-dt-length="10">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Dompet</th>
                    <th>Jenis</th>
                    <th class="text-right">Nominal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($transactions as $row)
                {
                    $hash = encode_id($row->id);
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td data-order="<?= html_escape($row->tanggal_transaksi); ?>"><?= html_escape(format_tanggal_id($row->tanggal_transaksi)); ?></td>
                        <td><code><?= html_escape($row->kode_transaksi); ?></code></td>
                        <td>
                            <?= html_escape(format_kalimat($row->deskripsi)); ?>
                            <?php
                            if (!empty($row->file_struk))
                            {
                            ?>
                                <span class="badge badge-blue" style="margin-left: 4px;">Struk</span>
                            <?php
                            }
                            ?>
                        </td>
                        <td><?= html_escape(format_nama($row->nama_kategori)); ?></td>
                        <td><?= html_escape(format_nama($row->nama_dompet)); ?></td>
                        <td>
                            <span class="badge <?= $row->jenis === 'pemasukan' ? 'badge-green' : 'badge-red'; ?>">
                                <?= $row->jenis === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?>
                            </span>
                        </td>
                        <td class="text-right <?= $row->jenis === 'pemasukan' ? 'text-success' : 'text-danger'; ?>">
                            <strong><?= format_rupiah($row->nominal); ?></strong>
                        </td>
                        <td>
                            <div class="btn-group-inline">
                                <a href="<?= base_url('transaksi/detail/' . $hash); ?>" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="<?= base_url('transaksi/edit/' . $hash); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="<?= base_url('transaksi/hapus/' . $hash); ?>" method="POST" data-confirm="Hapus transaksi ini dan kembalikan saldo dompet?" style="display: inline;">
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
