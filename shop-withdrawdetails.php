<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
error_reporting(0);

$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : 0;
				
$row = $objDBCD14->queryUniqueObject("SELECT B.PaymentStatusId, B.PaymentStatus, TransactionId, PaymentDtTm, Currency, OrderPrice, A.Flat, Amount, ShippingAmount, A.Fee, PayerEmail, OrderPaymentId, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.IsWithDraw,Comments FROM tbl_gf_order_payments A, tbl_gf_ecommerce_pstatus B WHERE A.PaymentStatus = B.PaymentStatusId AND IsWithDraw = 1 AND OrderPaymentId = '$id' 
AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
					
if (isset($row->OrderPaymentId) && $row->OrderPaymentId != '')
{
	$OrderPaymentId = $row->OrderPaymentId;
	$pMethod = $row->PaymentMode;
	$pStatusId = $row->PaymentStatusId;
	$pStatus = $row->PaymentStatus;
	$transactionId = $row->TransactionId == '' ? '-' : stripslashes($row->TransactionId);
	//$currency = $row->Currency;
	$currency = '$';
	$paidDtTm = $row->PaymentDtTm;
	$isWithDraw = $row->IsWithDraw;
	$comments = $row->Comments;
	/* $oPrice = roundMe($row->OrderPrice);
	$amount = roundMe($row->Amount); */
	
	$oPrice = ($row->StoreOrderAount > 0 ? $row->StoreOrderAount : $row->OrderPrice);
	$amount = $oPrice + $row->FeeInv + $row->Vat + $row->Flat;
	
		
	$fee = roundMe($row->FeeInv);
	$flat = roundMe($row->Flat);
	if($row->StoreOrderAount > 0){
		$fee = 0;
		$flat = 0;
		$amount = $oPrice;
	}
	
	$payerEml = $row->PayerEmail == '' ? '-' : stripslashes($row->PayerEmail);
	
	if($pStatusId == '1') //Unpaid
		$badgeColor = 'dark';
	else if($pStatusId == '2') //Paid
		$badgeColor = 'success';
	else if($pStatusId == '3') //Cancel
		$badgeColor = 'danger';
	else if($pStatusId == '4') //Refunded
		$badgeColor = 'info';
	else if($pStatusId == '5') //Review
		$badgeColor = 'warning';
		
		
	$html = '';
	if(isset($id))
	{
		$rsFields = $objDBCD14->query("SELECT * FROM tbl_gf_invoice_withdraw_details WHERE InvId = '$id'");
		$count = $objDBCD14->numRows($rsFields);
		if($count != 0)
		{
			while($row1 = $objDBCD14->fetchNextObject($rsFields))
			{
				$html .='<div class="col-md-6"> <strong>'.$row1->MetaKey.'</strong>: '.$row1->MetaValue.'</div>';
			}
		}
	}
	$html .='</div>';	
	
	
}
include "template$THEME/shop-withdrawdetails.php";
include 'footer.php';
?>