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
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	
	if (isset($id))
	{
		if ($_POST['id'] != '0' && $_POST['id'] != '')
		{
			$id = $_POST['id'];
			$row = $objDBCD14->queryUniqueObject("SELECT TransactionId, OrderPaymentId,IsMaxMindFraud,MaxMindId,ShippingIp FROM tbl_gf_order_payments WHERE MaxMindId = '$id'");
			$invId = $row->OrderPaymentId;
			$minfraud_id = $row->MaxMindId;
			$transaction_id = $row->TransactionId;
			$ip_address = $row->ShippingIp;
			
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsMaxMindFraud = '2'  WHERE OrderPaymentId = '$invId'");
			
			$rt = new ReportTransaction(691023, '8a4QXIAf7O9B3KmW');
			$rt->report([
				'ip_address'      => $ip_address,
				'tag'             => 'chargeback',
				// The following key/values are not mandatory but are encouraged
				'minfraud_id'     => $minfraud_id,
				'transaction_id'  => $transaction_id,
				'chargeback_code' => 'BL',
				'notes'           => 'Suspicious account behavior',
			]);
			
			$msg = '#'.$invId . ' has been reported to maxmind';	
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