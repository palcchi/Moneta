<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function index()
    {
        $this->load->model('m_dompet');
        $bulan = new DateTimeImmutable('first day of this month', new DateTimeZone('Asia/Jakarta'));
        $data = array('title' => 'Ringkasan', 'dompet' => $this->m_dompet->semua(),
            'periode' => substr(tanggal_moneta($bulan->format('Y-m-d')), 2),
            'arus' => $this->m_dompet->bulan($bulan->format('Y-m-d'), $bulan->modify('+1 month')->format('Y-m-d')),
            'aktivitas' => $this->m_dompet->riwayat(NULL, 5));
        $this->load->view('v_header', $data);
        $this->load->view('keuangan/v_ringkasan');
        $this->load->view('v_footer');
    }
}
