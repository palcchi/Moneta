<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Studio extends CI_Controller
{
    public function index()
    {
        $daftar = $this->db->where('pemilik', pemilik_wallet())
            ->order_by('updated_at', 'DESC')->order_by('id', 'DESC')
            ->get('studio_avatar')->result();
        $proyek = array();
        foreach ($daftar as $item) {
            $konfigurasi = json_decode($item->konfigurasi, TRUE);
            if (is_array($konfigurasi)) {
                $proyek[] = array('id' => (int) $item->id, 'name' => $item->nama, 'design' => $konfigurasi);
            }
        }
        $this->output->set_header('Cache-Control: private, no-store');
        $this->load->view('studio/v_editor', array('proyek' => $proyek));
    }

    public function simpan()
    {
        $this->post_only();
        $nama = $this->input->post('nama');
        $id = $this->input->post('id');
        $raw = $this->input->post('desain');
        $desain = is_string($raw) && strlen($raw) < 8192 ? json_decode($raw, TRUE) : NULL;
        if (!is_string($nama) || trim($nama) === '' || mb_strlen(trim($nama)) > 50
            || !is_string($id) || ($id !== '' && !ctype_digit($id)) || !$this->desain_valid($desain)) {
            return $this->jawab(array('message' => 'Periksa nama dan pengaturan avatar.'), 422);
        }
        $pemilik = pemilik_wallet();
        $nama = trim($nama);
        $data = array('nama' => $nama, 'konfigurasi' => json_encode($desain));
        if ($id === '') {
            $berhasil = $this->db->insert('studio_avatar', $data + array('pemilik' => $pemilik));
            $id = $this->db->insert_id();
        } else {
            $filter = array('id' => (int) $id, 'pemilik' => $pemilik);
            if (!$this->db->get_where('studio_avatar', $filter)->row()) {
                return $this->jawab(array('message' => 'Proyek tidak ditemukan.'), 404);
            }
            $berhasil = $this->db->where($filter)->update('studio_avatar', $data);
        }
        if (!$berhasil) {
            return $this->jawab(array('message' => 'Avatar gagal disimpan. Isianmu masih tersedia.'), 500);
        }
        return $this->jawab(array('project' => array('id' => (int) $id, 'name' => $nama, 'design' => $desain)));
    }

    private function desain_valid($desain)
    {
        if (!is_array($desain) || count($desain) !== 7 + (int) array_key_exists('parts', $desain) + (int) array_key_exists('look', $desain)
            || !in_array($desain['shape'] ?? NULL, array('sphere', 'cube', 'capsule', 'diamond'), TRUE)
            || !in_array($desain['mouth'] ?? NULL, array('smile', 'dot', 'none'), TRUE)) {
            return FALSE;
        }
        foreach (array('body', 'eyes') as $field) {
            if (!is_string($desain[$field] ?? NULL) || !preg_match('/^#[a-f0-9]{6}$/D', $desain[$field])) {
                return FALSE;
            }
        }
        foreach (array('eyeHeight', 'eyeGap', 'roundness') as $field) {
            if (!is_int($desain[$field] ?? NULL) || $desain[$field] < 0 || $desain[$field] > 100) {
                return FALSE;
            }
        }
        if (array_key_exists('parts', $desain) && !$this->bagian_valid($desain['parts'])) {
            return FALSE;
        }
        return !array_key_exists('look', $desain) || $this->tampilan_valid($desain['look']);
    }

    private function tampilan_valid($tampilan)
    {
        if (!is_array($tampilan) || count($tampilan) !== 6
            || !in_array($tampilan['nose'] ?? NULL, array('none', 'ellipse', 'inverted-triangle', 'rounded'), TRUE)
            || !is_string($tampilan['outlineColor'] ?? NULL)
            || !preg_match('/^#[a-f0-9]{6}$/D', $tampilan['outlineColor'])) {
            return FALSE;
        }
        $batas = array('eyeWidth' => array(45, 155), 'eyeShift' => array(-45, 45),
            'perspective' => array(10, 200), 'outlineWidth' => array(0, 24));
        foreach ($batas as $field => $range) {
            if (!is_int($tampilan[$field] ?? NULL) || $tampilan[$field] < $range[0] || $tampilan[$field] > $range[1]) {
                return FALSE;
            }
        }
        return TRUE;
    }

    private function bagian_valid($bagian)
    {
        if (!is_array($bagian) || count($bagian) > 16 || array_values($bagian) !== $bagian) {
            return FALSE;
        }

        $batas = array('width' => array(8, 240), 'height' => array(8, 240), 'depth' => array(8, 240),
            'x' => array(-180, 180), 'y' => array(-180, 180), 'z' => array(-180, 180),
            'rx' => array(-180, 180), 'ry' => array(-180, 180), 'rz' => array(-180, 180),
            'roundness' => array(0, 100));
        $bentuk = array('sphere', 'cube', 'capsule', 'cylinder', 'cone', 'diamond', 'trapezoid');
        foreach ($bagian as $item) {
            if (!is_array($item) || count($item) !== 14
                || !is_string($item['name'] ?? NULL) || trim($item['name']) === '' || mb_strlen($item['name']) > 28
                || !in_array($item['shape'] ?? NULL, $bentuk, TRUE)
                || !is_bool($item['followsHead'] ?? NULL)
                || !is_string($item['color'] ?? NULL) || !preg_match('/^#[a-f0-9]{6}$/D', $item['color'])) {
                return FALSE;
            }
            foreach ($batas as $field => $range) {
                if (!is_int($item[$field] ?? NULL) || $item[$field] < $range[0] || $item[$field] > $range[1]) {
                    return FALSE;
                }
            }
        }
        return TRUE;
    }

    private function post_only()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
    }

    private function jawab($data, $status = 200)
    {
        $this->output->set_status_header($status)->set_content_type('application/json')
            ->set_header('Cache-Control: private, no-store')->set_output(json_encode($data));
    }
}
