<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Dashboard extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_kpi($user_id, $bulan, $tahun)
    {
        $uid = (int)$user_id;
        $b = (int)$bulan;
        $t = (int)$tahun;

        $this->db->select('COALESCE(SUM(tb_dompet.saldo), 0) AS total_saldo, COUNT(tb_dompet.id) AS total_dompet', false);
        $this->db->from('tb_dompet');
        $this->db->where('tb_dompet.user_id', $uid);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $wallet_row = $this->db->get()->row();

        $this->db->select(
            "COALESCE(SUM(CASE WHEN tb_transaksi.jenis = 'pemasukan' THEN tb_transaksi.nominal ELSE 0 END), 0) AS total_pemasukan, "
            . "COALESCE(SUM(CASE WHEN tb_transaksi.jenis = 'pengeluaran' THEN tb_transaksi.nominal ELSE 0 END), 0) AS total_pengeluaran, "
            . 'COUNT(tb_transaksi.id) AS total_transaksi',
            false
        );
        $this->db->from('tb_transaksi');
        $this->db->where('tb_transaksi.user_id', $uid);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->where('MONTH(tb_transaksi.tanggal_transaksi) =', $b);
        $this->db->where('YEAR(tb_transaksi.tanggal_transaksi) =', $t);
        $trx_row = $this->db->get()->row();

        $pemasukan = !empty($trx_row) ? (int)$trx_row->total_pemasukan : 0;
        $pengeluaran = !empty($trx_row) ? (int)$trx_row->total_pengeluaran : 0;

        return array(
            'total_saldo' => !empty($wallet_row) ? (int)$wallet_row->total_saldo : 0,
            'total_dompet' => !empty($wallet_row) ? (int)$wallet_row->total_dompet : 0,
            'total_pemasukan' => $pemasukan,
            'total_pengeluaran' => $pengeluaran,
            'arus_kas_bersih' => $pemasukan - $pengeluaran,
            'total_transaksi' => !empty($trx_row) ? (int)$trx_row->total_transaksi : 0,
        );
    }

    public function get_monthly_trend($user_id, $months = 6)
    {
        $uid = (int)$user_id;
        $count = max(1, min(12, (int)$months));

        $start_ts = strtotime('-' . ($count - 1) . ' months', strtotime(date('Y-m-01')));
        $start_date = date('Y-m-01', $start_ts);

        $this->db->select(
            "DATE_FORMAT(tb_transaksi.tanggal_transaksi, '%Y-%m') AS ym, "
            . "COALESCE(SUM(CASE WHEN tb_transaksi.jenis = 'pemasukan' THEN tb_transaksi.nominal ELSE 0 END), 0) AS pemasukan, "
            . "COALESCE(SUM(CASE WHEN tb_transaksi.jenis = 'pengeluaran' THEN tb_transaksi.nominal ELSE 0 END), 0) AS pengeluaran",
            false
        );
        $this->db->from('tb_transaksi');
        $this->db->where('tb_transaksi.user_id', $uid);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->where('tb_transaksi.tanggal_transaksi >=', $start_date);
        $this->db->group_by("DATE_FORMAT(tb_transaksi.tanggal_transaksi, '%Y-%m')");
        $this->db->order_by('ym', 'ASC');
        $rows = $this->db->get()->result();

        $map = array();
        foreach ($rows as $row)
        {
            $map[$row->ym] = $row;
        }

        $labels = array();
        $series_masuk = array();
        $series_keluar = array();

        for ($i = 0; $i < $count; $i++)
        {
            $ts = strtotime('+' . $i . ' months', $start_ts);
            $ym = date('Y-m', $ts);
            $labels[] = substr(nama_bulan_id((int)date('n', $ts)), 0, 3) . ' ' . date('Y', $ts);
            $series_masuk[] = isset($map[$ym]) ? (int)$map[$ym]->pemasukan : 0;
            $series_keluar[] = isset($map[$ym]) ? (int)$map[$ym]->pengeluaran : 0;
        }

        return array(
            'labels' => $labels,
            'pemasukan' => $series_masuk,
            'pengeluaran' => $series_keluar,
        );
    }

    public function get_expense_by_category($user_id, $bulan, $tahun)
    {
        $uid = (int)$user_id;
        $b = (int)$bulan;
        $t = (int)$tahun;

        $this->db->select(
            'tb_transaksi.kategori_id, '
            . 'MAX(tb_kategori.nama_kategori) AS nama_kategori, '
            . 'MAX(tb_kategori.warna_label) AS warna_label, '
            . 'COALESCE(SUM(tb_transaksi.nominal), 0) AS total_nominal',
            false
        );
        $this->db->from('tb_transaksi');
        $this->db->join('tb_kategori', 'tb_kategori.id = tb_transaksi.kategori_id', 'left');
        $this->db->where('tb_transaksi.user_id', $uid);
        $this->db->where('tb_transaksi.jenis', 'pengeluaran');
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->where('MONTH(tb_transaksi.tanggal_transaksi) =', $b);
        $this->db->where('YEAR(tb_transaksi.tanggal_transaksi) =', $t);
        $this->db->group_by('tb_transaksi.kategori_id');
        $this->db->order_by('total_nominal', 'DESC');

        return $this->db->get()->result();
    }

    public function get_budget_progress($user_id, $bulan, $tahun)
    {
        $uid = (int)$user_id;
        $b = (int)$bulan;
        $t = (int)$tahun;

        $this->db->select(
            'tb_anggaran.id, tb_anggaran.kategori_id, tb_anggaran.batas_nominal, '
            . 'MAX(tb_kategori.nama_kategori) AS nama_kategori, '
            . 'MAX(tb_kategori.warna_label) AS warna_label, '
            . 'COALESCE(SUM(tb_transaksi.nominal), 0) AS realisasi',
            false
        );
        $this->db->from('tb_anggaran');
        $this->db->join('tb_kategori', 'tb_kategori.id = tb_anggaran.kategori_id', 'left');
        $this->db->join(
            'tb_transaksi',
            'tb_transaksi.kategori_id = tb_anggaran.kategori_id '
            . 'AND tb_transaksi.user_id = tb_anggaran.user_id '
            . "AND tb_transaksi.jenis = 'pengeluaran' "
            . 'AND tb_transaksi.deleted_at IS NULL '
            . 'AND MONTH(tb_transaksi.tanggal_transaksi) = tb_anggaran.bulan '
            . 'AND YEAR(tb_transaksi.tanggal_transaksi) = tb_anggaran.tahun',
            'left'
        );
        $this->db->where('tb_anggaran.user_id', $uid);
        $this->db->where('tb_anggaran.bulan', $b);
        $this->db->where('tb_anggaran.tahun', $t);
        $this->db->where('tb_anggaran.deleted_at IS NULL', null, false);
        $this->db->group_by('tb_anggaran.id, tb_anggaran.kategori_id, tb_anggaran.batas_nominal');
        $this->db->order_by('tb_anggaran.batas_nominal', 'DESC');

        return $this->db->get()->result();
    }

    public function get_recent_transactions($user_id, $limit = 10)
    {
        $uid = (int)$user_id;

        $this->db->select(
            'tb_transaksi.id, tb_transaksi.kode_transaksi, tb_transaksi.jenis, tb_transaksi.nominal, '
            . 'tb_transaksi.tanggal_transaksi, tb_transaksi.deskripsi, tb_transaksi.file_struk, '
            . 'tb_dompet.nama_dompet, tb_kategori.nama_kategori, tb_kategori.warna_label AS warna_kategori'
        );
        $this->db->from('tb_transaksi');
        $this->db->join('tb_dompet', 'tb_dompet.id = tb_transaksi.dompet_id', 'left');
        $this->db->join('tb_kategori', 'tb_kategori.id = tb_transaksi.kategori_id', 'left');
        $this->db->where('tb_transaksi.user_id', $uid);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->order_by('tb_transaksi.tanggal_transaksi', 'DESC');
        $this->db->order_by('tb_transaksi.id', 'DESC');
        $this->db->limit((int)$limit);

        return $this->db->get()->result();
    }

    public function get_wallets_summary($user_id)
    {
        $uid = (int)$user_id;

        $this->db->select('tb_dompet.id, tb_dompet.nama_dompet, tb_dompet.tipe_dompet, tb_dompet.saldo, tb_dompet.warna_label');
        $this->db->from('tb_dompet');
        $this->db->where('tb_dompet.user_id', $uid);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->order_by('tb_dompet.saldo', 'DESC');

        return $this->db->get()->result();
    }
}
