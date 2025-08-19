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
if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];
	
if(isset($_REQUEST["searchValue"])){
    $searchText = $_REQUEST["searchValue"];    
    $searchConcat .= ' AND (A.PayerEmail LIKE "%'.$searchText.'%" OR A.ShippingFname LIKE "%'.$searchText.'%" OR A.TransactionId LIKE "%'.$searchText.'%" OR A.OrderPaymentId LIKE "'.$searchText.'" OR A.UnlockUserName LIKE "'.$searchText.'" OR A.UnlockUserEmail LIKE "'.$searchText.'" OR A.UnlockInvoiceId LIKE "'.$searchText.'")';
}	
if(isset($_REQUEST["status"]) && $_REQUEST["status"] != ''){
	 $txtlqry .= "&status=$statusReq";  
     $searchConcat .= ' AND A.PaymentStatus = "'.$_REQUEST["status"].'"';
}

$pLast = '';	
$eu = ($start - 0);

$limit  = 0;
$limit = isset($_REQUEST['records']) ? $purifier->purify(check_input($_REQUEST['records'], $objDBCD14->dbh)) : 50;
$thisp = $eu + $limit-50;
$back = $eu - $limit;
$next = $eu + $limit;

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';

if(isset($_REQUEST['txtFromDt']))
{
	if($dtFrom != '' && $dtTo != '')
	{
			$searchConcat .= " And DATE(PaymentDtTm) >= '$dtFrom' AND DATE(PaymentDtTm) <= '$dtTo'";
			$txtlqry .= "&txtFromDt=$dtFrom&txtToDt=$dtTo";
	}
	else
	{
		if($dtFrom != '')
		{
			$searchConcat .= " AND DATE(PaymentDtTm) >= '$dtFrom'";
			$txtlqry .= "&txtFromDt=$dtFrom";
		}
		if($dtTo!= '')
		{
			$searchConcat .= " AND DATE(PaymentDtTm) <= '$dtTo'";
			$txtlqry .= "&txtToDt=$dtTo";
		}
	}
}

$querySql = "SELECT DISTINCT(OrderPaymentId) , RefundStatus, Count(IC.InvId) as 'CommentsCount', CR.Email as CustReviewEmail, A.OrderNoAtMerchant, A.PayFromLink,  A.IsStore,  A.IsWithDraw,  A.IsPckgPurchase, A.UnlockUserName, A.UnlockUserEmail, A.PaymentMethod as 'PaymentMethodId', A.ShippingAddress, A.ShippingCountry, A.ShippingCity, A.ShippingState, A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, A.Amount, SOP.Amount as 'StoreOrderAount', A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, A.InvGenerate, Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.ShippingAmount, A.Fee, D.PaymentStatusId, ShippingAddress, A.ReviewId, IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
LEFT JOIN tbl_gf_store_order_payments SOP ON (A.OrderPaymentId = SOP.PaymentId) AND (SOP.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."')  
LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)  
LEFT JOIN tbl_gf_customer_reviews CR ON (CR.Email = PayerEmail) 
LEFT JOIN tbl_gf_order_payment_comments IC ON (IC.InvId = OrderPaymentId)
WHERE A.PaymentStatus = D.PaymentStatusId  AND A.IsWithDraw = 0
AND (A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' OR A.RecieverId = '".$_SESSION['GSM_FUS_ECustomerId']."' OR SOP.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."')  AND A.IsWithDraw = 0 
{$searchConcat} GROUP BY OrderPaymentId ORDER BY OrderPaymentId DESC ";

$rs = $objDBCD14->query("$querySql LIMIT {$limit} OFFSET {$thisp}");
			 
$_SESSION['queryInvoices'] = $querySql;

$totalRecords = $objDBCD14->numRows($rs);

$rsPaid = $objDBCD14->queryUniqueObject("SELECT COUNT(OrderPaymentId) as 'totalInvoices', SUM(AMOUNT) as 'totalInvoicesSum' FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN 
			tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = 2 AND A.PaymentStatus = D.PaymentStatusId AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
			 {$searchConcat} {$strWhere} ORDER BY OrderPaymentId DESC");

$rsUnPaid = $objDBCD14->queryUniqueObject("SELECT COUNT(OrderPaymentId) as 'totalInvoices', SUM(AMOUNT) as 'totalInvoicesSum' FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN 
			tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = 1 AND A.PaymentStatus = D.PaymentStatusId AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
			 {$searchConcat} {$strWhere}  ORDER BY OrderPaymentId DESC");

$rsTotal = $objDBCD14->queryUniqueObject("SELECT COUNT(OrderPaymentId) as 'totalInvoices', SUM(AMOUNT) as 'totalInvoicesSum' FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN 
			tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = D.PaymentStatusId AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
			 {$searchConcat} {$strWhere}  ORDER BY OrderPaymentId DESC");

$rsSettings = $objDBCD14->queryUniqueObject("SELECT NoteRefund FROM tbl_gf_email_settings");
$refundNote = $rsSettings->NoteRefund;


include "template$THEME/shop-invoices.php";
include 'footer.php';


?>