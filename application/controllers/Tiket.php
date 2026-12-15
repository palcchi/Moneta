<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tiket extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_tiket');
    }

    public function index()
    {
        $data['title'] = 'Tiket';
        $cari = $this->input->get('q');
        $data['cari'] = is_string($cari) ? mb_substr(trim($cari), 0, 80) : '';
        $data['tiket'] = $this->m_tiket->tampil_data(FALSE, NULL, $data['cari']);

        $this->load->view('v_header', $data);
        $this->load->view('tiket/v_tiket');
        $this->load->view('v_footer');
    }

    public function tambah()
    {
        $this->form_tiket();
    }

    public function insert()
    {
        $this->simpan();
    }

    public function detail($id)
    {
        $data['title'] = 'Tiket digital';
        $data['tiket'] = $this->ambil_tiket($id);
        $data['qr'] = TRUE;

        $this->load->view('v_header', $data);
        $this->load->view('tiket/v_tiket_detail');
        $this->load->view('v_footer');
    }

    public function qr($id)
    {
        $data['title'] = 'Kode QR tiket';
        $data['tiket'] = $this->ambil_tiket($id);
        $data['qr'] = TRUE;
        $this->load->view('v_header', $data);
        $this->load->view('tiket/v_tiket_qr');
        $this->load->view('v_footer');
    }

    public function edit($id)
    {
        $this->form_tiket($this->ambil_tiket($id));
    }

    public function update($id)
    {
        $this->simpan($this->ambil_tiket($id));
    }

    public function arsipkan($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $tiket = $this->ambil_tiket($id);
        $arsip = !$tiket->arsip;
        if ($this->m_tiket->update_data($id, array('arsip' => (int) $arsip))) {
            $this->session->set_flashdata('sukses', $arsip ? 'Tiket diarsipkan.' : 'Tiket dikembalikan ke dompet.');
        } else {
            $this->session->set_flashdata('gagal', 'Status tiket gagal disimpan.');
        }
        redirect('tiket');
    }

    private function simpan($tiket = NULL)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->form_validation->set_rules('nama_tiket', 'Nama tiket', 'trim|required|max_length[80]');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'trim|max_length[80]');
        $this->form_validation->set_rules('tanggal', 'Tanggal', '');
        $this->form_validation->set_rules('kode', 'Isi QR', 'required|max_length[1500]');

        $tanggal = $this->input->post('tanggal');
        $kode = $this->input->post('kode');
        if (!$this->form_validation->run() || ($tanggal !== '' && !tanggal_valid($tanggal))
            || !is_string($kode) || trim($kode) === '' || strlen($kode) > 1500) {
            $this->form_tiket($tiket, 'Isi nama tiket dan kode yang valid. Periksa tanggal jika kamu mengisinya.');
            return;
        }

        $scan = $this->input->post('kode_pindai');
        $asli = is_string($scan) && strlen($scan) <= 2000 ? base64_decode($scan, TRUE) : FALSE;
        if ($asli === FALSE && $tiket) {
            $asli = $tiket->kode;
        }
        // Textarea menyamakan pemisah baris. Pertahankan isi QR jika pengguna belum mengeditnya.
        if (is_string($asli) && mb_check_encoding($asli, 'UTF-8')
            && str_replace(array("\r\n", "\r"), "\n", $asli) === str_replace(array("\r\n", "\r"), "\n", $kode)) {
            $kode = $asli;
        }

        $data = array(
            'nama_tiket' => $this->form_validation->set_value('nama_tiket'),
            'lokasi' => (string) $this->form_validation->set_value('lokasi'),
            'tanggal' => $tanggal ?: NULL,
            'kode' => $kode
        );
        $kategori = $this->input->post('kategori');
        if ($this->db->field_exists('kategori', 'tiket_wallet')) {
            $data['kategori'] = is_string($kategori) && isset(kategori_pass()[$kategori]) ?
                $kategori : ($tiket->kategori ?? 'event');
        }
        if (!$this->m_tiket->simpan_data($data, $tiket->id_tiket ?? NULL)) {
            $this->form_tiket($tiket, 'Tiket gagal disimpan. Cek apakah kode ini sudah ada di dompet atau arsip.');
            return;
        }

        $this->session->set_flashdata('sukses', 'Tiket disimpan ke dompet.');
        redirect('tiket/detail/'.($tiket ? $tiket->id_tiket : $this->db->insert_id()));
    }

    private function ambil_tiket($id)
    {
        $tiket = $this->m_tiket->ambil_data($id);
        if (!$tiket) {
            show_404();
        }

        return $tiket;
    }

    private function form_tiket($tiket = NULL, $gagal = '')
    {
        pemilik_wallet();
        $data['title'] = $tiket ? 'Edit tiket' : 'Simpan tiket';
        $data['tiket'] = $tiket;
        $data['gagal'] = $gagal;
        $data['scanner'] = TRUE;

        $this->load->view('v_header', $data);
        $this->load->view('tiket/v_tiket_form');
        $this->load->view('v_footer');
    }
}
