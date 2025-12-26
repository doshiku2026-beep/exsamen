<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class Main extends CI_Controller
{
	public function index()
	{
		$RoleID = $this->session->userdata('RoleID');
		$this->load->view('temp/head');
		if ($RoleID == 1 ) {
			$this->load->view('temp/navbar_user');
		} else if ($RoleID == 3) {
			$this->load->view('temp/navbar_admin');
		}else if ($RoleID == 2) {
			$this->load->view('temp/navbar_buchgalter');
		}else {
			$this->load->view('temp/navbar');
		}
		$this->load->view('index');
		$this->load->view('temp/footer');
	}

	public function reg_page()
	{
		$this->load->view('temp/head');
		$this->load->view('temp/navbar');
		$this->load->view('reg_page');
		$this->load->view('temp/footer');
	}
	public function reg()
	{
		if(!empty($_POST)){
			$this->load->model('Users');
			$res=$this->Users->add_user($_POST);
			if($res){
				$this->session->set_userdata($res);
				redirect('main/index');
			}
		}
	}
	public function auth_page()
	{
		$this->load->view('temp/head');
		$this->load->view('temp/navbar');
		$this->load->view('auth_page');
		$this->load->view('temp/footer');
	}

	public function auth()
	{
		if(!empty($_POST)){
			$this->load->model('Users');
			$res=$this->Users->select_user($_POST);
			
			if($res){
				$this->session->set_userdata($res);
				$RoleID = $this->session->userdata('RoleID');
				if ($RoleID == 1 ) {
					redirect('Users/person_cabinet');
				} else if ($RoleID == 3) {
					redirect('admin/index');
				}else if ($RoleID == 2) {
					redirect('Buchgalter/index');
				}
			}else{
				echo "Неправильный номер паспорта либо номер телефона";
			}
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('main/index');
	}

}
