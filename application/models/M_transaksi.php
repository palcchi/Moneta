<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaksi extends CI_Model
{
    public function tampil_data($id_kartu = NULL, $jenis = '', $batas = NULL)
    {
        $this->db->select('transaksi.*, kartu.nama_kartu')
            ->from('transaksi')
            ->join('kartu', 'kartu.id_kartu = transaksi.id_kartu')
            ->order_by('transaksi.id_transaksi', 'DESC');

        if ($id_kartu) {
            $this->db->where('transaksi.id_kartu', $id_kartu);
        }

        if ($jenis !== '') {
            $this->db->where('transaksi.jenis', $jenis);
        }

        if ($batas) {
            $this->db->limit($batas);
        }

        return $this->db->get()->result();
    }

    public function insert_data($data, $acara = NULL)
    {
        $this->db->trans_begin();
        $query = $this->db->query(
            'SELECT status FROM kartu WHERE id_kartu = ? FOR UPDATE',
            array($data['id_kartu'])
        );
        $kartu = $query ? $query->row() : NULL;
        if (!$kartu) {
            return $this->gagal('Kartu tidak ditemukan.');
        }

        $query = $this->db->get_where('transaksi', array('referensi' => $data['referensi']));
        if (!$query) {
            return $this->gagal('Transaksi gagal disimpan. Coba lagi.');
        }

        $tersimpan = $query->row();
        if ($tersimpan) {
            $tiket = $this->db->get_where('tiket', array('id_transaksi' => $tersimpan->id_transaksi))->row();
            $sama = (int) $tersimpan->id_kartu === (int) $data['id_kartu']
                && $tersimpan->jenis === $data['jenis']
                && (int) $tersimpan->nominal === (int) $data['nominal']
                && $tersimpan->keterangan === $data['keterangan']
                && (int) ($tiket->id_acara ?? 0) === (int) ($acara->id_acara ?? 0);
            $this->db->trans_rollback();

            return $sama
                ? array('id_tiket' => $tiket->id_tiket ?? NULL)
                : array('error' => 'Form ini sudah dipakai. Buka form baru untuk transaksi lain.');
        }

        if ($kartu->status !== 'aktif') {
            return $this->gagal('Pilih kartu yang masih aktif.');
        }

        $this->load->model('m_kartu');
        $saldo = (int) $this->m_kartu->ambil_data($data['id_kartu'])->saldo;
        if ($data['jenis'] === 'bayar' && $saldo < $data['nominal']) {
            return $this->gagal('Saldo tidak cukup.');
        }

        $data['dibuat_pada'] = date('Y-m-d H:i:s');
        if (!$this->db->insert('transaksi', $data)) {
            return $this->gagal('Transaksi gagal disimpan. Coba lagi.');
        }

        $id_tiket = NULL;
        if ($acara) {
            $data_tiket = array(
                'id_acara' => $acara->id_acara,
                'id_transaksi' => $this->db->insert_id(),
                'kode' => 'MNT-' . strtoupper(bin2hex(random_bytes(8)))
            );

            if (!$this->db->insert('tiket', $data_tiket)) {
                return $this->gagal('Tiket gagal dibuat. Saldo belum dipotong.');
            }

            $id_tiket = $this->db->insert_id();
        }

        if ($this->db->trans_status() === FALSE || !$this->db->trans_commit()) {
            return $this->gagal('Transaksi gagal disimpan. Coba lagi.');
        }

        return array('id_tiket' => $id_tiket);
    }

    private function gagal($pesan)
    {
        $this->db->trans_rollback();
        return array('error' => $pesan);
    }
}
