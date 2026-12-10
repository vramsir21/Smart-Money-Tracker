<div class="container-sm">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2><?= html_escape($title); ?></h2>
                <p>Saldo dompet diperbarui otomatis secara atomik saat transaksi disimpan</p>
            </div>
        </div>

        <form action="<?= html_escape($action_url); ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
            <input type="hidden" id="sumber_input" name="sumber_input" value="<?= html_escape(!empty($record) ? $record->sumber_input : 'manual'); ?>">
            <input type="hidden" id="aiCsrfName" value="<?= html_escape($this->security->get_csrf_token_name()); ?>">
            <input type="hidden" id="aiCsrfHash" value="<?= html_escape($this->security->get_csrf_hash()); ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="jenis">Jenis Transaksi</label>
                    <select id="jenis" name="jenis" class="form-select" required>
                        <?php $cur_jenis = !empty($record) ? $record->jenis : 'pengeluaran'; ?>
                        <option value="pengeluaran" <?= $cur_jenis === 'pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                        <option value="pemasukan" <?= $cur_jenis === 'pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_transaksi">Tanggal Transaksi</label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-input" value="<?= html_escape(!empty($record) ? $record->tanggal_transaksi : date('Y-m-d')); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="dompet_id">Dompet / Rekening</label>
                    <select id="dompet_id" name="dompet_id" class="form-select" required>
                        <option value="">-- Pilih Dompet --</option>
                        <?php
                        $sel_dompet = !empty($record) ? (int)$record->dompet_id : 0;
                        foreach ($wallets as $wallet)
                        {
                        ?>
                            <option value="<?= (int)$wallet->id; ?>" <?= $sel_dompet === (int)$wallet->id ? 'selected' : ''; ?>>
                                <?= html_escape(format_nama($wallet->nama_dompet)); ?> (<?= format_rupiah($wallet->saldo); ?>)
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nominal">Nominal (Rp)</label>
                    <input type="number" id="nominal" name="nominal" class="form-input" min="1" value="<?= html_escape(!empty($record) ? (string)$record->nominal : ''); ?>" placeholder="Contoh: 50000" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi Transaksi</label>
                <div class="ai-suggest-row">
                    <input type="text" id="deskripsi" name="deskripsi" class="form-input" value="<?= html_escape(!empty($record) ? $record->deskripsi : ''); ?>" placeholder="Contoh: Beli kopi susu dan makan siang" required>
                    <button type="button" id="btnAiSuggest" class="btn btn-info" data-url="<?= base_url('transaksi/suggest-category'); ?>">Saran Kategori</button>
                </div>
                <small id="aiSuggestHint" class="text-muted" style="display: block; margin-top: 4px;"></small>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $sel_kat = !empty($record) ? (int)$record->kategori_id : 0;
                        foreach ($categories as $kat)
                        {
                        ?>
                            <option value="<?= (int)$kat->id; ?>" <?= $sel_kat === (int)$kat->id ? 'selected' : ''; ?>>
                                [<?= ucfirst($kat->jenis); ?>] <?= html_escape(format_nama($kat->nama_kategori)); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="struk">Foto Struk / Bukti (Opsional, JPG/PNG/WEBP/PDF max 2MB)</label>
                    <input type="file" id="struk" name="struk" class="form-input" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    <?php
                    if (!empty($record) && !empty($record->file_struk))
                    {
                    ?>
                        <small class="text-muted">Struk tersimpan: <a href="<?= file_serve_url('struk', $record->file_struk); ?>" target="_blank" rel="noopener">Lihat Struk</a></small>
                    <?php
                    }
                    ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="catatan">Catatan Tambahan</label>
                <textarea id="catatan" name="catatan" class="form-textarea" rows="3" placeholder="Opsional"><?= html_escape(!empty($record) ? (string)$record->catatan : ''); ?></textarea>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('transaksi'); ?>" class="btn btn-kembali">Kembali</a>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>
