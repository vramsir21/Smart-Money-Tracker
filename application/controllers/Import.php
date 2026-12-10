<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Import extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->library('upload');
        $this->load->model(array('M_Import', 'M_Dompet'));
    }

    public function index()
    {
        $user_id = $this->current_user_id();
        $data = array(
            'title' => 'Impor Mutasi CSV',
            'active_menu' => 'import',
            'wallets' => $this->M_Dompet->get_all_by_user($user_id),
        );

        $this->render_page('import/index', $data);
    }

    public function download_template()
    {
        $filename = 'template_mutasi_smart_money_' . date('Ymd') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('X-Content-Type-Options: nosniff');

        $output = fopen('php://output', 'w');
        fputcsv($output, array('tanggal', 'jenis', 'kategori', 'nominal', 'deskripsi', 'catatan'));
        fputcsv($output, array(date('Y-m-d'), 'pengeluaran', 'Makanan & Minuman', '45000', 'Makan siang di kantin', 'Pembayaran QRIS'));
        fputcsv($output, array(date('Y-m-d'), 'pemasukan', 'Proyek Freelance', '1500000', 'Pembayaran jasa konsultasi', 'Transfer masuk'));
        fclose($output);
        exit;
    }

    public function proses()
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $this->form_validation->set_rules('dompet_id', 'Dompet Tujuan', 'trim|required|integer|greater_than[0]');
        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('import');
            return;
        }

        $user_id = $this->current_user_id();
        $dompet_id = (int)$this->input->post('dompet_id', true);
        $dompet = $this->M_Dompet->get_by_id_for_user($dompet_id, $user_id);

        if ($dompet === null)
        {
            show_error('Dompet tujuan tidak valid atau bukan milik Anda.', 403, 'Akses Ditolak');
            return;
        }

        $upload_dir = FCPATH . 'uploads/import/';
        $this->ensure_protected_upload_dir($upload_dir);

        $config = array(
            'upload_path' => $upload_dir,
            'allowed_types' => 'csv|txt',
            'max_size' => 2048,
            'encrypt_name' => true,
        );

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('file_csv'))
        {
            $error = trim(strip_tags($this->upload->display_errors('', '')));
            $this->session->set_flashdata('flash_error', $error !== '' ? $error : 'Gagal mengunggah berkas CSV.');
            redirect('import');
            return;
        }

        $file_data = $this->upload->data();
        $full_path = isset($file_data['full_path']) ? (string)$file_data['full_path'] : '';
        $parsed_rows = $this->parse_csv_file($full_path);

        if ($full_path !== '' && is_file($full_path))
        {
            @unlink($full_path);
        }

        if (empty($parsed_rows))
        {
            $this->session->set_flashdata('flash_error', 'Tidak ada baris mutasi valid yang dapat diimpor dari berkas CSV.');
            redirect('import');
            return;
        }

        $inserted = $this->M_Import->import_rows_atomic($user_id, $dompet_id, $parsed_rows, $user_id);
        if ($inserted === false)
        {
            $this->session->set_flashdata('flash_error', 'Terjadi kesalahan saat menyimpan data mutasi ke database.');
            redirect('import');
            return;
        }

        $this->session->set_flashdata('flash_success', 'Berhasil mengimpor ' . (int)$inserted . ' transaksi dan memperbarui saldo dompet.');
        redirect('transaksi');
    }

    private function parse_csv_file($file_path)
    {
        if (!is_file($file_path))
        {
            return array();
        }

        $handle = fopen($file_path, 'r');
        if ($handle === false)
        {
            return array();
        }

        $first_line = fgets($handle);
        if ($first_line === false)
        {
            fclose($handle);
            return array();
        }

        $delimiter = (substr_count($first_line, ';') > substr_count($first_line, ',')) ? ';' : ',';
        rewind($handle);

        $rows = array();
        $line_number = 0;

        while (($cols = fgetcsv($handle, 0, $delimiter)) !== false)
        {
            $line_number++;
            if ($line_number === 1)
            {
                $first_cell = strtolower(trim((string)preg_replace('/^\xEF\xBB\xBF/', '', (string)$cols[0])));
                if ($first_cell === 'tanggal' || $first_cell === 'date')
                {
                    continue;
                }
            }

            if (count($cols) < 5)
            {
                continue;
            }

            $raw_date = trim((string)$cols[0]);
            $raw_jenis = strtolower(trim((string)$cols[1]));
            $raw_kat = trim((string)$cols[2]);
            $raw_nominal = preg_replace('/[^0-9]/', '', (string)$cols[3]);
            $raw_desc = trim((string)$cols[4]);
            $raw_note = isset($cols[5]) ? trim((string)$cols[5]) : '';

            $ts = strtotime($raw_date);
            if ($ts === false || $raw_nominal === '' || (int)$raw_nominal <= 0 || $raw_desc === '')
            {
                continue;
            }

            $jenis = ($raw_jenis === 'pemasukan' || $raw_jenis === 'masuk' || $raw_jenis === 'kredit') ? 'pemasukan' : 'pengeluaran';

            $rows[] = array(
                'tanggal' => date('Y-m-d', $ts),
                'jenis' => $jenis,
                'kategori' => $raw_kat,
                'nominal' => (int)$raw_nominal,
                'deskripsi' => substr($raw_desc, 0, 255),
                'catatan' => $raw_note !== '' ? substr($raw_note, 0, 500) : null,
            );
        }

        fclose($handle);
        return $rows;
    }
}
