<?php
class Retensi_model extends CI_Model
{
public function get_retensi_letters()
{
    return $this->db->get_where('surat_masuk', ['disposisi' => 'retensi'])->result_array();
}

public function delete_selected_letters($ids)
{
    $this->db->where_in('id', $ids);
    return $this->db->delete('surat_masuk');
}


}
?>