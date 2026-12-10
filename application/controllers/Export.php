<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Export extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Export');
    }

    private function resolve_period()
    {
        $bulan_in = (int)$this->input->get('bulan', true);
        $tahun_in = (int)$this->input->get('tahun', true);

        return array(
            'bulan' => ($bulan_in >= 1 && $bulan_in <= 12) ? $bulan_in : (int)date('n'),
            'tahun' => ($tahun_in >= 2020 && $tahun_in <= 2100) ? $tahun_in : (int)date('Y'),
        );
    }

    public function index()
    {
        $user_id = $this->current_user_id();
        $period = $this->resolve_period();

        $data = array(
            'title' => 'Ekspor Laporan Bulanan',
            'active_menu' => 'export',
            'bulan' => $period['bulan'],
            'tahun' => $period['tahun'],
            'records' => $this->M_Export->get_monthly_transactions($user_id, $period['bulan'], $period['tahun']),
            'summary' => $this->M_Export->get_monthly_summary($user_id, $period['bulan'], $period['tahun']),
        );

        $this->render_page('export/index', $data);
    }

    public function excel()
    {
        $user_id = $this->current_user_id();
        $period = $this->resolve_period();
        $actor = $this->current_user_info();

        $records = $this->M_Export->get_monthly_transactions($user_id, $period['bulan'], $period['tahun']);
        $summary = $this->M_Export->get_monthly_summary($user_id, $period['bulan'], $period['tahun']);
        $filename = 'laporan_keuangan_' . $period['tahun'] . '_' . sprintf('%02d', $period['bulan']) . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=0');

        $data = array(
            'bulan' => $period['bulan'],
            'tahun' => $period['tahun'],
            'records' => $records,
            'summary' => $summary,
            'exported_at' => date('d-m-Y H:i:s'),
            'exported_by' => $actor['name'],
        );

        $this->load->view('export/template_excel', $data);
    }

    public function pdf()
    {
        $user_id = $this->current_user_id();
        $period = $this->resolve_period();
        $actor = $this->current_user_info();

        $records = $this->M_Export->get_monthly_transactions($user_id, $period['bulan'], $period['tahun']);
        $summary = $this->M_Export->get_monthly_summary($user_id, $period['bulan'], $period['tahun']);

        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=0');

        $data = array(
            'title' => 'Laporan Keuangan Bulanan - ' . nama_bulan_id($period['bulan']) . ' ' . $period['tahun'],
            'bulan' => $period['bulan'],
            'tahun' => $period['tahun'],
            'records' => $records,
            'summary' => $summary,
            'printed_at' => date('d-m-Y H:i:s'),
            'printed_by' => $actor['name'],
        );

        $this->load->view('export/template_pdf', $data);
    }
}
