<div class="container-sm">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2><?= html_escape($title); ?></h2>
                <p>Atur nama dan jenis kategori transaksi</p>
            </div>
        </div>

        <form action="<?= html_escape($action_url); ?>" method="POST">
            <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" class="form-input" value="<?= html_escape(!empty($record) ? $record->nama_kategori : ''); ?>" placeholder="Contoh: Makanan & Minuman" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis">Jenis Kategori</label>
                    <select id="jenis" name="jenis" class="form-select" required>
                        <?php $cur_jenis = !empty($record) ? $record->jenis : 'pengeluaran'; ?>
                        <option value="pengeluaran" <?= $cur_jenis === 'pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                        <option value="pemasukan" <?= $cur_jenis === 'pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="warna_label">Warna Label</label>
                    <input type="color" id="warna_label" name="warna_label" class="form-input" style="height: 40px; padding: 4px;" value="<?= html_escape(!empty($record) ? $record->warna_label : '#2563eb'); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <input type="text" id="deskripsi" name="deskripsi" class="form-input" value="<?= html_escape(!empty($record) ? (string)$record->deskripsi : ''); ?>" placeholder="Keterangan singkat">
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('kategori'); ?>" class="btn btn-kembali">Kembali</a>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>
