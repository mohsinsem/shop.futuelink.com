<?php

require('include/php/startsession.php');
include 'header_includes.php';
			
include 'shop-header.php';

$paymentId = $_REQUEST['id'];

$rs = $objDBCD14->queryUniqueObject("SELECT TransactionId,Comments,ShippingCity, ShippingCountry, PaymentStatus, OrderPaymentId, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND A.PaymentMethod = 45 AND OrderPaymentId = '$paymentId'");

if(!isset($rs->CustomerId)){
	$url = "https://$_SERVER[HTTP_HOST]";
	echo "<script>window.location = '".$url."'</script>";
	exit;
}

$customerId			= $rs->CustomerId;
$transactionId		= $rs->TransactionId;
$INV_AMOUNT 		= $rs->Amount;
$statusResponse 	= $rs->PaymentStatus;
$invResponse 		= $rs->OrderPaymentId;
$amountResponse 	= $rs->Amount;
$descResponse 		= $rs->Comments;
$cityResponse 		= $rs->ShippingCity;
$countryResponse 	= $rs->ShippingCountry;
$nameResponse 		= $rs->CustName;

$addressResponse 	= $rs->ShippingAddress;
$ipResponse 		= $rs->ShippingIp;

$message = '';
if($rs->PaymentStatus == 1){
	$message = 'Invoice is unpaid';
}
else if($rs->PaymentStatus == 2){
	$message = 'Invoice #'.$invResponse.' has been paid successfully.';
}

else if($rs->PaymentStatus == 5){
	$message = 'Invoice is in review';
}

$rwCustomer = $objDBCD14->queryUniqueObject('SELECT ReturnURL,SecretAPIKeyURL FROM tbl_gf_customers WHERE CustomerId = ' . $customerId);


$goBackLink = '';
$webName 	= '';

if($rs->UnlockInvoiceId == 0){
	$goBackLink = "https://$_SERVER[HTTP_HOST]";
}
else{
	if($rwCustomer->ReturnURL != '')
	{
		$goBackLink = stripslashes($rwCustomer->ReturnURL);
	}
	else
	{
		$goBackLink = stripslashes($rwCustomer->SecretAPIKeyURL);
	}
}

include "responsesuccess_gateio.php";

include 'footer.php';

?>
