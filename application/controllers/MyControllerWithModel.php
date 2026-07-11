<?php 
defined('BASEPATH') OR exit ("no direct script allowed"); 

class MyControllerWithModel extends CI_Controller{

    public function index(){
       
       $this->load->model('MyModel');
      
       $data['sum'] = $this->MyModel->sum();

        $this->load->view('mypage_with_model',$data);
        
    }     

}