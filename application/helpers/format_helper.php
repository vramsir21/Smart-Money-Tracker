<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('format_rupiah'))
{
    function format_rupiah($amount, $with_prefix = true)
    {
        $numeric = (float)$amount;
        $is_negative = $numeric < 0;
        $formatted = number_format(abs($numeric), 0, ',', '.');
        $prefix = $with_prefix ? 'Rp ' : '';

        return ($is_negative ? '-' : '') . $prefix . $formatted;
    }
}

if (!function_exists('format_nama'))
{
    function format_nama($text)
    {
        $cleaned = trim((string)$text);
        if ($cleaned === '')
        {
            return '-';
        }

        return ucwords(strtolower($cleaned));
    }
}

if (!function_exists('format_kalimat'))
{
    function format_kalimat($text)
    {
        $cleaned = trim((string)$text);
        if ($cleaned === '')
        {
            return '-';
        }

        return ucfirst(strtolower($cleaned));
    }
}

if (!function_exists('nama_bulan_id'))
{
    function nama_bulan_id($bulan)
    {
        $daftar = array(
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        );

        $index = (int)$bulan;
        return isset($daftar[$index]) ? $daftar[$index] : '-';
    }
}

if (!function_exists('format_tanggal_id'))
{
    function format_tanggal_id($date_str)
    {
        if (empty($date_str))
        {
            return '-';
        }

        $timestamp = strtotime((string)$date_str);
        if ($timestamp === false)
        {
            return (string)$date_str;
        }

        $hari = date('d', $timestamp);
        $bulan = nama_bulan_id((int)date('n', $timestamp));
        $tahun = date('Y', $timestamp);

        return $hari . ' ' . $bulan . ' ' . $tahun;
    }
}

if (!function_exists('label_tipe_dompet'))
{
    function label_tipe_dompet($tipe)
    {
        $mapping = array(
            'tunai' => 'Tunai',
            'bank' => 'Rekening Bank',
            'ewallet' => 'E-Wallet',
            'investasi' => 'Investasi',
        );

        $key = strtolower(trim((string)$tipe));
        return isset($mapping[$key]) ? $mapping[$key] : ucfirst($key);
    }
}
