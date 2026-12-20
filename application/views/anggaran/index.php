<div class="card-box">
    <div class="card-header-bar">
        <div>
            <h2>Anggaran Bulanan</h2>
            <p>Periode: <strong><?= html_escape(nama_bulan_id($bulan) . ' ' . $tahun); ?></strong></p>
        </div>
        <a href="<?= base_url('anggaran/tambah'); ?>" class="btn btn-primary">+ Tambah Anggaran</a>
    </div>

    <form method="GET" action="<?= base_url('anggaran'); ?>" class="filter-bar">
        <div class="filter-item">
            <label for="aBulan">Bulan</label>
            <select name="bulan" id="aBulan" class="form-select">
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
            <label for="aTahun">Tahun</label>
            <select name="tahun" id="aTahun" class="form-select">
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

    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="data-table datatable" data-dt-length="10">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori Pengeluaran</th>
                    <th class="text-right">Batas Anggaran</th>
                    <th class="text-right">Realisasi</th>
                    <th class="text-right">Sisa</th>
                    <th>Pemakaian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($budgets as $row)
                {
                    $hash = encode_id($row->id);
                    $batas = max(1, (int)$row->batas_nominal);
                    $realisasi = (int)$row->realisasi;
                    $sisa = (int)$row->batas_nominal - $realisasi;
                    $persen = min(100, round(($realisasi / $batas) * 100));
                    $badge_cls = ($persen >= 100) ? 'badge-red' : (($persen >= 80) ? 'badge-amber' : 'badge-green');
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <span class="wallet-dot" style="background-color: <?= html_escape($row->warna_label ?: '#64748b'); ?>;"></span>
                            <strong><?= html_escape(format_nama($row->nama_kategori)); ?></strong>
                        </td>
                        <td class="text-right"><?= format_rupiah($row->batas_nominal); ?></td>
                        <td class="text-right text-danger"><?= format_rupiah($realisasi); ?></td>
                        <td class="text-right <?= $sisa >= 0 ? 'text-success' : 'text-danger'; ?>"><strong><?= format_rupiah($sisa); ?></strong></td>
                        <td><span class="badge <?= $badge_cls; ?>"><?= $persen; ?>%</span></td>
                        <td>
                            <div class="btn-group-inline">
                                <a href="<?= base_url('anggaran/edit/' . $hash); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="<?= base_url('anggaran/hapus/' . $hash); ?>" method="POST" data-confirm="Yakin ingin menghapus anggaran ini?" style="display: inline;">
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
