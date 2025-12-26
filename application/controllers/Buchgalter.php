<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class Buchgalter extends CI_Controller
{
	public function index()
	{
		$this->load->model('Contracts');
		$result['сontracts']=$this->Contracts->get_contracts();
		$this->load->view('temp/head');
		$this->load->view('temp/navbar_buchgalter');
		$this->load->view('buch_panel', $result);
		$this->load->view('temp/footer');
	}
}
