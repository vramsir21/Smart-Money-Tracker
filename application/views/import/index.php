<div class="container-sm">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2>Impor Mutasi CSV</h2>
                <p>Unggah mutasi transaksi CSV untuk dimasukkan ke dompet pilihan secara atomik</p>
            </div>
            <a href="<?= base_url('import/template'); ?>" class="btn btn-secondary">Unduh Template CSV</a>
        </div>

        <div class="alert alert-info">
            Format kolom CSV: <code>tanggal,jenis,kategori,nominal,deskripsi,catatan</code> (pemisah koma <code>,</code> atau titik koma <code>;</code>).
            Contoh tanggal: <code><?= date('Y-m-d'); ?></code>, jenis: <code>pemasukan</code> atau <code>pengeluaran</code>.
        </div>

        <form action="<?= base_url('import/proses'); ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">

            <div class="form-group">
                <label class="form-label" for="dompet_id">Dompet Tujuan</label>
                <select id="dompet_id" name="dompet_id" class="form-select" required>
                    <option value="">-- Pilih Dompet Tujuan --</option>
                    <?php
                    foreach ($wallets as $wallet)
                    {
                    ?>
                        <option value="<?= (int)$wallet->id; ?>">
                            <?= html_escape(format_nama($wallet->nama_dompet)); ?> (<?= format_rupiah($wallet->saldo); ?>)
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="file_csv">Berkas CSV Mutasi (Maks 2MB)</label>
                <input type="file" id="file_csv" name="file_csv" class="form-input" accept=".csv,.txt" required>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('transaksi'); ?>" class="btn btn-kembali">Kembali</a>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>
