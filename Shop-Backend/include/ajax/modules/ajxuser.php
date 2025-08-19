<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];

if($purpose == 'updStatus')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$uStatus = check_input($_POST['uStatus'], $objDBCD14->dbh);
	$uStatus = $uStatus == '1' ? '0' : '1';
	$objDBCD14->execute("UPDATE tbl_gf_users SET DisableUser = '$uStatus' WHERE UserId = '$id'");
	//userStatusEmail($id, $objDBCD14);
	$msg =  "$BE_GNRL_11";
}	
$objDBCD14->close();
echo $msg;
?>