<?php 
defined('BASEPATH') OR exit ("no direct script allowed"); 

class MyController extends CI_Controller{

    public function index($url){
       
        $var['name'] = $url ;

        $this->load->view('mypage',$var);

    }

     

}