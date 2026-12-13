<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('m_kartu', 'm_transaksi'));
    }

    public function index()
    {
        $data['title'] = 'Catatan';
        $id_kartu = $this->input->get('kartu');
        $data['id_kartu'] = is_scalar($id_kartu) ? (int) $id_kartu : 0;
        $arah = $this->input->get('arah');
        $data['arah'] = in_array($arah, array('masuk', 'keluar'), TRUE) ? $arah : '';
        $data['kartu'] = $this->m_kartu->tampil_data(FALSE);
        $data['catatan'] = $this->m_transaksi->tampil_data($data['id_kartu'], $data['arah']);

        $this->load->view('v_header', $data);
        $this->load->view('transaksi/v_transaksi');
        $this->load->view('v_footer');
    }

    public function tambah($id_kartu = 0)
    {
        $this->form_catatan($id_kartu);
    }

    public function insert()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->form_validation->set_rules('id_kartu', 'Kartu', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('arah', 'Jenis catatan', 'required|in_list[masuk,keluar]');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|is_natural_no_zero|less_than_equal_to[100000000]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

        $pilihan_kartu = $this->input->post('id_kartu');
        $id_kartu = is_scalar($pilihan_kartu) ? (int) $pilihan_kartu : 0;
        $tanggal = $this->input->post('tanggal');
        $referensi = $this->input->post('referensi');
        if (!$this->form_validation->run() || !tanggal_valid($tanggal) || !is_string($referensi)
            || !preg_match('/^[a-f0-9]{32}$/D', $referensi)) {
            $this->form_catatan($id_kartu, 'Periksa pilihan kartu, tanggal, keterangan, dan nominal catatan.');
            return;
        }

        $kartu = $this->m_kartu->ambil_data($id_kartu);
        if (!$kartu || $kartu->arsip) {
            $this->form_catatan($id_kartu, 'Pilih kartu aktif dari dompetmu.');
            return;
        }

        if (!$this->m_transaksi->insert_data(array(
            'id_kartu' => $id_kartu,
            'arah' => $this->input->post('arah'),
            'nominal' => (int) $this->input->post('nominal'),
            'tanggal' => $tanggal,
            'keterangan' => $this->form_validation->set_value('keterangan'),
            'referensi' => $referensi
        ))) {
            $this->form_catatan($id_kartu, 'Catatan gagal disimpan. Coba lagi.');
            return;
        }

        $this->session->set_flashdata('sukses', 'Catatan disimpan.');
        redirect('transaksi');
    }

    private function form_catatan($id_kartu, $gagal = '')
    {
        $data['title'] = 'Tambah catatan';
        $data['kartu'] = $this->m_kartu->tampil_data();
        $data['id_kartu'] = (int) $id_kartu;
        $data['referensi'] = bin2hex(random_bytes(16));
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('transaksi/v_transaksi_form');
        $this->load->view('v_footer');
    }
}
