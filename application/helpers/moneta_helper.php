<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function rupiah($nominal)
{
    return 'Rp' . number_format((float) $nominal, 0, ',', '.');
}

function kode_kartu($id)
{
    return 'MNT-' . str_pad($id, 4, '0', STR_PAD_LEFT);
}

function warna_kartu()
{
    return array('koral' => 'Koral', 'biru' => 'Kobalt', 'hijau' => 'Limau', 'ungu' => 'Lilac');
}

function tanggal_moneta($waktu, $jam = FALSE)
{
    $bulan = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
    $tanggal = new DateTimeImmutable($waktu);
    $hasil = $tanggal->format('j') . ' ' . $bulan[(int) $tanggal->format('n') - 1] . ' ' . $tanggal->format('Y');
    return $jam ? $hasil . ' · ' . $tanggal->format('H:i') . ' WIB' : $hasil;
}
