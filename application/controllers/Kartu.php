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

    public function detail($id)
    {
        $data['title'] = 'Detail kartu';
        $data['item'] = $this->ambil_kartu($id);
        $this->load->model('m_transaksi');
        $data['riwayat'] = $this->m_transaksi->tampil_data($id, '', 12);
        $this->load->view('v_header', $data);
        $this->load->view('kartu/v_kartu_detail');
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
        $this->form_validation->set_rules('finish', 'Bahan', 'required|in_list[black,silver]');
        $this->form_validation->set_rules('accent', 'Warna', 'required|regex_match[/^#[0-9a-fA-F]{6}$/D]');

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
            'template' => $kartu->template ?? 'ink',
            'finish' => $this->input->post('finish'),
            'accent' => $this->input->post('accent'),
            'material_options' => json_encode(material_kartu($this->input->post('material')))
        );

        if ($kartu) {
            $stickers = $this->input->post('stickers');
            if (!is_string($stickers) || strlen($stickers) > 1800) {
                $this->form_kartu($kartu, 'Susunan stiker tidak valid.');
                return;
            }
            $data['stickers'] = json_encode(stiker_kartu($stickers));
        }

        $berhasil = $kartu
            ? $this->m_kartu->update_data($kartu->id_kartu, $data)
            : $this->m_kartu->insert_data($data);

        if (!$berhasil) {
            $this->form_kartu($kartu, 'Kartu gagal disimpan. Coba lagi.');
            return;
        }

        $this->session->set_flashdata('sukses', $kartu ? 'Perubahan kartu disimpan.' : 'Kartu disimpan ke dompet.');
        redirect($kartu ? 'kartu/detail/'.$kartu->id_kartu : 'kartu');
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
