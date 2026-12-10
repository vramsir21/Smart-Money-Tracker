<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Export extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_monthly_transactions($user_id, $bulan, $tahun)
    {
        $this->db->select(
            'tb_transaksi.kode_transaksi, tb_transaksi.tanggal_transaksi, tb_transaksi.jenis, '
            . 'tb_transaksi.nominal, tb_transaksi.deskripsi, tb_transaksi.catatan, '
            . 'tb_dompet.nama_dompet, tb_kategori.nama_kategori'
        );
        $this->db->from('tb_transaksi');
        $this->db->join('tb_dompet', 'tb_dompet.id = tb_transaksi.dompet_id', 'left');
        $this->db->join('tb_kategori', 'tb_kategori.id = tb_transaksi.kategori_id', 'left');
        $this->db->where('tb_transaksi.user_id', (int)$user_id);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->where('MONTH(tb_transaksi.tanggal_transaksi) =', (int)$bulan);
        $this->db->where('YEAR(tb_transaksi.tanggal_transaksi) =', (int)$tahun);
        $this->db->order_by('tb_transaksi.tanggal_transaksi', 'ASC');
        $this->db->order_by('tb_transaksi.id', 'ASC');

        return $this->db->get()->result();
    }

    public function get_monthly_summary($user_id, $bulan, $tahun)
    {
        $this->db->select(
            "COALESCE(SUM(CASE WHEN tb_transaksi.jenis = 'pemasukan' THEN tb_transaksi.nominal ELSE 0 END), 0) AS total_pemasukan, "
            . "COALESCE(SUM(CASE WHEN tb_transaksi.jenis = 'pengeluaran' THEN tb_transaksi.nominal ELSE 0 END), 0) AS total_pengeluaran, "
            . 'COUNT(tb_transaksi.id) AS total_baris',
            false
        );
        $this->db->from('tb_transaksi');
        $this->db->where('tb_transaksi.user_id', (int)$user_id);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->where('MONTH(tb_transaksi.tanggal_transaksi) =', (int)$bulan);
        $this->db->where('YEAR(tb_transaksi.tanggal_transaksi) =', (int)$tahun);

        $row = $this->db->get()->row();
        $masuk = !empty($row) ? (int)$row->total_pemasukan : 0;
        $keluar = !empty($row) ? (int)$row->total_pengeluaran : 0;

        return array(
            'total_pemasukan' => $masuk,
            'total_pengeluaran' => $keluar,
            'selisih' => $masuk - $keluar,
            'total_baris' => !empty($row) ? (int)$row->total_baris : 0,
        );
    }
}
