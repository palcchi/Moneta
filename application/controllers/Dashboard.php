<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function index()
    {
        $this->load->model(array('m_kartu', 'm_transaksi', 'm_tiket'));
        $data['title'] = 'Dompet';
        $data['kartu'] = $this->m_kartu->tampil_data();
        $data['catatan'] = $this->m_transaksi->tampil_data(0, '', 3);
        $data['tiket'] = $this->m_tiket->tampil_data(TRUE, 2);

        $this->load->view('v_header', $data);
        $this->load->view('v_dashboard');
        $this->load->view('v_footer');
    }
}
