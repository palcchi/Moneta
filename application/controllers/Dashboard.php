<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function index()
    {
        $this->load->model(array('m_kartu', 'm_transaksi', 'm_tiket'));
        $data['title'] = 'Dompet';
        $data['kartu'] = $this->m_kartu->tampil_data(TRUE);
        $data['saldo_total'] = array_sum(array_column($data['kartu'], 'saldo'));
        $data['transaksi'] = $this->m_transaksi->tampil_data(NULL, '', 5);
        $data['acara'] = $this->m_tiket->tampil_acara();

        $this->load->view('v_header', $data);
        $this->load->view('v_dashboard');
        $this->load->view('v_footer');
    }
}
