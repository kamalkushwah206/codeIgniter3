<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserModel extends CI_Model {

    public function get_all_users() {

        $query = $this->db->get('user'); // 'user' = table name
        return $query->result(); // returns array of objects
    }

    public function insert_user($data) {
        return $this->db->insert('user', $data);
    }


       
    public function get_user_by_id($id) {
    $query = $this->db->get_where('user', ['id' => $id]);
    return $query->row();

    }

    public function update_user($id, $data) {
    $this->db->where('id', $id);
    return $this->db->update('user', $data);

    }

    public function delete_user($id) {
    $this->db->where('id', $id);
    return $this->db->delete('user');

    }


}