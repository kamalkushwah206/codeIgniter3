<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends CI_Controller {

    public function index() {
        $this->load->model('UserModel');
        $data['users'] = $this->UserModel->get_all_users();
        $this->load->view('user_list', $data);
    }

}