<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kartu extends CI_Model
{
    public function tampil_data($aktif = TRUE)
    {
        $this->db->where('pemilik', pemilik_wallet());
        if ($aktif) {
            $this->db->where('arsip', 0);
        }

        return $this->db->order_by('arsip', 'ASC')->order_by('id_kartu', 'DESC')->get('kartu_wallet')->result();
    }

    public function ambil_data($id)
    {
        return $this->db->get_where('kartu_wallet', array('id_kartu' => $id, 'pemilik' => pemilik_wallet()))->row();
    }

    public function insert_data($data)
    {
        $data['pemilik'] = pemilik_wallet();
        return $this->db->insert('kartu_wallet', $data);
    }

    public function update_data($id, $data)
    {
        return $this->db->where('id_kartu', $id)->where('pemilik', pemilik_wallet())->update('kartu_wallet', $data);
    }
}
