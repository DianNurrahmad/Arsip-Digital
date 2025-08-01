<?php
class SuratKeluar_model extends CI_Model {

    private $table = 'surat_keluar';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_sk' => $id])->row();
    }

    public function update($id, $data) {
        $this->db->where('id_sk', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id_sk', $id);
        return $this->db->delete($this->table);
    }
    
}
