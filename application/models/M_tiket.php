<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_tiket extends CI_Model
{
    public function tampil_data($aktif = TRUE, $batas = NULL, $cari = '')
    {
        $this->db->select('id_tiket, nama_tiket, lokasi, tanggal, arsip')->where('pemilik', pemilik_wallet());
        if ($this->db->field_exists('kategori', 'tiket_wallet')) {
            $this->db->select('kategori');
        }
        if ($cari !== '') {
            $this->db->group_start()->like('nama_tiket', $cari)->or_like('lokasi', $cari)->group_end();
        }
        if ($aktif) {
            $this->db->where('arsip', 0);
        }
        if ($batas !== NULL) {
            $this->db->limit($batas);
        }

        return $this->db->order_by('arsip', 'ASC')->order_by('id_tiket', 'DESC')->get('tiket_wallet')->result();
    }

    public function berikutnya()
    {
        return $this->db->select('id_tiket, nama_tiket, tanggal, lokasi')
            ->where('pemilik', pemilik_wallet())->where('arsip', 0)
            ->where('tanggal >=', date('Y-m-d'))->order_by('tanggal', 'ASC')
            ->order_by('id_tiket', 'ASC')->limit(1)->get('tiket_wallet')->row();
    }

    public function ambil_data($id)
    {
        return $this->db->get_where('tiket_wallet', array('id_tiket' => $id, 'pemilik' => pemilik_wallet()))->row();
    }

    public function simpan_data($data, $id = NULL)
    {
        $data['sidik_kode'] = hash('sha256', $data['kode']);
        if ($id) {
            return $this->update_data($id, $data);
        }

        $data['pemilik'] = pemilik_wallet();
        return $this->db->insert('tiket_wallet', $data);
    }

    public function update_data($id, $data)
    {
        return $this->db->where('id_tiket', $id)->where('pemilik', pemilik_wallet())->update('tiket_wallet', $data);
    }
}
