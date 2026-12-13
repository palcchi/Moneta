<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kartu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_kartu');
    }

    public function index()
    {
        $data['title'] = 'Kartu';
        $data['kartu'] = $this->m_kartu->tampil_data(FALSE);

        $this->load->view('v_header', $data);
        $this->load->view('kartu/v_kartu');
        $this->load->view('v_footer');
    }

    public function tambah()
    {
        $this->form_kartu();
    }

    public function insert()
    {
        $this->simpan();
    }

    public function edit($id)
    {
        $this->form_kartu($this->ambil_kartu($id));
    }

    public function update($id)
    {
        $this->simpan($this->ambil_kartu($id));
    }

    public function arsipkan($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $kartu = $this->ambil_kartu($id);
        $arsip = !$kartu->arsip;
        if ($this->m_kartu->update_data($id, array('arsip' => (int) $arsip))) {
            $this->session->set_flashdata('sukses', $arsip ? 'Kartu diarsipkan.' : 'Kartu dikembalikan ke dompet.');
        } else {
            $this->session->set_flashdata('gagal', 'Status kartu gagal disimpan.');
        }
        redirect('kartu');
    }

    private function simpan($kartu = NULL)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->form_validation->set_rules('nama_kartu', 'Nama kartu', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('penerbit', 'Penerbit', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('jenis', 'Jenis kartu', 'required|in_list[bank,emoney,lainnya]');
        $this->form_validation->set_rules('digit_akhir', 'Empat digit terakhir', 'trim|exact_length[4]|numeric');
        $this->form_validation->set_rules('template', 'Desain', 'required|in_list[ink,tide,bloom,pulse]');

        if (!$this->form_validation->run()) {
            $this->form_kartu($kartu, 'Periksa nama, penerbit, dan pilihan desain. Nomor kartu cukup empat digit terakhir.');
            return;
        }

        $digit = (string) $this->form_validation->set_value('digit_akhir');
        if ($digit !== '' && !ctype_digit($digit)) {
            $this->form_kartu($kartu, 'Masukkan empat angka terakhir kartu.');
            return;
        }

        $data = array(
            'nama_kartu' => $this->form_validation->set_value('nama_kartu'),
            'penerbit' => $this->form_validation->set_value('penerbit'),
            'jenis' => $this->input->post('jenis'),
            'digit_akhir' => $digit,
            'template' => $this->input->post('template')
        );

        $berhasil = $kartu
            ? $this->m_kartu->update_data($kartu->id_kartu, $data)
            : $this->m_kartu->insert_data($data);

        if (!$berhasil) {
            $this->form_kartu($kartu, 'Kartu gagal disimpan. Coba lagi.');
            return;
        }

        $this->session->set_flashdata('sukses', $kartu ? 'Perubahan kartu disimpan.' : 'Kartu disimpan ke dompet.');
        redirect('kartu');
    }

    private function ambil_kartu($id)
    {
        $kartu = $this->m_kartu->ambil_data($id);
        if (!$kartu) {
            show_404();
        }

        return $kartu;
    }

    private function form_kartu($kartu = NULL, $gagal = '')
    {
        pemilik_wallet();
        $data['title'] = $kartu ? 'Edit kartu' : 'Tambah kartu';
        $data['kartu'] = $kartu;
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('kartu/v_kartu_form');
        $this->load->view('v_footer');
    }
}
