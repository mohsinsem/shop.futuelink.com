<?php
require('../../php/startsession.php');
if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	require('../../../switchlanguage.php');
	include("../../php/db_c_n_f_g.php");
	include("../../php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../php/functions.php");
	
	$kycLimit1 = check_input($_POST['kycLimit1'], $objDBCD14->dbh);
	$kycLimit2 = check_input($_POST['kycLimit2'], $objDBCD14->dbh);
	$kycLimit3 = check_input($_POST['kycLimit3'], $objDBCD14->dbh);
	
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET KycLimit1 = '$kycLimit1', KycLimit2 = '$kycLimit2', KycLimit3 = '$kycLimit3' WHERE Id = '1'");

	$msg =  "$BE_GNRL_11!~0";
	$objDBCD14->close();
	echo $msg;
}
else
{
    echo 'Direct access not allowed.';
} 
?>