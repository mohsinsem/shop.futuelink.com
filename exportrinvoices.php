<?php

include 'include/php/startsession.php';
//ob_start();
error_reporting(0);
$str = '';
$ids = '';

include 'header_includes.php';

if(isset($_SESSION['queryInvoices']) && $_SESSION['queryInvoices'] != '')
{

	$str .= "Invoice No.,Email,Name,Order Price,Amount,Fee,Vat,Method,Status,TransactionId,Shipping Name,Shipping Email,Shipping Address,Shipping Country,Shipping City,Shipping State ,IP,Product Name,Date\n";
	
	$queryOverRide =  $_SESSION['queryInvoices'];
	
	$rs = $objDBCD14->query($queryOverRide);
	$row_cnt = $rs->num_rows;


	$objDBCD14->close();
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		$dtTm = explode(" ", $row->PaymentDtTm);
		$myCredits = $row->OrderPrice;
		$invoiceAmount = $row->Amount;
		$str .= $row->OrderPaymentId . ",";
		$str .= $row->Email . ",";
		$str .= $row->Name . ",";
		$str .= $row->Currency.' '.$myCredits . ",";
		$str .= $row->Currency.' '.$invoiceAmount . ",";
		$str .= $row->Currency.' '.$row->Fee . ",";
		$str .= $row->Currency.' '.$row->Vat . ",";
		$str .= $row->PaymentMethod == '' ? '-' : $row->PaymentMethod . ",";
		$str .= $row->PaymentStatus . ",";
		$str .= $row->TransactionId . ",";
		$str .= ($row->ShippingFName ? $row->ShippingFName : ($row->UnlockUserName ? $row->UnlockUserName : '-')) . ",";
		$str .= ($row->ShippingEmail ? $row->ShippingEmail : ($row->UnlockUserEmail ? $row->UnlockUserEmail : '-')) . ",";
		$str .= ($row->ShippingAddress ? $row->ShippingAddress : '-') . ",";
		$str .= ($row->ShippingCountry ? $row->ShippingCountry : '-') . ",";
		$str .= ($row->ShippingCity ? $row->ShippingCity : '-') . ",";
		$str .= ($row->ShippingState ? $row->ShippingState : '-') . ",";
		$str .= ($row->ShippingIp ? $row->ShippingIp : '-') . ",";
		$str .= ($row->ProductName ? $row->ProductName : '-') . ",";
		$str .= convertDate($dtTm[0]) . ' ' . $dtTm[1] . "\n";
	}
	header("Pragma: public");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header('Content-Disposition: attachment; filename="RetailInvoices-'.date('Y-m-d').'-'.$row_cnt.'.csv"');
	print($str);
}
?>