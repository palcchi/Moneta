<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_tiket extends CI_Model
{
    public function tampil_acara()
    {
        return $this->db->order_by('waktu')->get('acara')->result();
    }

    public function ambil_acara($id)
    {
        return $this->db->get_where('acara', array('id_acara' => $id))->row();
    }

    private function data_tiket()
    {
        return $this->db->select('tiket.*, acara.nama_acara, acara.lokasi, acara.waktu, acara.tema,
            transaksi.nominal, kartu.nama_kartu')
            ->from('tiket')
            ->join('acara', 'acara.id_acara = tiket.id_acara')
            ->join('transaksi', 'transaksi.id_transaksi = tiket.id_transaksi')
            ->join('kartu', 'kartu.id_kartu = transaksi.id_kartu');
    }

    public function tampil_data()
    {
        return $this->data_tiket()->order_by('tiket.id_tiket', 'DESC')->get()->result();
    }

    public function ambil_data($id)
    {
        return $this->data_tiket()->where('tiket.id_tiket', $id)->get()->row();
    }

    public function tandai_dipakai($id, $kode)
    {
        $this->db->where('id_tiket', $id)->where('kode', $kode)->where('dipakai_pada IS NULL', NULL, FALSE);

        return $this->db->update('tiket', array('dipakai_pada' => date('Y-m-d H:i:s')))
            && $this->db->affected_rows() === 1;
    }
}
