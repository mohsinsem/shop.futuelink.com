<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];
@set_time_limit(0);
if($purpose == 'rstPwds')
{
	$i = isset($_REQUEST['i']) ? $_REQUEST['i'] : 0;
	$strTbl = 'tbl_gf_users';
	$strDCol = 'DisableUser';
	$strECol = 'UserEmail';
	$strIdCol = 'UserId';
	$strPCol = 'UserPassword';
	if($i == '1')
	{
		$strTbl = 'tbl_gf_suppliers';
		$strDCol = 'DisableSupplier';
		$strECol = 'SupplierEmail';
		$strIdCol = 'SupplierId';
		$strPCol = 'SupplierPassword';
	}
	$arr = getEmailDetails($objDBCD14);
	$rsUsers = $objDBCD14->query("SELECT $strIdCol, FirstName, LastName, $strECol FROM $strTbl WHERE $strDCol = 0");
	$strQry = '';
	while($row = $objDBCD14->fetchNextObject($rsUsers))
	{
		if($strQry != '')
			$strQry .= ',';

		$pwd = generatePassword(10, 3);
		$encPwd = bFEncrypt($pwd);
		$objDBCD14->execute("UPDATE $strTbl SET $strPCol = '$encPwd' WHERE $strIdCol = '".$row->UserId."'");


		$emailMsg = '<p>Dear '.stripslashes($row->FirstName).' '.stripslashes($row->LastName).',</p>
		<p>Your '.$arr[2].' account password is <b>'.$pwd.'</b></p>
		<p>If you have any questions, please feel free to contact us at <a href="mailto:'.$arr[4].'">'.$arr[4].'</a></p>
		<p>Thank you!</p>
		<p>'.$arr[2].'</p>';
//		sendMail($objDBCD14, $row->$strECol, $arr[0], $arr[1], 'Your '.$arr[2].' Password Information', $emailMsg);
		sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Customer', 'Your '.$arr[2].' Password Information', $emailMsg, '', $objDBCD14);
		$strQry .= "('".check_input($subject, $objDBCD14->dbh)."', '".check_input($emailMsg, $objDBCD14->dbh)."','".$row->$strECol."')";
	}
	if($strQry != '')
	{
		$objDBCD14->execute("INSERT INTO tbl_gf_newsletter_to_send (Title, Newsletter, Email) VALUES $strQry");
	}
	$msg =  $BE_GNRL_11;
}	
if($purpose == 'rstPins')
{
	$arr = getEmailDetails($objDBCD14);
	$rsUsers = $objDBCD14->query("SELECT UserId, FirstName, LastName, UserEmail FROM tbl_gf_users WHERE DisableUser = 0");
	while($row = $objDBCD14->fetchNextObject($rsUsers))
	{
		$pin = generatePin(4);
		$encPin = encryptThe_String($pin);
		$objDBCD14->execute("UPDATE tbl_gf_users SET PinCode = '$encPin' WHERE UserId = '".$row->UserId."'");

		if (isset($row->UserEmail) && $row->UserEmail != '')
		{
			$emailMsg = '<p>Your '.$arr[2].' account pin code is <b>'.$pin.'</b></p>';
			sendGeneralEmail($row->UserEmail, $arr[0], $arr[1], stripslashes($row->FirstName).' '.stripslashes($row->LastName), 'Your '.$arr[2].' Pin Code Information', 
			$emailMsg, '', $objDBCD14);
		}
	}
	$msg =  $BE_GNRL_11;
}	
if($purpose == 'rstPrics')
{
	$i = isset($_POST['i']) ? check_input($_POST['i'], $objDBCD14->dbh) : 0;
	$qry = '';
	if($i == '0')
		$qry = "DELETE FROM tbl_gf_users_packages_prices WHERE PackageId IN (SELECT PackageId FROM tbl_gf_packages WHERE sl3lbf = '0')";
	else if($i == '1')
		$qry = "DELETE FROM tbl_gf_users_packages_prices WHERE PackageId IN (SELECT PackageId FROM tbl_gf_packages WHERE sl3lbf = '1')";
	else if($i == '2')
		$qry = "DELETE FROM tbl_gf_users_packages_prices";
	if($qry != '')
	{
		$objDBCD14->execute($qry);
		$msg =  $BE_GNRL_11;
	}
	else 
		$msg =  'Empty Query string!';
}	
$objDBCD14->close();
echo $msg;
?>