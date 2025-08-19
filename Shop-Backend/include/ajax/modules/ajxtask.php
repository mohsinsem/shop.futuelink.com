<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if($purpose == 'add')
{
	$mySelf = isset($_POST['mySelf']) ? check_input($_POST['mySelf'], $objDBCD14->dbh) : 0;
	$userType = isset($_POST['userType']) ? check_input($_POST['userType'], $objDBCD14->dbh) : 0;
	$users = isset($_POST['users']) ? check_input($_POST['users'], $objDBCD14->dbh) : '';
	$message = isset($_POST['msg']) ? check_input($_POST['msg'], $objDBCD14->dbh) : '';
	$categoryId = isset($_POST['categoryId']) ? check_input($_POST['categoryId'], $objDBCD14->dbh) : 0;
	$lock = isset($_POST['lock']) ? check_input($_POST['lock'], $objDBCD14->dbh) : 0;
	if($mySelf == '0')
	{
		$userType = 0;
		$users = '';
	}
	$dtTm = setDtTmWRTYourCountry($objDBCD14);  
	$objDBCD14->execute("INSERT INTO tbl_gf_tasks (MySelf, UserType, Users, Message, CategoryId, ReplyLock, DtTm, AdminId) VALUES 
					('$mySelf', '$userType', '$users', '$message', '$categoryId', '$lock', '$dtTm', '".$_SESSION['PMNT_WB_BckId']."')");
	$msg =  'Task has been added successfully!';

/*
	if($id != '0')
	{

		$pwd = generatePassword(10, 3);
		$encPwd = encryptThe_String($pwd);
		$objDBCD14->execute("UPDATE tbl_gf_users SET UserPassword = '$encPwd', DisableUser = 0, LoginAttempts = 0 WHERE UserId = '$id'");
		$objDBCD14->execute("DELETE FROM tbl_gf_blocked_ips WHERE UserId = '$id'");
		$arr = getEmailDetails($objDBCD14);
		$result = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, UserEmail FROM tbl_gf_users WHERE UserId = '$id'");
		if (isset($result->UserEmail) && $result->UserEmail != '')
		{
			$emailMsg = 'Your '.$arr[2].' account password is <b>'.$pwd.'</b>';
			sendGeneralEmail($result->UserEmail, $arr[0], $arr[1], stripslashes($result->FirstName).' '.stripslashes($result->LastName), 'Your '.$arr[2].' Password Information', 
			$emailMsg, '', $objDBCD14);
		}
	}
*/
}	
$objDBCD14->close();
echo $msg;
?>