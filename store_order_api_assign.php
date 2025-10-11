<?php
error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$messageRejected = '';
$msgInfo = '';
$msgInfoFile = '';
$msgInfoFileAppend = '';
$sId = isset($_REQUEST['sId']) ? check_input($_REQUEST['sId'], $objDBCD14->dbh) : '';	  
$statusId = isset($_REQUEST['statusId']) ? check_input($_REQUEST['statusId'], $objDBCD14->dbh) : '';	  
$customerId = $_SESSION['GSM_FUS_ECustomerId'];
$rsDetails = $objDBCD14->queryUniqueObject("SELECT Id,ServiceTitle,DeliveryTime from tbl_gf_store_services Where Id = '".$sId."'");
				
$backBtn = '';
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;

if(isset($_POST) && isset($_POST['cldFrm']) && $_POST['cldFrm'] != '')
{
	$orderServicesIds = isset($_REQUEST['chkPayments']) ? $_REQUEST['chkPayments'] : 0;
	
	if (empty($orderServicesIds)) {
		$messageRejected = 'Please select at least one order.';
	}

	if(is_array($orderServicesIds))
	{
		$selectedIds = implode(",", $orderServicesIds);
		
		$selectedIdsQuery = implode(',', array_map('intval', $orderServicesIds));
		
		$ARR_KEYS = getDataEncKeys($objDBCD14);	
		
		// Apply API	
		if($cldFrm == 6){
			// check api and api service
			$apiId 			= isset($_REQUEST['apiId']) ? $_REQUEST['apiId'] : 0;
			$apiServiceId 	= isset($_REQUEST['apiServiceId']) ? $_REQUEST['apiServiceId'] : 0;

			$_SESSION['api_'.$customerId.'_'.$sId] = $apiId;
			$_SESSION['apiServiceId_'.$customerId.'_'.$sId] = $apiServiceId;

			if($apiId == 0 || $apiServiceId == 0){
				$messageRejected = 'Please select API and Service';
			}
			else{
				
				$rsDetailsApi = $objDBCD14->queryUniqueObject("SELECT * from tbl_gf_api Where APIId = '".$apiId."'");
				$apiKey 	 = $rsDetailsApi->APIKey ?? '';
				$apiUrl 	 = $rsDetailsApi->APIURL ?? '';
				$apiUsername = $rsDetailsApi->APIUsername ?? '';

				$arrayIds = implode("','",$orderServicesIds);

				$rsItems = $objDBCD14->query("SELECT c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* ,ss.Id as ServiceId, ss.ServiceTitle ,ss.Pic, so.StoreId FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
				LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
				LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId 
				WHERE oi.Id IN ($selectedIdsQuery)");	
			
				$message = '';
				while($row = $objDBCD14->fetchNextObject($rsItems)){
					if($row->Id != ''){

						// check order fields mappings.
						// Check which api is connected with service, based on that insert values.
						//$rwServiceDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE Id = '$serviceId'");
						//$attachedApi = $rwServiceDetails->APIServiceId ?? '';

						$storeId = $row->StoreId;

						$qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
					
						$rowFields = $objDBCD14->query($qryFields);
						$countFields = $objDBCD14->numRows($rowFields);
						$fields = '-';

						if($countFields > 0){
							$fields = '';
							$fieldsFile = '';
							while($rowField = $objDBCD14->fetchNextObject($rowFields)){
								//$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';

								$keyFormattedAsPerDb = str_replace('_',' ',$rowField->MetaKey);
								
								$rwServiceFields = $objDBCD14->queryUniqueObject("SELECT Id, ParentId, GROUP_CONCAT(APIField) as 'fields'  FROM `tbl_gf_custom_store_fields` WHERE `StoreServiceId` = '$row->ServiceId' AND FieldName = '$keyFormattedAsPerDb'");

								$fields = trim($rwServiceFields->fields, ",");
								$fieldArray = array_map('trim', explode(',', $fields));

								$foundRecord = null;

								foreach ($fieldArray as $single) {
									//$single = $objDBCD14->escape($single); // ✅ escape value
									$sql = "SELECT * 
											FROM tbl_gf_supplier_services_fields 
											WHERE ServiceId = '$apiServiceId' 
											AND CustomerId   = '$storeId' 
											AND LOWER(FieldName) = '$single'";

									$fieldMapingDetails = $objDBCD14->queryUniqueObject($sql);

									if ($fieldMapingDetails) {
										$foundRecord = $fieldMapingDetails; // store in variable
										break; // ✅ stop loop once found
									}
								}
								
								$mappedAPIField = $foundRecord->FieldName ?? '';

								$objDBCD14->execute("UPDATE tbl_gf_store_order_fields SET MappedAPIField = '$mappedAPIField' WHERE Id = '$rowField->Id'");
							}
						}

						$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 1, HiddenStatus = 0, ItemAPIId = '$apiId', ItemAPIServiceId = '$apiServiceId', OrderAPIKey = '$apiKey', OrderAPIURL = '$apiUrl', OrderAPIUserName = '$apiUsername', OrderAPIType = 1 WHERE Id IN ($row->Id)");
					}
				}

				$message = 'Api has been attached to the Order(s) successfully!';
			}
		}
		// Rejected 
		if($cldFrm == 5){
			
			$arrayIds = implode("','",$orderServicesIds);
			$rsItems = $objDBCD14->query("SELECT c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* , ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
			LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
			LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId 
			WHERE oi.Id IN  ($selectedIdsQuery)");	
		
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
							$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
							
						}
					}
					
					$name = $row->CustName;
					$email = $row->Email;
					$orderNo = $row->OrderId;
					$service = $row->ServiceTitle;
					$image = 'uplds1/'.$row->Pic;
					$msgInfo .='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fields . '<br/>';
					
				}
			}
			
			$orderDt = setDtTmWRTYourCountry($objDBCD14);
			RejectedStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL);
					
			$messageRejected = 'Order(s) Services have been rejected successfully!';
			$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 3 WHERE Id IN ($selectedIdsQuery)");
			$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 3 WHERE Id IN ($orderNo)");
		}
		
		// Accepted 
		if($cldFrm == 4){
			
			$arrayIds = implode("','",$orderServicesIds);
			$rsItems = $objDBCD14->query("SELECT c.UserName as Email, CONCAT(c.`FirstName`, ' ', c.`LastName`) as CustName , oi.* ,ss.Id as ServiceId, ss.ServiceTitle ,ss.Pic FROM `tbl_gf_store_order_items` as oi LEFT JOIN tbl_gf_store_services as ss on ss.Id = oi.ServiceId 
			LEFT JOIN tbl_gf_store_orders as so on so.Id = oi.OrderId 
			LEFT JOIN tbl_gf_customers as c on c.CustomerId = so.CustomerId 
			WHERE oi.Id IN ($selectedIdsQuery)");	
		
			$msgInfo = '';
			while($row = $objDBCD14->fetchNextObject($rsItems)){
				if($row->Id != ''){
					
					$qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
					
					$rowFields = $objDBCD14->query($qryFields);
					$countFields = $objDBCD14->numRows($rowFields);
					$fields = '-';
					$fieldsFile = '';
					if($countFields > 0){
						$fields = $fieldsFile = '';
						while($rowField = $objDBCD14->fetchNextObject($rowFields)){
							$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
							
							
							$fieldsFile.= str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue . PHP_EOL;
							
						}
					}
					
					$name = $row->CustName;
					$email = $row->Email;
					$orderNo = $row->OrderId;
					$service = $row->ServiceTitle;
					$serviceId = $row->ServiceId;
					$image = 'uplds1/'.$row->Pic;
					$msgInfo .='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fields . '<br/><br/>';
					
					$orderDt = setDtTmWRTYourCountry($objDBCD14);
					//InProcessStoreServicesOrders($email, $name, $service, $orderDt, $objDBCD14, $fields,$orderNo, $image,$BASE_URL);
					
					
					$msgInfoFileAppend .='================================================================================================================ <br/> '.$service . ' - ' . date('Y-m-d H:i:s') .' <br/>================================================================================================================ <br/>' . $fieldsFile . '<br/>';
					
					$msgInfoFile = $msgInfoFileAppend;
				}
			}
			
				
			$message = 'Order(s) Services have been accepted successfully!';
			$objDBCD14->execute("UPDATE tbl_gf_store_order_items SET Status = 4 WHERE Id IN ($selectedIdsQuery)");
			$objDBCD14->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = 4 WHERE Id IN ($orderNo)");
			
			
			$file = "uplds1/store_orders_".date('Y-m-d').".txt";
			$txt = fopen($file, "w") or die("Unable to open file!");
			fwrite($txt, str_replace('<br/>',PHP_EOL,$msgInfoFile));
			fclose($txt);
			
			$link = 'store_order_accepted.php?statusId=4&sId='.$serviceId.'&oIds='.$selectedIds;
			$backBtn = '<a href="'.$link.'" class="btn btn-primary blue">Back to answers</a>';
		}
	}
	
	/* 
	echo "<pre>";
	print_r($_POST);
	exit;
	 */
	
}


$qry = "SELECT so.OrderStatusId, ap.APITitle, oi.OrderIdFromServer, op.OrderPaymentId,oi.Id as OrderItemId, so.RequestedAt, so.UniqueOrderId, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle,ss.DeliveryTime, ss.Pic FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId 
LEFT JOIN tbl_gf_api ap on ap.APIId = oi.ItemAPIId 
WHERE so.StoreId = '".$customerId."' AND ss.Id = '".$sId."' AND op.PaymentStatus = 2 AND oi.Status = 1";

$rsDataStoreOrders = $objDBCD14->query($qry);
$countStoreOrders = $objDBCD14->numRows($rsDataStoreOrders);

include "template$THEME/store_order_api_assign.php";
include 'footer.php';

?>