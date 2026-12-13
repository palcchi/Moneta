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
        $data['studio_spasial'] = TRUE;
        $data['galeri'] = $this->data_galeri($id);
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

    public function stiker($id, $kode)
    {
        if (!ctype_digit((string) $id) || !preg_match('/^[a-f0-9]{32}$/D', $kode)) {
            show_404();
        }
        $stiker = $this->m_kartu->gambar_stiker($id, $kode);
        if (!$stiker) {
            show_404();
        }
        $this->output->set_content_type('image/png')
            ->set_header('Cache-Control: private, no-store')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output($stiker->gambar);
    }

    private function data_galeri($id)
    {
        $hasil = array();
        foreach ($this->m_kartu->galeri_stiker($id) as $baris) {
            $pengaturan = json_decode($baris->pengaturan, TRUE);
            if (is_array($pengaturan)) {
                $hasil[] = array_merge($pengaturan, array(
                    'id' => $baris->id_stiker,
                    'src' => site_url('kartu/stiker/'.$id.'/'.$baris->id_stiker)
                ));
            }
        }
        return $hasil;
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

        $this->form_validation->set_rules('nama_kartu', 'Nama kartu', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('penerbit', 'Penerbit', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('jenis', 'Jenis kartu', 'required|in_list[bank,emoney,lainnya]');
        $this->form_validation->set_rules('digit_akhir', 'Empat digit terakhir', 'trim|exact_length[4]|numeric');

        if (!$this->form_validation->run()) {
            $this->form_kartu($kartu, 'Periksa nama, penerbit, dan jenis kartu. Nomor kartu cukup empat digit terakhir.');
            return;
        }

        $digit = (string) $this->form_validation->set_value('digit_akhir');
        if ($digit !== '' && !ctype_digit($digit)) {
            $this->form_kartu($kartu, 'Masukkan empat angka terakhir kartu.');
            return;
        }

        $finish = $this->input->post('finish', TRUE);
        if (!in_array($finish, array('black', 'silver', 'chrome', 'iridescent'), TRUE)) {
            $finish = material_spasial_kartu($kartu);
        }
        $accent = $this->input->post('accent', TRUE);
        if (!is_string($accent) || !preg_match('/^#[0-9a-fA-F]{6}$/D', $accent)) {
            $accent = $kartu->accent ?? warna_kartu_acak();
        }
        $opsi = json_decode($kartu->material_options ?? '', TRUE);
        $opsi = is_array($opsi) ? $opsi : array();
        $opsi['spatial_finish'] = $finish;

        $data = array(
            'nama_kartu' => $this->form_validation->set_value('nama_kartu'),
            'penerbit' => $this->form_validation->set_value('penerbit'),
            'jenis' => $this->input->post('jenis'),
            'digit_akhir' => $digit,
            'template' => $kartu->template ?? 'ink',
            'accent' => $accent,
            'finish' => $finish === 'black' ? 'black' : 'silver'
        );

        if ($this->db->field_exists('material_options', 'kartu_wallet')) {
            $data['material_options'] = json_encode($opsi);
        } elseif (in_array($finish, array('chrome', 'iridescent'), TRUE)) {
            $this->form_kartu($kartu, 'Material ini memerlukan migrasi material kartu.');
            return;
        }

        try {
            $foto = $this->siapkan_foto($_FILES['foto_kartu'] ?? NULL);
            $galeri = $this->siapkan_galeri($kartu->id_kartu ?? NULL, $this->input->post('galeri_stiker', FALSE));
        } catch (RuntimeException $error) {
            $this->form_kartu($kartu, $error->getMessage());
            return;
        }

        $berhasil = $this->m_kartu->simpan_personalisasi($kartu->id_kartu ?? NULL, $data, $foto,
            $this->input->post('hapus_foto') === '1', $galeri);

        if (!$berhasil) {
            $this->form_kartu($kartu, 'Kartu gagal disimpan. Coba lagi.');
            return;
        }

        $this->session->set_flashdata('sukses', $kartu ? 'Perubahan kartu disimpan.' : 'Kartu disimpan ke dompet.');
        redirect($kartu ? 'kartu/detail/'.$kartu->id_kartu : 'kartu');
    }

    private function siapkan_galeri($id, $json)
    {
        if ($json === NULL || $json === '') {
            return NULL;
        }
        if (!is_string($json) || strlen($json) > 2300000) {
            throw new RuntimeException('Ukuran data stiker melebihi batas.');
        }
        $data = json_decode($json, TRUE, 8);
        if (!is_array($data) || array_values($data) !== $data || count($data) > 6) {
            throw new RuntimeException('Maksimal enam stiker per kartu.');
        }
        if (!$this->m_kartu->galeri_tersedia()) {
            if (!$data) {
                return NULL;
            }
            throw new RuntimeException('Penyimpanan stiker memerlukan migrasi database.');
        }
        $tersimpan = $id ? array_column($this->m_kartu->galeri_stiker($id), 'id_stiker') : array();
        $hasil = array();
        foreach ($data as $baris) {
            if (!is_array($baris)) {
                throw new RuntimeException('Data stiker tidak valid.');
            }
            $pengaturan = array();
            foreach (array('x' => array(.05, .95), 'y' => array(.05, .95),
                'size' => array(.08, .45), 'angle' => array(-180, 180)) as $kunci => $batas) {
                $nilai = $baris[$kunci] ?? NULL;
                if ((!is_float($nilai) && !is_int($nilai)) || !is_finite($nilai) || $nilai < $batas[0] || $nilai > $batas[1]) {
                    throw new RuntimeException('Posisi atau ukuran stiker tidak valid.');
                }
                $pengaturan[$kunci] = round($nilai, 5);
            }
            $finish = $baris['finish'] ?? '';
            if (!in_array($finish, array('matte', 'gloss', 'holo', 'chrome', 'clear'), TRUE)
                || !is_bool($baris['border'] ?? NULL)) {
                throw new RuntimeException('Finishing stiker tidak valid.');
            }
            $pengaturan['finish'] = $finish;
            $pengaturan['border'] = $baris['border'];
            $kode = $baris['id'] ?? '';
            $gambar = NULL;
            if (!in_array($kode, $tersimpan, TRUE)) {
                $gambar = $this->siapkan_png_stiker($baris['src'] ?? NULL);
                $kode = bin2hex(random_bytes(16));
            }
            if (isset($hasil[$kode])) {
                throw new RuntimeException('Stiker yang sama muncul lebih dari sekali.');
            }
            $hasil[$kode] = array('pengaturan' => json_encode($pengaturan), 'gambar' => $gambar);
        }
        return $hasil;
    }

    private function siapkan_png_stiker($src)
    {
        $prefix = 'data:image/png;base64,';
        if (!is_string($src) || strlen($src) > 365000 || strpos($src, $prefix) !== 0) {
            throw new RuntimeException('Stiker harus berupa PNG dari editor galeri.');
        }
        $bytes = base64_decode(substr($src, strlen($prefix)), TRUE);
        $ukuran = $bytes ? @getimagesizefromstring($bytes) : FALSE;
        if (!$ukuran || $ukuran[2] !== IMAGETYPE_PNG || $ukuran[0] < 1 || $ukuran[1] < 1
            || max($ukuran[0], $ukuran[1]) > 256 || !function_exists('imagecreatefromstring')) {
            throw new RuntimeException('Gambar stiker tidak didukung oleh server.');
        }
        $gambar = @imagecreatefromstring($bytes);
        if (!$gambar) {
            throw new RuntimeException('Gambar stiker rusak.');
        }
        imagesavealpha($gambar, TRUE);
        ob_start();
        $berhasil = imagepng($gambar, NULL, 6);
        $png = ob_get_clean();
        if (!$berhasil || strlen($png) > 300000) {
            throw new RuntimeException('Gambar stiker terlalu besar.');
        }
        return $png;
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

    private function form_kartu($kartu = NULL, $gagal = '')
    {
        pemilik_wallet();
        $data['title'] = $kartu ? 'Edit kartu' : 'Tambah kartu';
        $data['kartu'] = $kartu;
        $data['studio_spasial'] = TRUE;
        $warna = set_value('accent', $kartu->accent ?? warna_kartu_acak());
        $data['warna_kartu'] = preg_match('/^#[0-9a-fA-F]{6}$/D', (string) $warna) ? $warna : warna_kartu_acak();
        $data['galeri'] = $kartu ? $this->data_galeri($kartu->id_kartu) : array();
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('kartu/v_kartu_form');
        $this->load->view('v_footer');
    }
}
