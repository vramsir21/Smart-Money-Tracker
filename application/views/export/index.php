<div class="card-box">
    <div class="card-header-bar">
        <div>
            <h2>Ekspor Laporan Bulanan</h2>
            <p>Periode: <strong><?= html_escape(nama_bulan_id($bulan) . ' ' . $tahun); ?></strong> (<?= (int)$summary['total_baris']; ?> transaksi)</p>
        </div>
        <div class="btn-group-inline">
            <a href="<?= base_url('export/excel?bulan=' . (int)$bulan . '&tahun=' . (int)$tahun); ?>" class="btn btn-success">Unduh Excel (.xls)</a>
            <a href="<?= base_url('export/pdf?bulan=' . (int)$bulan . '&tahun=' . (int)$tahun); ?>" target="_blank" rel="noopener" class="btn btn-primary">Cetak / Simpan PDF</a>
        </div>
    </div>

    <form method="GET" action="<?= base_url('export'); ?>" class="filter-bar">
        <div class="filter-item">
            <label for="eBulan">Bulan</label>
            <select name="bulan" id="eBulan" class="form-select">
                <?php
                for ($m = 1; $m <= 12; $m++)
                {
                ?>
                    <option value="<?= $m; ?>" <?= (int)$bulan === $m ? 'selected' : ''; ?>><?= html_escape(nama_bulan_id($m)); ?></option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="filter-item">
            <label for="eTahun">Tahun</label>
            <select name="tahun" id="eTahun" class="form-select">
                <?php
                $cur_y = (int)date('Y');
                for ($y = $cur_y - 2; $y <= $cur_y + 1; $y++)
                {
                ?>
                    <option value="<?= $y; ?>" <?= (int)$tahun === $y ? 'selected' : ''; ?>><?= $y; ?></option>
                <?php
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Tampilkan</button>
    </form>

    <div class="kpi-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
        <div class="kpi-card">
            <div class="kpi-label">Total Pemasukan</div>
            <div class="kpi-value text-success"><?= format_rupiah($summary['total_pemasukan']); ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Total Pengeluaran</div>
            <div class="kpi-value text-danger"><?= format_rupiah($summary['total_pengeluaran']); ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Selisih Bersih</div>
            <div class="kpi-value <?= $summary['selisih'] >= 0 ? 'text-success' : 'text-danger'; ?>"><?= format_rupiah($summary['selisih']); ?></div>
        </div>
    </div>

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
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($records as $row)
                {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td data-order="<?= html_escape($row->tanggal_transaksi); ?>"><?= html_escape(format_tanggal_id($row->tanggal_transaksi)); ?></td>
                        <td><code><?= html_escape($row->kode_transaksi); ?></code></td>
                        <td><?= html_escape(format_kalimat($row->deskripsi)); ?></td>
                        <td><?= html_escape(format_nama($row->nama_kategori)); ?></td>
                        <td><?= html_escape(format_nama($row->nama_dompet)); ?></td>
                        <td>
                            <span class="badge <?= $row->jenis === 'pemasukan' ? 'badge-green' : 'badge-red'; ?>">
                                <?= $row->jenis === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?>
                            </span>
                        </td>
                        <td class="text-right <?= $row->jenis === 'pemasukan' ? 'text-success' : 'text-danger'; ?>"><strong><?= format_rupiah($row->nominal); ?></strong></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
