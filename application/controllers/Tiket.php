<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tiket extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('m_tiket', 'm_kartu', 'm_transaksi'));
    }

    public function index()
    {
        $data['title'] = 'Tiket';
        $data['acara'] = $this->m_tiket->tampil_acara();
        $data['tiket'] = $this->m_tiket->tampil_data();

        $this->load->view('v_header', $data);
        $this->load->view('tiket/v_tiket');
        $this->load->view('v_footer');
    }

    public function beli($id_acara)
    {
        $acara = $this->m_tiket->ambil_acara($id_acara);
        if (!$acara) {
            show_404();
        }

        $this->form_beli($acara);
    }

    public function insert($id_acara)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $acara = $this->m_tiket->ambil_acara($id_acara);
        if (!$acara) {
            show_404();
        }

        $this->form_validation->set_rules('id_kartu', 'Kartu', 'required|is_natural_no_zero');
        $referensi = $this->input->post('referensi');
        if (!$this->form_validation->run() || !is_string($referensi) || !ctype_xdigit($referensi)
            || strlen($referensi) !== 32) {
            $this->form_beli($acara, 'Pilih kartu untuk membayar tiket.');
            return;
        }

        $hasil = $this->m_transaksi->insert_data(array(
            'id_kartu' => (int) $this->input->post('id_kartu'),
            'jenis' => 'bayar',
            'nominal' => (int) $acara->harga,
            'keterangan' => 'Tiket · ' . $acara->nama_acara,
            'referensi' => strtolower($referensi)
        ), $acara);

        if (isset($hasil['error'])) {
            $this->form_beli($acara, $hasil['error']);
            return;
        }

        $this->session->set_flashdata('sukses', 'Tiket sudah masuk ke Moneta.');
        redirect('tiket/detail/' . $hasil['id_tiket']);
    }

    public function detail($id)
    {
        $data['title'] = 'Tiket Digital';
        $data['tiket'] = $this->m_tiket->ambil_data($id);
        if (!$data['tiket']) {
            show_404();
        }

        $this->load->view('v_header', $data);
        $this->load->view('tiket/v_tiket_detail');
        $this->load->view('v_footer');
    }

    public function gunakan($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $kode = $this->input->post('kode');
        if (!is_string($kode) || !$this->m_tiket->tandai_dipakai($id, $kode)) {
            $this->session->set_flashdata('gagal', 'Tiket sudah dipakai atau kodenya tidak sesuai.');
        } else {
            $this->session->set_flashdata('sukses', 'Tiket ditandai sudah dipakai.');
        }

        redirect('tiket/detail/' . (int) $id);
    }

    private function form_beli($acara, $gagal = '')
    {
        $data['title'] = 'Beli Tiket';
        $data['acara'] = $acara;
        $data['kartu'] = $this->m_kartu->tampil_data(TRUE);
        $data['referensi'] = bin2hex(random_bytes(16));
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('tiket/v_tiket_beli');
        $this->load->view('v_footer');
    }
}
