<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kartu extends CI_Model
{
    private function data_kartu()
    {
        return $this->db->select('kartu.*, COALESCE(saldo.total, 0) AS saldo', FALSE)
            ->from('kartu')
            ->join(
                "(SELECT id_kartu, SUM(CASE WHEN jenis = 'topup' THEN nominal
                    ELSE -CAST(nominal AS SIGNED) END) AS total FROM transaksi GROUP BY id_kartu) saldo",
                'saldo.id_kartu = kartu.id_kartu',
                'left',
                FALSE
            );
    }

    public function tampil_data($hanya_aktif = FALSE)
    {
        $query = $this->data_kartu();
        if ($hanya_aktif) {
            $query->where('kartu.status', 'aktif');
        }

        return $query->order_by('kartu.id_kartu', 'DESC')->get()->result();
    }

    public function ambil_data($id)
    {
        return $this->data_kartu()->where('kartu.id_kartu', $id)->get()->row();
    }

    public function insert_data($data)
    {
        $data['dibuat_pada'] = date('Y-m-d H:i:s');
        return $this->db->insert('kartu', $data);
    }

    public function update_data($id, $data)
    {
        return $this->db->where('id_kartu', $id)->update('kartu', $data);
    }

    public function arsipkan($id)
    {
        $this->db->trans_begin();
        $query = $this->db->query('SELECT status FROM kartu WHERE id_kartu = ? FOR UPDATE', array($id));
        $kartu = $query ? $query->row() : NULL;
        if (!$kartu || $kartu->status !== 'aktif' || (int) $this->ambil_data($id)->saldo !== 0) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->update_data($id, array('status' => 'arsip'));
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        return $this->db->trans_commit();
    }
}
