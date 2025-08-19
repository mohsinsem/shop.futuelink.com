<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if($purpose == 'save')
{
	$id = check_input($_REQUEST['id'], $objDBCD14->dbh);
	$transactionId = check_input($_REQUEST['transactionId'], $objDBCD14->dbh);
	$pMethodId = check_input($_REQUEST['pMethodId'], $objDBCD14->dbh);
	$pStatusId = check_input($_REQUEST['pStatusId'], $objDBCD14->dbh);
	$comments = check_input($_REQUEST['comments'], $objDBCD14->dbh);
	$notify = $_REQUEST['notify'];
	$msg = '';
	$rwPm = $objDBCD14->queryUniqueObject("SELECT Email, OrderPrice, Amount, Currency, Name, B.PaymentMethod FROM tbl_gf_retail_payments A, tbl_gf_payment_methods B 
			WHERE A.PaymentMethod = B.PaymentMethodId AND RetailPaymentId = '$id'");
	if($notify == '1')
	{
		$notificationType = $_REQUEST['notificationType'];
		if($notificationType == '0')
		{
			$invType = 3;
		}
		else if($notificationType == '1')
		{
			$invType = 4;
		}
		$myCredits = $rwPm->OrderPrice;
		$INV_AMOUNT = $rwPm->Amount;
		$INV_CURRENCY = stripslashes($rwPm->Currency);
		$PAYMENT_METHOD = stripslashes($rwPm->PaymentMethod);
		$INV_DT = $rwPm->PaymentDtTm;
		updateRetailOrderAndSendEmails($id, '', $objDBCD14, $invType, 0, 0, 0);
//		invoiceEmail($rwPm->Email, $rwPm->Name, $id, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, $invType);
	}

	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	$query = "	UPDATE tbl_gf_retail_payments SET PaymentMethod = '$pMethodId', PaymentStatus = '$pStatusId', TransactionId = '$transactionId', Comments = '$comments' 
					WHERE RetailPaymentId = '$id'";
	$objDBCD14->execute($query);
	$msg =  $BE_GNRL_11;
}	
$objDBCD14->close();
echo $msg;
?>