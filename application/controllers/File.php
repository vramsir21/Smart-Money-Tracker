<?php
defined('BASEPATH') or exit('No direct script access allowed');

class File extends MY_Controller
{
    private $allowed_folders = array('struk');

    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Transaksi');
    }

    public function serve($token = null)
    {
        if (empty($token) || !is_string($token))
        {
            show_404();
            return;
        }

        $salt = defined('APP_KEY') ? APP_KEY : config_item('encryption_key');
        $mod4 = strlen($token) % 4;
        $token_clean = $mod4 > 0 ? $token . str_repeat('=', 4 - $mod4) : $token;
        $token_clean = strtr($token_clean, '-_', '+/');

        $decoded = base64_decode($token_clean, true);
        if ($decoded === false)
        {
            show_404();
            return;
        }

        $parts = explode('|', $decoded);
        if (count($parts) !== 3)
        {
            show_404();
            return;
        }

        $folder = $parts[0];
        $filename = $parts[1];
        $hmac_given = $parts[2];

        $has_traversal = strpos($folder, '..') !== false
            || strpos($folder, '/') !== false
            || strpos($folder, '\\') !== false
            || strpos($filename, '..') !== false
            || strpos($filename, '/') !== false
            || strpos($filename, '\\') !== false;

        if ($has_traversal === true)
        {
            show_404();
            return;
        }

        $payload = $folder . '|' . $filename;
        $hmac_expected = substr(hash_hmac('sha256', $payload, (string)$salt), 0, 16);

        if (!hash_equals($hmac_expected, $hmac_given))
        {
            show_404();
            return;
        }

        if (!in_array($folder, $this->allowed_folders, true))
        {
            show_404();
            return;
        }

        $user_id = $this->current_user_id();
        $record = $this->M_Transaksi->get_by_struk_for_user($filename, $user_id);

        if ($record === null)
        {
            show_error('Anda tidak berhak mengakses berkas struk ini.', 403, 'Akses Ditolak');
            return;
        }

        $file_path = FCPATH . 'uploads/' . $folder . '/' . $filename;
        if (!file_exists($file_path) || !is_file($file_path))
        {
            show_404();
            return;
        }

        $mime = 'application/octet-stream';
        if (function_exists('mime_content_type'))
        {
            $detected_mime = mime_content_type($file_path);
            if (!empty($detected_mime))
            {
                $mime = $detected_mime;
            }
        }

        $allowed_mimes = array(
            'image/jpeg',
            'image/png',
            'image/webp',
            'application/pdf',
        );

        if (!in_array($mime, $allowed_mimes, true))
        {
            show_404();
            return;
        }

        while (ob_get_level() > 0)
        {
            ob_end_clean();
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($file_path));
        header('Content-Disposition: inline; filename="' . basename($filename) . '"');
        header('Cache-Control: private, max-age=3600');
        header('X-Content-Type-Options: nosniff');

        readfile($file_path);
        exit;
    }
}
