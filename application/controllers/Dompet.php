<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dompet extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Dompet');
    }

    public function index()
    {
        $user_id = $this->current_user_id();
        $wallets = $this->M_Dompet->get_all_by_user($user_id);

        $total_saldo = 0;
        foreach ($wallets as $wallet)
        {
            $total_saldo += (int)$wallet->saldo;
        }

        $data = array(
            'title' => 'Dompet & Rekening',
            'active_menu' => 'dompet',
            'wallets' => $wallets,
            'total_saldo' => $total_saldo,
        );

        $this->render_page('dompet/index', $data);
    }

    public function tambah()
    {
        $data = array(
            'title' => 'Tambah Dompet Baru',
            'active_menu' => 'dompet',
            'mode' => 'tambah',
            'action_url' => base_url('dompet/simpan'),
            'record' => null,
        );

        $this->render_page('dompet/form', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $this->form_validation->set_rules('nama_dompet', 'Nama Dompet', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('tipe_dompet', 'Tipe Dompet', 'trim|required|in_list[tunai,bank,ewallet,investasi]');
        $this->form_validation->set_rules('saldo_awal', 'Saldo Awal', 'trim|required|integer');
        $this->form_validation->set_rules('nomor_rekening', 'Nomor Rekening', 'trim|max_length[50]');
        $this->form_validation->set_rules('warna_label', 'Warna Label', 'trim|max_length[20]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[255]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('dompet/tambah');
            return;
        }

        $user_id = $this->current_user_id();
        $payload = array(
            'nama_dompet' => trim((string)$this->input->post('nama_dompet', true)),
            'tipe_dompet' => trim((string)$this->input->post('tipe_dompet', true)),
            'nomor_rekening' => trim((string)$this->input->post('nomor_rekening', true)) ?: '-',
            'saldo_awal' => (int)$this->input->post('saldo_awal', true),
            'warna_label' => trim((string)$this->input->post('warna_label', true)) ?: '#2563eb',
            'keterangan' => trim((string)$this->input->post('keterangan', true)) ?: null,
        );

        $this->M_Dompet->insert($payload, $user_id);
        $this->session->set_flashdata('flash_success', 'Dompet berhasil ditambahkan.');
        redirect('dompet');
    }

    public function edit($hash_id = null)
    {
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->current_user_id();
        $record = $this->M_Dompet->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data dompet tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Edit Dompet',
            'active_menu' => 'dompet',
            'mode' => 'edit',
            'action_url' => base_url('dompet/update/' . encode_id($record->id)),
            'record' => $record,
        );

        $this->render_page('dompet/form', $data);
    }

    public function update($hash_id = null)
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->current_user_id();
        $record = $this->M_Dompet->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data dompet tidak ditemukan atau Anda tidak berhak mengubahnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->form_validation->set_rules('nama_dompet', 'Nama Dompet', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('tipe_dompet', 'Tipe Dompet', 'trim|required|in_list[tunai,bank,ewallet,investasi]');
        $this->form_validation->set_rules('saldo_awal', 'Saldo Awal', 'trim|required|integer');
        $this->form_validation->set_rules('nomor_rekening', 'Nomor Rekening', 'trim|max_length[50]');
        $this->form_validation->set_rules('warna_label', 'Warna Label', 'trim|max_length[20]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[255]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('dompet/edit/' . encode_id($id));
            return;
        }

        $payload = array(
            'nama_dompet' => trim((string)$this->input->post('nama_dompet', true)),
            'tipe_dompet' => trim((string)$this->input->post('tipe_dompet', true)),
            'nomor_rekening' => trim((string)$this->input->post('nomor_rekening', true)) ?: '-',
            'saldo_awal' => (int)$this->input->post('saldo_awal', true),
            'warna_label' => trim((string)$this->input->post('warna_label', true)) ?: '#2563eb',
            'keterangan' => trim((string)$this->input->post('keterangan', true)) ?: null,
        );

        $updated = $this->M_Dompet->update_for_user($id, $user_id, $payload, $user_id);
        if ($updated === true)
        {
            $this->session->set_flashdata('flash_success', 'Data dompet berhasil diperbarui.');
        }
        else
        {
            $this->session->set_flashdata('flash_error', 'Gagal memperbarui data dompet.');
        }

        redirect('dompet');
    }

    public function hapus($hash_id = null)
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->current_user_id();
        $record = $this->M_Dompet->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data dompet tidak ditemukan atau Anda tidak berhak menghapusnya.', 403, 'Akses Ditolak');
            return;
        }

        if ($this->M_Dompet->has_active_transactions($id, $user_id) === true)
        {
            $this->session->set_flashdata('flash_error', 'Dompet tidak dapat dihapus karena masih memiliki transaksi aktif.');
            redirect('dompet');
            return;
        }

        if ($this->M_Dompet->soft_delete_for_user($id, $user_id, $user_id) === true)
        {
            $this->session->set_flashdata('flash_success', 'Dompet berhasil dihapus.');
        }
        else
        {
            $this->session->set_flashdata('flash_error', 'Gagal menghapus dompet.');
        }

        redirect('dompet');
    }
}
