<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('ion_auth', 'form_validation'));
        $this->load->model('M_Auth');
    }

    public function index()
    {
        redirect('auth/login');
    }

    public function login()
    {
        if ($this->ion_auth->logged_in() === true)
        {
            redirect('dashboard');
            return;
        }

        $this->form_validation->set_rules('identity', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Kata Sandi', 'required');

        if ($this->form_validation->run() === false)
        {
            if ($this->input->method() === 'post')
            {
                $validation_message = trim(strip_tags(validation_errors()));
                if ($validation_message !== '')
                {
                    $this->session->set_flashdata('flash_error', $validation_message);
                }
            }

            $data = array(
                'title' => 'Masuk ke Akun',
                'app_name' => defined('APP_NAME') ? APP_NAME : 'Smart Money Tracker',
                'identity_value' => $this->input->post('identity', true),
            );
            $this->load->view('auth/login', $data);
            return;
        }

        $identity = strtolower(trim((string)$this->input->post('identity', true)));
        $password = (string)$this->input->post('password');
        $remember = (bool)$this->input->post('remember', true);

        if ($this->ion_auth->is_max_login_attempts_exceeded($identity))
        {
            $this->session->set_flashdata('flash_error', 'Terlalu banyak percobaan login gagal. Akun dikunci sementara selama 15 menit.');
            redirect('auth/login');
            return;
        }

        if ($this->ion_auth->login($identity, $password, $remember) === true)
        {
            $this->session->sess_regenerate(true);
            $user = $this->ion_auth->user()->row();
            $raw_name = (!empty($user) && !empty($user->first_name)) ? $user->first_name : 'Pengguna';
            $display_name = format_nama($raw_name);

            $this->session->set_flashdata('flash_success', 'Selamat datang kembali, ' . html_escape($display_name) . '.');
            redirect('dashboard');
            return;
        }

        $error_message = trim(strip_tags($this->ion_auth->errors()));
        if ($error_message === '')
        {
            $error_message = 'Email atau kata sandi tidak valid.';
        }

        $this->session->set_flashdata('flash_error', $error_message);
        redirect('auth/login');
    }

    public function register()
    {
        if ($this->ion_auth->logged_in() === true)
        {
            redirect('dashboard');
            return;
        }

        $this->form_validation->set_rules('first_name', 'Nama Lengkap', 'trim|required|max_length[50]');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[4]|max_length[30]|alpha_dash|is_unique[tb_users.username]', array(
            'is_unique' => 'Username ini sudah terdaftar.',
        ));
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|is_unique[tb_users.email]', array(
            'is_unique' => 'Alamat email ini sudah terdaftar.',
        ));
        $this->form_validation->set_rules('password', 'Kata Sandi', 'required|min_length[8]|max_length[64]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Kata Sandi', 'required|matches[password]', array(
            'matches' => 'Konfirmasi kata sandi tidak cocok.',
        ));

        if ($this->form_validation->run() === false)
        {
            if ($this->input->method() === 'post')
            {
                $validation_message = trim(strip_tags(validation_errors()));
                if ($validation_message !== '')
                {
                    $this->session->set_flashdata('flash_error', $validation_message);
                }
            }

            $data = array(
                'title' => 'Daftar Akun Baru',
                'app_name' => defined('APP_NAME') ? APP_NAME : 'Smart Money Tracker',
            );
            $this->load->view('auth/register', $data);
            return;
        }

        $username = strtolower(trim((string)$this->input->post('username', true)));
        $email = strtolower(trim((string)$this->input->post('email', true)));
        $password = (string)$this->input->post('password');

        $additional_data = array(
            'first_name' => trim((string)$this->input->post('first_name', true)),
            'phone' => trim((string)$this->input->post('phone', true)) ?: null,
        );

        $group_ids = array(2);
        $user_id = $this->ion_auth->register($username, $password, $email, $additional_data, $group_ids);

        if ($user_id !== false)
        {
            $this->M_Auth->seed_default_user_data($user_id);
            $this->session->set_flashdata('flash_success', 'Pendaftaran berhasil. Silakan masuk dengan akun Anda.');
            redirect('auth/login');
            return;
        }

        $error_message = trim(strip_tags($this->ion_auth->errors()));
        if ($error_message === '')
        {
            $error_message = 'Gagal mendaftarkan akun. Silakan coba kembali.';
        }

        $this->session->set_flashdata('flash_error', $error_message);
        redirect('auth/register');
    }

    public function logout()
    {
        if ($this->input->method() !== 'post')
        {
            show_404();
            return;
        }

        $this->ion_auth->logout();
        $this->session->sess_destroy();
        $this->session->set_flashdata('flash_success', 'Anda telah keluar dari sistem.');

        redirect('auth/login');
    }
}
