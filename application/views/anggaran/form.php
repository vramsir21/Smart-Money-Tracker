<div class="container-sm">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2><?= html_escape($title); ?></h2>
                <p>Tetapkan batas pengeluaran bulanan per kategori</p>
            </div>
        </div>

        <form action="<?= html_escape($action_url); ?>" method="POST">
            <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="kategori_id">Kategori Pengeluaran</label>
                    <select id="kategori_id" name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $sel_kat = !empty($record) ? (int)$record->kategori_id : 0;
                        foreach ($categories as $kat)
                        {
                        ?>
                            <option value="<?= (int)$kat->id; ?>" <?= $sel_kat === (int)$kat->id ? 'selected' : ''; ?>>
                                <?= html_escape(format_nama($kat->nama_kategori)); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="batas_nominal">Batas Nominal (Rp)</label>
                    <input type="number" id="batas_nominal" name="batas_nominal" class="form-input" min="1" value="<?= html_escape(!empty($record) ? (string)$record->batas_nominal : ''); ?>" placeholder="Contoh: 2000000" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bulan">Bulan</label>
                    <select id="bulan" name="bulan" class="form-select" required>
                        <?php
                        $sel_b = !empty($record) ? (int)$record->bulan : (int)date('n');
                        for ($m = 1; $m <= 12; $m++)
                        {
                        ?>
                            <option value="<?= $m; ?>" <?= $sel_b === $m ? 'selected' : ''; ?>><?= html_escape(nama_bulan_id($m)); ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tahun">Tahun</label>
                    <select id="tahun" name="tahun" class="form-select" required>
                        <?php
                        $sel_t = !empty($record) ? (int)$record->tahun : (int)date('Y');
                        $cur_y = (int)date('Y');
                        for ($y = $cur_y - 1; $y <= $cur_y + 2; $y++)
                        {
                        ?>
                            <option value="<?= $y; ?>" <?= $sel_t === $y ? 'selected' : ''; ?>><?= $y; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="catatan">Catatan</label>
                <input type="text" id="catatan" name="catatan" class="form-input" value="<?= html_escape(!empty($record) ? (string)$record->catatan : ''); ?>" placeholder="Opsional">
            </div>

            <div class="form-actions">
                <a href="<?= base_url('anggaran'); ?>" class="btn btn-kembali">Kembali</a>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>
