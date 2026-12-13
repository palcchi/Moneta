<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function pemilik_wallet()
{
    $akun = get_instance()->session->userdata('google_wallet_owner');
    if (is_string($akun)) {
        return $akun;
    }

    static $pemilik;
    if (isset($pemilik)) {
        return $pemilik;
    }

    $CI =& get_instance();
    $token = $CI->input->cookie('moneta_wallet');
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
        $token = bin2hex(random_bytes(32));
        setcookie('moneta_wallet', $token, array(
            'expires' => time() + 31536000,
            'path' => $CI->config->item('cookie_path'),
            'secure' => is_https(),
            'httponly' => TRUE,
            'samesite' => 'Lax'
        ));
    }

    return $pemilik = hash('sha256', $token);
}

function rupiah($nominal)
{
    return 'Rp' . number_format((float) $nominal, 0, ',', '.');
}

function template_kartu()
{
    return array('ink' => 'Ink', 'tide' => 'Tide', 'bloom' => 'Bloom', 'pulse' => 'Pulse');
}

function jenis_kartu()
{
    return array('bank' => 'Kartu bank', 'emoney' => 'Uang elektronik', 'lainnya' => 'Kartu lainnya');
}

function tanggal_valid($tanggal)
{
    if (!is_string($tanggal)) {
        return FALSE;
    }
    $hasil = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
    return $hasil !== FALSE && $hasil->format('Y-m-d') === $tanggal && $tanggal >= '1000-01-01';
}

function tanggal_moneta($tanggal)
{
    $bulan = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
    $waktu = new DateTimeImmutable($tanggal);
    return $waktu->format('j') . ' ' . $bulan[(int) $waktu->format('n') - 1] . ' ' . $waktu->format('Y');
}

function stiker_moneta()
{
    return array(
        'star' => array('✦', 'Bintang'), 'heart' => array('♥', 'Hati'),
        'moon' => array('☾', 'Bulan'), 'bolt' => array('ϟ', 'Kilat'),
        'flower' => array('✿', 'Bunga'), 'crown' => array('♛', 'Mahkota'),
        'planet' => array('◉', 'Planet'), 'diamond' => array('◆', 'Berlian'),
        'wave' => array('≈', 'Ombak'), 'smile' => array('☺', 'Senyum')
    );
}

function stiker_kartu($json)
{
    $items = json_decode((string) $json, TRUE);
    $hasil = array();
    if (!is_array($items)) {
        return $hasil;
    }

    foreach ($items as $item) {
        if (!is_array($item) || !is_string($item['id'] ?? NULL)
            || !isset(stiker_moneta()[$item['id']])
            || !is_int($item['x'] ?? NULL) || !is_int($item['y'] ?? NULL)) {
            continue;
        }

        $hasil[$item['id']] = array(
            'id' => $item['id'],
            'x' => max(9, min(91, $item['x'])),
            'y' => max(15, min(85, $item['y']))
        );
    }
    return array_values($hasil);
}
