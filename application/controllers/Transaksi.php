<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('m_transaksi', 'm_kartu'));
    }

    public function index()
    {
        $data['title'] = 'Riwayat';
        $data['id_kartu'] = (int) $this->input->get('kartu');
        $jenis = $this->input->get('jenis');
        $data['jenis'] = in_array($jenis, array('topup', 'bayar'), TRUE) ? $jenis : '';
        $data['kartu'] = $this->m_kartu->tampil_data();
        $data['transaksi'] = $this->m_transaksi->tampil_data($data['id_kartu'], $data['jenis']);

        $this->load->view('v_header', $data);
        $this->load->view('transaksi/v_transaksi');
        $this->load->view('v_footer');
    }

    public function topup($id_kartu = 0)
    {
        $this->form_transaksi('topup', $id_kartu);
    }

    public function bayar($id_kartu = 0)
    {
        $this->form_transaksi('bayar', $id_kartu);
    }

    public function insert($jenis)
    {
        if ($this->input->method() !== 'post' || !in_array($jenis, array('topup', 'bayar'), TRUE)) {
            show_404();
        }

        $this->form_validation->set_rules('id_kartu', 'Kartu', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|is_natural_no_zero|less_than_equal_to[100000000]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[120]');
        $id_kartu = (int) $this->input->post('id_kartu');
        $referensi = $this->input->post('referensi');

        if (!$this->form_validation->run() || !$referensi || !is_string($referensi) || !ctype_xdigit($referensi)
            || strlen($referensi) !== 32) {
            $this->form_transaksi($jenis, $id_kartu, 'Pilih kartu dan masukkan nominal Rp1 hingga Rp100.000.000. Keterangan maksimal 120 karakter.');
            return;
        }

        $hasil = $this->m_transaksi->insert_data(array(
            'id_kartu' => $id_kartu,
            'jenis' => $jenis,
            'nominal' => (int) $this->input->post('nominal'),
            'keterangan' => (string) $this->form_validation->set_value('keterangan'),
            'referensi' => strtolower($referensi)
        ));

        if (isset($hasil['error'])) {
            $this->form_transaksi($jenis, $id_kartu, $hasil['error']);
            return;
        }

        $this->session->set_flashdata('sukses', $jenis === 'topup' ? 'Saldo berhasil ditambahkan.' : 'Pembayaran berhasil.');
        redirect('transaksi');
    }

    private function form_transaksi($jenis, $id_kartu, $gagal = '')
    {
        $data['title'] = $jenis === 'topup' ? 'Top Up' : 'Bayar';
        $data['jenis'] = $jenis;
        $data['id_kartu'] = (int) $id_kartu;
        $data['kartu'] = $this->m_kartu->tampil_data(TRUE);
        $data['referensi'] = bin2hex(random_bytes(16));
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('transaksi/v_transaksi_form');
        $this->load->view('v_footer');
    }
}
