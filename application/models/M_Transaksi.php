<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Transaksi extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_filtered_by_user($user_id, array $filters = array())
    {
        $this->db->select(
            'tb_transaksi.id, tb_transaksi.kode_transaksi, tb_transaksi.jenis, tb_transaksi.nominal, '
            . 'tb_transaksi.tanggal_transaksi, tb_transaksi.deskripsi, tb_transaksi.catatan, '
            . 'tb_transaksi.file_struk, tb_transaksi.sumber_input, '
            . 'tb_dompet.nama_dompet, tb_kategori.nama_kategori, tb_kategori.warna_label AS warna_kategori'
        );
        $this->db->from('tb_transaksi');
        $this->db->join('tb_dompet', 'tb_dompet.id = tb_transaksi.dompet_id', 'left');
        $this->db->join('tb_kategori', 'tb_kategori.id = tb_transaksi.kategori_id', 'left');
        $this->db->where('tb_transaksi.user_id', (int)$user_id);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);

        if (!empty($filters['bulan']))
        {
            $this->db->where('MONTH(tb_transaksi.tanggal_transaksi) =', (int)$filters['bulan']);
        }
        if (!empty($filters['tahun']))
        {
            $this->db->where('YEAR(tb_transaksi.tanggal_transaksi) =', (int)$filters['tahun']);
        }
        if (!empty($filters['jenis']) && in_array($filters['jenis'], array('pemasukan', 'pengeluaran'), true))
        {
            $this->db->where('tb_transaksi.jenis', $filters['jenis']);
        }
        if (!empty($filters['dompet_id']))
        {
            $this->db->where('tb_transaksi.dompet_id', (int)$filters['dompet_id']);
        }

        $this->db->order_by('tb_transaksi.tanggal_transaksi', 'DESC');
        $this->db->order_by('tb_transaksi.id', 'DESC');

        return $this->db->get()->result();
    }

    public function get_by_id_for_user($id, $user_id)
    {
        $this->db->select(
            'tb_transaksi.*, tb_dompet.nama_dompet, tb_dompet.tipe_dompet, '
            . 'tb_kategori.nama_kategori, tb_kategori.warna_label AS warna_kategori'
        );
        $this->db->from('tb_transaksi');
        $this->db->join('tb_dompet', 'tb_dompet.id = tb_transaksi.dompet_id', 'left');
        $this->db->join('tb_kategori', 'tb_kategori.id = tb_transaksi.kategori_id', 'left');
        $this->db->where('tb_transaksi.id', (int)$id);
        $this->db->where('tb_transaksi.user_id', (int)$user_id);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);

        return $this->db->get()->row();
    }

    public function get_by_struk_for_user($filename, $user_id)
    {
        $this->db->from('tb_transaksi');
        $this->db->where('tb_transaksi.file_struk', (string)$filename);
        $this->db->where('tb_transaksi.user_id', (int)$user_id);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);

        return $this->db->get()->row();
    }

    public function create_atomic($user_id, array $data, $actor_id)
    {
        $uid = (int)$user_id;
        $dompet_id = (int)$data['dompet_id'];
        $nominal = (int)$data['nominal'];
        $delta = ($data['jenis'] === 'pemasukan') ? $nominal : -$nominal;
        $now = time();

        $this->db->trans_start();

        $kode = 'TRX-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $payload = array(
            'user_id' => $uid,
            'dompet_id' => $dompet_id,
            'kategori_id' => (int)$data['kategori_id'],
            'kode_transaksi' => $kode,
            'jenis' => $data['jenis'],
            'nominal' => $nominal,
            'tanggal_transaksi' => $data['tanggal_transaksi'],
            'deskripsi' => $data['deskripsi'],
            'catatan' => $data['catatan'],
            'file_struk' => isset($data['file_struk']) ? $data['file_struk'] : null,
            'sumber_input' => isset($data['sumber_input']) ? $data['sumber_input'] : 'manual',
            'created_at' => $now,
            'created_by' => (int)$actor_id,
        );

        $this->db->insert('tb_transaksi', $payload);
        $insert_id = (int)$this->db->insert_id();

        $this->db->set('saldo', 'saldo + (' . (int)$delta . ')', false);
        $this->db->set('updated_at', $now);
        $this->db->set('updated_by', (int)$actor_id);
        $this->db->where('tb_dompet.id', $dompet_id);
        $this->db->where('tb_dompet.user_id', $uid);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->update('tb_dompet');

        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            return false;
        }

        return $insert_id;
    }

    public function update_atomic($id, $user_id, array $data, $actor_id)
    {
        $uid = (int)$user_id;
        $existing = $this->get_by_id_for_user($id, $uid);
        if ($existing === null)
        {
            return false;
        }

        $old_dompet_id = (int)$existing->dompet_id;
        $old_delta = ($existing->jenis === 'pemasukan') ? (int)$existing->nominal : -(int)$existing->nominal;

        $new_dompet_id = (int)$data['dompet_id'];
        $new_nominal = (int)$data['nominal'];
        $new_delta = ($data['jenis'] === 'pemasukan') ? $new_nominal : -$new_nominal;
        $now = time();

        $this->db->trans_start();

        // Kembalikan mutasi saldo dompet lama
        $this->db->set('saldo', 'saldo - (' . (int)$old_delta . ')', false);
        $this->db->set('updated_at', $now);
        $this->db->set('updated_by', (int)$actor_id);
        $this->db->where('tb_dompet.id', $old_dompet_id);
        $this->db->where('tb_dompet.user_id', $uid);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->update('tb_dompet');

        // Terapkan mutasi saldo dompet baru
        $this->db->set('saldo', 'saldo + (' . (int)$new_delta . ')', false);
        $this->db->set('updated_at', $now);
        $this->db->set('updated_by', (int)$actor_id);
        $this->db->where('tb_dompet.id', $new_dompet_id);
        $this->db->where('tb_dompet.user_id', $uid);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->update('tb_dompet');

        $payload = array(
            'dompet_id' => $new_dompet_id,
            'kategori_id' => (int)$data['kategori_id'],
            'jenis' => $data['jenis'],
            'nominal' => $new_nominal,
            'tanggal_transaksi' => $data['tanggal_transaksi'],
            'deskripsi' => $data['deskripsi'],
            'catatan' => $data['catatan'],
            'updated_at' => $now,
            'updated_by' => (int)$actor_id,
        );

        if (isset($data['file_struk']) && $data['file_struk'] !== null)
        {
            $payload['file_struk'] = $data['file_struk'];
        }

        $this->db->where('tb_transaksi.id', (int)$id);
        $this->db->where('tb_transaksi.user_id', $uid);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->update('tb_transaksi', $payload);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function soft_delete_atomic($id, $user_id, $actor_id)
    {
        $uid = (int)$user_id;
        $existing = $this->get_by_id_for_user($id, $uid);
        if ($existing === null)
        {
            return false;
        }

        $old_delta = ($existing->jenis === 'pemasukan') ? (int)$existing->nominal : -(int)$existing->nominal;
        $now = time();

        $this->db->trans_start();

        $this->db->set('saldo', 'saldo - (' . (int)$old_delta . ')', false);
        $this->db->set('updated_at', $now);
        $this->db->set('updated_by', (int)$actor_id);
        $this->db->where('tb_dompet.id', (int)$existing->dompet_id);
        $this->db->where('tb_dompet.user_id', $uid);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->update('tb_dompet');

        $this->db->where('tb_transaksi.id', (int)$id);
        $this->db->where('tb_transaksi.user_id', $uid);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);
        $this->db->update('tb_transaksi', array(
            'deleted_at' => $now,
            'deleted_by' => (int)$actor_id,
        ));

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}
