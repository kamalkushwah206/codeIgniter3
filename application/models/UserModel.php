<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserModel extends CI_Model {

    public function get_all_users() {
        $query = $this->db->get('user'); // 'user' = table name
        return $query->result(); // returns array of objects
    }

}