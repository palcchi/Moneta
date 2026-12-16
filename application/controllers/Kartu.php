<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kartu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('m_kartu', 'm_dompet'));
    }

    public function index()
    {
        $data['title'] = 'Kartu';
        $cari = $this->input->get('q');
        $jenis = $this->input->get('jenis');
        $data['cari'] = is_string($cari) ? mb_substr(trim($cari), 0, 80) : '';
        $data['jenis_filter'] = is_string($jenis) && isset(jenis_kartu()[$jenis]) ? $jenis : '';
        $data['kartu'] = $this->m_kartu->tampil_data(FALSE, $data['cari'], $data['jenis_filter']);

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

    public function foto($id, $revisi)
    {
        if (!ctype_digit((string) $id) || !preg_match('/^[a-f0-9]{16}$/D', $revisi)) {
            show_404();
        }
        $foto = $this->m_kartu->foto($id, $revisi);
        if (!$foto) {
            show_404();
        }
        $this->output->set_content_type('image/jpeg')
            ->set_header('Cache-Control: private, no-store')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output($foto->gambar);
    }

    public function tambah()
    {
        $id = $this->input->get('dompet');
        if ($id !== NULL && (!is_string($id) || !ctype_digit($id) || !$this->m_dompet->ambil($id))) {
            show_404();
        }
        $this->form_kartu(NULL, '', (int) $id);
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

    public function sematkan($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $kartu = $this->ambil_kartu($id);
        if (!$kartu->arsip && isset($kartu->pin) && $this->m_kartu->update_data($id, array('pin' => (int) !$kartu->pin))) {
            $this->session->set_flashdata('sukses', $kartu->pin ? 'Sematan dilepas.' : 'Kartu disematkan.');
        }
        redirect('kartu');
    }

    private function simpan($kartu = NULL)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $id = $this->input->post('id_dompet');
        $dompet = !$kartu && is_string($id) && ctype_digit($id) ? $this->m_dompet->ambil($id) : NULL;
        if (!$kartu && $id !== NULL && !$dompet) {
            show_404();
        }
        $id_dompet = $dompet ? (int) $dompet->id_dompet : 0;
        $this->form_validation->set_rules('nama_kartu', 'Nama kartu', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('penerbit', 'Penerbit', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('jenis', 'Jenis kartu', 'required|in_list[bank,emoney,lainnya]');
        $this->form_validation->set_rules('digit_akhir', 'Empat digit terakhir', 'trim|exact_length[4]|numeric');

        if (!$this->form_validation->run()) {
            $this->form_kartu($kartu, 'Periksa nama, penerbit, dan jenis kartu. Nomor kartu cukup empat digit terakhir.', $id_dompet);
            return;
        }

        $digit = (string) $this->form_validation->set_value('digit_akhir');
        if ($digit !== '' && !ctype_digit($digit)) {
            $this->form_kartu($kartu, 'Masukkan empat angka terakhir kartu.', $id_dompet);
            return;
        }

        $accent = $this->input->post('accent', TRUE);
        if (!is_string($accent) || !preg_match('/^#[0-9a-fA-F]{6}$/D', $accent)) {
            $accent = $kartu->accent ?? warna_kartu_acak();
        }
        $data = array(
            'nama_kartu' => $this->form_validation->set_value('nama_kartu'),
            'penerbit' => $this->form_validation->set_value('penerbit'),
            'jenis' => $this->input->post('jenis'),
            'digit_akhir' => $digit,
            'template' => $kartu->template ?? 'ink',
            'accent' => $accent
        );

        if ($this->db->field_exists('material_options', 'kartu_wallet')) {
            $profil = profil_kartu($kartu);
            if ($data['jenis'] === 'bank') {
                $pemegang = $this->input->post('pemegang');
                if ($pemegang !== NULL && (!is_string($pemegang) || mb_strlen(trim($pemegang)) > 40)) {
                    $this->form_kartu($kartu, 'Nama pemegang maksimal 40 karakter.', $id_dompet);
                    return;
                }
                $profil['pemegang'] = trim($pemegang ?? '');
                $jaringan = $this->input->post('jaringan');
                $mode = $this->input->post('tipe_bank');
                $data_berlaku = $this->input->post('berlaku');
                if ($data_berlaku && (!is_string($data_berlaku) || !preg_match('/^20[0-9]{2}-(0[1-9]|1[0-2])$/D', $data_berlaku))) {
                    $this->form_kartu($kartu, 'Pilih bulan dan tahun berlaku yang valid.', $id_dompet);
                    return;
                }
                $profil['jaringan'] = in_array($jaringan, jaringan_kartu(), TRUE) ? $jaringan : '';
                $profil['tipe_bank'] = in_array($mode, array('Debit', 'Kredit', 'Prabayar'), TRUE) ? $mode : '';
                $profil['berlaku'] = $data_berlaku ?: '';
            } else {
                unset($profil['pemegang'], $profil['jaringan'], $profil['tipe_bank'], $profil['berlaku']);
            }
            $data['material_options'] = json_encode($profil, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        }

        try {
            $foto = $this->siapkan_foto($_FILES['foto_kartu'] ?? NULL);
        } catch (RuntimeException $error) {
            $this->form_kartu($kartu, $error->getMessage(), $id_dompet);
            return;
        }

        $berhasil = $this->m_kartu->simpan_personalisasi($kartu->id_kartu ?? NULL, $data, $foto,
            $this->input->post('hapus_foto') === '1', $id_dompet);

        if (!$berhasil) {
            $this->form_kartu($kartu, 'Kartu gagal disimpan. Coba lagi.', $id_dompet);
            return;
        }

        $this->session->set_flashdata('sukses', $kartu ? 'Perubahan kartu disimpan.' : 'Kartu disimpan ke dompet.');
        redirect($kartu ? 'kartu/detail/'.$kartu->id_kartu : ($id_dompet ? 'dompet/detail/'.$id_dompet : 'kartu'));
    }

    private function siapkan_foto($file)
    {
        if (!$file || ($file['error'] ?? NULL) === UPLOAD_ERR_NO_FILE) {
            return NULL;
        }
        if (($file['error'] ?? NULL) !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? NULL)
            || !is_uploaded_file($file['tmp_name']) || filesize($file['tmp_name']) > 5 * 1024 * 1024) {
            throw new RuntimeException('Foto gagal diunggah. Maksimal 5 MB.');
        }
        $ukuran = @getimagesize($file['tmp_name']);
        if (!$ukuran || !in_array($ukuran[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP), TRUE)
            || $ukuran[0] < 1 || $ukuran[1] < 1 || $ukuran[0] * $ukuran[1] > 16000000) {
            throw new RuntimeException('Pilih foto JPG, PNG, atau WebP dengan resolusi hingga 16 megapiksel.');
        }
        if (!function_exists('imagecreatefromstring') || !function_exists('imagejpeg')) {
            throw new RuntimeException('Pemroses foto belum tersedia di hosting.');
        }
        $gambar = @imagecreatefromstring(file_get_contents($file['tmp_name']));
        if (!$gambar) {
            throw new RuntimeException('Foto tidak bisa dibaca. Coba pilih foto lain.');
        }
        $skala = min(1, 1280 / max($ukuran[0], $ukuran[1]));
        $lebar = max(1, (int) round($ukuran[0] * $skala));
        $tinggi = max(1, (int) round($ukuran[1] * $skala));
        $kanvas = imagecreatetruecolor($lebar, $tinggi);
        imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
        imagecopyresampled($kanvas, $gambar, 0, 0, 0, 0, $lebar, $tinggi, $ukuran[0], $ukuran[1]);
        ob_start();
        $berhasil = imagejpeg($kanvas, NULL, 83);
        $jpeg = ob_get_clean();
        if (!$berhasil || $jpeg === '' || strlen($jpeg) > 1024 * 1024) {
            throw new RuntimeException('Foto belum bisa disimpan. Coba foto dengan ukuran lebih kecil.');
        }
        return $jpeg;
    }

    private function ambil_kartu($id)
    {
        $kartu = $this->m_kartu->ambil_data($id);
        if (!$kartu) {
            show_404();
        }

        return $kartu;
    }

    private function form_kartu($kartu = NULL, $gagal = '', $id_dompet = 0)
    {
        pemilik_wallet();
        $data['title'] = $kartu ? 'Edit kartu' : 'Tambah kartu';
        $data['kartu'] = $kartu;
        $data['id_dompet'] = $id_dompet;
        $data['profil_tersedia'] = $this->db->field_exists('material_options', 'kartu_wallet');
        $warna = set_value('accent', $kartu->accent ?? warna_kartu_acak());
        $data['warna_kartu'] = preg_match('/^#[0-9a-fA-F]{6}$/D', (string) $warna) ? $warna : warna_kartu_acak();
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('kartu/v_kartu_form');
        $this->load->view('v_footer');
    }
}
