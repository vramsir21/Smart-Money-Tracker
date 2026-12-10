<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Dashboard');
    }

    public function index()
    {
        $user_id = $this->current_user_id();
        $bulan_in = (int)$this->input->get('bulan', true);
        $tahun_in = (int)$this->input->get('tahun', true);

        $bulan = ($bulan_in >= 1 && $bulan_in <= 12) ? $bulan_in : (int)date('n');
        $tahun = ($tahun_in >= 2020 && $tahun_in <= 2100) ? $tahun_in : (int)date('Y');

        $data = array(
            'title' => 'Dashboard Keuangan',
            'active_menu' => 'dashboard',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'kpi' => $this->M_Dashboard->get_kpi($user_id, $bulan, $tahun),
            'trend' => $this->M_Dashboard->get_monthly_trend($user_id, 6),
            'expense_composition' => $this->M_Dashboard->get_expense_by_category($user_id, $bulan, $tahun),
            'budgets' => $this->M_Dashboard->get_budget_progress($user_id, $bulan, $tahun),
            'recent_transactions' => $this->M_Dashboard->get_recent_transactions($user_id, 10),
            'wallets' => $this->M_Dashboard->get_wallets_summary($user_id),
        );

        $view_target = $this->is_admin() ? 'admin/index' : 'member/index';
        $this->render_page($view_target, $data);
    }
}
