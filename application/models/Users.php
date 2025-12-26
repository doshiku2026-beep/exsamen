<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class  Users extends CI_Model
{

	public function add_user($array)
	{
		$sql = "INSERT INTO `Users`( `LastName`, `FirstName`, `MiddleName`, `PassportNumber`, `PassportIssuedBy`, `PassportIssueDate`, `BirthDate`, `Gender`, `Citizenship`, `PhoneNumber`)
		 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $result = $this->db->query($sql, array($array['LastName'], $array['FirstName'], $array['MiddleName'], $array['PassportIssuedBy'],
	$array['PassportIssueDate'], $array['BirthDate'],  $array['Gender'], $array['Citizenship'], $array['PhoneNumber'], $array['Email']));
        return $result;
	}

    public function select_user($array)
	{
		$sql = "SELECT * FROM `Users` WHERE PassportNumber= ? AND PhoneNumber=? ";
        $result = $this->db->query($sql, array($array['PassportNumber'],$array['PhoneNumber']));
        return $result->row_array();
	}
public function get_guests()
	{
		$sql = "SELECT * FROM Users, Roles WHERE  Roles.RoleID = Users.RoleID AND Roles.RoleName = 'Гость'";
        $result = $this->db->query($sql);
        return $result->result_array();
	}
	
}
?>
