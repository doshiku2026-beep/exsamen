<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class  Rooms extends CI_Model
{

    public function selects()
	{
		$sql = "SELECT * FROM Rooms";
        $result = $this->db->query($sql);
        return $result->result_array();
	}
    public function select($GuestID)
	{
		$sql = "SELECT * FROM Rooms, Contracts WHERE Contracts.GuestID = $GuestID AND Contracts.RoomID = Rooms.RoomID";
        $result = $this->db->query($sql);
        return $result->result_array();
	}

    public function select_room($roomID)
	{
		$sql = "SELECT * FROM Rooms WHERE Rooms.RoomID =  $roomID ";
        $result = $this->db->query($sql);
        return $result->result_array();
	}
}
?>
