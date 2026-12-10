<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('ai_suggest_category'))
{
    /*
     * Memberikan saran kategori otomatis untuk deskripsi transaksi.
     * Jika AI_API_KEY tersedia di .env dan cURL aktif, memanggil endpoint Gemini.
     * Jika tidak tersedia atau gagal, langsung memakai pencocokan kata kunci lokal.
     */
    function ai_suggest_category($deskripsi, $jenis, array $daftar_kategori)
    {
        $deskripsi_clean = trim((string)$deskripsi);
        $jenis_clean = ($jenis === 'pemasukan') ? 'pemasukan' : 'pengeluaran';

        if ($deskripsi_clean === '' || empty($daftar_kategori))
        {
            return array(
                'kategori_id' => 0,
                'nama_kategori' => '',
                'sumber' => 'none',
                'alasan' => 'Deskripsi atau daftar kategori kosong.',
            );
        }

        $filtered_kategori = array();
        foreach ($daftar_kategori as $item)
        {
            if (isset($item->jenis) && $item->jenis === $jenis_clean)
            {
                $filtered_kategori[] = $item;
            }
        }

        if (empty($filtered_kategori))
        {
            $filtered_kategori = $daftar_kategori;
        }

        $api_key = defined('AI_API_KEY') ? trim((string)AI_API_KEY) : '';
        $api_url = defined('AI_API_URL') ? trim((string)AI_API_URL) : '';

        if ($api_key !== '' && $api_url !== '' && function_exists('curl_init'))
        {
            $ai_result = _call_gemini_categorizer($deskripsi_clean, $jenis_clean, $filtered_kategori, $api_key, $api_url);
            if ($ai_result !== false)
            {
                return $ai_result;
            }
        }

        return _fallback_keyword_categorizer($deskripsi_clean, $filtered_kategori);
    }
}

if (!function_exists('_call_gemini_categorizer'))
{
    function _call_gemini_categorizer($deskripsi, $jenis, array $kategori_list, $api_key, $api_url)
    {
        $pilihan = array();
        $map_by_name = array();
        foreach ($kategori_list as $kat)
        {
            $nama = trim((string)$kat->nama_kategori);
            $pilihan[] = $nama;
            $map_by_name[strtolower($nama)] = $kat;
        }

        $prompt = "Klasifikasikan transaksi keuangan jenis '{$jenis}' dengan deskripsi: \"{$deskripsi}\". "
            . "Pilih SATU nama kategori paling tepat dari daftar berikut: " . implode(', ', $pilihan) . ". "
            . "Balas hanya dengan JSON valid: {\"kategori\": \"<nama_kategori>\", \"alasan\": \"<alasan singkat>\"}";

        $payload = json_encode(array(
            'contents' => array(
                array(
                    'parts' => array(
                        array('text' => $prompt),
                    ),
                ),
            ),
            'generationConfig' => array(
                'temperature' => 0.1,
                'responseMimeType' => 'application/json',
            ),
        ));

        $separator = (strpos($api_url, '?') !== false) ? '&' : '?';
        $endpoint = $api_url . $separator . 'key=' . urlencode($api_key);

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);

        $raw_response = curl_exec($ch);
        $http_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw_response === false || $http_code < 200 || $http_code >= 300)
        {
            return false;
        }

        $decoded = json_decode($raw_response, true);
        $text_out = isset($decoded['candidates'][0]['content']['parts'][0]['text'])
            ? trim((string)$decoded['candidates'][0]['content']['parts'][0]['text'])
            : '';

        if ($text_out === '')
        {
            return false;
        }

        $parsed = json_decode($text_out, true);
        if (!is_array($parsed) || empty($parsed['kategori']))
        {
            return false;
        }

        $key = strtolower(trim((string)$parsed['kategori']));
        if (isset($map_by_name[$key]))
        {
            $matched = $map_by_name[$key];
            return array(
                'kategori_id' => (int)$matched->id,
                'nama_kategori' => format_nama($matched->nama_kategori),
                'sumber' => 'ai_gemini',
                'alasan' => isset($parsed['alasan']) ? (string)$parsed['alasan'] : 'Diklasifikasikan oleh AI.',
            );
        }

        return false;
    }
}

if (!function_exists('_fallback_keyword_categorizer'))
{
    function _fallback_keyword_categorizer($deskripsi, array $kategori_list)
    {
        $text = strtolower($deskripsi);

        $rules = array(
            'makanan' => array('makan', 'kopi', 'coffee', 'nasi', 'warteg', 'resto', 'cafe', 'kafe', 'gofood', 'grabfood', 'shopeefood', 'minum', 'snack', 'sarapan', 'dinner', 'lunch'),
            'transportasi' => array('bensin', 'pertalite', 'pertamax', 'spbu', 'gojek', 'grab', 'ojek', 'taksi', 'tol', 'parkir', 'kereta', 'krl', 'mrt', 'bus', 'transjakarta', 'tiket'),
            'tagihan' => array('listrik', 'pln', 'token', 'air', 'pdam', 'internet', 'wifi', 'indihome', 'biznet', 'pulsa', 'paket data', 'telkomsel', 'cicilan', 'sewa', 'kos'),
            'belanja' => array('indomaret', 'alfamart', 'supermarket', 'tokopedia', 'shopee', 'lazada', 'baju', 'sepatu', 'sabun', 'belanja', 'mart'),
            'kesehatan' => array('apotek', 'obat', 'dokter', 'klinik', 'rumah sakit', 'vitamin', 'bpjs', 'kesehatan'),
            'hiburan' => array('bioskop', 'netflix', 'spotify', 'youtube', 'game', 'liburan', 'hotel', 'wisata'),
            'gaji' => array('gaji', 'salary', 'payroll', 'tunjangan', 'thr'),
            'freelance' => array('freelance', 'proyek', 'project', 'jasa', 'konsultasi', 'invoice', 'klien'),
            'investasi' => array('dividen', 'bunga', 'reksadana', 'saham', 'deposito', 'emas', 'cashback'),
        );

        $matched_group = '';
        foreach ($rules as $group => $keywords)
        {
            foreach ($keywords as $kw)
            {
                if (strpos($text, $kw) !== false)
                {
                    $matched_group = $group;
                    break 2;
                }
            }
        }

        if ($matched_group !== '')
        {
            foreach ($kategori_list as $kat)
            {
                $kat_lower = strtolower((string)$kat->nama_kategori);
                if (strpos($kat_lower, $matched_group) !== false)
                {
                    return array(
                        'kategori_id' => (int)$kat->id,
                        'nama_kategori' => format_nama($kat->nama_kategori),
                        'sumber' => 'rule_lokal',
                        'alasan' => 'Cocok dengan kata kunci lokal (' . $matched_group . ').',
                    );
                }
            }
        }

        $first = $kategori_list[0];
        return array(
            'kategori_id' => (int)$first->id,
            'nama_kategori' => format_nama($first->nama_kategori),
            'sumber' => 'default_lokal',
            'alasan' => 'Menggunakan kategori default karena tidak ada kata kunci yang cocok.',
        );
    }
}
