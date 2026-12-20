<div class="card-box">
    <div class="card-header-bar">
        <div>
            <h2>Dompet &amp; Rekening</h2>
            <p>Total saldo seluruh dompet: <strong><?= format_rupiah($total_saldo); ?></strong></p>
        </div>
        <a href="<?= base_url('dompet/tambah'); ?>" class="btn btn-primary">+ Tambah Dompet</a>
    </div>

    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="data-table datatable" data-dt-length="10">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Dompet</th>
                    <th>Tipe</th>
                    <th>No. Rekening / Akun</th>
                    <th class="text-right">Saldo Awal</th>
                    <th class="text-right">Saldo Terkini</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($wallets as $wallet)
                {
                    $hash = encode_id($wallet->id);
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <span class="wallet-dot" style="background-color: <?= html_escape($wallet->warna_label ?: '#2563eb'); ?>;"></span>
                            <strong><?= html_escape(format_nama($wallet->nama_dompet)); ?></strong>
                        </td>
                        <td><span class="badge badge-slate"><?= html_escape(label_tipe_dompet($wallet->tipe_dompet)); ?></span></td>
                        <td><?= html_escape($wallet->nomor_rekening ?: '-'); ?></td>
                        <td class="text-right"><?= format_rupiah($wallet->saldo_awal); ?></td>
                        <td class="text-right"><strong><?= format_rupiah($wallet->saldo); ?></strong></td>
                        <td>
                            <div class="btn-group-inline">
                                <a href="<?= base_url('dompet/edit/' . $hash); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="<?= base_url('dompet/hapus/' . $hash); ?>" method="POST" data-confirm="Yakin ingin menghapus dompet ini?" style="display: inline;">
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
