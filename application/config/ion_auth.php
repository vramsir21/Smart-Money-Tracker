<?php
defined('BASEPATH') or exit('No direct script access allowed');

$config['database_group_name'] = '';

$config['tables']['users'] = 'tb_users';
$config['tables']['groups'] = 'tb_groups';
$config['tables']['users_groups'] = 'tb_users_groups';
$config['tables']['login_attempts'] = 'tb_login_attempts';

$config['join']['users'] = 'user_id';
$config['join']['groups'] = 'group_id';

$config['hash_method'] = 'bcrypt';
$config['default_rounds'] = 10;
$config['random_rounds'] = FALSE;
$config['min_rounds'] = 5;
$config['max_rounds'] = 9;
$config['salt_prefix'] = '$2y$';

$config['site_title'] = defined('APP_NAME') ? APP_NAME : 'Smart Money Tracker';
$config['admin_email'] = 'admin@example.com';
$config['default_group'] = 'members';
$config['admin_group'] = 'admin';
$config['identity'] = 'email';
$config['min_password_length'] = 8;
$config['max_password_length'] = 64;
$config['email_activation'] = FALSE;
$config['manual_activation'] = FALSE;
$config['remember_users'] = TRUE;
$config['user_expire'] = 86500;
$config['user_extend_on_login'] = FALSE;

$config['track_login_attempts'] = TRUE;
$config['track_login_ip_address'] = TRUE;
$config['maximum_login_attempts'] = 5;
$config['lockout_time'] = 900;
$config['forgot_password_expiration'] = 1800;
$config['recheck_timer'] = 300;

$config['remember_cookie_name'] = 'remember_code';
$config['identity_cookie_name'] = 'identity';

$config['use_ci_email'] = FALSE;
$config['email_config'] = array('mailtype' => 'html');
$config['email_templates'] = 'auth/email/';
$config['email_activate'] = 'activate.tpl.php';
$config['email_forgot_password'] = 'forgot_password.tpl.php';
$config['email_forgot_password_complete'] = 'new_password.tpl.php';

$config['salt_length'] = 22;
$config['store_salt'] = FALSE;

$config['delimiters_source'] = 'config';
$config['message_start_delimiter'] = '';
$config['message_end_delimiter'] = '';
$config['error_start_delimiter'] = '';
$config['error_end_delimiter'] = '';
