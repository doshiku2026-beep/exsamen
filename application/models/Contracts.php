<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class  Contracts extends CI_Model
{

    public function select($UserID)
	{
		$sql = "SELECT * FROM Rooms, Contracts where UserID = $UserID AND Rooms.RoomID = Contracts.RoomID  ";
        $result = $this->db->query($sql);
        return $result->result_array();
	}

    public function add($result){
        $sql = "INSERT INTO `Contracts`( `UserID`, `RoomID`, `StartDate`, `EndDate`, `TotalAmount`) VALUES (?, ?, ?, ?, ?)";
        $result = $this->db->query($sql, array($result['UserID'], $result['RoomID'], $result['StartDate'], $result['EndDate'], $result['TotalAmount'], ));
        return $result;
    }

    public function get_contracts()
	{
		$sql = "SELECT * FROM Rooms, Contracts, Users WHERE Rooms.RoomID = Contracts.RoomID AND Users.UserID = Contracts.UserID ";
        $result = $this->db->query($sql);
        return $result->result_array();
	}
}
?>
