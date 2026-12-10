<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Bulanan</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #000000; padding: 8px 10px; font-size: 11pt; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .header-title { font-size: 14pt; font-weight: bold; text-align: center; margin-bottom: 4px; }
        .header-meta { font-size: 10pt; color: #334155; text-align: center; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="header-title">LAPORAN KEUANGAN BULANAN - <?= html_escape(strtoupper(nama_bulan_id($bulan)) . ' ' . $tahun); ?></div>
    <div class="header-meta">Diekspor: <?= html_escape($exported_at); ?> | Oleh: <?= html_escape($exported_by); ?></div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Dompet</th>
                <th>Jenis</th>
                <th>Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($records as $row)
            {
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="text-center"><?= html_escape($row->tanggal_transaksi); ?></td>
                    <td class="text-center"><?= html_escape($row->kode_transaksi); ?></td>
                    <td><?= html_escape(format_kalimat($row->deskripsi)); ?></td>
                    <td><?= html_escape(format_nama($row->nama_kategori)); ?></td>
                    <td><?= html_escape(format_nama($row->nama_dompet)); ?></td>
                    <td class="text-center"><?= html_escape(ucfirst($row->jenis)); ?></td>
                    <td class="text-right"><?= number_format((float)$row->nominal, 0, ',', '.'); ?></td>
                </tr>
            <?php
            }
            ?>
            <tr>
                <th colspan="7" class="text-right">Total Pemasukan</th>
                <th class="text-right"><?= number_format((float)$summary['total_pemasukan'], 0, ',', '.'); ?></th>
            </tr>
            <tr>
                <th colspan="7" class="text-right">Total Pengeluaran</th>
                <th class="text-right"><?= number_format((float)$summary['total_pengeluaran'], 0, ',', '.'); ?></th>
            </tr>
            <tr>
                <th colspan="7" class="text-right">Selisih Bersih</th>
                <th class="text-right"><?= number_format((float)$summary['selisih'], 0, ',', '.'); ?></th>
            </tr>
        </tbody>
    </table>
</body>
</html>
