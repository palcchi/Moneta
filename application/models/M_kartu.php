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

    public function galeri_tersedia()
    {
        return $this->db->table_exists('stiker_galeri_wallet');
    }

    private function query_galeri($id)
    {
        return $this->db->from('stiker_galeri_wallet')
            ->join('kartu_wallet', 'kartu_wallet.id_kartu = stiker_galeri_wallet.id_kartu')
            ->where(array('kartu_wallet.id_kartu' => $id, 'pemilik' => pemilik_wallet()));
    }

    public function galeri_stiker($id)
    {
        if (!$this->galeri_tersedia()) {
            return array();
        }
        return $this->query_galeri($id)->select('id_stiker, pengaturan')
            ->order_by('lapisan', 'ASC')->get()->result();
    }

    public function gambar_stiker($id, $kode)
    {
        if (!$this->galeri_tersedia()) {
            return NULL;
        }
        return $this->query_galeri($id)->select('gambar')->where('id_stiker', $kode)->get()->row();
    }

    private function simpan_galeri($id, $galeri)
    {
        $lama = array_column($this->galeri_stiker($id), 'id_stiker');
        if ($hapus = array_diff($lama, array_keys($galeri))) {
            $this->db->where('id_kartu', $id)->where_in('id_stiker', $hapus)->delete('stiker_galeri_wallet');
        }
        $lapisan = 0;
        foreach ($galeri as $kode => $stiker) {
            $data = array('lapisan' => $lapisan++, 'pengaturan' => $stiker['pengaturan']);
            if (is_string($stiker['gambar'])) {
                $this->db->insert('stiker_galeri_wallet', array_merge($data, array(
                    'id_kartu' => $id, 'id_stiker' => $kode, 'gambar' => $stiker['gambar']
                )));
            } elseif (in_array($kode, $lama, TRUE)) {
                $this->db->where(array('id_kartu' => $id, 'id_stiker' => $kode))->update('stiker_galeri_wallet', $data);
            } else {
                return FALSE;
            }
        }
        return TRUE;
    }

    public function simpan_personalisasi($id, $data, $foto, $hapus, $galeri = NULL)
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
        if (!$id || (is_array($galeri) && !$this->simpan_galeri($id, $galeri)) || !$this->db->trans_status()) {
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
