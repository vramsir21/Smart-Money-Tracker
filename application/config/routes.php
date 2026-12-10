<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';

$route['dashboard'] = 'dashboard';

$route['dompet'] = 'dompet';
$route['dompet/tambah'] = 'dompet/tambah';
$route['dompet/simpan'] = 'dompet/simpan';
$route['dompet/edit/(:any)'] = 'dompet/edit/$1';
$route['dompet/update/(:any)'] = 'dompet/update/$1';
$route['dompet/hapus/(:any)'] = 'dompet/hapus/$1';

$route['kategori'] = 'kategori';
$route['kategori/tambah'] = 'kategori/tambah';
$route['kategori/simpan'] = 'kategori/simpan';
$route['kategori/edit/(:any)'] = 'kategori/edit/$1';
$route['kategori/update/(:any)'] = 'kategori/update/$1';
$route['kategori/hapus/(:any)'] = 'kategori/hapus/$1';

$route['transaksi'] = 'transaksi';
$route['transaksi/tambah'] = 'transaksi/tambah';
$route['transaksi/simpan'] = 'transaksi/simpan';
$route['transaksi/detail/(:any)'] = 'transaksi/detail/$1';
$route['transaksi/edit/(:any)'] = 'transaksi/edit/$1';
$route['transaksi/update/(:any)'] = 'transaksi/update/$1';
$route['transaksi/hapus/(:any)'] = 'transaksi/hapus/$1';
$route['transaksi/suggest-category'] = 'transaksi/suggest_category';

$route['anggaran'] = 'anggaran';
$route['anggaran/tambah'] = 'anggaran/tambah';
$route['anggaran/simpan'] = 'anggaran/simpan';
$route['anggaran/edit/(:any)'] = 'anggaran/edit/$1';
$route['anggaran/update/(:any)'] = 'anggaran/update/$1';
$route['anggaran/hapus/(:any)'] = 'anggaran/hapus/$1';

$route['export'] = 'export';
$route['export/excel'] = 'export/excel';
$route['export/pdf'] = 'export/pdf';

$route['import'] = 'import';
$route['import/template'] = 'import/download_template';
$route['import/proses'] = 'import/proses';

$route['file/serve/(:any)'] = 'file/serve/$1';
