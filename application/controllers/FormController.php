<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class FormController extends CI_Controller {

    public function index() {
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

}