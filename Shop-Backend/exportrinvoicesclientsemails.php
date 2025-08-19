<?php
include 'include/php/startsession.php';
ob_start();
error_reporting(0);
$str = '';
$ids = '';

if(isset($_SESSION['qryPayments']) && $_SESSION['qryPayments'] != '')
{
	include("include/php/db_c_n_f_g.php");
	include("include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include 'include/php/functions.php';
	$str .= "Email\n";
	
	$queryOverRide =  $_SESSION['qryPaymentsclients'];
	
	$rs = $objDBCD14->query($queryOverRide);
	$row_cnt = $rs->num_rows;
	
	$objDBCD14->close();
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$email = ($row->ShippingEmail ? $row->ShippingEmail : ($row->UnlockUserEmail ? $row->UnlockUserEmail : '-'));
		if($email){
			$str .= $email . "\n";
		}
	}
	header("Pragma: public");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header('Content-Disposition: attachment; filename="ClientEmails-'.date('Y-m-d').'-'.$row_cnt.'.csv"');
	print($str);
}
?>