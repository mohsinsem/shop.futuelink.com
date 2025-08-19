<?php
//require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");

require_once '../../../../vendor/maxmind/vendor/autoload.php';
use MaxMind\MinFraud\ReportTransaction;


require('../../php/startsession.php');
if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	$status = check_input($_POST['status'], $objDBCD14->dbh);
	
	if (isset($status))
	{
		if ($_POST['status'] != '0' && $_POST['status'] != '')
		{
			$exploded = explode('-',$status);
			$id = $exploded[0];
			$status = $exploded[1];
			
			$objDBCD14->execute("UPDATE tbl_gf_fraud_emails SET IsVerified = '$status'  WHERE Id = '$id'");
			
			$msg = 'Status has been updated';	
		}
	}
	$objDBCD14->close();
	echo $msg;
}
else
{
    echo 'Direct access not allowed.';
} 
?>