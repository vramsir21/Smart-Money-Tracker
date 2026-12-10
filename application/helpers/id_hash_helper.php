<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('encode_id'))
{
    function encode_id($id)
    {
        if (empty($id) || !is_numeric($id))
        {
            return $id;
        }

        $id = (int)$id;
        $salt = defined('APP_KEY') ? APP_KEY : config_item('encryption_key');
        $salt_hash = substr(hash('sha256', (string)$salt), 0, 16);
        $mask = crc32($salt_hash) & 0x7FFFFFFF;
        $obfuscated = $id ^ $mask;
        $encoded = base_convert((string)$obfuscated, 10, 36);
        $checksum = substr(hash('sha256', $id . $salt_hash), 0, 4);

        return $encoded . 'x' . $checksum;
    }
}

if (!function_exists('decode_id'))
{
    function decode_id($hash, $allow_numeric = false)
    {
        if ($allow_numeric === true && is_numeric($hash))
        {
            $numeric_id = (int)$hash;
            return $numeric_id > 0 ? $numeric_id : false;
        }

        if (empty($hash) || !is_string($hash))
        {
            return false;
        }

        $separator_pos = strrpos($hash, 'x');
        if ($separator_pos === false || $separator_pos === 0)
        {
            return false;
        }

        $encoded = substr($hash, 0, $separator_pos);
        $checksum_given = substr($hash, $separator_pos + 1);
        if ($encoded === '' || strlen($checksum_given) !== 4 || !ctype_xdigit($checksum_given))
        {
            return false;
        }

        $salt = defined('APP_KEY') ? APP_KEY : config_item('encryption_key');
        $salt_hash = substr(hash('sha256', (string)$salt), 0, 16);
        $mask = crc32($salt_hash) & 0x7FFFFFFF;

        $obfuscated = base_convert($encoded, 36, 10);
        if (!is_numeric($obfuscated))
        {
            return false;
        }

        $id = (int)$obfuscated ^ $mask;
        $checksum_expected = substr(hash('sha256', $id . $salt_hash), 0, 4);

        if (!hash_equals($checksum_expected, $checksum_given))
        {
            return false;
        }

        return $id > 0 ? $id : false;
    }
}

if (!function_exists('file_serve_url'))
{
    function file_serve_url($folder, $filename)
    {
        $salt = defined('APP_KEY') ? APP_KEY : config_item('encryption_key');
        $payload = trim((string)$folder) . '|' . trim((string)$filename);
        $hmac = substr(hash_hmac('sha256', $payload, (string)$salt), 0, 16);
        $token = rtrim(strtr(base64_encode($payload . '|' . $hmac), '+/', '-_'), '=');

        return base_url('file/serve/' . $token);
    }
}
