<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$isRetail = 0;

$txtlqry = $searchConcat = $searchText = '';
$page_name = $_SERVER['PHP_SELF'];

if(!isset($start))
	$start = 0;
if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];

$pLast = '';	
$eu = ($start - 0);

$limit  = 0;
$limit = isset($_REQUEST['records']) ? $purifier->purify(check_input($_REQUEST['records'], $objDBCD14->dbh)) : 50;
$thisp = $eu + $limit-50;
$back = $eu - $limit;
$next = $eu + $limit;

if(isset($_REQUEST["id"])){
    $id = $_REQUEST["id"];    
    if($id != '')
		$searchConcat .= ' AND (O.Id = "'.$id.'")';
}
if(isset($_REQUEST["orderStatusId"])){
    $orderStatusId = $_REQUEST["orderStatusId"];    
    if($orderStatusId != '')
		$searchConcat .= ' AND (O.OrderStatusId = "'.$orderStatusId.'")';
}

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';

if(isset($_REQUEST['txtFromDt']))
{
	if($dtFrom != '' && $dtTo != '')
	{
		$searchConcat .= " And DATE(RequestedAt) >= '$dtFrom' AND DATE(RequestedAt) <= '$dtTo'";
		$txtlqry .= "&txtFromDt=$dtFrom&txtToDt=$dtTo";
	}
	else
	{
		if($dtFrom != '')
		{
			$searchConcat .= " AND DATE(RequestedAt) >= '$dtFrom'";
			$txtlqry .= "&txtFromDt=$dtFrom";
		}
		if($dtTo!= '')
		{
			$searchConcat .= " AND DATE(RequestedAt) <= '$dtTo'";
			$txtlqry .= "&txtToDt=$dtTo";
		}
	}
}	  
$customerId = $_SESSION['GSM_FUS_ECustomerId'];

$qry = "SELECT ss.Pic, ap.APITitle, ss.APIId, oi.Status as ItemStatus, oi.ServiceId, COUNT(oi.ServiceId) as 'totalServiceOrders' , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic, sps.ServiceName FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
LEFT JOIN tbl_gf_api ap on ap.APIId = ss.APIId 
LEFT JOIN tbl_gf_supplier_services sps on ss.APIServiceId = sps.ServiceId AND sps.CustomerId = '".$customerId."' 
WHERE so.StoreId = '".$customerId."' AND op.PaymentStatus = 2 AND oi.Status = 1 GROUP BY ss.Id";

$rsDataStoreOrders = $objDBCD14->query($qry);
$countStoreOrders = $objDBCD14->numRows($rsDataStoreOrders);

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
$defaultImage = 'uplds1/'.$rowSettings->StoreDefaultImage;
		
include "template$THEME/shop-rtlhistory.php";
include 'footer.php';

?>