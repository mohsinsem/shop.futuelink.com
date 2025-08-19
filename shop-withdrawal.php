<?php
require('include/php/startsession.php');
if($_SESSION['EMerchantAccount'] != '1')
{
	//echo "<script>window.location = '".$BASE_URL."shop/orders'</script>";
}
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$txtlqry = '';
$searchText = '';
$searchConcat = '';
$strWhere = '';
$statusReq = '';
if(isset($_REQUEST['status'])){
	$statusReq = $_REQUEST['status'];
}

$page_name = $_SERVER['PHP_SELF'];
$total = '';
if(!isset($start))
	$start = 0;
if(isset($_GET["start"]))
	$start = $_GET["start"];
	
if(isset($_GET["searchValue"])){
    $searchText = $_GET["searchValue"];    
    $searchConcat .= ' AND (A.PayerEmail LIKE "%'.$searchText.'%" OR A.ShippingFname LIKE "%'.$searchText.'%" OR A.TransactionId LIKE "%'.$searchText.'%" OR A.OrderPaymentId LIKE "'.$searchText.'")';
}	
if(isset($_GET["status"]) && $_GET["status"] != ''){
     $searchConcat .= ' AND A.PaymentStatus = "'.$_GET["status"].'"';
}

	
$eu = ($start - 0);
$limit = isset($_REQUEST['records']) ? $purifier->purify(check_input($_REQUEST['records'], $objDBCD14->dbh)) : 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
			 
$rs = $objDBCD14->query("SELECT  DISTINCT(OrderPaymentId) , USD.InvoiceId as USDInvoiceId, A.OrderNoAtMerchant, A.UnlockUserName, A.UnlockUserEmail, A.PaymentMethod as 'PaymentMethodId', A.ShippingAddress, A.ShippingCountry, A.ShippingCity, A.ShippingState, A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, A.Amount, A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, 
			Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.ShippingAmount, A.Fee, D.PaymentStatusId, ShippingAddress, A.ReviewId, IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail , A.Flat FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
			LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)  
			LEFT JOIN withdraw_usd_payments USD ON (USD.InvoiceId = OrderPaymentId) WHERE A.PaymentStatus = D.PaymentStatusId  AND A.IsWithDraw = 1
			$strWhere AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
			 {$searchConcat} ORDER BY OrderPaymentId DESC");
			 
			 
$totalRecords = $objDBCD14->numRows($rs);

$rwBalance = $objDBCD14->queryUniqueObject("SELECT Balance,AddFunds,AllowWithDraw,MerchantAccount FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

$checkWithDraw = $rwBalance->AllowWithDraw; 
$isMerchant = $rwBalance->MerchantAccount; 



include "template$THEME/shop-withdrawal.php";
include 'footer.php';
?>