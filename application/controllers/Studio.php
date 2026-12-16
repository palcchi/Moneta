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
        $desain = is_string($raw) && strlen($raw) < 1024 ? json_decode($raw, TRUE) : NULL;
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
        if (!is_array($desain) || count($desain) !== 7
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
