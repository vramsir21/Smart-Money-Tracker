<?php
defined('BASEPATH') or exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

if (file_exists(FCPATH . 'config.php'))
{
    require_once(FCPATH . 'config.php');
}

$db['default'] = array(
    'dsn' => '',
    'hostname' => defined('DB_HOSTNAME') ? DB_HOSTNAME : '127.0.0.1',
    'port' => defined('DB_PORT') ? DB_PORT : 3306,
    'username' => defined('DB_USERNAME') ? DB_USERNAME : 'root',
    'password' => defined('DB_PASSWORD') ? DB_PASSWORD : '',
    'database' => defined('DB_DATABASE') ? DB_DATABASE : 'db_smart_money',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => APPPATH . 'cache/db/',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => (ENVIRONMENT !== 'production'),
);
