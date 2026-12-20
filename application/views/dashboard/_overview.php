<form method="GET" action="<?= base_url('dashboard'); ?>" class="filter-bar">
    <div class="filter-item">
        <label for="filterBulan">Bulan</label>
        <select name="bulan" id="filterBulan" class="form-select">
            <?php
            for ($m = 1; $m <= 12; $m++)
            {
            ?>
                <option value="<?= $m; ?>" <?= ((int)$bulan === $m) ? 'selected' : ''; ?>><?= html_escape(nama_bulan_id($m)); ?></option>
            <?php
            }
            ?>
        </select>
    </div>
    <div class="filter-item">
        <label for="filterTahun">Tahun</label>
        <select name="tahun" id="filterTahun" class="form-select">
            <?php
            $current_year = (int)date('Y');
            for ($y = $current_year - 2; $y <= $current_year + 1; $y++)
            {
            ?>
                <option value="<?= $y; ?>" <?= ((int)$tahun === $y) ? 'selected' : ''; ?>><?= $y; ?></option>
            <?php
            }
            ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Terapkan Periode</button>
    <a href="<?= base_url('export?bulan=' . (int)$bulan . '&tahun=' . (int)$tahun); ?>" class="btn btn-secondary">Ekspor Laporan</a>
</form>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total Saldo Dompet</div>
        <div class="kpi-value text-primary"><?= format_rupiah($kpi['total_saldo']); ?></div>
        <div class="kpi-meta"><?= (int)$kpi['total_dompet']; ?> dompet aktif</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Pemasukan (<?= html_escape(nama_bulan_id($bulan)); ?>)</div>
        <div class="kpi-value text-success"><?= format_rupiah($kpi['total_pemasukan']); ?></div>
        <div class="kpi-meta">Total kredit bulan terpilih</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Pengeluaran (<?= html_escape(nama_bulan_id($bulan)); ?>)</div>
        <div class="kpi-value text-danger"><?= format_rupiah($kpi['total_pengeluaran']); ?></div>
        <div class="kpi-meta">Total debit bulan terpilih</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Arus Kas Bersih</div>
        <div class="kpi-value <?= $kpi['arus_kas_bersih'] >= 0 ? 'text-success' : 'text-danger'; ?>">
            <?= format_rupiah($kpi['arus_kas_bersih']); ?>
        </div>
        <div class="kpi-meta"><?= (int)$kpi['total_transaksi']; ?> transaksi tercatat</div>
    </div>
</div>

<div class="grid-2">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2>Tren Bulanan (6 Bulan Terakhir)</h2>
                <p>Perbandingan pemasukan dan pengeluaran</p>
            </div>
        </div>
        <div class="chart-wrap">
            <canvas id="chartMonthlyTrend"></canvas>
        </div>
    </div>

    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2>Komposisi Pengeluaran</h2>
                <p>Distribusi pengeluaran per kategori (<?= html_escape(nama_bulan_id($bulan) . ' ' . $tahun); ?>)</p>
            </div>
        </div>
        <div class="chart-wrap">
            <canvas id="chartExpenseCategory"></canvas>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2>Ringkasan Dompet</h2>
                <p>Saldo terkini per akun</p>
            </div>
            <a href="<?= base_url('dompet'); ?>" class="btn btn-secondary btn-sm">Kelola</a>
        </div>
        <div class="wallet-list">
            <?php
            if (empty($wallets))
            {
            ?>
                <p class="text-muted">Belum ada dompet tercatat.</p>
            <?php
            }
            else
            {
                foreach ($wallets as $wallet)
                {
            ?>
                <div class="wallet-item">
                    <div>
                        <span class="wallet-dot" style="background-color: <?= html_escape($wallet->warna_label ?: '#2563eb'); ?>;"></span>
                        <strong><?= html_escape(format_nama($wallet->nama_dompet)); ?></strong>
                        <span class="badge badge-slate" style="margin-left: 6px;"><?= html_escape(label_tipe_dompet($wallet->tipe_dompet)); ?></span>
                    </div>
                    <strong><?= format_rupiah($wallet->saldo); ?></strong>
                </div>
            <?php
                }
            }
            ?>
        </div>
    </div>

    <div class="card-box">
        <div class="card-header-bar">
            <div>
                <h2>Realisasi Anggaran Bulanan</h2>
                <p><?= html_escape(nama_bulan_id($bulan) . ' ' . $tahun); ?></p>
            </div>
            <a href="<?= base_url('anggaran?bulan=' . (int)$bulan . '&tahun=' . (int)$tahun); ?>" class="btn btn-secondary btn-sm">Kelola</a>
        </div>
        <?php
        if (empty($budgets))
        {
        ?>
            <p class="text-muted">Belum ada target anggaran untuk periode ini.</p>
        <?php
        }
        else
        {
            foreach ($budgets as $budget)
            {
                $batas = max(1, (int)$budget->batas_nominal);
                $realisasi = (int)$budget->realisasi;
                $persen = min(100, round(($realisasi / $batas) * 100));
                $bar_class = ($persen >= 100) ? 'is-danger' : (($persen >= 80) ? 'is-warning' : '');
        ?>
            <div class="budget-item">
                <div class="budget-head">
                    <strong><?= html_escape(format_nama($budget->nama_kategori)); ?></strong>
                    <span><?= format_rupiah($realisasi); ?> / <?= format_rupiah($budget->batas_nominal); ?> (<?= $persen; ?>%)</span>
                </div>
                <div class="progress-track">
                    <div class="progress-bar <?= $bar_class; ?>" style="width: <?= $persen; ?>%;"></div>
                </div>
            </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<div class="card-box">
    <div class="card-header-bar">
        <div>
            <h2>Transaksi Terbaru</h2>
            <p>10 aktivitas keuangan terakhir</p>
        </div>
        <a href="<?= base_url('transaksi'); ?>" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="data-table datatable" data-dt-length="10">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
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
                foreach ($recent_transactions as $row)
                {
                    $hash = encode_id($row->id);
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td data-order="<?= html_escape($row->tanggal_transaksi); ?>"><?= html_escape(format_tanggal_id($row->tanggal_transaksi)); ?></td>
                        <td><?= html_escape(format_kalimat($row->deskripsi)); ?></td>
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
                            <a href="<?= base_url('transaksi/detail/' . $hash); ?>" class="btn btn-secondary btn-sm">Detail</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$cat_labels = array();
$cat_values = array();
$cat_colors = array();
foreach ($expense_composition as $item)
{
    $cat_labels[] = format_nama($item->nama_kategori);
    $cat_values[] = (int)$item->total_nominal;
    $cat_colors[] = !empty($item->warna_label) ? $item->warna_label : '#64748b';
}
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.Chart === 'undefined') {
        return;
    }

    var trendCanvas = document.getElementById('chartMonthlyTrend');
    if (trendCanvas) {
        new window.Chart(trendCanvas, {
            type: 'bar',
            data: {
                labels: <?= json_encode($trend['labels']); ?>,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: <?= json_encode($trend['pemasukan']); ?>,
                        backgroundColor: '#16a34a',
                        borderRadius: 4
                    },
                    {
                        label: 'Pengeluaran',
                        data: <?= json_encode($trend['pengeluaran']); ?>,
                        backgroundColor: '#dc2626',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    var catCanvas = document.getElementById('chartExpenseCategory');
    if (catCanvas) {
        var catValues = <?= json_encode($cat_values); ?>;
        var catLabels = <?= json_encode($cat_labels); ?>;
        var catColors = <?= json_encode($cat_colors); ?>;

        if (catValues.length === 0) {
            catLabels = ['Belum ada pengeluaran'];
            catValues = [1];
            catColors = ['#e2e8f0'];
        }

        new window.Chart(catCanvas, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValues,
                    backgroundColor: catColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
