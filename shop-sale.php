<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$isRetail = 0;

$txtlqry = $searchConcat = $searchText = '';
$page_name = $_SERVER['PHP_SELF'];

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
$serviceId   = isset($_REQUEST['serviceId']) ? check_input($_REQUEST['serviceId'], $objDBCD14->dbh) : '';

if($serviceId != '')
{
	$searchConcat .= " AND oi.ServiceId = '$serviceId'";
}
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

 
$rsSale = $objDBCD14->query("SELECT ss.ServiceTitle, so.Id, oi.ServiceId , COUNT(oi.ServiceId) as TotalOrders , SUM(oi.Price*oi.Qty) as SalePrice, SUM(ss.CostPrice*oi.Qty) as CostPrice , SUM(oi.Qty) as SaleQty FROM tbl_gf_store_order_items as oi 
LEFT JOIN tbl_gf_store_orders as so on oi.OrderId = so.Id 
LEFT JOIN tbl_gf_order_payments as op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
Where so.StoreId = '$customerId' AND op.PaymentStatus = 2 ".$searchConcat." Group BY oi.ServiceId");
$countSale = $objDBCD14->numRows($rsSale);


$rsDataStoreServices = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' GROUP BY A.Id");
$countStoreServices = $objDBCD14->numRows($rsDataStoreServices);

include "template$THEME/shop-sale.php";
include 'footer.php';

?>