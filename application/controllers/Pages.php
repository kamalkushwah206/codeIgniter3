<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends CI_Controller {

	public function index()
	{
		$data['title'] = "Home Page";
		$data['heading'] = "Welcome to CodeIgniter!";
		$data['content'] = "This is our homepage.";
		$this->load->view('hello_view', $data);
	}

	// URL parameter को रिसीव करने वाला फंक्शन
	// अगर URL में कोई नाम नहीं दिया गया, तो डिफ़ॉल्ट रूप से 'Guest' रहेगा
	public function hello($name = 'Guest')
	{
		$data['title'] = "Greeting Page";
		$data['heading'] = "Hello, " . ucfirst($name) . "!";
		$data['content'] = "आप सफलतापूर्वक URL पैरामीटर पास करना सीख गए हैं।";

		// 'hello_view' को लोड करें और डेटा पास करें
		$this->load->view('hello_view', $data);
	}
}
