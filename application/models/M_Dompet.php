<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Dompet extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_by_user($user_id)
    {
        $this->db->from('tb_dompet');
        $this->db->where('tb_dompet.user_id', (int)$user_id);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->order_by('tb_dompet.id', 'DESC');

        return $this->db->get()->result();
    }

    public function get_by_id_for_user($id, $user_id)
    {
        $this->db->from('tb_dompet');
        $this->db->where('tb_dompet.id', (int)$id);
        $this->db->where('tb_dompet.user_id', (int)$user_id);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);

        return $this->db->get()->row();
    }

    public function insert($data, $actor_id)
    {
        $now = time();
        $saldo_awal = (int)$data['saldo_awal'];

        $payload = array(
            'user_id' => (int)$actor_id,
            'nama_dompet' => $data['nama_dompet'],
            'tipe_dompet' => $data['tipe_dompet'],
            'nomor_rekening' => $data['nomor_rekening'],
            'saldo_awal' => $saldo_awal,
            'saldo' => $saldo_awal,
            'warna_label' => $data['warna_label'],
            'keterangan' => $data['keterangan'],
            'created_at' => $now,
            'created_by' => (int)$actor_id,
        );

        $this->db->insert('tb_dompet', $payload);
        return (int)$this->db->insert_id();
    }

    public function update_for_user($id, $user_id, $data, $actor_id)
    {
        $existing = $this->get_by_id_for_user($id, $user_id);
        if ($existing === null)
        {
            return false;
        }

        $new_saldo_awal = (int)$data['saldo_awal'];
        $delta = $new_saldo_awal - (int)$existing->saldo_awal;

        $this->db->trans_start();

        $payload = array(
            'nama_dompet' => $data['nama_dompet'],
            'tipe_dompet' => $data['tipe_dompet'],
            'nomor_rekening' => $data['nomor_rekening'],
            'saldo_awal' => $new_saldo_awal,
            'saldo' => (int)$existing->saldo + $delta,
            'warna_label' => $data['warna_label'],
            'keterangan' => $data['keterangan'],
            'updated_at' => time(),
            'updated_by' => (int)$actor_id,
        );

        $this->db->where('tb_dompet.id', (int)$id);
        $this->db->where('tb_dompet.user_id', (int)$user_id);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->update('tb_dompet', $payload);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function has_active_transactions($id, $user_id)
    {
        $this->db->from('tb_transaksi');
        $this->db->where('tb_transaksi.dompet_id', (int)$id);
        $this->db->where('tb_transaksi.user_id', (int)$user_id);
        $this->db->where('tb_transaksi.deleted_at IS NULL', null, false);

        return $this->db->count_all_results() > 0;
    }

    public function soft_delete_for_user($id, $user_id, $actor_id)
    {
        $payload = array(
            'deleted_at' => time(),
            'deleted_by' => (int)$actor_id,
        );

        $this->db->where('tb_dompet.id', (int)$id);
        $this->db->where('tb_dompet.user_id', (int)$user_id);
        $this->db->where('tb_dompet.deleted_at IS NULL', null, false);
        $this->db->update('tb_dompet', $payload);

        return $this->db->affected_rows() > 0;
    }
}
