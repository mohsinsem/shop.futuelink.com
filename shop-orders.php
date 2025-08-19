<?php

require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$txtlqry = $packageName = '';
$page_name = $_SERVER['PHP_SELF'];
if(!isset($start))
	$start = 0;
if(isset($_GET["start"]))
	$start = $_GET["start"];
$eu = ($start - 0);
$limit = isset($_REQUEST['records']) ? $purifier->purify(check_input($_REQUEST['records'], $objDBCD14->dbh)) : 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
$strWhere = '';		
	  
$rwCust = $objDBCD14->queryUniqueObject("SELECT StoreConcatLink,IsDisableMerchantStore,AllowWithDraw,ProofIdentFile,ProofAddFile,IsManualFiles,MerchantAccount FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
$allowWithDraw = $rwCust->AllowWithDraw;
$isMerchant = $rwCust->MerchantAccount;
$verified = 0;
$storeName = $rwCust->StoreConcatLink;
$isDisableMerchantStore = $rwCust->IsDisableMerchantStore;

//Check if files submited
if($rwCust->ProofIdentFile == '' || $rwCust->ProofAddFile == ''){
	// check if admin Manually allow
	if($rwCust->IsManualFiles == 1){
		$verified = 1;
	}
}
else if($rwCust->ProofIdentFile != '' || $rwCust->ProofAddFile != ''){
	$verified = 2;
	// check if admin Manually allow
	if($rwCust->IsManualFiles == 1){
		$verified = 1;
	}
}
		 
$rs = $objDBCD14->query("SELECT  DISTINCT(OrderPaymentId) , CR.Email as CustReviewEmail, A.OrderNoAtMerchant, A.UnlockUserName, A.UnlockUserEmail, A.OrderNoAtMerchant, A.PayFromLink,  A.IsStore,  A.IsWithDraw,  A.IsPckgPurchase, A.PaymentMethod as 'PaymentMethodId', A.ShippingAddress, A.ShippingCountry, A.ShippingCity, A.ShippingState, A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, Amount, A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, 
Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.ShippingAmount, A.Fee, D.PaymentStatusId, ShippingAddress, A.ReviewId, IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)  
LEFT JOIN tbl_gf_customer_reviews CR ON (CR.Email = PayerEmail) WHERE A.PaymentStatus = D.PaymentStatusId  
AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'  AND A.IsWithDraw = 0 
ORDER BY OrderPaymentId DESC LIMIT 10");
			 
			 
$totalRecords = $objDBCD14->numRows($rs);
$rowWithDrawSuccessAmounts = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as totalWithDramAmounts, Count(OrderPaymentId) as 'totalWithdraw' FROM tbl_gf_order_payments WHERE CustomerId = " . $_SESSION['GSM_FUS_ECustomerId'] . " AND PaymentStatus = 2 AND IsWithDraw = 1 ");
$withDrawAmounts = $rowWithDrawSuccessAmounts->totalWithDramAmounts;
$withDrawAmountCount = $rowWithDrawSuccessAmounts->totalWithdraw;
		 
$rsShopOrders = $objDBCD14->queryUniqueObject("SELECT SUM(B.Amount) as totalAmount, Count(B.OrderPaymentId) as 'totalOrders'  FROM tbl_gf_orders A 
LEFT JOIN tbl_gf_order_payments B ON (A.PaymentId = B.OrderPaymentId)  
LEFT JOIN tbl_gf_order_status C ON (A.OrderStatusId = C.OrderStatusId)  
LEFT JOIN tbl_gf_payment_methods D ON (D.PaymentMethodId = B.PaymentMethod)  
LEFT JOIN tbl_gf_payment_status E ON (E.PaymentStatusId = B.PaymentStatus)  
WHERE A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND IsRetailOrder = 0
 ORDER BY OrderId DESC");
			 
$totalRecordsShopOrders = $rsShopOrders->totalOrders;
$totalRecordsShopOrdersAmount = $rsShopOrders->totalAmount;

/* $telegramBotKey = $objDBCD14->queryUniqueObject("SELECT TelegramBotKey FROM tbl_gf_email_settings WHERE Id = 1");
if ($telegramBotKey && $telegramBotKey->TelegramBotKey) {
	$bot = new \TelegramBot\Api\BotApi($telegramBotKey->TelegramBotKey);
	$botName = $bot->getMe()->getUsername();
} */

$rsTelegramChk = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_telegram_auth WHERE UserId = '".$_SESSION['GSM_FUS_ECustomerId']."' ");


include "template$THEME/shop-orders.php";
include 'footer.php';
?>