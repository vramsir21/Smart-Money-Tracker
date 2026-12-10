<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!headers_sent())
        {
            header_remove('X-Powered-By');
        }
    }

    public function render_page($content_view, array $view_data = array())
    {
        $view_data['content_view'] = $content_view;
        if (!isset($view_data['app_name']))
        {
            $view_data['app_name'] = defined('APP_NAME') ? APP_NAME : 'Smart Money Tracker';
        }
        if (!isset($view_data['active_menu']))
        {
            $view_data['active_menu'] = strtolower((string)$this->router->fetch_class());
        }
        if (!isset($view_data['current_user']))
        {
            $view_data['current_user'] = $this->current_user_info();
        }
        if (!isset($view_data['is_admin']))
        {
            $view_data['is_admin'] = $this->is_admin();
        }

        $this->load->view('inc/header', $view_data);
        $this->load->view($content_view, $view_data);
        $this->load->view('inc/footer', $view_data);
    }

    public function output_json($status = true, $message = '', $data = array())
    {
        $payload = array(
            'status' => (bool)$status,
            'message' => (string)$message,
            'data' => $data,
        );

        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }

    protected function require_login($redirect_to = 'auth/login')
    {
        if (!isset($this->ion_auth))
        {
            $this->load->library('ion_auth');
        }

        if ($this->ion_auth->logged_in() === false)
        {
            if ($this->input->is_ajax_request())
            {
                $this->output->set_status_header(401);
                $this->output_json(false, 'Sesi berakhir. Silakan login kembali.');
                exit;
            }

            redirect($redirect_to);
            exit;
        }
    }

    protected function require_group($groups, $error_message = 'Anda tidak memiliki hak akses ke halaman ini.')
    {
        $this->require_login();

        if ($this->ion_auth->in_group($groups) === false)
        {
            if ($this->input->is_ajax_request())
            {
                $this->output->set_status_header(403);
                $this->output_json(false, $error_message);
                exit;
            }

            show_error($error_message, 403, 'Akses Ditolak');
            exit;
        }
    }

    protected function current_user_id()
    {
        if (!isset($this->ion_auth))
        {
            $this->load->library('ion_auth');
        }

        return (int)$this->ion_auth->get_user_id();
    }

    protected function is_admin()
    {
        if (!isset($this->ion_auth) || $this->ion_auth->logged_in() === false)
        {
            return false;
        }

        return $this->ion_auth->in_group('admin') === true;
    }

    protected function current_user_info()
    {
        if (!isset($this->ion_auth) || $this->ion_auth->logged_in() === false)
        {
            return array(
                'id' => 0,
                'name' => 'Pengguna',
                'email' => '',
                'role' => 'Member',
            );
        }

        $user = $this->ion_auth->user()->row();
        $full_name = '';
        if (!empty($user))
        {
            $full_name = trim((string)$user->first_name . ' ' . (string)$user->last_name);
            if ($full_name === '' && !empty($user->username))
            {
                $full_name = (string)$user->username;
            }
        }

        if ($full_name === '')
        {
            $full_name = 'Pengguna';
        }

        return array(
            'id' => !empty($user) ? (int)$user->id : 0,
            'name' => format_nama($full_name),
            'email' => !empty($user) ? strtolower((string)$user->email) : '',
            'role' => $this->is_admin() ? 'Administrator' : 'Member',
        );
    }

    protected function ensure_protected_upload_dir($upload_dir)
    {
        if (!is_dir($upload_dir))
        {
            mkdir($upload_dir, 0755, true);
        }

        $index_file = rtrim($upload_dir, '/') . '/index.html';
        if (!file_exists($index_file))
        {
            file_put_contents($index_file, "<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body>Directory access is forbidden.</body></html>\n");
        }

        $htaccess_file = rtrim($upload_dir, '/') . '/.htaccess';
        if (!file_exists($htaccess_file))
        {
            $rules = "Options -Indexes\n"
                . "<FilesMatch \"\\.(php|phtml|php[3-7]|pl|py|cgi|sh|asp|aspx|jsp)$\">\n"
                . "    Require all denied\n"
                . "</FilesMatch>\n";
            file_put_contents($htaccess_file, $rules);
        }
    }
}
