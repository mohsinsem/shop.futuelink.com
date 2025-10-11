<?php

require('include/php/startsession.php');
include 'header_includes.php';

// This logic is for paytabs only due to auto session expire after payment
if(isset($_REQUEST['text'])){
	
	$decodeText = $_GET['text'];
	$idWithName = base64_decode($_GET['text']);
	$explodedValues = explode('|', $idWithName);
	
	$id = $explodedValues[0];
	$name = $explodedValues[1];
	$invId = $explodedValues[2];
	
	$rsP = $objDBCD14->queryUniqueObject("SELECT GROUP_CONCAT(A.Id) as 'orderIds', A.StoreId,OP.PaymentMethod as 'PaymentMethodId',OP.*,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
	JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
	JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
	WHERE OP.OrderPaymentId = '$invId'");
	
	// For payTabs
	if(isset($rsP->CustomerId) && $rsP->PaymentMethodId == 31){
		
		$customerInfo = $objDBCD14->queryUniqueObject("SELECT StoreConcatLink,CustomerId,FirstName, LastName, UserName,MerchantAccount,  PricePlanId, CONCAT(`FirstName`, ' ', `LastName`) as StoreName, IsOnline, StoreInfoStartTime,StoreInfoEndTime,IsDisableMerchantStore FROM tbl_gf_customers WHERE CustomerId = '".$rsP->CustomerId."' ");
	
		$IP = $_SERVER['REMOTE_ADDR'];
		$_SESSION['GSM_FUS_ECustomerId'] = $customerInfo->CustomerId;
		$_SESSION['EFName'] = stripslashes($customerInfo->FirstName);
		$_SESSION['ELName'] = stripslashes($customerInfo->LastName);
		$_SESSION['EUserName'] = $customerInfo->UserName;
		$_SESSION['EMerchantAccount'] = $customerInfo->MerchantAccount;
		$_SESSION['EUserPriceGroupId'] = $customerInfo->PricePlanId;
		$_SESSION['gsmfsnShop_CSRFToken'] = md5(uniqid(rand(), true));

	}
}

if(!isset($_SESSION['GSM_FUS_ECustomerId']))
{
	echo "<script>window.location = '" . $BASE_URL . "shop-login.php?login_msg=1&redirect=storeUrl'</script>";
}
$msg = $message = $paymentMsg = $errorMsg = $messageShp = '';

$bFName = $bLName = $bMobile = $bAddress = $bCity = $bState = $bZip = $country = '';
$vat = $total = $flat = $radarFee = 0;

$full_link = $_SERVER['REQUEST_URI'];

if (strpos($full_link, 'ct_id') !== false) {
   $planURL =  strip_param_from_url($full_link, 'ct_id' );
}
else{
	$planURL =  $full_link;
}

$full_link_exploded = explode('/',$planURL);


$countStoreTotalServices = 0;

if(isset($full_link_exploded[2])){
	$storeCodeConcat = str_replace('?','',$full_link_exploded[2]);
	
	/* $merchantNameExploded = explode('_',$merchantName);
	
	$firstNameMerchant = $lastNameMerchant = '';
	if(isset($merchantNameExploded[0])){
		$firstNameMerchant = str_replace('-',' ',$merchantNameExploded[0]);
	}
	if(isset($merchantNameExploded[1])){
		$lastNameMerchant = str_replace('?','',$merchantNameExploded[1]);
	}
	if(isset($merchantNameExploded[2])){
		$storeCodeConcat = str_replace('?','',$merchantNameExploded[2]);
	} */
	
	// Get Merchant ID according to above 2 variables.
	
	
	$storeInfo = $objDBCD14->queryUniqueObject("SELECT StoreConcatLink,CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as StoreName, IsOnline, StoreInfoStartTime,StoreInfoEndTime,IsDisableMerchantStore FROM tbl_gf_customers WHERE StoreConcatLink = '".$storeCodeConcat."' ");
	
	if(isset($storeInfo->CustomerId)){
		$storeId = $storeInfo->CustomerId;
		$storeName = $storeName1 = $storeInfo->StoreConcatLink;
	}
}
$customerId = $_SESSION['GSM_FUS_ECustomerId'];
$rowCustomer = $objDBCD14->queryUniqueObject("SELECT IsSumSubVerified, CustomerId, Comments, FirstName, LastName, UserName,Phone,Address,City,State,Zip, Balance,CountryId FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
$ARR_KEYS = getDataEncKeys($objDBCD14);
$userBalance = 0;
if (isset($rowCustomer->Balance) && $rowCustomer->Balance != '')
{
   // user balance
$userBalance = decryptFormData($rowCustomer->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
}

// Remove item from cart
if(isset($_REQUEST['deleteId'])){
	$objDBCD14->execute("DELETE FROM tbl_gf_shipping_addresses WHERE ShipAddressId = '".$_REQUEST['deleteId']."'");
	$messageShp = 'Shipping address deleted successfully.';
}
if(isset($_REQUEST['text'])){

	unset($_SESSION["CART_PRODUCTS_STORE".$storeId]);
	unset($_SESSION['CART_TOTAL']);
	unset($_SESSION['TOTAL_CART_ITEMS']); 
	include("shop_store_order_response.php");
}

if(isset($_POST['txtFName']) && isset($_POST['txtLName']) && isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	if(isset($_POST['txtFName']))
	{	
		$notes = isset($_POST['txtNotes']) ? $purifier->purify(check_input($_POST['txtNotes'], $objDBCD14->dbh)) : '';
		
		// NEW SHIPPING
		$email = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
		$fName = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : '';
		$lName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
		$mobile = isset($_POST['txtMobile']) ? $purifier->purify(check_input($_POST['txtMobile'], $objDBCD14->dbh)) : '';
		$address = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
		$city = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : '';
		$state = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : '';
		$zip = isset($_POST['txtZip']) ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : '';
		$country = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '0';
		$totalAmount = isset($_POST['hdAmnt']) ? $purifier->purify(check_input($_POST['hdAmnt'], $objDBCD14->dbh)) : '0';
		$subTotal = isset($_POST['hdSubAmnt']) ? $purifier->purify(check_input($_POST['hdSubAmnt'], $objDBCD14->dbh)) : '0';
		$allowShipping = isset($_POST['allowShipping']) ? $purifier->purify(check_input($_POST['allowShipping'], $objDBCD14->dbh)) : '0';
		$shippingId = isset($_POST['shippingType']) ? $purifier->purify(check_input($_POST['shippingType'], $objDBCD14->dbh)) : '0';
		
		if($shippingId > 0){
			$orderShipping = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE DisableMethod = 0 AND MethodId = '".$shippingId."'");
		}
		
		$shippingAmt = isset($orderShipping->Price) ? $orderShipping->Price : 0;
		$shippingAdd = isset($_SESSION['searchSession']) ? $_SESSION['searchSession'] : '';
		
		if($country == ''){
			 echo "<script>window.location = ".$planURL.".'?errormsg=Please select Country.'</script>";
			 exit; 
		}
				
		$paymentMethodDt = isset($_POST['pMethod']) ? $purifier->purify(check_input($_POST["pMethod"], $objDBCD14->dbh)) : '1|1';
		$arrPM = explode('|', $paymentMethodDt);
		
		$pMethodType = $arrPM[0];
		$paymentMethod = $arrPM[1];
		
		include($BACKEND_FOLDER."include/php/validation.class.php");
		$objForm = new validation();
		
		if($pMethodType != '')
		{	
			if(trim($fName == ''))
				$errorMsg .= '<p>Please Enter Billing First Name</p>';
			if(trim($lName == ''))
				$errorMsg .= '<p>Please Enter Billing Last Name</p>';
			if(trim($country == ''))
				$errorMsg .= '<p>Please Select Billing Country</p>';
			if(trim($mobile == ''))
				$errorMsg .= '<p>Please Enter Billing Mobile</p>';
			if(trim($address == ''))
				$errorMsg .= '<p>Please Enter Billing Address</p>';
			if(trim($city == ''))
				$errorMsg .= '<p>Please Enter Billing City</p>';
			if(trim($country == ''))
				$errorMsg .= '<p>Please Select Country</p>';
		}
		
		$errorMsg .= $objForm->name_validation($fName, 'First Name', '3', '30');
		$errorMsg .= $objForm->name_validation($lName, 'Last Name', '3', '30');
		
		if($errorMsg == '')
		{
			$fee = 0;
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			$srvcTitle = '';
			//$price = isset($_POST['hdAmnt']) ? $purifier->purify(check_input($_POST['hdAmnt'], $objDBCD14->dbh)) : '0';
			
			$IP = $_SERVER['REMOTE_ADDR'];
	
			$accountId = '';
			$myURL = '';
			$apiPwd = '';
			$rstrctdCurrId = 0;
			$rstrctdCurr = '';
			
			$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT APISignature,PaymentMethodId,PayMethodTypeId, Username, Fee, Flat, RadarFee, APIUsername,APIPassword, IsLiveMode, APIUsernameDev, APIPasswordDev, Description, PaymentMethod, CurrencyAbb, RestrictedCurrency,AllowCountryVat FROM tbl_gf_payment_methods A LEFT JOIN tbl_gf_currency B ON (A.RestrictedCurrency = B.CurrencyId) WHERE PaymentMethodId = '$pMethodType'");
			
			$allowCountryVat = $rowPaymentMethod->AllowCountryVat;
			$paymentMethodId = $rowPaymentMethod->PaymentMethodId;
			$radarFee = $rowPaymentMethod->RadarFee;
			
			$fees = ($totalAmount * ($rowPaymentMethod->Fee ? $rowPaymentMethod->Fee : 0)) / 100;
			$flat = $rowPaymentMethod->Flat;
			$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$country."'");
			if($rowCountryWithVat){
				$vatPercent = $rowCountryWithVat->Vat;
				$vat = ($subTotal * $vatPercent) / 100;
			}
			
			// if (isset($rowCustomer->IsSumSubVerified) && $rowCustomer->IsSumSubVerified == 0){

			// 	$verUrl = 'https://' . $_SERVER['SERVER_NAME'].'/verification/verify.php?tp=1';

			// 	// tp = 1 means its store order 
			// 	echo "<script>window.location = '".$verUrl."'</script>";
			// 	exit;
			// }
			
			// When its wallet check balance in account.
			
			if($pMethodType == 36){
				
				//check balance in wallet.
				if($userBalance < $totalAmount){
					
					$url_no_balance = $planURL.'?errormsg=You dont have enough balance';
					echo "<script>window.location = '".$url_no_balance."'</script>";
					exit; 
				}
			}
			
			$transId = date('Ymdhis');

			$totalAmountFinal = $totalAmount + roundMe($fees);

			// Insert Invoice Details
			$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (TransactionId,RecieverId,IsStore, OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, 
			CustomerId, CustPhone, Fee, BillingFName, BillingLName, BillingPhone, BillingAddress, BillingState, BillingCity, BillingZip,
			BillingCountry,Flat,Vat,RadarFee,ShippingFName,ShippingEmail,ShippingCity,ShippingCountry,ShippingAddress,ShippingPhoneNo,PayerEmail) VALUES ('$transId','$storeId','1', '$subTotal', '$totalAmountFinal', '$fName', '$lName', '".$email."', '$paymentMethodId', '$currDtTm', 
			'".$_SESSION['CurrencyAbb']."', '1', '$customerId', '$mobile', '".roundMe($fees)."', '$fName', '$lName', '$mobile',
			'$address', '$city', '$state', '$zip', '$country', '$flat', '$vat', '$radarFee', '$fName', '".$email."', '$city', '$country', '$address', '$mobile', '".$email."')");
			
			$invId = $objDBCD14->lastInsertedId();		
			if($invId){

				if($invId){
					$detailsLogs = 'Request has been initiated for payment to pay.';
					$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$invId','$detailsLogs')");
				}
				
				
				// Insert Order Items.
				$totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();
				$cartItems = 0;
				$count1 = 1;

				// echo "<pre>";
				// print_r($_SESSION["CART_PRODUCTS_STORE".$storeId]);
				// exit;
				$rsShippingFlat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE IsFlat = 1 AND DisableMethod = 0 AND CustomerId = '".$storeId."' ORDER BY MethodId DESC");

				$shpFeeFlat = isset($rsShippingFlat->Price) ? $rsShippingFlat->Price : '0';
				$shippingIdFlat = isset($rsShippingFlat->MethodId) ? $rsShippingFlat->MethodId : '0';

				$totalShippingPrice = 0;
				$addFlat = 0;

				if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_STORE".$storeId]))
				{
					foreach ($_SESSION["CART_PRODUCTS_STORE".$storeId] as $cartItem)
					{
						
						$apiId = $apiServiceId = 0;
						$price = $cartItem['productPrice'];
						$qty = $cartItem['productQty'];	
						$serviceId = $cartItem['Id'];
						$apiId = $cartItem['apiId'];
						$apiServiceId = $cartItem['apiServiceId'];
						
						// Insert Order in database.
						$uniqueId = 'FL' . date('dis',strtotime(date('d-m-y his'))).rand(1,9);

						$shpWeight = 0;

						// Digital Services
						if(isset($cartItem['serviceType']) && $cartItem['serviceType'] == 1){
							$shippingAdddB = $shippingIdDb = $shippingAmtDb = '';
						 }
						 else{
							$shippingAdddB = isset($_SESSION['searchSession']) ? $_SESSION['searchSession'] : '';
							$shippingIdDb  = $shippingId;

							// Flat
							  if(isset($cartItem['shpType']) && $cartItem['shpType'] == 1){  
								$shippingAmtDb   = ($shpFeeFlat);
								$shippingIdDb    = $shippingIdFlat;
								
								$addFlat = 1;
							  }
							  else if(isset($cartItem['serviceWeight']) && $cartItem['serviceWeight'] > 0){
								 $shippingAmtDb = ($shippingAmt * $cartItem['serviceWeight']) * $qty;
								 $shpWeight = $cartItem['serviceWeight'];

								 $totalShippingPrice += $shippingAmtDb;
							  }
						 }
						
						$objDBCD14->execute("INSERT INTO tbl_gf_store_orders SET OrderStatusId = '1', CustomerId = '$customerId', InvoiceId = '$invId',  Amount = '$price',  OrderAmount = '$price', RequestedAt = '$currDtTm', IP = '$IP', StoreId = '$storeId', UniqueOrderId = '$uniqueId' , ShpId = '$shippingIdDb' , ShpAmount = '$shippingAmtDb' , ShpAddress = '$shippingAdddB', ShpWeight = '$shpWeight' ");

						$orderId = $objDBCD14->lastInsertedId();
						
						$rwAPI = $objDBCD14->queryUniqueObject("SELECT APIKey, APIURL, APIUsername, APIType FROM tbl_gf_api WHERE APIId = '$apiId'");

						$apiKey = $rwAPI->APIKey;
						$apiURL = $rwAPI->APIURL;
						$apiUN = $rwAPI->APIUsername;
						$apiType = $rwAPI->APIType;

						$objDBCD14->execute("INSERT INTO tbl_gf_store_order_items SET OrderId = '$orderId', ServiceId = '$serviceId', Price = '$price', Qty = '$qty', ItemAPIId = '$apiId', 
							ItemAPIServiceId = '$apiServiceId', OrderAPIURL = '$apiURL', 
							OrderAPIUserName = '$apiUN', OrderAPIType = '$apiType', OrderAPIKey = '$apiKey'");

						$orderServiceId = $objDBCD14->lastInsertedId();
							
						// check if service have custom fields
						if(isset($cartItem['custom_fields'.$storeId.'_'.$serviceId])){
							
							foreach ($cartItem['custom_fields'.$storeId.'_'.$serviceId] as $key => $value)
							{
								$mappedAPIField = $cartItem['mapped_api_fields'.$storeId.'_'.$serviceId][$key];

								// Check which api is connected with service, based on that insert values.
								$rwServiceDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE Id = '$serviceId'");
								$attachedApi = $rwServiceDetails->APIServiceId ?? '';

								$keyFormattedAsPerDb = str_replace('_',' ',$key);
								$rwServiceFields = $objDBCD14->queryUniqueObject("SELECT Id, ParentId, GROUP_CONCAT(APIField) as 'fields'  FROM `tbl_gf_custom_store_fields` WHERE `StoreServiceId` = '$serviceId' AND FieldName = '$keyFormattedAsPerDb'");

								$fields = trim($rwServiceFields->fields, ",");
								$fieldArray = array_map('trim', explode(',', $fields));

								$foundRecord = null;

								foreach ($fieldArray as $single) {
									//$single = $objDBCD14->escape($single); // ✅ escape value
									$sql = "SELECT * 
											FROM tbl_gf_supplier_services_fields 
											WHERE ServiceId = '$attachedApi' 
											AND CustomerId   = '$storeId' 
											AND LOWER(FieldName) = '$single'";

									$fieldMapingDetails = $objDBCD14->queryUniqueObject($sql);

									if ($fieldMapingDetails) {
										$foundRecord = $fieldMapingDetails; // store in variable
										break; // ✅ stop loop once found
									}
								}
								
								$mappedAPIField = $foundRecord->FieldName ?? '';
								
								$objDBCD14->execute("INSERT INTO tbl_gf_store_order_fields SET OrderServiceId = '$orderServiceId', MetaKey = '$key', MetaValue = '$value', MappedAPIField = '$mappedAPIField'");
							}	
						}

					}
					
				   if($addFlat == 1){
					   $totalShippingPrice += $shpFeeFlat;
				   }
				   
					// Update Shipping Price
					$objDBCD14->execute("UPDATE tbl_gf_order_payments SET ShippingAmount = '$totalShippingPrice' WHERE OrderPaymentId = '$invId'");
				
					if($paymentMethodId == 36){
						
						// if its wallet make payment status 2(PAID)
						$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentStatus = '2' WHERE OrderPaymentId = '$invId'");
						
						unset($_SESSION["CART_PRODUCTS_STORE".$storeId]);
						// deduct balance from wallet.
						
						$cmnts = 'Order Invoice# ' . $invId;
						
						// Detuct balance from user accout
						updateCustomerBalance($invId, $customerId, 'order-rebate', $objDBCD14,'',$cmnts,'',2);
						
						// Add balance to store owner.
						updateCustomerBalance($invId, $storeId, 'add-order-payment', $objDBCD14,'',$cmnts,'',2);
						
						$arr = getEmailDetails($objDBCD14);
						newShopStoreOrderEmail($orderId, $arr, $objDBCD14, '',$BASE_URL);

						$urlSuccess = $BASE_URL.'shop/history?invId='.$invId;
						$message = " Payment has been completed successfully! ";
						
						$siteUrlWithMsg = $BASE_URL.'shop/checkout?msg='.$message.'&invId='.$invId;

						echo "<script>window.location = '" . $siteUrlWithMsg . "'</script>";
						exit;

					}
				}
			}
			
			if($pMethodType == '31')
			{
				//header('Access-Control-Allow-Origin: *'); 

				// ==================================
				// Paytabs
				// ==================================
				
				$rstrctdCurrId = 2;
				if($rstrctdCurrId > 0)
				{
					$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
					if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
					{
						$cCurr = $rwCurr->CurrencyAbb;
						$cRate = $rwCurr->ConversionRate;
					}
					$INV_CURRENCY = $cCurr;
					$INV_AMOUNT = roundMe($totalAmount * $cRate);
					$totalAmountAED = number_format($INV_AMOUNT, 2);	
				}
				
				 $serverKey = $rowPaymentMethod->APISignature;
				 $profile_id = $rowPaymentMethod->APIUsername;
				 
				 $url = 'https://secure.paytabs.com/payment/request';
				 
				 $tran_type = 'sale';
				 $tran_class = 'ecom';
				 //$cart_id = '4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca';
				 $cart_id = date('YmdHis').'-'.$totalAmount;
				 $cart_description = 'Futuelink Store Order amount $' . $totalAmount;
				 $cart_currency = 'AED';
				 //$callback = $siteUrl.'yourcallback.php';
				 //$return = $siteUrl.'paytabs_payments/response_paytabs_site.php';
				 
				 $idWithName = $_SESSION['GSM_FUS_ECustomerId'];
				 $return = $BASE_URL.trim($planURL,'/').'?text='.base64_encode($idWithName.'|'.$totalAmount.'|'.$invId);
				 
				 $ch = curl_init();
				 
				 $fields = array( 'profile_id'=>$profile_id
				 , 'tran_type'=>$tran_type 
				 , 'tran_class'=>$tran_class 
				 , 'cart_id'=>$cart_id 
				 , 'cart_description'=>$cart_description
				 , 'cart_currency'=>$cart_currency 
				 , 'cart_amount'=>$totalAmountAED  
				 , 'callback'=>'' 
				 , 'return'=>$return,
					 "customer_details" => array (		            
						"street1" => $address,  
						 "city" => $city,
						 "country" => $country,
						 "email" =>  $email,            
						 "full_name" =>  $fName . ' ' .$lName,            
						 "name" =>  $fName,
						 "phone" => $mobile,            
						 "state" => '',
						 "province" => "ON",
						 "zip" => ''
					 ),
					 "shipping_details" => array (            
						"city" => $city,            
						"country" => "",            
						"email" =>  $email,            
						"full_name" =>  $fName . ' ' .$lName,            
						"name" =>  $fName,        
						"phone" => $phone,            
						"state" => '',           
						"province" => "ON",			
						"street1" => $address,            
						"zip" => $zip
					 ));
				
				 $json_encode = json_encode($fields);
				
				 curl_setopt($ch, CURLOPT_URL, $url);
				 curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
				 curl_setopt($ch, CURLOPT_POST, 1);            //0 for a get request
				 curl_setopt($ch,CURLOPT_POSTFIELDS,$json_encode);
				 
				 $headers = array();
				 $headers[] = 'Authorization: '. $serverKey;
				 $headers[] = 'Content-Type: application/json';
				 curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
				 $result = curl_exec($ch);
				 $resultDecode = json_decode($result);
				
				 if (curl_errno($ch)) {
					 echo 'Error:' . curl_error($ch);
				 }
				 else{	
					//session_start();  
					//$_SESSION['amountPayTabs'] = $amountPayTabs;
					header("location:".$resultDecode->redirect_url."");
				 }
				 curl_close($ch);
				 exit();
			}

			else if($pMethodType == '48'){
				
				$mode = $rowPaymentMethod->IsLiveMode;
				
				if($mode == 1){
					$Password = $rowPaymentMethod->APIUsername;
					$HashKey = $rowPaymentMethod->APIPassword;
					$domainPayment = 'payments';
				}
				else{
					$Password = $rowPaymentMethod->APIUsernameDev;
					$HashKey = $rowPaymentMethod->APIPasswordDev;
					$domainPayment = 'sandbox';
				}

				$rwCurrPkr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = 3");
				if (isset($rwCurrPkr->CurrencyAbb) && $rwCurrPkr->CurrencyAbb != '')
				{
					$cCurrrwCurrPkr = $rwCurrPkr->CurrencyAbb;
					$cRaterwCurrPkr = $rwCurrPkr->ConversionRate;
				}
				

				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '' WHERE OrderPaymentId = '$invId'");
				

				// Jazzcash
				$MerchantID = $rowPaymentMethod->Username; //'MC114923';
				//$Password = 's2t89t20vt';
				//$HashKey = 'yy81w311a0';
				$ReturnURL = $BASE_URL."jazzcash-api/jazzcashipn.php";
				
				// *** for sandbox testing environment
				$PostURL = "https://".$domainPayment.".jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/";
				// *** for production environment
				//$PostURL = "https://payments.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform";
				
				date_default_timezone_set("Asia/karachi");
				$Amount = roundMe($totalAmountFinal * $cRaterwCurrPkr); //The last two digits will be treated as decimal, so multiply the product

				//echo $totalAmountFinal . ' - ' . $cRaterwCurrPkr . ' - ' .  $Amount;
				//exit;

				$Amount = round($Amount) * 100;
				
				//$Amount		= 1 * 100;
				$BillReference = "billRef"; //use AlphaNumeric only
				$Description = "Services Order Invoice# " . $invId; //use AlphaNumeric only
				$Language = "EN"; // do not change it
				$TxnCurrency = "PKR"; // do not change it
				
				$TxnDateTime = date('YmdHis'); // use Pakistan Time Zone GMT+5
				$TxnExpiryDateTime = date('YmdHis', strtotime('+3 Days')	);
				$TxnRefNumber = "T" . date('YmdHis') . mt_rand(10, 100);
				$TxnType = "MPAY"; // For card payments
				$Version = '1.1';
				$SubMerchantID = ""; // Leave it empty
				$BankID = ""; // Leave it empty
				$ProductID = ""; // Leave it empty
				$ppmpf_1 = $invId; // use to store extra details (use AlphaNumeric only)
				$ppmpf_2 = $orderId; // use to store extra details (use AlphaNumeric only)
				$ppmpf_3 = ""; // use to store extra details (use AlphaNumeric only)
				$ppmpf_4 = ""; // use to store extra details (use AlphaNumeric only)
				$ppmpf_5 = ""; // use to store extra details (use AlphaNumeric only)
				$HashArray = [$Amount, $BankID, $BillReference, $Description, $Language, $MerchantID,
				$Password, $ProductID, $ReturnURL, $TxnCurrency, $TxnDateTime, $TxnExpiryDateTime,
				$TxnRefNumber, $TxnType, $Version, $ppmpf_1, $ppmpf_2, $ppmpf_3, $ppmpf_4,
				$ppmpf_5];
				$SortedArray = $HashKey;
				for ($i = 0; $i < count($HashArray); $i++) {
				if ($HashArray[$i] != 'undefined' and $HashArray[$i] != null and $HashArray[$i] != "") {
				$SortedArray .= "&" . $HashArray[$i];
				}
				}
				
				$Securehash = hash_hmac('sha256', $SortedArray, $HashKey);
				

				echo '<div id="header">
					<form method="post" action="'.$PostURL.'" id="frmMyOrder" />
					<input type="hidden" name="pp_Version" value="'.$Version.'" />
					<input type="hidden" name="pp_TxnType" placeholder="TxnType" value="'.$TxnType.'" />
					<input type="hidden" name="pp_Language" value="'.$Language.'" />
					<input type="hidden" name="pp_MerchantID" value="'.$MerchantID.'" />
					<input type="hidden" name="pp_SubMerchantID" value="'.$SubMerchantID.'" />
					<input type="hidden" name="pp_Password" value="'.$Password.'" />
					<input type="hidden" name="pp_TxnRefNo" value="'.$TxnRefNumber.'" />
					<input type="hidden" name="pp_Amount" value="'.$Amount.'" />
					<input type="hidden" name="pp_TxnCurrency" value="'.$TxnCurrency.'" />
					<input type="hidden" name="pp_TxnDateTime" value="'.$TxnDateTime.'" />
					<input type="hidden" name="pp_BillReference" value="'.$BillReference.'" />

					<input type="hidden" name="pp_Description" value="'.$Description.'" />
					<input type="hidden" id="pp_BankID" name="pp_BankID" value="'.$BankID.'">
					<input type="hidden" id="pp_ProductID" name="pp_ProductID" value="'.$ProductID.'">
					<input type="hidden" name="pp_TxnExpiryDateTime" value="'.$TxnExpiryDateTime.'" />
					<input type="hidden" name="pp_ReturnURL" value="'.$ReturnURL.'" />
					<input type="hidden" name="pp_SecureHash" value="'.$Securehash.'" />
					<input type="hidden" name="ppmpf_1" placeholder="ppmpf_1" value="'.$ppmpf_1.'" />
					<input type="hidden" name="ppmpf_2" placeholder="ppmpf_2" value="'.$ppmpf_2.'" />
					<input type="hidden" name="ppmpf_3" placeholder="ppmpf_3" value="'.$ppmpf_3.'" />
					<input type="hidden" name="ppmpf_4" placeholder="ppmpf_4" value="'.$ppmpf_4.'" />
					<input type="hidden" name="ppmpf_5" placeholder="ppmpf_5" value="'.$ppmpf_5.'" /><br> <br> <br>
					</form>
				</div>
				<script language="javascript" type="text/javascript">document.getElementById("frmMyOrder").submit();</script>';
				exit;
			}
			
			else if($pMethodType == '45'){

				// Gate IO
				$jsonId = base64_encode($invId);
				
				$tronUrl = $BASE_URL.'gate-io-currencies.php?invId='.$jsonId;

				echo "<script>window.location.href = '".$tronUrl."'</script>";
				exit;

			}

			else if($pMethodType == '38')// Stripe
			{
				if (isset($rowPaymentMethod->APIUsername) && $rowPaymentMethod->APIUsername != '')
				{
					/* $API_USERNAME = 'sk_test_51J4NTYA8qNTXI8h0X7b1kMVIfLArvAyIaEQ2J2WWV9vImP7nHNGFf9qbUqoAeDewBrwaU0gOouP2GqiqAO4qHPC100b5owFf9x'; // This is secret key
					$API_PASSWORD = 'pk_test_51J4NTYA8qNTXI8h0Lwg1QsuU8VnYcvwY3raXmYjR41KC256us6RjFL2BygfcgICyo2rxlKfdl1kcGjWGWWBvM73x00gxh6PVep'; // This is Publich key
					require_once('stripe_new/keys.php'); */
					
					$API_USERNAME = stripslashes($rowPaymentMethod->APIUsername); // This is secret key
					$API_PASSWORD = stripslashes($rowPaymentMethod->APIPassword); // This is Publich key
				}
				
				$rstrctdCurrId = 2;
				if($rstrctdCurrId > 0)
				{
					$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
					if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
					{
						$cCurr = $rwCurr->CurrencyAbb;
						$cRate = $rwCurr->ConversionRate;
					}
					$INV_CURRENCY = $cCurr;
					$INV_AMOUNT = roundMe($totalAmount * $cRate);
					$totalAmountAED = number_format($INV_AMOUNT, 2);	
				}
				
				// echo @$BASE_URL.'web/'.$storeName.'/stripecheckout/stripe_new/store_stripe.php';
				// exit;

				echo '<div>
					<form name="frmMyOrder" id="frmMyOrder" action="'.@$BASE_URL.'web/'.$storeName.'/stripecheckout/stripe_new/store_stripe.php" method="POST">
						<input type="hidden" name="customer_email" value="'.$email.'"/>
						<input type="hidden" name="order_id" value="'.$orderId.'"/>
						<input type="hidden" name="pMId" value="'.$pMethodType.'"/>
						<input type="hidden" name="storeName" value="'.$storeName.'"/>
					</form>
				</div><script language="javascript" type="text/javascript">document.getElementById("frmMyOrder").submit();</script>';
				exit;
				
			}
			else if($pMethodType == '28')// Rakbank
			{
				
				//$API_USERNAME = stripslashes($rowPaymentMethod->APIUsername);
				//$API_PASSWORD = stripslashes($rowPaymentMethod->APIPassword);

				$mode = $rowPaymentMethod->IsLiveMode;
				if($mode == 1){
					$API_USERNAME = $rowPaymentMethod->APIUsername;
					$API_PASSWORD = $rowPaymentMethod->APIPassword;
					$domainPayment = 'rakbankpay-nam.gateway';
					$version = '81';
				}
				else{
					$API_USERNAME = $rowPaymentMethod->APIUsernameDev;
					$API_PASSWORD = $rowPaymentMethod->APIPasswordDev;
					$domainPayment = 'rakbankpay-nam.gateway';
					$version = '81';
				}

				$rstrctdCurrId = 2;
				 if($rstrctdCurrId > 0)
					{
						$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
						if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
						{
							$cCurr = $rwCurr->CurrencyAbb;
							$cRate = $rwCurr->ConversionRate;
						}
						$INV_CURRENCY = $cCurr;
						$INV_AMOUNT = roundMe($totalAmountFinal * $cRate);
						$totalAmountAED = number_format($INV_AMOUNT, 2);
				 }
				 
				$_SESSION['API_UserName'] = $API_USERNAME;
				$_SESSION['API_Password'] = $API_PASSWORD;
				
				$authorization = base64_encode('merchant.'.$API_USERNAME.':'.$API_PASSWORD);
				$session_id	= $_SESSION['session_id'];
				unset($_SESSION['session_id']);
				unset($_SESSION['session_version']);

				$curl = curl_init();
				
				
				//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session';
				//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/71/merchant/'.$API_USERNAME.'/session';
				// authorization Key will be generated base64_encode merchant.MerchantID:Password
				
				$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_USERNAME.'/session';
				
				$random_id = $invId;
				
				/* 	
				curl_setopt_array($curl, array(
				  CURLOPT_URL => $url_curl,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => "",
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 30,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => "POST",
				  CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",
				  CURLOPT_HTTPHEADER => array(
					"authorization: Basic " . $authorization,
					"cache-control: no-cache",
					"content-type: application/json"
				  ),
				)); */
				
				$details = 'Store order Invoice #' .$invId;

				$uniqueNumber = strtoupper('FT-STORE-'.date('dM').$invId);

				curl_setopt_array($curl, array(
				  CURLOPT_URL => $url_curl,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => "",
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 30,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => "POST",
				  //CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",
				  
				  CURLOPT_POSTFIELDS => '{ "apiOperation": "INITIATE_CHECKOUT", "interaction": { "cancelUrl": "'.$BASE_URL.'", "merchant": { "name": "'.$fName.'", "email": "'.$email.'", "phone": "'.$mobile.'" , "address": {"line1":"'.$address.'"} },  "operation": "PURCHASE","displayControl": { "billingAddress": "HIDE", "shipping": "HIDE" }, "returnUrl": "'.$BASE_URL.'/rakbankLatestResponse.php" }, "billing" : { "address" : { "city": "'.$city.'" } } , "order": { "amount": "'.$totalAmountAED.'", "currency": "AED", "description": "'.$details.'", "id": "'.$uniqueNumber.'" } }',
				  CURLOPT_HTTPHEADER => array(
					"authorization: Basic " . $authorization,
					"cache-control: no-cache",
					"content-type: application/json"
				  ),
				));
				

				$response = curl_exec($curl);
			
				$err = curl_error($curl);

				curl_close($curl);

				if ($err) {
				  echo "cURL Error #:" . $err;
				} else {
				  $response;
				}

				$responseDecode = json_decode($response);
				
				$session_id = $responseDecode->session->id;
				$version = $responseDecode->session->version;

				$_SESSION['session_id'] 		= $session_id;
				$_SESSION['session_version'] 	= $version;
				$_SESSION['amount'] 			= roundMe($totalAmountAED);
				$_SESSION['fee'] 				= 0;
				$_SESSION['currency'] 			= '$';
				$_SESSION['invId_Order_rakbank'] 		= $invId;
				$_SESSION['orderId_rakbank'] 	= $orderId;
				
				
				$versionId 			= '';
				$successIndicator 	= '';

				if(isset($responseDecode->session)){
		
					$versionId			= $responseDecode->session->version;
					$successIndicator	= $responseDecode->successIndicator;

					$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OrderNoCustom = '$uniqueNumber' , RakSessionId = '$session_id' , RakIndicator = '$successIndicator'  , RakPaymentVersion = '$versionId' WHERE OrderPaymentId = '$invId'");
				}
				
				if($responseDecode->session->id){
					$url_rak = $BASE_URL . 'store-rakbank.php';
					echo "<script>window.location = '".$url_rak."'</script>";
				}
				else{
					echo "<script>window.location = 'storecheckout'</script>";
				}
			}
			else if($pMethodType == '41') //FomoPay - Binance Pay New
			  {
			   
			   $rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 41");
			   $payTypeId = $pMethodType;
			   $description = 'Futuelink Store Order, Invoice# ' . $invId;
			   
			   $return_url = getBaseUrl().'callback_binance_store_checkout.php?event=return';
			   $cancel_url = getBaseUrl().'callback_binance_store_checkout.php?event=cancel';
			   $nonce = nonce();
			   $timestamp = round(microtime(true) * 1000);
			   $api_key = $rowPaymentMethod->APIUsername;
			   $secret_key = $rowPaymentMethod->APIPassword;
			   $currency = 'USDT';
			   $shpIp = $_SERVER['REMOTE_ADDR'];
			   $productName = 'Futuelink Shop Order, Invoice# ' . $invId;
			   
			   $merchantTradeNo = time();
			   $objDBCD14->execute("UPDATE tbl_gf_order_payments SET MerchantTradeNoBinance = '$merchantTradeNo' WHERE OrderPaymentId = '$invId'");
			   $response = create_order_binance($merchantTradeNo, $totalAmount, $currency,$description,$productName,$invId,$return_url,$cancel_url,$nonce,$timestamp,$secret_key,$api_key);
			   
			   if($response['status'] == 'SUCCESS'){
				   
				   $checkoutUrl = $response['data']['checkoutUrl'];
				   $expireTime = $response['data']['expireTime'];
				   $expireTimeMinutes = date('m',$expireTime); 
				   echo '<script>window.location.href = "'.$checkoutUrl.'";</script>';
				   exit;
			   
			   }
		    }
			
			//$arr = getEmailDetails($objDBCD14);
			//newShopStoreOrderEmail($orderId, $arr, $objDBCD14, 'ahmedjavedsw15@gmail.com');
			
			//$urlSuccess = $BASE_URL.'shop/history?invId='.$invId;
			//$message = "Order has been placed successfully. Please <a href='".$urlSuccess."'> click here</a> to check order details!";

			
			$urlSuccess = $BASE_URL.'shop/history?invId='.$invId;
			$message = "Order has been placed successfully. Please <a href='".$urlSuccess."'> click here</a> to check order details!";

		}
	}
	else
		$errorMsg = '<p>Your shopping cart is empty!</p>';
}
include 'shop-header.php';

$rsCountries = $objDBCD14->query("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country");
//$IP = $_SERVER['REMOTE_ADDR'];
$IP = getRealUserIp();
$countryISO = '';
if($IP != '')
	$countryISO = getLocationInfoByIp($IP);

$customerId = $_SESSION['GSM_FUS_ECustomerId'];
$rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, Comments, FirstName, LastName, UserName, Phone, Address, State, City, Zip, tbl_gf_customers.CountryId,ISO,StoreConcatLink FROM tbl_gf_customers LEFT JOIN tbl_gf_countries on tbl_gf_customers.CountryId = tbl_gf_countries.CountryId WHERE CustomerId = '$customerId'");
if(isset($rowUser->CustomerId) && $rowUser->CustomerId != '')
{
//			$IP = $_SERVER['REMOTE_ADDR'];
	$customerId = $rowUser->CustomerId;
	$fName = stripslashes($rowUser->FirstName);
	$lName = stripslashes($rowUser->LastName);
	$userEmail = $rowUser->UserName;
	$mobile = $rowUser->Phone;
	$address = $rowUser->Address;
	$state = $rowUser->State;
	$city = $rowUser->City;
	$zip = $rowUser->Zip;
	$countryId = $rowUser->CountryId;
	$countryISO = $rowUser->ISO;
	//$storeName = $rowUser->StoreConcatLink;
}	

$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits FROM tbl_gf_payment_methods 
				WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE IsShopCheckout = 1 AND CustomerId = '".$storeId."') ORDER BY OrderBy");
$totalPmntMthdscust = $objDBCD14->numRows($rsPMethods);	

$rsShippingPMethods = $objDBCD14->query("SELECT * FROM tbl_gf_shipping_method WHERE IsFlat = 0 AND DisableMethod = 0 AND CustomerId = '".$storeId."' ORDER BY MethodId DESC");
$totalShippings = $objDBCD14->numRows($rsShippingPMethods);	

$rsShippingFirst = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE IsFlat = 0 AND DisableMethod = 0 AND CustomerId = '".$storeId."' ORDER BY MethodId DESC");

$shpFee = isset($rsShippingFirst->Price) ? $rsShippingFirst->Price : '0';
$shpId = isset($rsShippingFirst->MethodId) ? $rsShippingFirst->MethodId : '';

$rsShippingFlat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE IsFlat = 1 AND DisableMethod = 0 AND CustomerId = '".$storeId."' ORDER BY MethodId DESC");

$shpFeeFlat = isset($rsShippingFlat->Price) ? $rsShippingFlat->Price : '0';
$shippingIdFlat = isset($rsShippingFlat->MethodId) ? $rsShippingFlat->MethodId : '0';

include "template$THEME/store-checkout.php";
include 'footer.php';
?>

<script language="javascript" src="<? echo $BASE_URL;?>include/js/modules/scheckout.js?v=<?=filemtime('include/js/modules/scheckout.js');?>"></script>
<!--
<link rel="stylesheet" href="<? //echo $BASE_URL;?>template1/js/select2/select2.css">
<script src="<? //echo $BASE_URL;?>template1/js/select2/select2.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
	$('select').select2();
});
</script>
-->