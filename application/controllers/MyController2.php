<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MyController2 extends CI_Controller {

    public function index() {
        echo "MyController is working!";
    }

    public function greet($name ='') {
        $data['name'] = $name;   // pack it into $data array
        $this->load->view('greet_view', $data);
    }

}