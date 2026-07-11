<?php 
defined('BASEPATH') OR exit ("no direct script allowed"); 

class MyModel extends CI_Model{

    public function sum(){

    $a=10;
    $b=20;

    return $a+$b;

    }

}