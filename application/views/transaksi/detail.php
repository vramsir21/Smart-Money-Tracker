<div class="container-sm">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2>Detail Transaksi</h2>
                <p>Kode: <code><?= html_escape($record->kode_transaksi); ?></code></p>
            </div>
            <div class="btn-group-inline">
                <a href="<?= base_url('transaksi'); ?>" class="btn btn-kembali">Kembali</a>
                <a href="<?= base_url('transaksi/edit/' . encode_id($record->id)); ?>" class="btn btn-primary">Edit</a>
            </div>
        </div>

        <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
        <div class="table-responsive">
        <table class="data-table">
            <tbody>
                <tr>
                    <th style="width: 210px;">Tanggal Transaksi</th>
                    <td><?= html_escape(format_tanggal_id($record->tanggal_transaksi)); ?></td>
                </tr>
                <tr>
                    <th>Jenis</th>
                    <td>
                        <span class="badge <?= $record->jenis === 'pemasukan' ? 'badge-green' : 'badge-red'; ?>">
                            <?= $record->jenis === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'; ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Nominal</th>
                    <td><strong class="<?= $record->jenis === 'pemasukan' ? 'text-success' : 'text-danger'; ?>" style="font-size: 16px;"><?= format_rupiah($record->nominal); ?></strong></td>
                </tr>
                <tr>
                    <th>Dompet / Rekening</th>
                    <td><?= html_escape(format_nama($record->nama_dompet)); ?> (<?= html_escape(label_tipe_dompet($record->tipe_dompet)); ?>)</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td><?= html_escape(format_nama($record->nama_kategori)); ?></td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td><?= html_escape(format_kalimat($record->deskripsi)); ?></td>
                </tr>
                <tr>
                    <th>Catatan</th>
                    <td><?= html_escape(!empty($record->catatan) ? format_kalimat($record->catatan) : '-'); ?></td>
                </tr>
                <tr>
                    <th>Sumber Pencatatan</th>
                    <td><span class="badge badge-slate"><?= html_escape(strtoupper((string)$record->sumber_input)); ?></span></td>
                </tr>
                <tr>
                    <th>Lampiran Struk Privat</th>
                    <td>
                        <?php
                        if (!empty($record->file_struk))
                        {
                            $serve_url = file_serve_url('struk', $record->file_struk);
                        ?>
                            <a href="<?= $serve_url; ?>" target="_blank" rel="noopener" class="btn btn-info btn-sm">Buka / Unduh Struk</a>
                        <?php
                        }
                        else
                        {
                            echo '<span class="text-muted">Tidak ada lampiran struk.</span>';
                        }
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>
