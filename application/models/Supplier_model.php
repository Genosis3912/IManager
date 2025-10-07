<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_model extends CI_Model {

    public function getAll(){
        return $this->db->get('suppliers')->result();
    }

    public function insert($data){
        return $this->db->insert('suppliers', $data);
    }

    public function getById($id){
        return $this->db->get_where('suppliers', ['id'=>$id])->row();
    }

    public function update($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('suppliers', $data);
    }

    public function delete($id){
        $this->db->where('id', $id);
        return $this->db->delete('suppliers');
    }
    public function getSuppliersCount() {
        return $this->db->count_all('suppliers');
    }
}
