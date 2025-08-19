<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'save')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$dept = check_input($_POST['dept'], $objDBCD14->dbh);
	$email = check_input($_POST['email'], $objDBCD14->dbh);
	$desc = check_input($_POST['desc'], $objDBCD14->dbh);
	$disableVal = check_input($_POST['disableVal'], $objDBCD14->dbh);
	$msg = '';
	$query = "SELECT DeptId FROM tbl_gf_tckt_dept WHERE DeptName = '$dept' AND DisableDept = '$disableVal'";
	if($id > 0)
		$query .= " AND DeptId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->DeptId) && $row->DeptId != '')
		$msg = "'$dept' $BE_GNRL_10~0"; 
	else
	{
		if($id == 0)
		{
			$query = "INSERT INTO tbl_gf_tckt_dept (DeptName, DeptEmail, DeptDescription, DisableDept) VALUES ('$dept', '$email', '$desc', '$disableVal')";
			$msg =  $BE_GNRL_11."~1";
		}			
		else
		{
			$query = "UPDATE tbl_gf_tckt_dept SET DeptName = '$dept', DisableDept = '$disableVal', DeptEmail = '$email', DeptDescription = '$desc' WHERE DeptId = '$id'";
			$msg = $BE_GNRL_11."~0";
		}
		$objDBCD14->execute($query);
	}
	$objDBCD14->close();
	echo $msg;
}
?>