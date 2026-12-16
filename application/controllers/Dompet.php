<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dompet extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('m_dompet', 'm_kartu'));
    }

    public function index()
    {
        $this->daftar();
    }

    public function tambah()
    {
        $this->daftar(TRUE);
    }

    public function insert()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $this->form_validation->set_rules('nama', 'Nama dompet', 'trim|required|max_length[60]');
        $this->form_validation->set_rules('jenis', 'Jenis dompet', 'required|in_list[tunai,bank,emoney]');
        $saldo = rupiah_bulat($this->input->post('saldo_awal'), TRUE);
        $token = $this->input->post('referensi');
        if (!$this->form_validation->run() || $saldo === NULL || referensi_dompet($token) !== $token) {
            return $this->daftar(TRUE, 'Periksa nama, jenis dompet, dan saldo awal.');
        }
        $id = $this->m_dompet->buat($this->form_validation->set_value('nama'), $this->input->post('jenis'), $saldo,
            $token, (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d'));
        if (!$id) {
            return $this->daftar(TRUE, 'Dompet gagal disimpan. Coba lagi dengan isian yang sama.');
        }
        $this->session->set_flashdata('sukses', 'Dompet berhasil dibuat.');
        redirect('dompet/detail/'.$id, 'location', 303);
    }

    public function detail($id = NULL)
    {
        $dompet = $this->ambil($id);
        $kartu = $this->m_kartu->tampil_data();
        $tautan = $this->db->where('id_dompet', $dompet->id_dompet)->get('kartu_dompet')->result_array();
        $ids = array_map('intval', array_column($tautan, 'id_kartu'));
        $data = array('title' => $dompet->nama, 'dompet' => $dompet,
            'riwayat' => $this->m_dompet->riwayat((int) $dompet->id_dompet),
            'kartu_terkait' => array_filter($kartu, function ($item) use ($ids) {
                return in_array((int) $item->id_kartu, $ids, TRUE);
            }),
            'pilihan_kartu' => array_filter($kartu, function ($item) use ($ids) {
                return !in_array((int) $item->id_kartu, $ids, TRUE);
            }),
            'jumlah_dompet' => count($this->m_dompet->semua()));
        $this->render('keuangan/v_detail', $data);
    }

    public function tautkan($id = NULL)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $dompet = $this->ambil($id);
        $id_kartu = $this->input->post('id_kartu');
        $kartu = is_string($id_kartu) && ctype_digit($id_kartu) ? $this->m_kartu->ambil_data($id_kartu) : NULL;
        if ($kartu && !$kartu->arsip && $this->db->query(
            'INSERT INTO kartu_dompet (id_kartu, id_dompet) VALUES (?, ?) ON DUPLICATE KEY UPDATE id_dompet = VALUES(id_dompet)',
            array($kartu->id_kartu, $dompet->id_dompet)
        )) {
            $this->session->set_flashdata('sukses', 'Kartu terhubung ke dompet.');
        } else {
            $this->session->set_flashdata('gagal', 'Kartu gagal ditautkan.');
        }
        redirect('dompet/detail/'.$dompet->id_dompet, 'location', 303);
    }

    private function ambil($id)
    {
        $dompet = ctype_digit((string) $id) ? $this->m_dompet->ambil($id) : NULL;
        if (!$dompet) {
            show_404();
        }
        return $dompet;
    }

    private function daftar($tambah = FALSE, $gagal = '')
    {
        $this->render('keuangan/v_dompet', array('title' => 'Dompet', 'dompet' => $this->m_dompet->semua(),
            'tambah' => $tambah, 'gagal' => $gagal, 'referensi' => referensi_dompet($this->input->post('referensi'))));
    }

    private function render($view, $data)
    {
        $this->load->view('v_header', $data);
        $this->load->view($view);
        $this->load->view('v_footer');
    }
}
