<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Auth extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function seed_default_user_data($user_id)
    {
        $uid = (int)$user_id;
        if ($uid <= 0)
        {
            return false;
        }

        $now = time();

        $this->db->trans_start();

        $this->db->insert('tb_dompet', array(
            'user_id' => $uid,
            'nama_dompet' => 'Dompet Utama',
            'tipe_dompet' => 'tunai',
            'nomor_rekening' => '-',
            'saldo_awal' => 0,
            'saldo' => 0,
            'warna_label' => '#2563eb',
            'keterangan' => 'Dompet bawaan akun baru',
            'created_at' => $now,
            'created_by' => $uid,
        ));

        $default_categories = array(
            array(
                'user_id' => $uid,
                'nama_kategori' => 'Gaji & Pendapatan',
                'jenis' => 'pemasukan',
                'warna_label' => '#16a34a',
                'deskripsi' => 'Pemasukan utama bulanan',
                'created_at' => $now,
                'created_by' => $uid,
            ),
            array(
                'user_id' => $uid,
                'nama_kategori' => 'Makanan & Minuman',
                'jenis' => 'pengeluaran',
                'warna_label' => '#dc2626',
                'deskripsi' => 'Konsumsi harian',
                'created_at' => $now,
                'created_by' => $uid,
            ),
            array(
                'user_id' => $uid,
                'nama_kategori' => 'Transportasi',
                'jenis' => 'pengeluaran',
                'warna_label' => '#d97706',
                'deskripsi' => 'Biaya perjalanan dan BBM',
                'created_at' => $now,
                'created_by' => $uid,
            ),
            array(
                'user_id' => $uid,
                'nama_kategori' => 'Tagihan & Utilitas',
                'jenis' => 'pengeluaran',
                'warna_label' => '#7c3aed',
                'deskripsi' => 'Listrik, air, dan internet',
                'created_at' => $now,
                'created_by' => $uid,
            ),
        );

        $this->db->insert_batch('tb_kategori', $default_categories);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}
