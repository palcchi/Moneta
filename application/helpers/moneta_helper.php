<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function pemilik_wallet()
{
    $akun = get_instance()->session->userdata('google_wallet_owner');
    if (is_string($akun)) {
        return $akun;
    }

    return pemilik_tamu();
}

function pemilik_tamu()
{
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


function penerbit_indonesia()
{
    return array(
        'bank' => array(
            'BCA' => '#1771cc', 'Mandiri' => '#245083', 'BRI' => '#2668bd', 'BNI' => '#e56a35',
            'BTN' => '#266eb1', 'BSI' => '#1a9289', 'CIMB Niaga' => '#b3394a', 'Danamon' => '#e88535',
            'PermataBank' => '#28766f', 'OCBC' => '#bd2d3c', 'Bank Mega' => '#d35646',
            'Bank Jago' => '#eca822', 'SeaBank' => '#e36f36', 'Jenius' => '#297eb5', 'blu by BCA Digital' => '#3467e5'
        ),
        'emoney' => array(
            'Flazz BCA' => '#1771cc', 'Mandiri e-money' => '#eda93a', 'BRI BRIZZI' => '#2668bd',
            'BNI TapCash' => '#d67735', 'JakCard' => '#be3b52', 'GoPay' => '#2088bc',
            'OVO' => '#7152b3', 'DANA' => '#2188d1', 'ShopeePay' => '#ec6347', 'LinkAja' => '#c73449'
        )
    );
}

function jaringan_kartu()
{
    return array('GPN', 'Visa', 'Mastercard', 'JCB', 'American Express', 'UnionPay');
}

function profil_kartu($kartu)
{
    $profil = json_decode($kartu->material_options ?? '', TRUE);
    return is_array($profil) ? $profil : array();
}

function jenis_dompet()
{
    return array('tunai' => 'Tunai', 'bank' => 'Bank', 'emoney' => 'E-money');
}

function kategori_entri($jenis)
{
    if ($jenis === 'masuk') {
        return array('gaji' => 'Gaji', 'hadiah' => 'Hadiah', 'refund' => 'Pengembalian dana', 'lainnya' => 'Lainnya');
    }
    return array('makan' => 'Makan', 'transport' => 'Transportasi', 'belanja' => 'Belanja',
        'tagihan' => 'Tagihan', 'hiburan' => 'Hiburan', 'lainnya' => 'Lainnya');
}

function label_entri($entri)
{
    $label = array('awal' => 'Saldo awal', 'pindah_masuk' => 'Pindah saldo masuk', 'pindah_keluar' => 'Pindah saldo keluar');
    return $label[$entri->jenis] ?? (kategori_entri($entri->jenis)[$entri->kategori] ?? 'Transaksi');
}

function rupiah_bulat($nilai, $opsional = FALSE)
{
    if ($opsional && ($nilai === NULL || $nilai === '')) {
        return 0;
    }
    if (!is_string($nilai) || !preg_match('/^[0-9]{1,13}$/D', $nilai) || (int) $nilai > 1000000000000) {
        return NULL;
    }
    return (int) $nilai;
}

function referensi_dompet($nilai)
{
    return is_string($nilai) && preg_match('/^[a-f0-9]{32}$/D', $nilai) ? $nilai : bin2hex(random_bytes(16));
}
