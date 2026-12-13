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
        if ($finish !== 'black' && $finish !== 'silver') $finish = $kartu->finish ?? 'silver';
        $accent = $this->input->post('accent', TRUE);
        if (!is_string($accent) || !preg_match('/^#[0-9a-fA-F]{6}$/D', $accent)) $accent = $kartu->accent ?? '#b4a7f5';
        $allowed_stickers = array('orbit','comet','nova','bloom','bolt','heart','moon','wave','diamond','star');
        $posted_stickers = $this->input->post('stickers', FALSE);
        $decoded_stickers = json_decode(is_string($posted_stickers) ? $posted_stickers : '[]', TRUE);
        if (!is_array($decoded_stickers) || count($decoded_stickers) > 10) {
            $this->form_kartu($kartu, 'Maksimal 10 stiker yang diperbolehkan.');
            return;
        }
        $clean_stickers = array();
        foreach ($decoded_stickers as $sticker) {
            if (!is_array($sticker) || !in_array($sticker['id'] ?? '', $allowed_stickers, TRUE)
                || !isset($sticker['x'], $sticker['y']) || !is_numeric($sticker['x']) || !is_numeric($sticker['y'])) {
                $this->form_kartu($kartu, 'Data posisi stiker tidak valid.');
                return;
            }
            $clean_stickers[] = array(
                'id' => $sticker['id'],
                'x' => round(max(4, min(96, (float) $sticker['x'])), 2),
                'y' => round(max(5, min(95, (float) $sticker['y'])), 2)
            );
        }

        $data = array(
            'nama_kartu' => $this->form_validation->set_value('nama_kartu'),
            'penerbit' => $this->form_validation->set_value('penerbit'),
            'jenis' => $this->input->post('jenis'),
            'digit_akhir' => $digit,
            'template' => $kartu->template ?? 'ink',
            'accent' => $accent,
            'finish' => $finish,
            'stickers' => json_encode($clean_stickers)
        );

        try {
            $foto = $this->siapkan_foto($_FILES['foto_kartu'] ?? NULL);
        } catch (RuntimeException $error) {
            $this->form_kartu($kartu, $error->getMessage());
            return;
        }

        $berhasil = $this->m_kartu->simpan_personalisasi($kartu->id_kartu ?? NULL, $data, $foto,
            $this->input->post('hapus_foto') === '1');

        if (!$berhasil) {
            $this->form_kartu($kartu, 'Kartu gagal disimpan. Coba lagi.');
            return;
        }

        $this->session->set_flashdata('sukses', $kartu ? 'Perubahan kartu disimpan.' : 'Kartu disimpan ke dompet.');
        redirect($kartu ? 'kartu/detail/'.$kartu->id_kartu : 'kartu');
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
        $data['gagal'] = $gagal;

        $this->load->view('v_header', $data);
        $this->load->view('kartu/v_kartu_form');
        $this->load->view('v_footer');
    }
}
