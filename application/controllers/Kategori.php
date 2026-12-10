<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Kategori');
    }

    public function index()
    {
        $user_id = $this->current_user_id();
        $data = array(
            'title' => 'Kategori Transaksi',
            'active_menu' => 'kategori',
            'categories' => $this->M_Kategori->get_all_by_user($user_id),
        );

        $this->render_page('kategori/index', $data);
    }

    public function tambah()
    {
        $data = array(
            'title' => 'Tambah Kategori Baru',
            'active_menu' => 'kategori',
            'mode' => 'tambah',
            'action_url' => base_url('kategori/simpan'),
            'record' => null,
        );

        $this->render_page('kategori/form', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('jenis', 'Jenis', 'trim|required|in_list[pemasukan,pengeluaran]');
        $this->form_validation->set_rules('warna_label', 'Warna Label', 'trim|max_length[20]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('kategori/tambah');
            return;
        }

        $user_id = $this->current_user_id();
        $payload = array(
            'nama_kategori' => trim((string)$this->input->post('nama_kategori', true)),
            'jenis' => trim((string)$this->input->post('jenis', true)),
            'warna_label' => trim((string)$this->input->post('warna_label', true)) ?: '#64748b',
            'deskripsi' => trim((string)$this->input->post('deskripsi', true)) ?: null,
        );

        $this->M_Kategori->insert($payload, $user_id);
        $this->session->set_flashdata('flash_success', 'Kategori berhasil ditambahkan.');
        redirect('kategori');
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
        $record = $this->M_Kategori->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data kategori tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Edit Kategori',
            'active_menu' => 'kategori',
            'mode' => 'edit',
            'action_url' => base_url('kategori/update/' . encode_id($record->id)),
            'record' => $record,
        );

        $this->render_page('kategori/form', $data);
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
        $record = $this->M_Kategori->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data kategori tidak ditemukan atau Anda tidak berhak mengubahnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('jenis', 'Jenis', 'trim|required|in_list[pemasukan,pengeluaran]');
        $this->form_validation->set_rules('warna_label', 'Warna Label', 'trim|max_length[20]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('kategori/edit/' . encode_id($id));
            return;
        }

        $payload = array(
            'nama_kategori' => trim((string)$this->input->post('nama_kategori', true)),
            'jenis' => trim((string)$this->input->post('jenis', true)),
            'warna_label' => trim((string)$this->input->post('warna_label', true)) ?: '#64748b',
            'deskripsi' => trim((string)$this->input->post('deskripsi', true)) ?: null,
        );

        $this->M_Kategori->update_for_user($id, $user_id, $payload, $user_id);
        $this->session->set_flashdata('flash_success', 'Kategori berhasil diperbarui.');
        redirect('kategori');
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
        $record = $this->M_Kategori->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data kategori tidak ditemukan atau Anda tidak berhak menghapusnya.', 403, 'Akses Ditolak');
            return;
        }

        if ($this->M_Kategori->is_in_use($id, $user_id) === true)
        {
            $this->session->set_flashdata('flash_error', 'Kategori masih digunakan pada transaksi atau anggaran aktif.');
            redirect('kategori');
            return;
        }

        if ($this->M_Kategori->soft_delete_for_user($id, $user_id, $user_id) === true)
        {
            $this->session->set_flashdata('flash_success', 'Kategori berhasil dihapus.');
        }
        else
        {
            $this->session->set_flashdata('flash_error', 'Gagal menghapus kategori.');
        }

        redirect('kategori');
    }
}
