<?
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$type = isset($_REQUEST['type']) ? $purifier->purify(check_input($_REQUEST['type'], $objDBCD14->dbh)) : '0';

if(isset($_SESSION['GSM_FUS_ECustomerId'])){
	$objDBCD14->execute("UPDATE tbl_gf_messages SET is_read_inc = '1' WHERE type = 1 AND incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND order_id = " . $id);
}

//Type 2 means its store order, 0 means its actual web order, 1 means its virtual order.

if($type != 2){
	
	$rowOrder = $objDBCD14->queryUniqueObject("SELECT UniqueOrderId,OC.CartId as 'OrderItemId', O.OrderId, O.CustomerId, OPP.ProductName as 'NameOfService', OrderAmount as 'Amount', 'tbl_gf_orders' as 'table', PaymentId as 'InvoiceId' , OP.OrderPaymentId, PM.PaymentMethod , RequestedAt, IsRetailOrder as 'type', OS.OrderStatus, OS.OrderStatusId FROM `tbl_gf_orders` as O 
	LEFT JOIN `tbl_gf_order_payments` as OP on O.PaymentId = OP.OrderPaymentId
	LEFT JOIN `tbl_gf_payment_methods` as PM on PM.PaymentMethodId = OP.PaymentMethod
	LEFT JOIN `tbl_gf_cart` as OC on OC.OrderId = O.OrderId
	LEFT JOIN `tbl_gf_products` as OPP on OPP.ProductId = OC.ProductId
	LEFT JOIN `tbl_gf_order_status` as OS on OS.OrderStatusId = O.OrderStatusId WHERE O.OrderId = '".$id."' AND O.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' ");
	
	$rowMerchantAsAdminBackend = $objDBCD14->queryUniqueObject("SELECT IsOnline,CustomerId, CONCAT(`FirstName`, ' ', `LastName`) as CustName FROM tbl_gf_customers WHERE CustomerId = 2607");
	
	$user_id_chat_with = $rowMerchantAsAdminBackend->CustomerId;
	$storeName = $rowMerchantAsAdminBackend->CustName;
	$isOnline = $rowMerchantAsAdminBackend->IsOnline;
	
}
else{
	
	
	if(isset($_SESSION['GSM_FUS_ECustomerId'])){
		$objDBCD14->execute("UPDATE tbl_gf_messages SET is_read_inc = '1' WHERE type = 2 AND  incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND order_id = " . $id);
	}
	$rowOrder = $objDBCD14->queryUniqueObject("SELECT SO.StoreId, UniqueOrderId,CT.IsOnline, CONCAT(CT.`FirstName`, ' ', CT.`LastName`) as CustName,SS.CustId,OI.Id as 'OrderItemId', SO.Id as OrderId, SO.CustomerId, SS.ServiceTitle as 'NameOfService', SO.Amount, 'tbl_gf_store_orders' as 'table', InvoiceId, OP.OrderPaymentId, PM.PaymentMethod , RequestedAt , '2' as 'type', OS.OrderStatus, OS.OrderStatusId FROM `tbl_gf_store_orders` as SO 
	LEFT JOIN `tbl_gf_order_payments` as OP on SO.InvoiceId = OP.OrderPaymentId
	LEFT JOIN `tbl_gf_payment_methods` as PM on PM.PaymentMethodId = OP.PaymentMethod
	LEFT JOIN `tbl_gf_store_order_items` as OI on OI.OrderId = SO.Id
	LEFT JOIN `tbl_gf_store_services` as SS on SS.Id = OI.ServiceId
	LEFT JOIN `tbl_gf_order_status` as OS on OS.OrderStatusId = SO.OrderStatusId
	LEFT JOIN `tbl_gf_customers` as CT on CT.CustomerId = SS.CustId
	WHERE SO.Id = '".$id."' AND SO.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	
	
	if($type == 1){
	// save Sender info in variable
	
		$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CT.CustomerId,CT.IsOnline, CONCAT(CT.`FirstName`, ' ', CT.`LastName`) as CustName FROM `tbl_gf_customers` as CT WHERE CustomerId = '".$rowOrder->CustomerId."'");
		
	}
	else if($type == 2){
		// save store info in variable
		
		$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId,IsOnline, CONCAT(`FirstName`, ' ', `LastName`) as CustName FROM `tbl_gf_customers` as CT WHERE CustomerId = '".$rowOrder->StoreId."'");
	}

	
	$user_id_chat_with = $rowOrder->CustId;
	$chatName = $rowOrder->CustName;
	$isOnline = $rowOrder->IsOnline;
	
}

if(!isset($rowOrder->OrderId)){
	$url = getBaseUrl().'shop/history';
	echo "<script>window.location = '".$url."'</script>";	
}

$rs = $objDBCD14->query("SELECT * FROM `tbl_gf_messages` Where order_id = '".$rowOrder->OrderId."' AND type = '".$rowOrder->type."'");


$totalRecords = $objDBCD14->numRows($rs);

include "template$THEME/order_chat.php";
include 'clientfooter.php';
?>
