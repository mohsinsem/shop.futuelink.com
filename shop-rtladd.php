<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
require($BACKEND_FOLDER.'include/php/filemanager.php');

$brandIdDb = $catIdDb = '';

// Default for Digital
$serviceType = $shpType = 1;

if(!isset($_SESSION['GSM_FUS_ECustomerId'])){
	echo 'You dont have access';
	exit;
}
$message = $errorMsg = $file = '';

$arr = getEmailDetails($objDBCD14);
$filemanager = new FileManager();
	
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;
$productTitle = $delTime = $price = $minQty = $maxQty = $details = $existingImage = $description = $message = '';

$customerId = $_SESSION['GSM_FUS_ECustomerId'];
$rwSettings = $objDBCD14->queryUniqueObject("SELECT ServicesOnApproval,SerDisableDays,SerHomeShowPrice FROM tbl_gf_email_settings WHERE Id = '1'");

$rwUser = $objDBCD14->queryUniqueObject("SELECT AllowPublishServToHome,CustomerId,UserName,StoreConcatLink,CONCAT(FirstName,' ',LastName) as 'CustName' FROM tbl_gf_customers WHERE CustomerId = '$customerId'");

$custName = $rwUser->CustName;
$emailMerchant = $rwUser->UserName;
$storeName = $rwUser->StoreConcatLink;
$allowFreePublish = $rwUser->AllowPublishServToHome;

// Override value of user if settings have an option of approval
if($rwSettings->ServicesOnApproval == 1){
	$allowFreePublish = 0;
}
if (isset($_POST['txtTitle']))
{
	$delTime = isset($_POST['txtDeliveryTime']) ? check_input($_POST['txtDeliveryTime'], $objDBCD14->dbh) : '';
	$productTitle = isset($_POST['txtTitle']) ? check_input($_POST['txtTitle'], $objDBCD14->dbh) : '';
	$price = isset($_POST['txtPrice']) ? check_input($_POST['txtPrice'], $objDBCD14->dbh) : '';
	$costPrice = isset($_POST['txtCostPrice']) ? check_input($_POST['txtCostPrice'], $objDBCD14->dbh) : '';
	$minQty = isset($_POST['txtMinQty']) ? check_input($_POST['txtMinQty'], $objDBCD14->dbh) : '';
	$maxQty = isset($_POST['txtMaxQty']) ? check_input($_POST['txtMaxQty'], $objDBCD14->dbh) : '';
	$details = isset($_POST['txtDetails']) ? check_input($_POST['txtDetails'], $objDBCD14->dbh) : '';
	$description = isset($_POST['txtServDescription']) ? check_input($_POST['txtServDescription'], $objDBCD14->dbh) : '';
	$serviceWeight = isset($_POST['serviceWeight']) ? check_input($_POST['serviceWeight'], $objDBCD14->dbh) : '';
	$showSiteHome = isset($_POST['isShowMAinSiteHome']) ? 1 : '';
	$serviceType = isset($_POST['serviceType']) ? $_POST['serviceType'] : 1;
	$shpType = isset($_POST['shpType']) ? $_POST['shpType'] : 1;

	//$showSiteBanner = isset($_POST['isShowMAinSiteBanner']) ? 1 : '';
	$brandId = isset($_POST['brandId']) ? $_POST['brandId'] : '0';
	
	$apiId = isset($_POST['apiId']) ? $_POST['apiId'] : '0';
	$apiServiceId = isset($_POST['apiServiceId']) ? $_POST['apiServiceId'] : '0';

	if($brandId < 1){
		$brandId = 0;
	}
	
	
	if($_SESSION['EUserName'] == 'info@futuelink.com'){
		$fileExt = $filemanager->getFileExtension("txtImage");
	}
	
	if($id == 0){
		
		$rsCustomerCheck = $objDBCD14->queryUniqueObject("SELECT StoreNoOfProductsCanAdd FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		$totalservicesAllowCheck = $rsCustomerCheck->StoreNoOfProductsCanAdd;
		
		if($price <= 0){
			$errorMsg = 'Sale Price should be greater than 0.';
		}
		else if($costPrice <= 0){
			$errorMsg = 'Cost Price should be greater than 0.';
		}
		else if($totalservicesAllowCheck > 0){
			
			$response = checkBlockWord($productTitle,$objDBCD14,1);
			if($response != 1){
				$errorMsg = $response . ' word is blocked!';
			}
			else{
				
				$slug = strtolower($productTitle);

				// Replace spaces with dashes
				$slug = str_replace(' ', '-', $slug);
			
				// Remove special characters and keep only alphanumeric and dash
				$slug = preg_replace('/[^a-z0-9-]/', '', $slug);
			
				// Remove consecutive dashes
				$slug = preg_replace('/-+/', '-', $slug);
			
				// Trim dashes from the beginning and end
				$slug = trim($slug, '-');
								
				$objDBCD14->execute("INSERT INTO tbl_gf_store_services (ServiceTitle, Price, CostPrice, MinQty, MaxQty, ShortDetails, Description, 
				CustId, DeliveryTime,Status,ServiceType,ShpType,ServiceWeight,Slug, APIId, APIServiceId) VALUES ('$productTitle', '$price', '$costPrice', '$minQty', '$maxQty', '$details', '$description','$customerId','$delTime',2,'$serviceType','$shpType','$serviceWeight','$slug', $apiId, 
				$apiServiceId)");
				$id = $objDBCD14->lastInsertedId();
				
				if($id){
					$slug = $slug.'-'.$id;
	
					$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = StoreNoOfProductsCanAdd - 1 WHERE CustomerId = '$customerId';");
					
					if($showSiteHome == ''){
						$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsShowMAinSiteHome = '0' WHERE Id = '$id'");
					}
					
				}
				$message = 'Service has been saved successfully!';
				
				$IP = $_SERVER['REMOTE_ADDR'];
				
				// Send Email to Admin
				$emailMsg = '<p style="background:#0097d8; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> New Service has been added. 
				<br/>
				Store Link: <a href="'.$BASE_URL.'web/'.$storeName.'" target="_blank" style="color: #f7f7f7; font-weight: 700;"> '.$BASE_URL.'web/'.$storeName.' </a> <br />
				
				<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
				<table width="98%" cellspacing="0" cellpadding="0" border="0">
					<tbody>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Merchant:</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$emailMerchant.'</p>
						  </td>
					   </tr>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Service Name:</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$productTitle.'</p>
						  </td>
					   </tr>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Cost Price:</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.number_format($costPrice,2).' $</p>
						  </td>
					   </tr>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Sale Price:</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.number_format($price,2).' $</p>
						  </td>
					   </tr>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Added At:</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.setDtTmWRTYourCountry($objDBCD14).'</p>
						  </td>
					   </tr>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">IP Address</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$IP.'</p>
						  </td>
					   </tr>
					</tbody>
				</table>
				
				</div>';
				
				sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], '', 'New Store Service '.$arr[2], '', $emailMsg, $objDBCD14);
				sendGeneralEmail($arr[4], $arr[0], $arr[1], '', 'New Store Service '.$arr[2], '', $emailMsg, $objDBCD14);
				
			}
		}
		else{
			$errorMsg = 'your package is expired. Please purchase package to procees. <a href="'.$BASE_URL.'shop-packages.php?type=store'.'"> click here </a>';
		}
	}
	else{
		
		if($price <= 0){
			$errorMsg = 'Sale Price should be greater than 0.';
		}
		else if($costPrice <= 0){
			$errorMsg = 'Cost Price should be greater than 0.';
		}
		else{
			
			$response = checkBlockWord($productTitle,$objDBCD14,1);
			if($response != 1){
				$errorMsg = $response . ' word is blocked!';
			}
			else{
				
				$objDBCD14->execute("UPDATE tbl_gf_store_services SET ServiceTitle = '$productTitle', Price = '$price', CostPrice = '$costPrice', MinQty = '$minQty', MaxQty = '$maxQty', ShortDetails = '$details' , Description = '$description', DeliveryTime = '$delTime', ServiceType = '$serviceType' ,ShpType = '$shpType', ServiceWeight = '$serviceWeight', APIId = '$apiId', APIServiceId = '$apiServiceId' WHERE Id = '$id'");
				
				if($showSiteHome == ''){
					$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsShowMAinSiteHome = '0' WHERE Id = '$id'");
				}
					
				$message = 'Service has been updated successfully!';
			}	
		}
		
	}	
	
	if($id){
		//Check if allowed to show home.
	
		if($showSiteHome == 1){
			$rowService = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE Id = '$id' AND CustId = '$customerId'");
			
			if (isset($rowService->Id) && $rowService->Id != '')
			{
				$ARR_KEYS = getDataEncKeys($objDBCD14);
				$rsCredits = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
				
				// Check if free option enable for this merchant.
				if($allowFreePublish == 0){
					// Check User Have enough Balance
					if (isset($rsCredits->Balance) && $rsCredits->Balance != '')
					{
						$balance = decryptFormData($rsCredits->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
					}
					
					if($balance >= $rwSettings->SerHomeShowPrice){
						// Check if days are expired then deduct amount.
						if($rowService->IsShowMAinSiteHome == 0){
							
							// Deduct amount
							$balance = $balance - $rwSettings->SerHomeShowPrice;
							
							$newBalance = encryptFormData($balance, $ARR_KEYS[0], $ARR_KEYS[1]);

							$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$newBalance' WHERE CustomerId = '$customerId'");
							
							$dtTm = setDtTmWRTYourCountry($objDBCD14);
							$hstDesc = '- '. $rwSettings->SerHomeShowPrice . '$ deduct for showing service '.$productTitle.' on home page.';
							
							$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerId', Credits = '$rwSettings->SerHomeShowPrice', Description = '$hstDesc', 
							HistoryDtTm = '$dtTm', CreditsLeft = '$balance'");
							
							$daysToShow = $rwSettings->SerDisableDays;
							// Update Days in Service.
							$objDBCD14->execute("UPDATE tbl_gf_store_services SET DisableFromHomeAfterDays = '$daysToShow' , IsShowMAinSiteHome = 1 WHERE Id = '$id'");
							
							// Send Email to Merchant
							$emailMsg = '<p style="background:#0097d8; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> '.$productTitle.' Service has been pulished to <strong> Main Website </strong> for '.$rwSettings->SerHomeShowPrice.' Days </p>
							<br/>';
							
							sendGeneralEmail($emailMerchant, $arr[0], $arr[1], $custName, ' Publish to Home '.$arr[2], '', $emailMsg, $objDBCD14);
							
							//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $custName, $productTitle . ' Publish to Home '.$arr[2], '', $emailMsg, $objDBCD14);
							
							$emailMsg .= '<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
							<table width="98%" cellspacing="0" cellpadding="0" border="0">
								<tbody>
								   <tr>
									  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
										 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Merchant:</p>
									  </td>
									  <td valign="top" align="left">
										 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$emailMerchant.'</p>
									  </td>
								   </tr>
								   <tr>
									  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
										 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Added At:</p>
									  </td>
									  <td valign="top" align="left">
										 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.setDtTmWRTYourCountry($objDBCD14).'</p>
									  </td>
								   </tr>
								</tbody>
							</table>
							
							</div>';
							
							sendGeneralEmail($arr[4], $arr[0], $arr[1], '', 'Service Publish to Home '.$arr[2], '', $emailMsg, $objDBCD14);
							
						}
					}
					
				}
				else{
					
					if($rowService->IsShowMAinSiteHome == 0){
						// Update Days in Service.
						$objDBCD14->execute("UPDATE tbl_gf_store_services SET DisableFromHomeAfterDays = '10000' , IsShowMAinSiteHome = 1 WHERE Id = '$id'");
						
						// Send Email to Merchant
						$emailMsg = '<p style="background:#0097d8; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> '.$productTitle.' Service has been pulished to <strong> Main Website </strong>  </p> 
						<br/>';
						
						sendGeneralEmail($emailMerchant, $arr[0], $arr[1], $custName, ' Publish to Home '.$arr[2], '', $emailMsg, $objDBCD14);
						
						//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $custName, $productTitle . ' Publish to Home '.$arr[2], '', $emailMsg, $objDBCD14);
						
						$emailMsg .= '<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
						<table width="98%" cellspacing="0" cellpadding="0" border="0">
							<tbody>
							   <tr>
								  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Merchant:</p>
								  </td>
								  <td valign="top" align="left">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$emailMerchant.'</p>
								  </td>
							   </tr>
							   <tr>
								  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Added At:</p>
								  </td>
								  <td valign="top" align="left">
									 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.setDtTmWRTYourCountry($objDBCD14).'</p>
								  </td>
							   </tr>
							</tbody>
						</table>
						
						</div>';
						
						sendGeneralEmail($arr[4], $arr[0], $arr[1], '', 'Service Publish to Home '.$arr[2], '', $emailMsg, $objDBCD14);
					}
				}
				
				
			}
		}
	}
	
	//========================================== ADDING CATEGORIES ==========================================//
	$selectedIds = sizeof($_POST['categories']);
	$strData = '';
	for($k = 0; $k < $selectedIds; $k++)
	{
		if($k > 0)
			$strData .= ',';
		$strData .= "('$id', '".check_input($_POST['categories'][$k], $objDBCD14->dbh)."',$brandId)";
	}
	$objDBCD14->execute("DELETE FROM tbl_gf_store_services_cat WHERE StoreServiceId = '$id'");
	if($strData != '')
	{
		$objDBCD14->execute("INSERT INTO tbl_gf_store_services_cat (StoreServiceId, CategoryId,BrandId) VALUES $strData");
	}
	
	
	if($_SESSION['EUserName'] == 'info@futuelink.com'){
		// Upload Image
		if($fileExt == '.JPG' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.png' || $fileExt == '.gif' || $fileExt == '')
		{
			$bannerId = date('Ymdhis');
			if ($filemanager->getFileName('txtImage') != ''){
				$file =	'store_services/'.$bannerId.$filemanager->getFileExtension("txtImage");
				$filemanager->uploadAs('txtImage', "$UPLOAD_FOLDER$THEME/$file");
			}
		}
	}
	else{
		 
			$destinationFolder = 'uplds1/store_services/';
			
			$imageUrl = $_POST['txtImage'];
			// Validate URL
			if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
				 // Get the file extension from the URL
				$fileExtension = strtolower(pathinfo($imageUrl, PATHINFO_EXTENSION));

				// Validate file extension
				if (!in_array($fileExtension, ['png', 'jpg', 'jpeg'])) {
					$message= 'Invalid file extension. Only PNG, JPG, and JPEG files are allowed.';
				}else{

				// Retrieve the image from the URL
				$imageData = file_get_contents($imageUrl);
				

				$bannerId = date('Ymdhis');
				// Generate a unique file name
				$fileName = $fileNameUnlinkImg = $bannerId . '.' . $fileExtension;
				
				// Save the image to the destination folder
				file_put_contents($destinationFolder . $fileName, $imageData);
				
				
				
				$file =	'store_services/'.'compressed_' . $fileName;

				$fileName = compressImage($destinationFolder . $fileName, $destinationFolder . 'compressed_' . $fileName, 200, 200);
				
				

				$filenameUnlink = 'uplds1/store_services/' . $fileNameUnlinkImg; // Replace with the path to your image file

				if (file_exists($filenameUnlink)) {

					unlink($filenameUnlink);

				}
				
				
			}
           
        }
		
	}
	
	
	if($_POST['fieldType'])
	{
		$fields = $_POST['fieldType'];
		$fieldNames = $_POST['txtFieldName'];
		$descs = $_POST['txtDescription'];
		$apiFields = $_POST['apiField'];
		
		$objDBCD14->execute("DELETE FROM tbl_gf_custom_store_fields WHERE StoreServiceId = '$id'");
		foreach($fields AS $key => $singleField){
			
			$fieldType = isset($singleField) ? check_input($singleField, $objDBCD14->dbh) : '';
			$fieldName = isset($fieldNames[$key]) ? check_input($fieldNames[$key], $objDBCD14->dbh) : '';
			$fieldDescription = isset($descs[$key]) ? check_input($descs[$key], $objDBCD14->dbh) : '';
			$apiField = isset($apiFields[$key]) ? check_input($apiFields[$key], $objDBCD14->dbh) : '';
			
			if($fieldType)
			{
				// This is for parent entry
				$objDBCD14->execute("INSERT INTO tbl_gf_custom_store_fields (StoreServiceId, FieldType, FieldName, FieldDescription, APIField, ParentId) VALUES ('$id','$fieldType','$fieldName','$fieldDescription', '$apiField', 0)");
				$lastFieldId = $objDBCD14->lastInsertedId();	

				$number =  $key+1;
				// get array of api fields.
				if($_POST['apiField_'.$number]){
					
					$childKeys = isset($_POST['apiField_'.$number]) ? $_POST['apiField_'.$number] : array();
					foreach($childKeys as $single){

						if($single != ''){
							
							// This is for child entry
							$objDBCD14->execute("INSERT INTO tbl_gf_custom_store_fields (StoreServiceId, FieldType, FieldName, FieldDescription, APIField, ParentId) VALUES ('$id','$fieldType','$fieldName','$fieldDescription', '$single', '$lastFieldId')");
						}
					}
				}
			}
		}
	}
}

if($file != '')
{
	$objDBCD14->execute("UPDATE tbl_gf_store_services SET Pic = '$file' WHERE Id = '$id'");
}

if($id > 0)
{
	$rowBrand = $objDBCD14->queryUniqueObject("SELECT BrandId,CategoryId FROM tbl_gf_store_services_cat WHERE StoreServiceId = '$id'");
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE Id = '$id' AND CustId = '$customerId'");
	if (isset($row->Id) && $row->Id != '')
	{
		$productTitle = stripslashes($row->ServiceTitle);
		$price = $row->Price;
		$costPrice = $row->CostPrice;
		$minQty = $row->MinQty;
		$maxQty = $row->MaxQty;
		$details = $row->ShortDetails;
		$description = $row->Description;
		$existingImage = $row->Pic;
		$delTime = $row->DeliveryTime;
		$showSiteHome = $row->IsShowMAinSiteHome;
		$showSiteBanner = $row->IsShowMAinSiteBanner;
		$serviceWeight = $row->ServiceWeight;
		$serviceType = isset($row->ServiceType) ? $row->ServiceType : 1;
		$shpType = isset($row->ShpType) ? $row->ShpType : 1;

		$brandIdDb = isset($rowBrand->BrandId) ? $rowBrand->BrandId : '';
		$catIdDb = isset($rowBrand->CategoryId) ? $rowBrand->CategoryId : '';

		$apiId = $row->APIId;
		$apiServiceId = $row->APIServiceId;

		if (isset($_POST['txtTitle']) && $apiServiceId > 0)
		{
			$message .= '<br />Please check if there is any mapping required for custom fields!';
		}
	
	}
	else{
		echo "<script>window.location = '/shop-rtlservices.php'</script>";
		exit;
		
	}
}


/* $rsDataStoreServicesTotal = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' GROUP BY  A.Id ORDER BY A.Id ");
$countStoreTotalServices = $objDBCD14->numRows($rsDataStoreServicesTotal);
 */
 
$rsCustomer = $objDBCD14->queryUniqueObject("SELECT StoreNoOfProductsCanAdd FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
$totalservicesAllow = $rsCustomer->StoreNoOfProductsCanAdd;

 
$rsFields = $objDBCD14->query("SELECT * FROM tbl_gf_custom_store_fields WHERE ParentId = 0 AND StoreServiceId = '$id'");
$totalrsFields = $objDBCD14->numRows($rsFields);


//$apiServiceId 	= isset($_POST['apiServiceId']) ? $_POST['apiServiceId'] : '0';
//$id 			= isset($_POST['id']) ? $_POST['id'] : '0';

$serviceId = 0;

$rsFields1 = $objDBCD14->query("SELECT * FROM tbl_gf_supplier_services_fields WHERE APIId = '$apiId' AND ServiceId = '$apiServiceId' AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ServiceType = '1' ORDER BY Id");
$countFields = $objDBCD14->numRows($rsFields1);

$html = '';	
$i = 0;
if($countFields > 0){
	while($row = $objDBCD14->fetchNextObject($rsFields1))
	{
		$class 		= 'missing';
		$classIcon  = 'clock';
		$fieldName  = $row->FieldName;

		// check if added already.
		if($id > 0){
			$rsCheckFieldDetails = $objDBCD14->queryUniqueObject("SELECT Id FROM tbl_gf_custom_store_fields WHERE StoreServiceId = '$id' AND APIField = '$fieldName'");
			
			if(isset($rsCheckFieldDetails->Id)){
				$class 		= 'present';
				$classIcon  = 'check';
			}
		}
		

		$html.='<li class="'.$class.'">
			<i class="fa fa-'.$classIcon.' status"></i>
			<span class="text">'.$fieldName.'</span>
			<button class="copy-btn" title="Copy field" data-copy="'.$fieldName.'"><i class="fa fa-copy"></i></button>
		</li>';
	}
}

include "template$THEME/shop-rtladd.php";
include 'footer.php';
?>