<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function insert($data){
        return $this->db->insert('users', $data);
    }

    public function getByEmail($email){
        return $this->db->get_where('users', ['email'=>$email])->row();
    }

     public function getAll(){
        return $this->db->get('users')->result();
    }

    public function getById($id){
        return $this->db->get_where('users',['id'=>$id])->row();
    }

    public function update($id, $data){
        $this->db->where('id',$id);
        return $this->db->update('users', $data);
    }

    public function delete($id){
        $this->db->where('id',$id);
        return $this->db->delete('users');
    }

    public function countAll(){
        return $this->db->count_all('users');
    }

}
