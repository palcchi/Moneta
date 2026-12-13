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

function palet_kartu()
{
    return array('#233831', '#29344b', '#4b3336', '#40364b', '#594432', '#163a48', '#3a4533');
}

function warna_kartu_acak()
{
    $palet = palet_kartu();
    return $palet[random_int(0, count($palet) - 1)];
}

function material_spasial_kartu($kartu)
{
    $opsi = json_decode($kartu->material_options ?? '', TRUE);
    $material = $opsi['spatial_finish'] ?? $kartu->finish ?? 'silver';
    return in_array($material, array('silver', 'black', 'chrome', 'iridescent'), TRUE) ? $material : 'silver';
}

function kategori_pass()
{
    return array(
        'event' => 'Tiket acara',
        'campus' => 'Akses kampus',
        'member' => 'Kartu anggota',
        'loyalty' => 'Kartu loyalti',
        'library' => 'Kartu perpustakaan',
        'club' => 'Organisasi mahasiswa',
        'custom' => 'Pass QR pribadi'
    );
}
