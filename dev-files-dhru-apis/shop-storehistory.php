<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$isRetail = 0;

$txtlqry = $searchConcat = $searchText = '';
$page_name = $_SERVER['PHP_SELF'];

				
$fields = $msgInfo = $msgInfoFile = $concatMsg = '';

$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;


if(isset($_POST) && isset($_POST['cldFrm']))
{
	$orderServiceId = isset($_REQUEST['chkPayments']) ? $_REQUEST['chkPayments'] : 0;
	
	// Accepted
	if($cldFrm == 4)
	{
		
		$ARR_KEYS = getDataEncKeys($objDBCD14);	
		$serviceDetails = $objDBCD14->queryUniqueObject("SELECT so.CustomerId,so.StoreId, so.InvoiceId,so.IsOnceDetected,so.IsOnceAdded,so.UniqueOrderId, c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
		LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
		LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId WHERE oi.Id = '".$orderServiceId."' ");
		
		
		$storeId = $serviceDetails->StoreId;
		$customerId = $serviceDetails->CustomerId;
		$invId = $serviceDetails->InvoiceId;
		$uniqueOrderId = $serviceDetails->UniqueOrderId;
		$orderId = $serviceDetails->OrderId;
		$name = $serviceDetails->CustName;
		$email = $serviceDetails->Email;
		$orderNo = $serviceDetails->OrderId;
		$service = $serviceDetails->ServiceTitle;
		$itemId = $serviceDetails->Id;
		$image = 'uplds1/'.$serviceDetails->Pic;
		
		$qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$itemId."' ORDER BY `Id` ASC";
		
		$rowFields = $objDBCD14->query($qryFields);
		$countFields = $objDBCD14->numRows($rowFields);
		$fields = '-';
		$fieldsFile = '';
		if($countFields > 0){
			$fields = '';
			$fieldsFile = '';
			while($rowField = $objDBCD14->fetchNextObject($rowFields)){
				$fields.= ''.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. PHP_EOL;
				
			}
		}
			
		$objDBCD14->execute("DELETE FROM tbl_gf_store_order_service_codes WHERE OrderServiceId = '$orderServiceId'");
		
		if(isset($_POST['txtCode'])){
		
			$codes	= isset($_POST['txtCode']) ? check_input($_POST['txtCode'], $objDBCD14->dbh) : 0;
			$codesList = explode(PHP_EOL, $codes);
			
			foreach($codesList as $text){
				$text = trim($text, " \t\n\r");
				if(trim($text) != ''){	
					
					$text = remove_numbers($text);
					$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$text'");
					
					/* // Check if its used in other orders. If yes then dnt re-use it.
					$checkAlreadyUsed = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_order_service_codes WHERE Text LIKE '%$text%' ");
					
					if(isset($checkAlreadyUsed->Id )){
						$concatMsg .= '<p style="line-height: 1;"><strong>'.$text.'</strong> already used</p>';
					}
					else{
						$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$text'");
						//$messageBot = $text;
						//sendBotMessage($customerId,$messageBot,$objDBCD14);
					} */
					
				}					
			}
		
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
			$hstDesc = '(Order# '.$orderId.') Service ('.$service.') has been answered.';
			
			$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 5 WHERE Id = '.$orderServiceId.'");
			$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 2 WHERE Id = '$orderNo'");
			
			//$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$orderAmount', Description = '$hstDesc', HistoryDtTm = '$dtTm', CreditsLeft = '$userBalance', Comments = '$cmnts', Fee = '0', Type = '1'");
			
			$orderDt = setDtTmWRTYourCountry($objDBCD14);
			acceptedStoreServiceOrder($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL,$itemId);
			
			if($serviceDetails->IsOnceDetected == 1 && $serviceDetails->IsOnceAdded == 0){
				
			   $cmnts = 'Answered '.$service.' Order '.$orderNo.', Invoice# ' . $invId;
				
				// Detuct balance from Customer Accout
			   updateCustomerBalanceForStoreOrder($orderNo, $customerId, 'order-rebate-reject', $objDBCD14,'',$cmnts,'',2);
				
			   // Add balance to Merchant Store Owner Account.
			   updateCustomerBalanceForStoreOrder($orderNo, $storeId, 'add-order-payment-reject', $objDBCD14,'',$cmnts,'',2);
			   
			   $objDBCD14->execute("UPDATE tbl_gf_store_orders SET IsOnceAdded = '1' WHERE Id  = '$orderNo'");
		   }
		   
		   
			//$msgInfo ='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fields . '<br/>';
			
		}
		
		$message = 'Order# '.$uniqueOrderId.' Service code has been replied';
		
		/* $msgInfoFinal = str_replace('<br/>',PHP_EOL,$msgInfo);
		
		$msgInfoFileAppend ='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fieldsFile . '<br/>';
		$msgInfoFile = $msgInfoFileAppend;
					
		$file = "uplds1/store_orders_".date('Y-m-d').".txt";
		$txt = fopen($file, "w") or die("Unable to open file!");
		fwrite($txt, str_replace('<br/>',PHP_EOL,$msgInfoFile));
		fclose($txt); */
		
		
	}
	
	// Rejected
	else if($cldFrm == 5){
		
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
		
		$qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$itemId."' ORDER BY `Id` ASC";
		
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
					
		$orderDt = setDtTmWRTYourCountry($objDBCD14);
		RejectedStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL);
				
		$messageRejected = 'Order# '.$uniqueOrderId .' Service have been rejected successfully!';
		$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 3 WHERE Id = '$orderServiceId'");
		$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 3 WHERE Id = '$orderNo'");
		
		$objDBCD14->execute("DELETE FROM tbl_gf_store_order_service_codes WHERE OrderServiceId = '$orderServiceId'");
		
		
		$codes	= isset($_POST['txtCode']) ? check_input($_POST['txtCode'], $objDBCD14->dbh) : 0;
		$codesList = explode(PHP_EOL, $codes);
		
		foreach($codesList as $text){
			$text = trim($text, " \t\n\r");
			if(trim($text) != ''){	
				
				$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$text'");
				
				/* // Check if its used in other orders. If yes then dnt re-use it.
				$checkAlreadyUsed = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_order_service_codes WHERE Text LIKE '%$text%' ");
				
				if(isset($checkAlreadyUsed->Id )){
					$concatMsg .= '<p style="line-height: 1;"><strong>'.$text.'</strong> already used</p>';
				}
				else{
					$objDBCD14->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '$orderServiceId', Text = '$text'");
					//$messageBot = $text;
					//sendBotMessage($customerId,$messageBot,$objDBCD14);
				} */
				
			}					
		}


		
	}
			
		
}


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

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
$serviceName   = isset($_REQUEST['txtServiceName']) ? check_input($_REQUEST['txtServiceName'], $objDBCD14->dbh) : '';
$emailOrName   = isset($_REQUEST['txtEmailOrName']) ? check_input($_REQUEST['txtEmailOrName'], $objDBCD14->dbh) : '';
$orderIdAndUniqueNo   = isset($_REQUEST['txtOrderIdAndNumber']) ? check_input($_REQUEST['txtOrderIdAndNumber'], $objDBCD14->dbh) : '';
$orderStatusId   = isset($_REQUEST['status']) ? check_input($_REQUEST['status'], $objDBCD14->dbh) : '';
$apiId   = isset($_REQUEST['api_id']) ? check_input($_REQUEST['api_id'], $objDBCD14->dbh) : '';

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
if($apiId != '')
{
	$searchConcat .= " AND (ap.APIId = '".$apiId."')";
}
if($orderStatusId != '')
{
	$searchConcat .= " AND (so.OrderStatusId = '".$orderStatusId."')";
}
if($emailOrName != '')
{
	$searchConcat .= " AND (c.UserName LIKE '%".$emailOrName."%' || c.FirstName LIKE '%".$emailOrName."%' || op.PayerEmail LIKE '%".$emailOrName."%')";
}
if($orderIdAndUniqueNo != '')
{
	$searchConcat .= " AND (so.UniqueOrderId = '".$orderIdAndUniqueNo."' || so.Id  = '".$orderIdAndUniqueNo."' || op.OrderPaymentId  = '".$orderIdAndUniqueNo."')";
}

$customerId = $_SESSION['GSM_FUS_ECustomerId'];

$qry = "SELECT op.OrderPaymentId,ss.Price, so.UniqueOrderId, ss.DeliveryTime, oi.Id as OrderItemId, so.RequestedAt, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , so.OrderStatusId, so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic, ap.APITitle, oi.OrderIdFromServer FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_customers c on c.CustomerId = so.CustomerId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id
LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId  
LEFT JOIN tbl_gf_api ap on ap.APIId = oi.ItemAPIId  
WHERE so.StoreId = '".$customerId."' AND (op.PaymentStatus = 2) {$searchConcat} ORDER BY so.Id DESC";

$rsDataStoreOrders = $objDBCD14->query($qry);
$countStoreOrders = $objDBCD14->numRows($rsDataStoreOrders);

$rsDataStoreServices = $objDBCD14->query("SELECT A.* FROM tbl_gf_store_services A WHERE A.CustId = '$customerId' Order By ServiceTitle ASC");
$countStoreServices = $objDBCD14->numRows($rsDataStoreServices);

$rowApi = $objDBCD14->queryUniqueObject("SELECT COUNT(APIId) AS APIExists FROM tbl_gf_api WHERE CustomerId = '".$customerId."'");

include "template$THEME/shop-storehistory.php";
include 'footer.php';

?>