<?php
class Dokumentasi_model extends CI_Model {

    private $table = 'dokumentasi';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_dk' => $id])->row();
    }

    public function update($id, $data) {
        $this->db->where('id_dk', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id_dk', $id);
        return $this->db->delete($this->table);
    }
    
}
