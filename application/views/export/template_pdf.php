<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= html_escape($title); ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; padding: 24px; margin: 0; font-size: 11pt; }
        .kop { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 18px; }
        .kop h2 { margin: 0 0 4px 0; font-size: 15pt; }
        .kop p { margin: 0; font-size: 10pt; color: #475569; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 14px; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 9px; font-size: 10pt; }
        th { background-color: #f1f5f9; text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .print-actions { margin-bottom: 16px; display: flex; gap: 8px; }
        .btn-print { background-color: #2563eb; color: #ffffff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-close { background-color: #e2e8f0; color: #0f172a; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="print-actions no-print">
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
    </div>

    <div class="kop">
        <h2>LAPORAN KEUANGAN BULANAN</h2>
        <p>Smart Money Tracker - Periode <?= html_escape(nama_bulan_id($bulan) . ' ' . $tahun); ?></p>
    </div>

    <div class="meta">
        <div>Pemilik Akun: <strong><?= html_escape($printed_by); ?></strong></div>
        <div>Dicetak: <strong><?= html_escape($printed_at); ?></strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 36px;">No</th>
                <th style="width: 100px;">Tanggal</th>
                <th style="width: 110px;">Kode</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Dompet</th>
                <th style="width: 90px;">Jenis</th>
                <th class="text-right" style="width: 120px;">Nominal</th>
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
                    <td><?= html_escape(format_tanggal_id($row->tanggal_transaksi)); ?></td>
                    <td><?= html_escape($row->kode_transaksi); ?></td>
                    <td><?= html_escape(format_kalimat($row->deskripsi)); ?></td>
                    <td><?= html_escape(format_nama($row->nama_kategori)); ?></td>
                    <td><?= html_escape(format_nama($row->nama_dompet)); ?></td>
                    <td><?= html_escape(ucfirst($row->jenis)); ?></td>
                    <td class="text-right"><?= format_rupiah($row->nominal); ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" class="text-right">Total Pemasukan</th>
                <th class="text-right"><?= format_rupiah($summary['total_pemasukan']); ?></th>
            </tr>
            <tr>
                <th colspan="7" class="text-right">Total Pengeluaran</th>
                <th class="text-right"><?= format_rupiah($summary['total_pengeluaran']); ?></th>
            </tr>
            <tr>
                <th colspan="7" class="text-right">Selisih Bersih</th>
                <th class="text-right"><?= format_rupiah($summary['selisih']); ?></th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
