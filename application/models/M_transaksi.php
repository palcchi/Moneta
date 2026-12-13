<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaksi extends CI_Model
{
    public function tampil_data($id_kartu = 0, $arah = '', $batas = NULL)
    {
        $this->db->select('catatan_wallet.*, kartu_wallet.nama_kartu, kartu_wallet.template')
            ->from('catatan_wallet')
            ->join('kartu_wallet', 'kartu_wallet.id_kartu = catatan_wallet.id_kartu')
            ->where('kartu_wallet.pemilik', pemilik_wallet())
            ->order_by('catatan_wallet.tanggal', 'DESC')
            ->order_by('catatan_wallet.id_catatan', 'DESC');

        if ($id_kartu) {
            $this->db->where('catatan_wallet.id_kartu', $id_kartu);
        }
        if ($arah !== '') {
            $this->db->where('catatan_wallet.arah', $arah);
        }
        if ($batas !== NULL) {
            $this->db->limit($batas);
        }

        return $this->db->get()->result();
    }

    public function insert_data($data)
    {
        if ($this->db->insert('catatan_wallet', $data)) {
            return TRUE;
        }

        // Kirim ulang form yang sama hanya boleh menghasilkan satu catatan.
        return $this->db->where($data)->count_all_results('catatan_wallet') === 1;
    }
}
