<div class="container-sm">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2><?= html_escape($title); ?></h2>
                <p>Kelola informasi akun dompet atau rekening Anda</p>
            </div>
        </div>

        <form action="<?= html_escape($action_url); ?>" method="POST">
            <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="nama_dompet">Nama Dompet</label>
                    <input type="text" id="nama_dompet" name="nama_dompet" class="form-input" value="<?= html_escape(!empty($record) ? $record->nama_dompet : ''); ?>" placeholder="Contoh: Bank BCA Utama" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tipe_dompet">Tipe Dompet</label>
                    <select id="tipe_dompet" name="tipe_dompet" class="form-select" required>
                        <?php
                        $current_tipe = !empty($record) ? $record->tipe_dompet : 'bank';
                        $tipe_options = array('bank' => 'Rekening Bank', 'tunai' => 'Tunai', 'ewallet' => 'E-Wallet', 'investasi' => 'Investasi');
                        foreach ($tipe_options as $val => $label)
                        {
                        ?>
                            <option value="<?= $val; ?>" <?= $current_tipe === $val ? 'selected' : ''; ?>><?= $label; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nomor_rekening">Nomor Rekening / Akun</label>
                    <input type="text" id="nomor_rekening" name="nomor_rekening" class="form-input" value="<?= html_escape(!empty($record) ? $record->nomor_rekening : ''); ?>" placeholder="Opsional">
                </div>

                <div class="form-group">
                    <label class="form-label" for="saldo_awal">Saldo Awal (Rp)</label>
                    <input type="number" id="saldo_awal" name="saldo_awal" class="form-input" value="<?= html_escape(!empty($record) ? (string)$record->saldo_awal : '0'); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="warna_label">Warna Label</label>
                    <input type="color" id="warna_label" name="warna_label" class="form-input" style="height: 40px; padding: 4px;" value="<?= html_escape(!empty($record) ? $record->warna_label : '#2563eb'); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" name="keterangan" class="form-input" value="<?= html_escape(!empty($record) ? (string)$record->keterangan : ''); ?>" placeholder="Catatan singkat dompet">
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('dompet'); ?>" class="btn btn-kembali">Kembali</a>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>
