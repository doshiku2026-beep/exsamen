<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class Users extends CI_Controller
{
	public function person_cabinet()
	{
		$UserID = $this->session->userdata('UserID');
		$this->load->model('Contracts');
		$result['contracts'] = $this->Contracts->select($UserID);

		$this->load->view('temp/head');
		$this->load->view('temp/navbar_user');
		$this->load->view('personCcabinet', $result);
		$this->load->view('temp/footer');
	}
	public function rooms()
	{
		$this->load->model('Rooms');
		$result['rooms'] = $this->Rooms->selects();
		$this->load->view('temp/head');
		$this->load->view('temp/navbar_user');
		$this->load->view('rooms', $result);
		$this->load->view('temp/footer');
	}

	public function buypage($room_id)
	{
		$data['room_id'] = $room_id;
		$this->load->view('temp/head');
		$this->load->view('temp/navbar_user');
		$this->load->view('buypage', $data);
		$this->load->view('temp/footer');
	}

	public function buyRoom()
	{
		if (!empty($_POST)) {
			$RoomID = $_POST['RoomID'];

			$this->load->model('Rooms');
			$DailyRate = $this->Rooms->select_room($RoomID )[0]['DailyRate'];
			
			$StartDate = $_POST['StartDate'];
			$EndDate = $_POST['EndDate'];
			$data1 = new DateTime($StartDate);
			$data2 = new DateTime($EndDate);
			$interval = $data1->diff($data2)->format('%d');
			$TotalAmount = $interval * $DailyRate;
			$result = array(
				'RoomID' => $RoomID,
				'UserID' => $this->session->userdata('UserID'),
				'StartDate' => $StartDate,
				'EndDate' => $EndDate,
				'TotalAmount' => $TotalAmount ,
			);
			$this->load->model('Contracts');
			$this->Contracts->add($result);
			redirect('Users/person_cabinet');
		}

	}
}
