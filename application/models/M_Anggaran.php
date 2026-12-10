<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Anggaran extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_by_period($user_id, $bulan, $tahun)
    {
        $uid = (int)$user_id;
        $b = (int)$bulan;
        $t = (int)$tahun;

        $this->db->select(
            'tb_anggaran.id, tb_anggaran.kategori_id, tb_anggaran.bulan, tb_anggaran.tahun, '
            . 'tb_anggaran.batas_nominal, tb_anggaran.catatan, '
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
        $this->db->group_by('tb_anggaran.id, tb_anggaran.kategori_id, tb_anggaran.bulan, tb_anggaran.tahun, tb_anggaran.batas_nominal, tb_anggaran.catatan');
        $this->db->order_by('tb_anggaran.batas_nominal', 'DESC');

        return $this->db->get()->result();
    }

    public function get_by_id_for_user($id, $user_id)
    {
        $this->db->from('tb_anggaran');
        $this->db->where('tb_anggaran.id', (int)$id);
        $this->db->where('tb_anggaran.user_id', (int)$user_id);
        $this->db->where('tb_anggaran.deleted_at IS NULL', null, false);

        return $this->db->get()->row();
    }

    public function exists_for_period($user_id, $kategori_id, $bulan, $tahun, $exclude_id = 0)
    {
        $this->db->from('tb_anggaran');
        $this->db->where('tb_anggaran.user_id', (int)$user_id);
        $this->db->where('tb_anggaran.kategori_id', (int)$kategori_id);
        $this->db->where('tb_anggaran.bulan', (int)$bulan);
        $this->db->where('tb_anggaran.tahun', (int)$tahun);
        $this->db->where('tb_anggaran.deleted_at IS NULL', null, false);

        if ((int)$exclude_id > 0)
        {
            $this->db->where('tb_anggaran.id !=', (int)$exclude_id);
        }

        return $this->db->count_all_results() > 0;
    }

    public function insert($data, $actor_id)
    {
        $payload = array(
            'user_id' => (int)$actor_id,
            'kategori_id' => (int)$data['kategori_id'],
            'bulan' => (int)$data['bulan'],
            'tahun' => (int)$data['tahun'],
            'batas_nominal' => (int)$data['batas_nominal'],
            'catatan' => $data['catatan'],
            'created_at' => time(),
            'created_by' => (int)$actor_id,
        );

        $this->db->insert('tb_anggaran', $payload);
        return (int)$this->db->insert_id();
    }

    public function update_for_user($id, $user_id, $data, $actor_id)
    {
        $payload = array(
            'kategori_id' => (int)$data['kategori_id'],
            'bulan' => (int)$data['bulan'],
            'tahun' => (int)$data['tahun'],
            'batas_nominal' => (int)$data['batas_nominal'],
            'catatan' => $data['catatan'],
            'updated_at' => time(),
            'updated_by' => (int)$actor_id,
        );

        $this->db->where('tb_anggaran.id', (int)$id);
        $this->db->where('tb_anggaran.user_id', (int)$user_id);
        $this->db->where('tb_anggaran.deleted_at IS NULL', null, false);
        $this->db->update('tb_anggaran', $payload);

        return $this->db->affected_rows() >= 0;
    }

    public function soft_delete_for_user($id, $user_id, $actor_id)
    {
        $payload = array(
            'deleted_at' => time(),
            'deleted_by' => (int)$actor_id,
        );

        $this->db->where('tb_anggaran.id', (int)$id);
        $this->db->where('tb_anggaran.user_id', (int)$user_id);
        $this->db->where('tb_anggaran.deleted_at IS NULL', null, false);
        $this->db->update('tb_anggaran', $payload);

        return $this->db->affected_rows() > 0;
    }
}
