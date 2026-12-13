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
        $data['title'] = 'Data Kartu';
        $data['kartu'] = $this->m_kartu->tampil_data();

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

        if ($this->m_kartu->arsipkan($id)) {
            $this->session->set_flashdata('sukses', 'Kartu sudah diarsipkan.');
        } else {
            $this->session->set_flashdata('gagal', 'Kartu aktif dengan saldo Rp0 bisa diarsipkan.');
        }

        redirect('kartu');
    }

    private function simpan($kartu = NULL)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->form_validation->set_rules('nama_kartu', 'Nama kartu', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('warna', 'Warna', 'required|in_list[koral,biru,hijau,ungu]');

        if (!$this->form_validation->run()) {
            $this->form_kartu($kartu, 'Isi nama kartu maksimal 40 karakter dan pilih warna yang tersedia.');
            return;
        }

        $data = array(
            'nama_kartu' => $this->form_validation->set_value('nama_kartu'),
            'warna' => $this->input->post('warna')
        );

        $berhasil = $kartu
            ? $this->m_kartu->update_data($kartu->id_kartu, $data)
            : $this->m_kartu->insert_data($data);

        if (!$berhasil) {
            $this->form_kartu($kartu, 'Kartu gagal disimpan. Coba lagi.');
            return;
        }

        $this->session->set_flashdata('sukses', $kartu ? 'Perubahan kartu disimpan.' : 'Kartu baru siap dipakai.');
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
        $data['title'] = $kartu ? 'Edit Kartu' : 'Tambah Kartu';
        $data['kartu'] = $kartu;
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('kartu/v_kartu_form');
        $this->load->view('v_footer');
    }
}
