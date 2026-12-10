<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->library('upload');
        $this->load->helper('ai_category');
        $this->load->model(array('M_Transaksi', 'M_Dompet', 'M_Kategori'));
    }

    public function index()
    {
        $user_id = $this->current_user_id();
        $bulan_raw = $this->input->get('bulan', true);
        $tahun_raw = $this->input->get('tahun', true);
        $jenis_raw = trim((string)$this->input->get('jenis', true));
        $dompet_hash = trim((string)$this->input->get('dompet', true));

        $bulan = ($bulan_raw !== null && $bulan_raw !== '') ? (int)$bulan_raw : (int)date('n');
        $tahun = ($tahun_raw !== null && $tahun_raw !== '') ? (int)$tahun_raw : (int)date('Y');
        $dompet_id = ($dompet_hash !== '') ? decode_id($dompet_hash) : 0;

        $filters = array(
            'bulan' => ($bulan >= 1 && $bulan <= 12) ? $bulan : 0,
            'tahun' => ($tahun >= 2020 && $tahun <= 2100) ? $tahun : 0,
            'jenis' => in_array($jenis_raw, array('pemasukan', 'pengeluaran'), true) ? $jenis_raw : '',
            'dompet_id' => ($dompet_id !== false && $dompet_id > 0) ? (int)$dompet_id : 0,
        );

        $transactions = $this->M_Transaksi->get_filtered_by_user($user_id, $filters);

        $total_masuk = 0;
        $total_keluar = 0;
        foreach ($transactions as $trx)
        {
            if ($trx->jenis === 'pemasukan')
            {
                $total_masuk += (int)$trx->nominal;
            }
            else
            {
                $total_keluar += (int)$trx->nominal;
            }
        }

        $data = array(
            'title' => 'Daftar Transaksi',
            'active_menu' => 'transaksi',
            'filters' => $filters,
            'dompet_hash' => $dompet_hash,
            'transactions' => $transactions,
            'wallets' => $this->M_Dompet->get_all_by_user($user_id),
            'total_masuk' => $total_masuk,
            'total_keluar' => $total_keluar,
        );

        $this->render_page('transaksi/index', $data);
    }

    public function tambah()
    {
        $user_id = $this->current_user_id();
        $data = array(
            'title' => 'Catat Transaksi Baru',
            'active_menu' => 'transaksi',
            'mode' => 'tambah',
            'action_url' => base_url('transaksi/simpan'),
            'record' => null,
            'wallets' => $this->M_Dompet->get_all_by_user($user_id),
            'categories' => $this->M_Kategori->get_all_by_user($user_id),
        );

        $this->render_page('transaksi/form', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $this->form_validation->set_rules('dompet_id', 'Dompet', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('jenis', 'Jenis Transaksi', 'trim|required|in_list[pemasukan,pengeluaran]');
        $this->form_validation->set_rules('nominal', 'Nominal', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('tanggal_transaksi', 'Tanggal Transaksi', 'trim|required|exact_length[10]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[1000]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('transaksi/tambah');
            return;
        }

        $user_id = $this->current_user_id();
        $dompet_id = (int)$this->input->post('dompet_id', true);
        $kategori_id = (int)$this->input->post('kategori_id', true);
        $jenis = trim((string)$this->input->post('jenis', true));

        $dompet = $this->M_Dompet->get_by_id_for_user($dompet_id, $user_id);
        $kategori = $this->M_Kategori->get_by_id_for_user($kategori_id, $user_id);

        if ($dompet === null || $kategori === null)
        {
            show_error('Dompet atau kategori tidak valid atau bukan milik Anda.', 403, 'Akses Ditolak');
            return;
        }

        $upload_result = $this->handle_struk_upload();
        if ($upload_result['error'] !== '')
        {
            $this->session->set_flashdata('flash_error', $upload_result['error']);
            redirect('transaksi/tambah');
            return;
        }

        $sumber_raw = trim((string)$this->input->post('sumber_input', true));
        $sumber = ($sumber_raw === 'ai_assist') ? 'ai_assist' : 'manual';

        $payload = array(
            'dompet_id' => $dompet_id,
            'kategori_id' => $kategori_id,
            'jenis' => $jenis,
            'nominal' => (int)$this->input->post('nominal', true),
            'tanggal_transaksi' => trim((string)$this->input->post('tanggal_transaksi', true)),
            'deskripsi' => trim((string)$this->input->post('deskripsi', true)),
            'catatan' => trim((string)$this->input->post('catatan', true)) ?: null,
            'file_struk' => $upload_result['filename'],
            'sumber_input' => $sumber,
        );

        $created_id = $this->M_Transaksi->create_atomic($user_id, $payload, $user_id);
        if ($created_id === false)
        {
            $this->session->set_flashdata('flash_error', 'Gagal menyimpan transaksi dan memperbarui saldo dompet.');
            redirect('transaksi/tambah');
            return;
        }

        $this->session->set_flashdata('flash_success', 'Transaksi berhasil dicatat dan saldo dompet diperbarui.');
        redirect('transaksi');
    }

    public function detail($hash_id = null)
    {
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->current_user_id();
        $record = $this->M_Transaksi->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data transaksi tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Detail Transaksi',
            'active_menu' => 'transaksi',
            'record' => $record,
        );

        $this->render_page('transaksi/detail', $data);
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
        $record = $this->M_Transaksi->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data transaksi tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Edit Transaksi',
            'active_menu' => 'transaksi',
            'mode' => 'edit',
            'action_url' => base_url('transaksi/update/' . encode_id($record->id)),
            'record' => $record,
            'wallets' => $this->M_Dompet->get_all_by_user($user_id),
            'categories' => $this->M_Kategori->get_all_by_user($user_id),
        );

        $this->render_page('transaksi/form', $data);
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
        $record = $this->M_Transaksi->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data transaksi tidak ditemukan atau Anda tidak berhak mengubahnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->form_validation->set_rules('dompet_id', 'Dompet', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('jenis', 'Jenis Transaksi', 'trim|required|in_list[pemasukan,pengeluaran]');
        $this->form_validation->set_rules('nominal', 'Nominal', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('tanggal_transaksi', 'Tanggal Transaksi', 'trim|required|exact_length[10]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[1000]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('transaksi/edit/' . encode_id($id));
            return;
        }

        $dompet_id = (int)$this->input->post('dompet_id', true);
        $kategori_id = (int)$this->input->post('kategori_id', true);

        $dompet = $this->M_Dompet->get_by_id_for_user($dompet_id, $user_id);
        $kategori = $this->M_Kategori->get_by_id_for_user($kategori_id, $user_id);

        if ($dompet === null || $kategori === null)
        {
            show_error('Dompet atau kategori tidak valid atau bukan milik Anda.', 403, 'Akses Ditolak');
            return;
        }

        $upload_result = $this->handle_struk_upload();
        if ($upload_result['error'] !== '')
        {
            $this->session->set_flashdata('flash_error', $upload_result['error']);
            redirect('transaksi/edit/' . encode_id($id));
            return;
        }

        $payload = array(
            'dompet_id' => $dompet_id,
            'kategori_id' => $kategori_id,
            'jenis' => trim((string)$this->input->post('jenis', true)),
            'nominal' => (int)$this->input->post('nominal', true),
            'tanggal_transaksi' => trim((string)$this->input->post('tanggal_transaksi', true)),
            'deskripsi' => trim((string)$this->input->post('deskripsi', true)),
            'catatan' => trim((string)$this->input->post('catatan', true)) ?: null,
            'file_struk' => $upload_result['filename'],
        );

        if ($this->M_Transaksi->update_atomic($id, $user_id, $payload, $user_id) === true)
        {
            $this->session->set_flashdata('flash_success', 'Transaksi berhasil diperbarui dan saldo disesuaikan.');
        }
        else
        {
            $this->session->set_flashdata('flash_error', 'Gagal memperbarui transaksi.');
        }

        redirect('transaksi');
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
        $record = $this->M_Transaksi->get_by_id_for_user($id, $user_id);

        if ($record === null)
        {
            show_error('Data transaksi tidak ditemukan atau Anda tidak berhak menghapusnya.', 403, 'Akses Ditolak');
            return;
        }

        if ($this->M_Transaksi->soft_delete_atomic($id, $user_id, $user_id) === true)
        {
            $this->session->set_flashdata('flash_success', 'Transaksi berhasil dihapus dan saldo dompet dikembalikan.');
        }
        else
        {
            $this->session->set_flashdata('flash_error', 'Gagal menghapus transaksi.');
        }

        redirect('transaksi');
    }

    public function suggest_category()
    {
        if ($this->input->method() !== 'post')
        {
            $this->output->set_status_header(405);
            $this->output_json(false, 'Metode request tidak diizinkan.');
            return;
        }

        $deskripsi = trim((string)$this->input->post('deskripsi', true));
        $jenis = trim((string)$this->input->post('jenis', true));
        if ($jenis !== 'pemasukan')
        {
            $jenis = 'pengeluaran';
        }

        $user_id = $this->current_user_id();
        $categories = $this->M_Kategori->get_all_by_user($user_id, $jenis);
        $suggestion = ai_suggest_category($deskripsi, $jenis, $categories);
        $suggestion['csrf_name'] = $this->security->get_csrf_token_name();
        $suggestion['csrf_hash'] = $this->security->get_csrf_hash();

        $this->output_json(true, 'Saran kategori berhasil diproses.', $suggestion);
    }

    private function handle_struk_upload()
    {
        $upload_dir = FCPATH . 'uploads/struk/';
        $this->ensure_protected_upload_dir($upload_dir);

        $config = array(
            'upload_path' => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp|pdf',
            'max_size' => 2048,
            'encrypt_name' => true,
        );

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('struk'))
        {
            $raw_error = trim(strip_tags($this->upload->display_errors('', '')));
            $no_file_msg = trim(strip_tags((string)$this->lang->line('upload_no_file_selected')));
            $is_empty_upload = ($raw_error === '')
                || ($no_file_msg !== '' && stripos($raw_error, $no_file_msg) !== false)
                || stripos($raw_error, 'memilih berkas') !== false
                || stripos($raw_error, 'select a file') !== false;

            if ($is_empty_upload === true)
            {
                return array(
                    'filename' => null,
                    'error' => '',
                );
            }

            return array(
                'filename' => null,
                'error' => $raw_error,
            );
        }

        $file_data = $this->upload->data();
        return array(
            'filename' => isset($file_data['file_name']) ? (string)$file_data['file_name'] : null,
            'error' => '',
        );
    }
}
