<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dompet extends CI_Model
{
    public function semua()
    {
        return $this->db->query(
            "SELECT d.*, COALESCE(s.saldo, 0) AS saldo
            FROM dompet_keuangan d LEFT JOIN (
                SELECT e.id_dompet, SUM(CASE WHEN e.jenis IN ('keluar','pindah_keluar') THEN -e.nominal ELSE e.nominal END) saldo
                FROM entri_dompet e INNER JOIN dompet_keuangan sumber ON sumber.id_dompet = e.id_dompet
                WHERE sumber.pemilik = ? GROUP BY e.id_dompet
            ) s ON s.id_dompet = d.id_dompet
            WHERE d.pemilik = ? ORDER BY d.id_dompet DESC",
            array(pemilik_wallet(), pemilik_wallet())
        )->result();
    }

    public function ambil($id)
    {
        foreach ($this->semua() as $dompet) {
            if ((int) $dompet->id_dompet === (int) $id) {
                return $dompet;
            }
        }
        return NULL;
    }

    public function riwayat($id = NULL, $batas = 30, $cari = '', $jenis = '')
    {
        $this->db->select('e.*, d.nama AS nama_dompet')->from('entri_dompet e')
            ->join('dompet_keuangan d', 'd.id_dompet = e.id_dompet')
            ->where('d.pemilik', pemilik_wallet());
        if ($id !== NULL) {
            $this->db->where('e.id_dompet', $id);
        } else {
            $this->db->where_not_in('e.jenis', array('awal', 'pindah_masuk'));
        }
        if ($cari !== '') {
            $this->db->group_start()->like('e.catatan', $cari)->or_like('e.kategori', $cari)
                ->or_like('d.nama', $cari)->group_end();
        }
        if ($jenis !== '') {
            $this->db->where('e.jenis', $jenis);
        }
        return $this->db->order_by('e.tanggal', 'DESC')->order_by('e.id_entri', 'DESC')
            ->limit($batas)->get()->result();
    }

    public function bulan($awal, $akhir)
    {
        $daftar = $this->db->select('e.jenis, SUM(e.nominal) AS total')->from('entri_dompet e')
            ->join('dompet_keuangan d', 'd.id_dompet = e.id_dompet')
            ->where('d.pemilik', pemilik_wallet())->where('e.tanggal >=', $awal)->where('e.tanggal <', $akhir)
            ->where_in('e.jenis', array('masuk', 'keluar'))->group_by('e.jenis')->get()->result();
        return array_column($daftar, 'total', 'jenis') + array('masuk' => 0, 'keluar' => 0);
    }

    public function buat($nama, $jenis, $saldo, $referensi, $tanggal)
    {
        $pemilik = pemilik_wallet();
        $this->db->trans_begin();
        // A unique key serializes repeated submissions of the same form.
        $this->db->query('INSERT INTO dompet_keuangan (pemilik, nama, jenis, referensi)
            VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE id_dompet = id_dompet',
            array($pemilik, $nama, $jenis, $referensi));
        $query = $this->db->get_where('dompet_keuangan', array('referensi' => $referensi, 'pemilik' => $pemilik));
        $dompet = $query ? $query->row() : NULL;
        if (!$dompet || $dompet->nama !== $nama || $dompet->jenis !== $jenis
            || !$this->entri_cocok((int) $dompet->id_dompet, 'awal', $saldo, '', '', $tanggal, $referensi)
            || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            return NULL;
        }
        return $this->db->trans_commit() ? (int) $dompet->id_dompet : NULL;
    }

    public function catat($id, $jenis, $nominal, $kategori, $catatan, $tanggal, $referensi, $tujuan = 0)
    {
        $this->db->trans_begin();
        // Lock current ownership through the insert, including a simultaneous guest migration.
        $ids = $tujuan ? array($id, $tujuan) : array($id);
        $query = $this->db->query('SELECT id_dompet FROM dompet_keuangan
            WHERE pemilik = ? AND id_dompet IN ? ORDER BY id_dompet FOR UPDATE',
            array(pemilik_wallet(), $ids));
        $berhasil = $query && $query->num_rows() === count($ids)
            && $this->entri_cocok($id, $jenis, $nominal, $kategori, $catatan, $tanggal, $referensi)
            && (!$tujuan || $this->entri_cocok($tujuan, 'pindah_masuk', $nominal, '', $catatan, $tanggal, substr(hash('sha256', 'tujuan:'.$referensi), 0, 32)));
        if (!$berhasil || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            return FALSE;
        }
        return $this->db->trans_commit();
    }

    private function entri_cocok($id, $jenis, $nominal, $kategori, $catatan, $tanggal, $referensi)
    {
        $data = array('id_dompet' => $id, 'jenis' => $jenis, 'nominal' => $nominal, 'kategori' => $kategori,
            'catatan' => $catatan, 'tanggal' => $tanggal, 'referensi' => $referensi);
        if (!$this->db->query('INSERT INTO entri_dompet (id_dompet, jenis, nominal, kategori, catatan, tanggal, referensi)
            VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id_entri = id_entri', array_values($data))) {
            return FALSE;
        }
        $query = $this->db->get_where('entri_dompet', $data);
        return $query && $query->num_rows() === 1;
    }
}
