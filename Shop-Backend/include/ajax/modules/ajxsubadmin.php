<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];

if($purpose == 'save')
{
	$msg = $pwd = '';
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$phone = check_input($_POST['phone'], $objDBCD14->dbh);
	$email = check_input($_POST['email'], $objDBCD14->dbh);
	$fName = check_input($_POST['fName'], $objDBCD14->dbh);
	$lName = check_input($_POST['lName'], $objDBCD14->dbh);
	$roleId = check_input($_POST['roleId'], $objDBCD14->dbh);
	$chkGAuth = check_input($_POST['chkGAuth'], $objDBCD14->dbh);
	$gAuthSecret = check_input($_POST['gAuthSecret'], $objDBCD14->dbh);
	if($_POST['pass'] != '')
		$pwd = bFEncrypt(check_input($_POST['pass'], $objDBCD14->dbh));
	$disableVal = check_input($_POST['chkBxVal'], $objDBCD14->dbh);
	$query = "SELECT Count(AdminId) AS TotalRecs FROM tbl_gf_admin WHERE AdminUserName = '$email'";
	if($id > 0)
		$query .= " AND AdminId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if ($row->TotalRecs > 0)
	{
		$msg = "AdminUserName '<b>".$email."</b>' $BE_GNRL_10~0"; 
	}
	else
	{
		if($gAuthSecret != '')
			$gAuthSecret = encryptThe_String($gAuthSecret, '800g73@uTH', 10);
		if($id == 0)
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_admin (FirstName, LastName, AdminUserName, AdminUserPassword, RoleId, Phone, DisableAdmin, GoogleAuth, GAuthSecret) VALUES 
			('$fName', '$lName', '$email', '$pwd', '$roleId', '$phone', '$disableVal', '$chkGAuth', '$gAuthSecret')");
			$msg =  "Operation has been completed successfully!~1";
		}
		else
		{
			$qry = '';
			if($pwd != '')
				$qry = ", AdminUserPassword = '$pwd'";
			$objDBCD14->execute("UPDATE tbl_gf_admin SET FirstName = '$fName', LastName = '$lName', Phone = '$phone'".$qry.", AdminUserName = '$email', 
			DisableAdmin = $disableVal, RoleId = '$roleId', GoogleAuth = '$chkGAuth', GAuthSecret = '$gAuthSecret' WHERE AdminId = '$id'");
			$msg =  "Operation has been completed successfully!~0";
		}
	}
}	
$objDBCD14->close();
echo $msg;
?>