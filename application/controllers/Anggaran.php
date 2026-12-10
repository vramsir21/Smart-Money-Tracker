<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggaran extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model(array('M_Anggaran', 'M_Kategori'));
    }

    public function index()
    {
        $user_id = $this->current_user_id();
        $bulan_in = (int)$this->input->get('bulan', true);
        $tahun_in = (int)$this->input->get('tahun', true);

        $bulan = ($bulan_in >= 1 && $bulan_in <= 12) ? $bulan_in : (int)date('n');
        $tahun = ($tahun_in >= 2020 && $tahun_in <= 2100) ? $tahun_in : (int)date('Y');

        $data = array(
            'title' => 'Anggaran Bulanan',
            'active_menu' => 'anggaran',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'budgets' => $this->M_Anggaran->get_by_period($user_id, $bulan, $tahun),
        );

        $this->render_page('anggaran/index', $data);
    }

    public function tambah()
    {
        $user_id = $this->current_user_id();
        $data = array(
            'title' => 'Tambah Anggaran Bulanan',
            'active_menu' => 'anggaran',
            'mode' => 'tambah',
            'action_url' => base_url('anggaran/simpan'),
            'record' => null,
            'categories' => $this->M_Kategori->get_all_by_user($user_id, 'pengeluaran'),
        );

        $this->render_page('anggaran/form', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('bulan', 'Bulan', 'trim|required|integer|greater_than[0]|less_than[13]');
        $this->form_validation->set_rules('tahun', 'Tahun', 'trim|required|integer|greater_than[2019]|less_than[2101]');
        $this->form_validation->set_rules('batas_nominal', 'Batas Nominal', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('anggaran/tambah');
            return;
        }

        $user_id = $this->current_user_id();
        $kategori_id = (int)$this->input->post('kategori_id', true);
        $bulan = (int)$this->input->post('bulan', true);
        $tahun = (int)$this->input->post('tahun', true);

        $kat = $this->M_Kategori->get_by_id_for_user($kategori_id, $user_id);
        if ($kat === null || $kat->jenis !== 'pengeluaran')
        {
            show_error('Kategori pengeluaran tidak valid atau bukan milik Anda.', 403, 'Akses Ditolak');
            return;
        }

        if ($this->M_Anggaran->exists_for_period($user_id, $kategori_id, $bulan, $tahun) === true)
        {
            $this->session->set_flashdata('flash_error', 'Anggaran untuk kategori dan periode tersebut sudah ada.');
            redirect('anggaran/tambah');
            return;
        }

        $payload = array(
            'kategori_id' => $kategori_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'batas_nominal' => (int)$this->input->post('batas_nominal', true),
            'catatan' => trim((string)$this->input->post('catatan', true)) ?: null,
        );

        $this->M_Anggaran->insert($payload, $user_id);
        $this->session->set_flashdata('flash_success', 'Anggaran bulanan berhasil disimpan.');
        redirect('anggaran?bulan=' . $bulan . '&tahun=' . $tahun);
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
        $record = $this->M_Anggaran->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data anggaran tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Edit Anggaran Bulanan',
            'active_menu' => 'anggaran',
            'mode' => 'edit',
            'action_url' => base_url('anggaran/update/' . encode_id($record->id)),
            'record' => $record,
            'categories' => $this->M_Kategori->get_all_by_user($user_id, 'pengeluaran'),
        );

        $this->render_page('anggaran/form', $data);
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
        $record = $this->M_Anggaran->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data anggaran tidak ditemukan atau Anda tidak berhak mengubahnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('bulan', 'Bulan', 'trim|required|integer|greater_than[0]|less_than[13]');
        $this->form_validation->set_rules('tahun', 'Tahun', 'trim|required|integer|greater_than[2019]|less_than[2101]');
        $this->form_validation->set_rules('batas_nominal', 'Batas Nominal', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('anggaran/edit/' . encode_id($id));
            return;
        }

        $kategori_id = (int)$this->input->post('kategori_id', true);
        $bulan = (int)$this->input->post('bulan', true);
        $tahun = (int)$this->input->post('tahun', true);

        $kat = $this->M_Kategori->get_by_id_for_user($kategori_id, $user_id);
        if ($kat === null || $kat->jenis !== 'pengeluaran')
        {
            show_error('Kategori pengeluaran tidak valid atau bukan milik Anda.', 403, 'Akses Ditolak');
            return;
        }

        if ($this->M_Anggaran->exists_for_period($user_id, $kategori_id, $bulan, $tahun, $id) === true)
        {
            $this->session->set_flashdata('flash_error', 'Anggaran untuk kategori dan periode tersebut sudah ada.');
            redirect('anggaran/edit/' . encode_id($id));
            return;
        }

        $payload = array(
            'kategori_id' => $kategori_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'batas_nominal' => (int)$this->input->post('batas_nominal', true),
            'catatan' => trim((string)$this->input->post('catatan', true)) ?: null,
        );

        $this->M_Anggaran->update_for_user($id, $user_id, $payload, $user_id);
        $this->session->set_flashdata('flash_success', 'Anggaran bulanan berhasil diperbarui.');
        redirect('anggaran?bulan=' . $bulan . '&tahun=' . $tahun);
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
        $record = $this->M_Anggaran->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data anggaran tidak ditemukan atau Anda tidak berhak menghapusnya.', 403, 'Akses Ditolak');
            return;
        }

        if ($this->M_Anggaran->soft_delete_for_user($id, $user_id, $user_id) === true)
        {
            $this->session->set_flashdata('flash_success', 'Anggaran berhasil dihapus.');
        }
        else
        {
            $this->session->set_flashdata('flash_error', 'Gagal menghapus anggaran.');
        }

        redirect('anggaran');
    }
}
