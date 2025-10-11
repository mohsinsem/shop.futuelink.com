<?php

error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$msgInfo = $searchConcat = $messageRejected = $txtlqry = $fields = $code = '';

$statusId = isset($_REQUEST['statusId']) ? check_input($_REQUEST['statusId'], $objDBCD14->dbh) : '';	  
$customerId = $_SESSION['GSM_FUS_ECustomerId'];
				
$concatMsg = '';
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;


$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
$serviceName   = isset($_REQUEST['txtServiceName']) ? check_input($_REQUEST['txtServiceName'], $objDBCD14->dbh) : '';
$emailOrName   = isset($_REQUEST['txtEmailOrName']) ? check_input($_REQUEST['txtEmailOrName'], $objDBCD14->dbh) : '';
$orderIdAndUniqueNo   = isset($_REQUEST['txtOrderIdAndNumber']) ? check_input($_REQUEST['txtOrderIdAndNumber'], $objDBCD14->dbh) : '';
$orderStatusId   = isset($_REQUEST['status']) ? check_input($_REQUEST['status'], $objDBCD14->dbh) : '';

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

if($serviceName != '')
{
	$searchConcat .= " AND (ss.Id = '".$serviceName."')";
}
if($orderStatusId != '')
{
	$searchConcat .= " AND (so.OrderStatusId = '".$orderStatusId."')";
}
if($emailOrName != '')
{
	$searchConcat .= " AND (c.UserName LIKE '%".$emailOrName."%' || c.FirstName LIKE '%".$emailOrName."%')";
}
if($orderIdAndUniqueNo != '')
{
	$searchConcat .= " AND (so.UniqueOrderId = '".$orderIdAndUniqueNo."' || so.Id  = '".$orderIdAndUniqueNo."' || op.OrderPaymentId  = '".$orderIdAndUniqueNo."')";
}

	
if (isset($_POST['form_submit'])){
	
	//$url = $BASE_URL.'/eorder.php?id='.$_GET['id'].'#tab_2';
	$txtBulkCodeVal 		= isset($_POST['txtBulkCodeVal']) ? check_input($_POST['txtBulkCodeVal'], $objDBCD14->dbh) : '';
	$orderServicesIds 	= isset($_POST['chkReply']) ? $_POST['chkReply'] : array();
	
	if(count($orderServicesIds) < 1){
		$concatMsg .= '<p style="line-height: 1; margin: 0px;">Please Select checkbox<strong></strong></p>';
	}
	else{
		
		foreach($orderServicesIds as $singleValue){
					
			$orderServiceId = $singleValue;
			$serviceDetails = $objDBCD14->queryUniqueObject("SELECT so.UniqueOrderId,c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
			LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
			LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId WHERE oi.Id = '".$orderServiceId."' ");
			
			$uniqueOrderId = $serviceDetails->UniqueOrderId;
			$orderId = $serviceDetails->OrderId;
			$name = $serviceDetails->CustName;
			$email = $serviceDetails->Email;
			$orderNo = $serviceDetails->OrderId;
			$service = $serviceDetails->ServiceTitle;
			$itemId = $serviceDetails->Id;
			$image = 'uplds1/'.$serviceDetails->Pic;
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
			$hstDesc = '(Order# '.$orderId.') Service ('.$service.') has been answered.';
			
			$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$txtBulkCodeVal'");
			
			$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 5 WHERE Id IN ($orderServiceId)");
			$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 2 WHERE Id IN ($orderNo)");
			
			//$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$orderAmount', Description = '$hstDesc', HistoryDtTm = '$dtTm', CreditsLeft = '$userBalance', Comments = '$cmnts', Fee = '0', Type = '1'");
			
			$orderDt = setDtTmWRTYourCountry($objDBCD14);
			acceptedStoreServiceOrder($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL,$itemId);
			
		}
		
		$message = 'Service code has been answered';
	}
	
}

if(isset($_REQUEST['ids']) && $_REQUEST['ids'] != ''){
	
	$orderIds = trim($_REQUEST['ids'],'0,');
	$array = array_map('intval', explode(',', $orderIds));
	$arrayIds = implode("','",$array);
	
	//$selectedIdsQuery = implode(',', array_map('intval', $arrayIds));
	$rsItems = $objDBCD14->query("SELECT c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
	LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
	LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId 
	WHERE so.Id IN ('$arrayIds')");	

	$msgInfo = '';
	while($row = $objDBCD14->fetchNextObject($rsItems)){
		if($row->Id != ''){
			
			$qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
			
			$rowFields = $objDBCD14->query($qryFields);
			$countFields = $objDBCD14->numRows($rowFields);
			$fields = '-';
			if($countFields > 0){
				$fields = '';
				$fieldsFile = '';
				while($rowField = $objDBCD14->fetchNextObject($rowFields)){
					$fields.= ''.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. PHP_EOL;
					
				}
			}
			
			$name = $row->CustName;
			$email = $row->Email;
			$orderNo = $row->OrderId;
			$service = $row->ServiceTitle;
			$image = 'uplds1/'.$row->Pic;
			//$msgInfo .='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fields . '<br/>';
			
			$msgInfo = '';
		}
	}
	
	$msgInfoFinal = str_replace('<br/>',PHP_EOL,$msgInfo);
	
	/* echo $msgInfoFinal;
	exit; */
	
	
}

if(isset($_POST) && isset($_POST['cldFrm']))
{
	$orderServicesIds = isset($_REQUEST['chkReply']) ? $_REQUEST['chkReply'] : 0;
	$selectedCheckBoxesRejected 	= isset($_POST['chkPayments']) ? $_POST['chkPayments'] : '';
	
	if(is_array($orderServicesIds))
	{
		$selectedIds = implode(",", $orderServicesIds);
		$selectedIdsQuery = implode(',', array_map('intval', $orderServicesIds));
		
		$ARR_KEYS = getDataEncKeys($objDBCD14);	
	
		$iValue = 1;
		foreach($orderServicesIds as $singleValue){
			
			$orderServiceId = $singleValue;
			$serviceDetails = $objDBCD14->queryUniqueObject("SELECT so.UniqueOrderId, c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
			LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
			LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId WHERE oi.Id = '".$orderServiceId."' ");
			
			$uniqueOrderId = $serviceDetails->UniqueOrderId;
			$orderId = $serviceDetails->OrderId;
			$name = $serviceDetails->CustName;
			$email = $serviceDetails->Email;
			$orderNo = $serviceDetails->OrderId;
			$service = $serviceDetails->ServiceTitle;
			$itemId = $serviceDetails->Id;
			$image = 'uplds1/'.$serviceDetails->Pic;
				
			if(isset($_POST['txtCode'.$iValue])){
			
				$codes	= isset($_POST['txtCode'.$iValue]) ? check_input($_POST['txtCode'.$iValue], $objDBCD14->dbh) : 0;
				$codes = $codes.PHP_EOL;
				$codesList = explode(PHP_EOL, $codes);
				
				foreach($codesList as $text){
					$text = trim($text, " \t\n\r");
					if(trim($text) != ''){	
						
						$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$text'");
						
						/* 
						// Check if its used in other orders. If yes then dnt re-use it.
						$checkAlreadyUsed = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_order_service_codes WHERE Text LIKE '%$text%' ");
						
						if(isset($checkAlreadyUsed->Id )){
							$concatMsg .= '<p style="line-height: 1;"><strong>'.$text.'</strong> already used</p>';
						}
						else{
							$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$text'");
							//$messageBot = $text;
							//sendBotMessage($customerId,$messageBot,$objDBCD14);
						} 
						*/
						
					}					
				}
			
				$currDtTm = setDtTmWRTYourCountry($objDBCD14);
				$dtTm = setDtTmWRTYourCountry($objDBCD14);
				$hstDesc = '(Order# '.$uniqueOrderId.') Service ('.$service.') has been replied.';
				
				$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 5 WHERE Id IN ($orderServiceId)");
				$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 2 WHERE Id IN ($orderNo)");
				
				//$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$orderAmount', Description = '$hstDesc', HistoryDtTm = '$dtTm', CreditsLeft = '$userBalance', Comments = '$cmnts', Fee = '0', Type = '1'");
				
				$orderDt = setDtTmWRTYourCountry($objDBCD14);
				acceptedStoreServiceOrder($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL,$itemId);
				
			}
			
			$iValue++;
		}
		
		$message = 'Order# '.$uniqueOrderId.' has been replied.';
		
	}
	
	// Rejected
	if($selectedCheckBoxesRejected){
		$orderServicesIds = isset($_REQUEST['chkPayments']) ? $_REQUEST['chkPayments'] : 0;
	
		if(is_array($orderServicesIds))
		{
			$selectedIds = implode(",", $orderServicesIds);
			
			$selectedIdsQuery = implode(',', array_map('intval', $orderServicesIds));
			
			$iValue = 1;
			foreach($selectedCheckBoxesRejected as $singleValue){
				
				$orderServiceId = $singleValue;
				$serviceDetails = $objDBCD14->queryUniqueObject("SELECT c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
				LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
				LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId WHERE oi.Id = '".$orderServiceId."' ");
				
				$orderId = $serviceDetails->OrderId;
				$name = $serviceDetails->CustName;
				$email = $serviceDetails->Email;
				$orderNo = $serviceDetails->OrderId;
				$service = $serviceDetails->ServiceTitle;
				$itemId = $serviceDetails->Id;
				$image = 'uplds1/'.$serviceDetails->Pic;
				
				$orderDt = setDtTmWRTYourCountry($objDBCD14);
				RejectedStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL);
						
				$messageRejected = 'Order(s) Services have been rejected successfully!';
				$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 3 WHERE Id IN ($selectedIdsQuery)");
				$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 3 WHERE Id IN ($orderNo)");
				
				$objDBCD14->execute("DELETE FROM tbl_gf_store_order_service_codes WHERE OrderServiceId = '$orderServiceId'");
				
				if(isset($_POST['txtCode'.$iValue])){
					
					$codes	= isset($_POST['txtCode'.$iValue]) ? check_input($_POST['txtCode'.$iValue], $objDBCD14->dbh) : 0;
					$codes = $codes.PHP_EOL;
					$codesList = explode(PHP_EOL, $codes);
					
					foreach($codesList as $text){
						$text = trim($text, " \t\n\r");
						if(trim($text) != ''){	
							
							// Check if its used in other orders. If yes then dnt re-use it.
							$checkAlreadyUsed = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_order_service_codes WHERE Text LIKE '%$text%' ");
							
							$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$text'");
							
						}					
					}
				}
				
				$iValue++;
			}
		}
	}
	/* 
	echo "<pre>";
	print_r($_POST);
	exit;
	 */
	
}

$concat = '';
if(isset($_REQUEST['oIds']) && $_REQUEST['oIds'] != ''){
	
	$selectedIdsQuery = implode(',', array_map('intval', explode(',',$_REQUEST['oIds'])));
	$concat.= " AND oi.Id IN  ($selectedIdsQuery)";
}
$qry = "SELECT ap.APITitle, oi.ItemAPIId, oi.OrderIdFromServer, so.UniqueOrderId, op.OrderPaymentId,oi.Id as OrderItemId, so.RequestedAt, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId 
LEFT JOIN tbl_gf_api ap on ap.APIId = oi.ItemAPIId 
WHERE so.StoreId = '".$customerId."' {$searchConcat}  AND op.PaymentStatus = 2 AND oi.Status = 4 {$concat}";

$rsDataStoreOrders = $objDBCD14->query($qry);
$countStoreOrders = $objDBCD14->numRows($rsDataStoreOrders);

include "template$THEME/store_order_accepted.php";
include 'footer.php';

?>