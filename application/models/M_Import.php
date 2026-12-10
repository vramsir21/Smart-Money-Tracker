<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Import extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function import_rows_atomic($user_id, $dompet_id, array $rows, $actor_id)
    {
        $uid = (int)$user_id;
        $did = (int)$dompet_id;
        $now = time();

        $this->db->from('tb_kategori');
        $this->db->where('tb_kategori.user_id', $uid);
        $this->db->where('tb_kategori.deleted_at IS NULL', null, false);
        $existing_kat = $this->db->get()->result();

        $kat_map = array();
        foreach ($existing_kat as $kat)
        {
            $key = strtolower(trim((string)$kat->nama_kategori)) . '|' . $kat->jenis;
            $kat_map[$key] = (int)$kat->id;
        }

        $total_delta = 0;
        $inserted_count = 0;

        $this->db->trans_start();

        foreach ($rows as $row)
        {
            $jenis = ($row['jenis'] === 'pemasukan') ? 'pemasukan' : 'pengeluaran';
            $kat_name = trim((string)$row['kategori']);
            if ($kat_name === '')
            {
                $kat_name = ($jenis === 'pemasukan') ? 'Pemasukan Lainnya' : 'Pengeluaran Lainnya';
            }

            $map_key = strtolower($kat_name) . '|' . $jenis;
            if (!isset($kat_map[$map_key]))
            {
                $this->db->insert('tb_kategori', array(
                    'user_id' => $uid,
                    'nama_kategori' => $kat_name,
                    'jenis' => $jenis,
                    'warna_label' => ($jenis === 'pemasukan') ? '#16a34a' : '#dc2626',
                    'deskripsi' => 'Dibuat otomatis dari impor CSV',
                    'created_at' => $now,
                    'created_by' => (int)$actor_id,
                ));
                $kat_map[$map_key] = (int)$this->db->insert_id();
            }

            $kategori_id = $kat_map[$map_key];
            $nominal = (int)$row['nominal'];
            $delta = ($jenis === 'pemasukan') ? $nominal : -$nominal;
            $total_delta += $delta;

            $kode = 'IMP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $this->db->insert('tb_transaksi', array(
                'user_id' => $uid,
                'dompet_id' => $did,
                'kategori_id' => $kategori_id,
                'kode_transaksi' => $kode,
                'jenis' => $jenis,
                'nominal' => $nominal,
                'tanggal_transaksi' => $row['tanggal'],
                'deskripsi' => $row['deskripsi'],
                'catatan' => $row['catatan'],
                'sumber_input' => 'csv_import',
                'created_at' => $now,
                'created_by' => (int)$actor_id,
            ));

            $inserted_count++;
        }

        if ($inserted_count > 0)
        {
            $this->db->set('saldo', 'saldo + (' . (int)$total_delta . ')', false);
            $this->db->set('updated_at', $now);
            $this->db->set('updated_by', (int)$actor_id);
            $this->db->where('tb_dompet.id', $did);
            $this->db->where('tb_dompet.user_id', $uid);
            $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
            $this->db->update('tb_dompet');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            return false;
        }

        return $inserted_count;
    }
}
