<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('m_kartu', 'm_transaksi', 'm_dompet'));
    }

    public function index()
    {
        $cari = $this->input->get('q');
        $jenis = $this->input->get('jenis');
        $data['title'] = 'Aktivitas';
        $data['cari'] = is_string($cari) ? mb_substr(trim($cari), 0, 80) : '';
        $data['jenis'] = in_array($jenis, array('masuk', 'keluar'), TRUE) ? $jenis : '';
        $data['aktivitas'] = $this->m_dompet->riwayat(NULL, 50, $data['cari'], $data['jenis']);
        $this->load->view('v_header', $data);
        $this->load->view('keuangan/v_aktivitas');
        $this->load->view('v_footer');
    }

    public function catatan_kartu()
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
        if ($id_kartu) {
            return $this->form_catatan($id_kartu);
        }
        $id = $this->input->get('dompet');
        if ($id !== NULL && (!is_string($id) || !ctype_digit($id) || !$this->m_dompet->ambil((int) $id))) {
            show_404();
        }
        $this->form_dompet((int) $id);
    }

    public function insert()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        if ($this->input->post('id_dompet') !== NULL) {
            return $this->simpan_dompet();
        }

        $this->form_validation->set_rules('id_kartu', 'Kartu', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('arah', 'Jenis catatan', 'required|in_list[masuk,keluar]');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|is_natural_no_zero|less_than_equal_to[100000000]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[120]');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

        $pilihan_kartu = $this->input->post('id_kartu');
        $id_kartu = is_scalar($pilihan_kartu) ? (int) $pilihan_kartu : 0;
        $tanggal = $this->input->post('tanggal');
        $referensi = $this->input->post('referensi');
        if (!$this->form_validation->run() || !tanggal_valid($tanggal) || !is_string($referensi)
            || !preg_match('/^[a-f0-9]{32}$/D', $referensi)) {
            $this->form_catatan($id_kartu, 'Periksa pilihan kartu, tanggal, dan nominal catatan.');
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
        redirect('kartu/detail/'.$id_kartu);
    }

    private function simpan_dompet()
    {
        $id = $this->input->post('id_dompet');
        $id = is_string($id) && ctype_digit($id) ? (int) $id : 0;
        $jenis = $this->input->post('jenis');
        $nominal = rupiah_bulat($this->input->post('nominal'));
        $tanggal = $this->input->post('tanggal');
        $referensi = $this->input->post('referensi');
        $catatan = $this->input->post('catatan');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[120]');
        $tujuan = $this->input->post('tujuan');
        $tujuan = $jenis === 'pindah' && is_string($tujuan) && ctype_digit($tujuan) ? (int) $tujuan : 0;
        $kategori = $jenis === 'pindah' ? '' : $this->input->post('kategori');
        $catatan_valid = $this->form_validation->run();
        if (!$id || !$this->m_dompet->ambil($id) || !$nominal
            || !in_array($jenis, array('masuk', 'keluar', 'pindah'), TRUE)
            || ($jenis === 'pindah' ? (!$tujuan || $tujuan === $id || !$this->m_dompet->ambil($tujuan))
                : (!is_string($kategori) || !isset(kategori_entri($jenis)[$kategori])))
            || !tanggal_valid($tanggal) || referensi_dompet($referensi) !== $referensi
            || ($catatan !== NULL && !is_string($catatan)) || !$catatan_valid) {
            return $this->form_dompet($id, 'Periksa dompet, nominal, kategori, dan tanggal transaksi.');
        }
        if (!$this->m_dompet->catat($id, $tujuan ? 'pindah_keluar' : $jenis, $nominal, $kategori,
            trim($catatan ?? ''), $tanggal, $referensi, $tujuan)) {
            return $this->form_dompet($id, 'Transaksi gagal disimpan. Isian masih tersedia untuk dicoba lagi.');
        }
        $this->session->set_flashdata('sukses', 'Transaksi tersimpan.');
        redirect('dompet/detail/'.$id, 'location', 303);
    }

    private function form_dompet($id, $gagal = '')
    {
        $hari = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
        $jenis = $this->input->post('jenis') ?? $this->input->get('jenis');
        $data = array('title' => 'Catat transaksi', 'dompet' => $this->m_dompet->semua(),
            'jenis_aktif' => in_array($jenis, array('masuk', 'keluar', 'pindah'), TRUE) ? $jenis : 'keluar',
            'id_dompet' => $id, 'tanggal' => $hari->format('Y-m-d'), 'gagal' => $gagal,
            'referensi' => referensi_dompet($this->input->post('referensi')));
        $this->load->view('v_header', $data);
        $this->load->view('keuangan/v_catat');
        $this->load->view('v_footer');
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
