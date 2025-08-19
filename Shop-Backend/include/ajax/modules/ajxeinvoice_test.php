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
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$transactionId = check_input($_POST['transactionId'], $objDBCD14->dbh);
	$pMethodId = check_input($_POST['pMethodId'], $objDBCD14->dbh);
	$pStatusId = check_input($_POST['pStatusId'], $objDBCD14->dbh);
	$comments = check_input($_POST['comments'], $objDBCD14->dbh);
	$notify = check_input($_POST['notify'], $objDBCD14->dbh);
	$transferUnlockCredits = check_input($_POST['transferUnlockCredits'], $objDBCD14->dbh);
	$addCredits = check_input($_POST['addCredits'], $objDBCD14->dbh);
	$msg = '';
	$rwPm = $objDBCD14->queryUniqueObject("SELECT Email, OrderPrice, Amount, Currency, FirstName, B.PaymentMethod, CustomerId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B 
			WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$id'");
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
		invoiceEmail($rwPm->Email, $rwPm->FirstName, $id, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, $invType);
	}
	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	$query = "	UPDATE tbl_gf_order_payments SET PaymentMethod = '$pMethodId', PaymentStatus = '$pStatusId', TransactionId = '$transactionId', Comments = '$comments' 
					WHERE OrderPaymentId = '$id'";
	$objDBCD14->execute($query);
	$msg = $BE_GNRL_11;
	if($transferUnlockCredits == '1')
	{
		$msg = updateUnlockingWebInvoice_HAMMAD($id, $rwPm->CustomerId, $objDBCD14);
	}
	if($addCredits == '1')
	{
		updateCustomerBalance($id, $rwPm->CustomerId, 'add', $objDBCD14);
	}
}	
else if ($purpose == 'emailinvoice')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$email = check_input($_POST['email'], $objDBCD14->dbh);
	$arr = getEmailDetails($objDBCD14);
	
	$msg = '';
	$rwPm = $objDBCD14->queryUniqueObject("SELECT Email, OrderPrice, Amount, Currency, FirstName, B.PaymentMethod, CustomerId, PaymentDtTm FROM tbl_gf_order_payments A, tbl_gf_payment_methods B 
			WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$id'");
	
	$myCredits = $rwPm->OrderPrice;
	$INV_AMOUNT = $rwPm->Amount;
	$INV_CURRENCY = stripslashes($rwPm->Currency);
	$PAYMENT_METHOD = stripslashes($rwPm->PaymentMethod);
	$INV_DT = $rwPm->PaymentDtTm;
	
	invoiceEmail($email, $rwPm->FirstName, $id, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, $invType=9,'','','','','','',1);
	$msg = "Invoice has been emailed successfully!";
				
	//sendGeneralEmail($email, $arr[0], $arr[1], 'Customer', "Invoice # $id", '', $emailMsg, $objDBCD14, '', '', "../../../e-invoices/invoice-$id.pdf");
	//$msg = "Invoice has been emailed successfully!";
}
$objDBCD14->close();
echo $msg;
?>