<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends CI_Controller {


       public function form() {
        $this->load->view('form');
    }
    

    public function submit() {
        $this->load->model('UserModel', 'user_model');

        $data = array(
            'name'   => $this->input->post('name'),
            'number' => $this->input->post('number'),
            'city'   => $this->input->post('city')
        );

        $this->user_model->insert_user($data);

        redirect('usercontroller'); // send them back to the user list
    }

    public function index() {

        $this->load->model('UserModel');

        $data['users'] = $this->UserModel->get_all_users();
        $this->load->view('user_list', $data);
    }

    public function edit($id) {
        $this->load->model('UserModel');
        $data['user'] = $this->UserModel->get_user_by_id($id);
        $this->load->view('user_edit', $data);
    }

    public function update($id) {
        $this->load->model('UserModel');

        $data = array(
            'name'   => $this->input->post('name'),
            'number' => $this->input->post('number'),
            'city'   => $this->input->post('city')
        );

        $this->UserModel->update_user($id, $data);
        redirect('usercontroller');
    }

    public function delete($id) {
        $this->load->model('UserModel');
        $this->UserModel->delete_user($id);
        redirect('usercontroller');
    }

}