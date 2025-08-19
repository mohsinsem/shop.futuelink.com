<?php

require 'include/php/startsession.php';
require "include/php/config.php";

include $BACKEND_FOLDER . 'include/php/config.php';
include $BACKEND_FOLDER . 'include/php/functions.php';
include $BACKEND_FOLDER . "include/php/db_c_n_f_g.php";
include $BACKEND_FOLDER . "include/php/cd14db.class.php";
require_once $HTML_PURIFIER_TYPE == '0'
    ? 'include/php/htmlpurifier/library/HTMLPurifier.auto.php'
    : 'include/php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';

$urlMain = getBaseUrl();	
$BACKEND_FOLDER_LINK = $urlMain.$BACKEND_FOLDER;

//$urlMain = $BASE_URL;
$purifier = new HTMLPurifier();
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

$rs = $objDBCD14->query("SELECT Count(A.OrderPaymentId) as 'TotalInvoices', PS.PaymentStatus, SUM(OrderPrice) AS TotalCredits, SUM(Amount) as 'TotalAmountWithFees', DATE(PaymentDtTm) AS PaymentDtTm, B.PaymentMethod,B.PaymentMethodId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B , tbl_gf_payment_status PS WHERE A.PaymentMethod = B.PaymentMethodId AND A.PaymentStatus = PS.PaymentStatusId AND DATE(PaymentDtTm) = CURDATE() GROUP BY PaymentStatus, PaymentMethod ORDER BY PaymentMethod ASC");

$str = '';

unset($_SESSION['lastRow']);

$totalInvoices = $objDBCD14->numRows($rs);	
if($totalInvoices > 0){
	
	$k = 0;
	while($row = $objDBCD14->fetchNextObject($rs))
	{
		if(empty($_SESSION['lastRow']) || ($_SESSION['lastRow']->PaymentMethodId != $row->PaymentMethodId)){
			$_SESSION['lastRow'] = $row;
			
			$str .=  "  \n";
			$str .= 'Payment Method: '.$row->PaymentMethod . "\n";
		}
		
		if($row->PaymentStatus != '')
			$str .= '<b>Payment Status: </b> ' . ucwords($row->PaymentStatus) . "\n";
		
		if($row->TotalInvoices != '')
			$str .= '<b>Total Invoices: </b> ' . $row->TotalInvoices  . "\n";
		
		if($row->TotalCredits != '')
			$str .= '<b>Total Credits: </b> ' . number_format($row->TotalCredits,2) . "\n \n";
		
		
		/* if(($_SESSION['lastRow']->PaymentMethodId != $row->PaymentMethodId)){
			
		} */
		
		$k++;
	}
	
	
	$rsAdmins = $objDBCD14->query("SELECT *, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_admin WHERE DailyReport = 1");
	$count = $objDBCD14->numRows($rsAdmins);
	//$apiToken = '5055254194:AAGit0XKshxAocNOqA6ahbtsWRzTam0Amyo'; 
	$apiToken = '6725921732:AAFp5s-gXvu27pXT8WgmrFJpfRkrxhIkVjI';	
	
	$message   = 'Hi #NAME#' . PHP_EOL;
	$message  .= '<b>Report Date: '.date('d M Y').'</b>'  . "\n ";
	if($count != 0){
		while($row = $objDBCD14->fetchNextObject($rsAdmins)){

			$name = $row->Name;
			$message = str_replace('#NAME#',$name,$message);
			$message = $message . $str;
			
			$data = array();
			$data = [ 
				'chat_id' => $row->ChatId, 
				'text' => $message, 
				'parse_mode' => 'HTML' 
			];
			
			if (($data1 = @file_get_contents("http://api.telegram.org/bot$apiToken/sendMessage?" . http_build_query($data) )) !== false) {
				//$response = file_get_contents("http://api.telegram.org/bot$apiToken/sendMessage?" . http_build_query($data) ); 
			}

		}
	}
		
	
}

?>
