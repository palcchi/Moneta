<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kartu extends CI_Model
{
    public function tampil_data($aktif = TRUE, $cari = '', $jenis = '')
    {
        $this->query_kartu();
        $this->db->where('pemilik', pemilik_wallet());
        if ($aktif) {
            $this->db->where('arsip', 0);
        }

        if ($cari !== '') {
            $this->db->group_start()->like('nama_kartu', $cari)->or_like('penerbit', $cari)->group_end();
        }
        if ($jenis !== '') {
            $this->db->where('jenis', $jenis);
        }
        $this->db->order_by('arsip', 'ASC');
        if ($this->db->field_exists('pin', 'kartu_wallet')) {
            $this->db->order_by('pin', 'DESC');
        }
        return $this->db->order_by('kartu_wallet.id_kartu', 'DESC')->get()->result();
    }

    public function ambil_data($id)
    {
        $this->query_kartu();
        return $this->db->where(array('kartu_wallet.id_kartu' => $id, 'pemilik' => pemilik_wallet()))->get()->row();
    }

    private function query_kartu()
    {
        $this->db->select('kartu_wallet.*, foto_kartu_wallet.revisi AS foto_revisi')
            ->from('kartu_wallet')
            ->join('foto_kartu_wallet', 'foto_kartu_wallet.id_kartu = kartu_wallet.id_kartu', 'left');
    }

    public function foto($id, $revisi)
    {
        return $this->db->select('gambar')->from('foto_kartu_wallet')
            ->join('kartu_wallet', 'kartu_wallet.id_kartu = foto_kartu_wallet.id_kartu')
            ->where(array('kartu_wallet.id_kartu' => $id, 'pemilik' => pemilik_wallet(), 'revisi' => $revisi))
            ->get()->row();
    }

    public function simpan_personalisasi($id, $data, $foto, $hapus, $id_dompet = 0)
    {
        $this->db->trans_begin();
        if ($id) {
            $dikunci = $this->db->query(
                'SELECT id_kartu FROM kartu_wallet WHERE id_kartu = ? AND pemilik = ? FOR UPDATE',
                array($id, pemilik_wallet())
            );
            if (!$dikunci || !$dikunci->row()) {
                $this->db->trans_rollback();
                return FALSE;
            }
            $this->update_data($id, $data);
        } elseif ($this->insert_data($data)) {
            $id = $this->db->insert_id();
        }
        if ($id && is_string($foto)) {
            $this->db->replace('foto_kartu_wallet', array(
                'id_kartu' => $id, 'revisi' => bin2hex(random_bytes(8)), 'gambar' => $foto
            ));
        } elseif ($id && $hapus) {
            $this->db->delete('foto_kartu_wallet', array('id_kartu' => $id));
        }
        if ($id && $id_dompet) {
            $dompet = $this->db->query('SELECT id_dompet FROM dompet_keuangan WHERE id_dompet = ? AND pemilik = ? FOR UPDATE',
                array($id_dompet, pemilik_wallet()));
            if (!$dompet || !$dompet->row()) {
                $this->db->trans_rollback();
                return FALSE;
            }
            $this->db->insert('kartu_dompet', array('id_kartu' => $id, 'id_dompet' => $id_dompet));
        }
        if (!$id || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            return FALSE;
        }
        return $this->db->trans_commit();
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
