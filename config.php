<?php
defined('BASEPATH') or defined('CONFIG_ALLOWED') or exit('No direct script access allowed');

$env_file_path = __DIR__ . '/.env';
if (is_file($env_file_path))
{
    $env_lines = file($env_file_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($env_lines as $env_line)
    {
        $trimmed_line = trim($env_line);
        if ($trimmed_line !== '' && $trimmed_line[0] !== '#' && strpos($trimmed_line, '=') !== false)
        {
            list($param_key, $param_value) = explode('=', $trimmed_line, 2);
            $clean_key = trim($param_key);
            $clean_value = trim($param_value, " \t\n\r\0\x0B\"'");

            if (!isset($_SERVER[$clean_key]) && !isset($_ENV[$clean_key]))
            {
                $_ENV[$clean_key] = $clean_value;
                $_SERVER[$clean_key] = $clean_value;
                if (function_exists('putenv'))
                {
                    @putenv("{$clean_key}={$clean_value}");
                }
            }
        }
    }
}

$read_env = function ($key, $default = '')
{
    if (isset($_ENV[$key]) && $_ENV[$key] !== '')
    {
        return $_ENV[$key];
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '')
    {
        return $_SERVER[$key];
    }
    $env_val = function_exists('getenv') ? @getenv($key) : false;
    if ($env_val !== false && $env_val !== '')
    {
        return $env_val;
    }
    return $default;
};

if (!defined('ENVIRONMENT'))
{
    define('ENVIRONMENT', $read_env('CI_ENV', 'development'));
}

$is_https = (
    (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
);
$url_protocol = $is_https ? 'https://' : 'http://';
$script_dir = isset($_SERVER['SCRIPT_NAME']) ? str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']) : '/';
$auto_url = isset($_SERVER['HTTP_HOST']) ? ($url_protocol . $_SERVER['HTTP_HOST'] . $script_dir) : '/';

define('APP_BASE_URL', $read_env('BASE_URL', $auto_url));
define('APP_NAME', $read_env('APP_NAME', 'Smart Money Tracker'));
define('APP_KEY', $read_env('APP_KEY', 'smart-money-tracker-fallback-key'));
define('DB_HOSTNAME', $read_env('DB_HOST', '127.0.0.1'));
define('DB_USERNAME', $read_env('DB_USER', 'root'));
define('DB_PASSWORD', $read_env('DB_PASS', ''));
define('DB_DATABASE', $read_env('DB_NAME', 'db_smart_money'));
define('DB_PORT', (int)$read_env('DB_PORT', 3306));
define('APP_LOG_LEVEL', (int)$read_env('APP_LOG_LEVEL', (ENVIRONMENT === 'production' ? 1 : 2)));
define('APP_TIMEZONE', $read_env('APP_TIMEZONE', 'Asia/Jakarta'));
define('AI_API_KEY', $read_env('AI_API_KEY', ''));
define('AI_API_URL', $read_env('AI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent'));
define('AI_MODEL', $read_env('AI_MODEL', 'gemini-2.0-flash'));

if (defined('APP_TIMEZONE'))
{
    date_default_timezone_set(APP_TIMEZONE);
}
