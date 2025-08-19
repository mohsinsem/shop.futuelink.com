<?php
require('../../php/startsession.php');
if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	require('../../../switchlanguage.php');
	include("../../php/db_c_n_f_g.php");
	include("../../php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../php/functions.php");
	
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	
	if (isset($id))
	{
		if ($_POST['id'] != '0' && $_POST['id'] != '')
		{
			$id = $_POST['id'];
			$row = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId,FirstName,LastName,ShippingEmail FROM tbl_gf_order_payments WHERE OrderPaymentId = '$id'");
			
			$name = $row->FirstName . ' ' . $row->LastName; 
			$email = $row->ShippingEmail;
			$invId = $row->OrderPaymentId;
			
			$rowFraud = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_fraud_emails WHERE Email = '$email'");
			
			if(isset($rowFraud->Email)){
				$msg =  "<b>$email</b> already added in fraud emails.";
			}
			else{
				$reason = 'Blocked Due to charge back to MERCHANT <strong>'.$name.'</strong> for the INVOICE # ' . $invId;
			
				$objDBCD14->execute("INSERT INTO tbl_gf_fraud_emails (Email,Reason) VALUES ('$email' , '$reason')");
				$id = $objDBCD14->lastInsertedId();
				$msg =  "<b>$email</b> has been added in fraud emails list.";
			}
			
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