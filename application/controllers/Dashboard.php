<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function index()
    {
        $this->load->model(array('m_kartu', 'm_tiket', 'm_transaksi'));
        $data['title'] = 'Dompet';
        $data['kartu'] = $this->m_kartu->tampil_data();
        $data['tiket_berikutnya'] = $this->m_tiket->berikutnya();
        $data['aktivitas'] = $this->m_transaksi->tampil_data(0, '', 3);

        $this->load->view('v_header', $data);
        $this->load->view('v_dashboard');
        $this->load->view('v_footer');
    }
}
