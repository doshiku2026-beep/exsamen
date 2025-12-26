<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class Admin extends CI_Controller
{
	public function index()
	{
		$this->load->model('Users');
		$result['guests']=$this->Users->get_guests();
		$this->load->view('temp/head');
		$this->load->view('temp/navbar_admin');
		$this->load->view('admin_panel', $result);
		$this->load->view('temp/footer');
	}
}
