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

if(isset($_POST['hidden_id']) && isset($_SESSION['GSM_FUS_ECustomerId']))
{
	$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, LastName, FirstName, AllowProfileChanges, WebLink FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	
	$hidden_id = isset($_POST['hidden_id']) ? check_input($_POST['hidden_id'], $objDBCD14->dbh) : '';
	$hidden_table = isset($_POST['hidden_table']) ? check_input($_POST['hidden_table'], $objDBCD14->dbh) : '';
	$hidden_rating = isset($_POST['hidden_rating']) ? check_input($_POST['hidden_rating'], $objDBCD14->dbh) : '';
	$satisfied = isset($_POST['satisfied']) ? check_input($_POST['satisfied'], $objDBCD14->dbh) : '';
	$comments = isset($_POST['comments']) ? check_input($_POST['comments'], $objDBCD14->dbh) : '';
	
	$name = $rowCustomer->FirstName . ' ' . $rowCustomer->LastName;
	$ip = $_SERVER['REMOTE_ADDR'];;
	if($hidden_table == 'tbl_gf_orders'){
		$type = 1;
	}
	else{
		$type = 2;
	}
	
	// Check if already added then update it.
	$rowReview = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customer_reviews WHERE Type = '$type' AND OrderId = $hidden_id");
	
	if (isset($rowReview->Id) && $rowReview->Id != '')
	{
		// Update it
		
		$id = $rowReview->Id;
		$objDBCD14->execute("UPDATE tbl_gf_customer_reviews SET Rate = '$hidden_rating',Satisfied = '$satisfied',Comments = '$comments', Ip = '$ip', Name = '$name' WHERE Id = '$id'");
		$message = 'Order #'.$hidden_id.' Rating has been updated successfully,';
	}
	else{
		// Insert
		$objDBCD14->execute("INSERT INTO tbl_gf_customer_reviews (Rate, Satisfied, Comments, Type, OrderId,Name,Ip) VALUES ('$hidden_rating','$satisfied','$comments','$type','$hidden_id','$name','$ip')");
		$id = $objDBCD14->lastInsertedId();
		$message = 'Order #'.$hidden_id.' Rating has been added successfully!';
	}
}

if(isset($_REQUEST["searchValue"])){
    $searchText = $_REQUEST["searchValue"];    
    if($searchText != '')
		$searchConcat .= ' AND (OrderId = "'.str_replace('#','',$searchText).'" || UniqueOrderId = "'.str_replace('#','',$searchText).'")';
}

if(isset($_REQUEST["invId"])){
    $invId = $_REQUEST["invId"];    
    if($invId != '')
		$searchConcat .= ' AND (InvoiceId = "'.str_replace('#','',$invId).'")';
}

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
$orderStatusId   = isset($_REQUEST['orderStatusId']) ? check_input($_REQUEST['orderStatusId'], $objDBCD14->dbh) : '';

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
if($orderStatusId != '')
{
	$searchConcat .= " AND OrderStatusId = '$orderStatusId'";
	$txtlqry .= "&orderStatusId=$orderStatusId";
}		  
/* 
	$rs = $objDBCD14->query("SELECT A.*, C.OrderStatus , DATE(B.PaymentDtTm) AS PaymentDtTm, B.OrderPaymentId, D.PaymentMethod, B.TransactionId, E.PaymentStatus FROM tbl_gf_orders A 
	JOIN tbl_gf_order_payments B ON (A.PaymentId = B.OrderPaymentId)  
	JOIN tbl_gf_order_status C ON (A.OrderStatusId = C.OrderStatusId)  
	JOIN tbl_gf_payment_methods D ON (D.PaymentMethodId = B.PaymentMethod)  
	JOIN tbl_gf_payment_status E ON (E.PaymentStatusId = B.PaymentStatus)  
	$searchConcat AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND A.IsRetailOrder = 0 ORDER BY OrderId DESC LIMIT {$limit} OFFSET {$thisp}");
*/	
 

$rs = $objDBCD14->query("select *
from(
SELECT UniqueOrderId,OC.CartId as 'OrderItemId', O.OrderId, O.CustomerId, OPP.ProductName as 'NameOfService', OrderAmount as 'Amount', 'tbl_gf_orders' as 'table', PaymentId as 'InvoiceId' , OP.OrderPaymentId, PM.PaymentMethod , RequestedAt, IsRetailOrder as 'type', OS.OrderStatus, OS.OrderStatusId FROM `tbl_gf_orders` as O 
LEFT JOIN `tbl_gf_order_payments` as OP on O.PaymentId = OP.OrderPaymentId
LEFT JOIN `tbl_gf_payment_methods` as PM on PM.PaymentMethodId = OP.PaymentMethod
LEFT JOIN `tbl_gf_cart` as OC on OC.OrderId = O.OrderId
LEFT JOIN `tbl_gf_products` as OPP on OPP.ProductId = OC.ProductId
LEFT JOIN `tbl_gf_order_status` as OS on OS.OrderStatusId = O.OrderStatusId WHERE O.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
UNION ALL
SELECT UniqueOrderId,OI.Id as 'OrderItemId', SO.Id as OrderId, SO.CustomerId, SS.ServiceTitle as 'NameOfService', SO.Amount, 'tbl_gf_store_orders' as 'table', InvoiceId, OP.OrderPaymentId, PM.PaymentMethod , RequestedAt , '2' as 'type', OS.OrderStatus, OS.OrderStatusId FROM `tbl_gf_store_orders` as SO 
LEFT JOIN `tbl_gf_order_payments` as OP on SO.InvoiceId = OP.OrderPaymentId
LEFT JOIN `tbl_gf_payment_methods` as PM on PM.PaymentMethodId = OP.PaymentMethod
LEFT JOIN `tbl_gf_store_order_items` as OI on OI.OrderId = SO.Id
LEFT JOIN `tbl_gf_store_services` as SS on SS.Id = OI.ServiceId
LEFT JOIN `tbl_gf_order_status` as OS on OS.OrderStatusId = SO.OrderStatusId
WHERE SO.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') a WHERE a.OrderId > 0 $searchConcat ORDER BY RequestedAt DESC LIMIT {$limit} OFFSET {$thisp}");
	 
$totalRecords = $objDBCD14->numRows($rs);

include "template$THEME/shop-history.php";
include 'footer.php';
?>