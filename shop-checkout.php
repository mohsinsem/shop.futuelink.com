<?php

// Commenting this logic, not sure why this is used. 01 OCT 2024

// $storeId = '';
// $storeLink = $BASE_URL.'login';

// if(isset($_SESSION['storeId'])){
// 	$storeId = $_SESSION['storeId'];

// 	$customerInfo = $objDBCD14->queryUniqueObject("SELECT StoreConcatLink,CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as StoreName, IsOnline, StoreInfoStartTime,StoreInfoEndTime,WhatsApp,Telegram,IsDisableMerchantStore FROM tbl_gf_customers WHERE CustomerId = '".$storeId."' ");
	
// 	$storeLink = $BASE_URL.'web/'.$customerInfo->StoreConcatLink.'/storecheckout';
// }

// header("location:".$storeLink."");
// exit;

require('include/php/startsession.php');
include 'header_includes.php';

$storeIdServ = 0;
$totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();	
if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
{
	foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
	{
		$storeIdServ = $cartItem['StoreId'];
	}
}

if(isset($_REQUEST['text'])){
	
	if (isset($_REQUEST["respMessage"]) && $_REQUEST["respMessage"] == 'Authorised' && $_REQUEST["tranRef"] != '' && $_REQUEST["respStatus"] == 'A'){
		
		$decodeText = $_GET['text'];
		$idWithName = base64_decode($_GET['text']);
		$explodedValues = explode('|', $idWithName);
		
		$id = $explodedValues[0];
		$name = $explodedValues[1];
		$invId = $explodedValues[2];
		
		$rsInvDetails = $objDBCD14->queryUniqueObject("SELECT GROUP_CONCAT(A.Id) as 'orderIds', A.StoreId,OP.PaymentMethod as 'PaymentMethodId',OP.*,P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders A 
		JOIN tbl_gf_order_payments OP ON A.InvoiceId = OP.OrderPaymentId 
		JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
		WHERE OP.OrderPaymentId = '$invId'");
		
		$customerIdAutoLogin = $rsInvDetails->CustomerId;
		$rowUser = $objDBCD14->queryUniqueObject("SELECT City,State,Zip,Address,NewSystemEmailSecurity,CustomerId, Comments, FirstName, LastName, UserName, UserPassword, PricePlanId, DisableUser, MerchantAccount,LoginAttempts,CanLoginFrmOtherCntry,GoogleAuth,GAuthSecret,AllowYubikey,YubiKeyClientId,YubiKeyHash FROM tbl_gf_customers WHERE CustomerId = '$customerIdAutoLogin'");
		
		// Unique Login session to check and make login only once in different Systems
		$sessionCode = sha1('futue'.gethostbyaddr($_SERVER['REMOTE_ADDR']).rand_integers(8).$_SERVER['HTTP_USER_AGENT'].'link');
		$objDBCD14->execute("UPDATE tbl_gf_customers SET UserLoginSession = '".$sessionCode."' WHERE CustomerId = '".$rowUser->CustomerId."'");
		
		$_SESSION['GSM_FUS_ECustomerId'] = $rowUser->CustomerId;
		$_SESSION['UserLoginSession'] = $sessionCode;
		$_SESSION['EFName'] = stripslashes($rowUser->FirstName);
		$_SESSION['ELName'] = stripslashes($rowUser->LastName);
		$_SESSION['EUserName'] = $rowUser->UserName;
		$_SESSION['EMerchantAccount'] = $rowUser->MerchantAccount;
		$_SESSION['EUserPriceGroupId'] = $rowUser->PricePlanId;
		$_SESSION['gsmfsnShop_CSRFToken'] = md5(uniqid(rand(), true));
	}
}
				
include 'shop-header.php';

$customerId = $_SESSION['GSM_FUS_ECustomerId'];

$rsCountries = $objDBCD14->query("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country");
//$IP = $_SERVER['REMOTE_ADDR'];
$IP = getRealUserIp();
$countryISO = '';
if($IP != '')
	$countryISO = getLocationInfoByIp($IP);


$rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, Comments, FirstName, LastName, UserName, Phone, Address, State, City, Zip, tbl_gf_customers.CountryId,ISO FROM tbl_gf_customers LEFT JOIN tbl_gf_countries on tbl_gf_customers.CountryId = tbl_gf_countries.CountryId WHERE CustomerId = '$customerId'");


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
}	


$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits FROM tbl_gf_payment_methods 
				WHERE DisablePaymentMethod = 0 AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE IsShopCheckout = 1 AND CustomerId = '".$storeIdServ."') ORDER BY OrderBy");
$totalPmntMthdscust = $objDBCD14->numRows($rsPMethods);	

/* $arr = getEmailDetails($objDBCD14);
newMainSiteShopOrderEmail('30108', $arr, $objDBCD14, '',$BASE_URL);
exit; */
						
if(!isset($_SESSION['GSM_FUS_ECustomerId']))
{
	echo "<script>window.location = '" . $BASE_URL . "shop-login.php?login_msg=1&redirect=webUrl'</script>";
}

$msg = '';
$message = '';
$paymentMsg = '';
$errorMsg = '';
$messageShp = '';
$allowShipping = 0;
$bFName = '';
$bLName = '';
$bMobile = '';
$bAddress = '';
$bCity = '';
$bState = '';
$bZip = '';
$country = '';
$vat = $total = $flat = $radarFee = 0;

$full_link = $_SERVER['REQUEST_URI'];
$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, Comments, FirstName, LastName, UserName,Phone,Address,City,State,Zip, Balance,CountryId FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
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
	
	unset($_SESSION["CART_PRODUCTS_MAINWEB"]);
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
			
			$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT IsLiveMode,APIUsername, APIPassword,APIUsernameDev, APIPasswordDev,APISignatureDev,APISignature,PaymentMethodId,PayMethodTypeId, Username, Fee, Flat, RadarFee, APIUsername,APIPassword, Description, PaymentMethod, CurrencyAbb, RestrictedCurrency,AllowCountryVat FROM tbl_gf_payment_methods A LEFT JOIN tbl_gf_currency B ON (A.RestrictedCurrency = B.CurrencyId) WHERE PaymentMethodId = '$pMethodType'");
			
			$mode 			 = $rowPaymentMethod->IsLiveMode;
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
			
			
			// When its wallet check balance in account.
			if($pMethodType == 36){
				
				//check balance in wallet.
				if($userBalance < $totalAmount){
					
					$url_no_balance = $planURL.'?errormsg=You dont have enough balance';
					echo "<script>window.location = '".$url_no_balance."'</script>";
					exit; 
				}
			}
			
			//
			$totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();

			// Get total items and get there store Ids.
			$storeIds = array();
			if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
			{
				foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
				{
					$storeIds[$cartItem['StoreId']][] = $cartItem;
				}
			}
			
			$transId = date('Ymdhis');
			// Insert Invoice Details
			$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (TransactionId,RecieverId,IsStore, OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, 
			CustomerId, CustPhone, ShippingAmount, Fee, BillingFName, BillingLName, BillingPhone, BillingAddress, BillingState, BillingCity, BillingZip,
			BillingCountry,Flat,Vat,RadarFee,ShippingFName,ShippingEmail,ShippingCity,ShippingCountry,ShippingAddress,ShippingPhoneNo,PayerEmail) VALUES ('$transId','0','1', '$subTotal', '$totalAmount', '$fName', '$lName', '".$email."', '$paymentMethodId', '$currDtTm', 
			'".$_SESSION['CurrencyAbb']."', '1', '$customerId', '$mobile', '".roundMe($totalAmount)."', '".roundMe($fees)."', '$fName', '$lName', '$mobile',
			'$address', '$city', '$state', '$zip', '$country', '$flat', '$vat', '$radarFee', '$fName', '".$email."', '$city', '$country', '$address', '$mobile', '".$email."')");
			
			$invId = $objDBCD14->lastInsertedId();		
			if($invId){
				
				// Insert Order Items.
				
				$cartItems = 0;
				if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
				{
					foreach ($storeIds as $key=>$val){
						
						$objDBCD14->execute("INSERT INTO tbl_gf_store_order_payments SET StoreId = '$key', Amount = '0', PaymentId = '$invId'");
						$orderPaymentId = $objDBCD14->lastInsertedId();
						
						$totalStoreOrderAmount = 0;
						foreach ($val as $cartItem){
							
							$storeId = $cartItem['StoreId'];
							$price = $cartItem['productPrice'];
							$qty = $cartItem['productQty'];	
							$serviceId = $cartItem['Id'];
							
							$totalStoreOrderAmount+= $price*$qty;
							// Insert Order in database.
							$uniqueId = 'FL' . date('dis',strtotime(date('d-m-y his'))).rand(1,9);
							
							$objDBCD14->execute("INSERT INTO tbl_gf_store_orders SET OrderStatusId = '1', CustomerId = '$customerId', InvoiceId = '$invId',  Amount = '$price',  OrderAmount = '$price', RequestedAt = '$currDtTm', IP = '$IP', StoreId = '$storeId', UniqueOrderId = '$uniqueId'");
							$orderId = $objDBCD14->lastInsertedId();
							
							
							$objDBCD14->execute("INSERT INTO tbl_gf_store_order_items SET OrderId = '$orderId', ServiceId = '$serviceId', Price = '$price', Qty = '$qty'");
							$orderServiceId = $objDBCD14->lastInsertedId();
								
							// check if service have custom fields
							if(isset($cartItem['custom_fields_'.$serviceId])){
								
								foreach ($cartItem['custom_fields_'.$serviceId] as $key=>$value)
								{
									$objDBCD14->execute("INSERT INTO tbl_gf_store_order_fields SET OrderServiceId = '$orderServiceId', MetaKey = '$key', MetaValue = '$value'");
								}	
							}
						}
						
						$objDBCD14->execute("UPDATE tbl_gf_store_order_payments SET Amount = '$totalStoreOrderAmount' WHERE Id = '$orderPaymentId'");
					}
					
						
					if($paymentMethodId == 36){
						
						// if its wallet make payment status 2(PAID)
						$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentStatus = '2' WHERE OrderPaymentId = '$invId'");
						
						$cmnts = 'Order Invoice# ' . $invId;
						
						$arr = getEmailDetails($objDBCD14);
						
						// Customer Email
						newMainSiteShopOrderEmailPayer($invId, $arr, $objDBCD14, '',$BASE_URL);
						
						// Admin Email
						newMainSiteShopOrderEmailAdmin($invId, $arr, $objDBCD14, '',$BASE_URL);
						
						$arrayStoreIds = array();
						// Loop to get all stores Ids
						if(isset($_SESSION["CART_PRODUCTS_MAINWEB"]) && count($_SESSION["CART_PRODUCTS_MAINWEB"]) > 0){
							foreach($_SESSION["CART_PRODUCTS_MAINWEB"] as $singleOrder){
								$arrayStoreIds[] = $singleOrder['StoreId'];
							}
						}
						$finalStoreIds = array_unique($arrayStoreIds);
						
						// Detuct balance from user accout
						updateCustomerBalance($invId, $customerId, 'order-rebate', $objDBCD14,'',$cmnts,'',2);
						
						foreach($finalStoreIds as $singleStoreId){
							
							$cmnts = 'Order Invoice# ' . $invId;
							
							// Add balance to store owner.
							updateCustomerBalanceForStoreOrder($invId, $singleStoreId, 'add-order-payment', $objDBCD14,'',$cmnts,'',2);
							
							// Store Owners
							newMainSiteShopOrderEmailStoreOwners($invId, $arr, $objDBCD14, '',$BASE_URL,$singleStoreId);
						}
						
						// After All emails sent then unset items from session
						unset($_SESSION["CART_PRODUCTS_MAINWEB"]);
						
						$idWithName = $_SESSION['GSM_FUS_ECustomerId'];
						$return = $BASE_URL.'shop/checkout?text='.base64_encode($idWithName.'|'.$totalAmount.'|'.$invId);
				 
						header("location:".$return."");
						exit;
					}
				}
			}
			
			if($pMethodType == '31')
			{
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
				
				 if($mode == 1){
					$serverKey = $rowPaymentMethod->APISignature;
					$profile_id = $rowPaymentMethod->APIUsername;
				}
				else{
					$serverKey = $rowPaymentMethod->APISignatureDev;
					$profile_id = $rowPaymentMethod->APIUsernameDev;
				}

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
				 $return = $BASE_URL.'shop/checkout?text='.base64_encode($idWithName.'|'.$totalAmount.'|'.$invId);
				 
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
						"phone" => $mobile,            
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
			else if($pMethodType == '38')// Stripe
			{
				if (isset($rowPaymentMethod->IsLiveMode) && $rowPaymentMethod->IsLiveMode == '1'){
		
					if (isset($rowPaymentMethod->APIUsername) && $rowPaymentMethod->APIUsername != '')
					{
						$API_USERNAME = stripslashes($rowPaymentMethod->APIUsername); // This is secret key
						$API_PASSWORD = stripslashes($rowPaymentMethod->APIPassword); // This is Publich key
						
					}
				}
				else{
					if (isset($rowPaymentMethod->APIUsernameDev) && $rowPaymentMethod->APIUsernameDev != '')
					{
						$API_USERNAME = stripslashes($rowPaymentMethod->APIUsernameDev); // This is secret key
						$API_PASSWORD = stripslashes($rowPaymentMethod->APIPasswordDev); // This is Publich key
						
					}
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
				
				echo '<div>
					<form name="frmMyOrder" id="frmMyOrder" action="'.$BASE_URL.'stripe_new/shop_stripe.php" method="POST">
						<input type="hidden" name="customer_email" value="'.$email.'"/>
						<input type="hidden" name="invId" value="'.$invId.'"/>
						<input type="hidden" name="pMId" value="'.$pMethodType.'"/>
						<input type="hidden" name="isShopCheckout" value="1"/>
					</form>
				</div><script language="javascript" type="text/javascript">document.getElementById("frmMyOrder").submit();</script>';
				exit;
				
			}
			else if($pMethodType == '28')// Rakbank
			{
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
						$INV_AMOUNT = roundMe($totalAmount * $cRate);
						$totalAmountAED = roundMe_2Digits($INV_AMOUNT);
				 }
				 
				$_SESSION['API_UserName'] = $API_USERNAME;
				$_SESSION['API_Password'] = $API_PASSWORD;
				
				$details = 'Store order Invoice #' .$invId;
				$uniqueNumber = strtoupper('FT-STORE-'.date('dM').$invId); 
				$authorization = base64_encode('merchant.'.$API_USERNAME.':'.$API_PASSWORD);
				
				unset($_SESSION['session_id']);
				unset($_SESSION['session_version']);
				
				$curl = curl_init();
				
				//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session';
				$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_USERNAME.'/session';
				// authorization Key will be generated base64_encode merchant.MerchantID:Password
				$random_id = $invId;
				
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
					$url_rak = $BASE_URL . 'shop-rakbank.php';
					echo "<script>window.location = '".$url_rak."'</script>";
				}
				else{
					echo "<script>window.location = 'shop/checkout'</script>";
				}
			}
			else if($pMethodType == '41') //FomoPay - Binance Pay New
			  {
			   
			   $rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 41");
			   $payTypeId = $pMethodType;
			   $description = 'Futuelink Store Shop, Invoice# ' . $invId;
			   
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
			else if($pMethodType == '35') //Network
			  {
			   
			   $rowPayment = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 35");
			   $payTypeId = $pMethodType;

			   $description = 'Futuelink Shop, Invoice# ' . $invId;
			   
				if (isset($rowPayment->PaymentMethodId) && $rowPayment->PaymentMethodId != '')
				{
					$mode = $rowPayment->IsLiveMode;
					$CallBackURL  = getBaseUrl().'callback_store.php';
					if($mode == 1){
						$API_USERNAME = stripslashes($rowPayment->APIUsername);
						$API_PASSWORD = stripslashes($rowPayment->APIPassword);
						$outlet_id    = stripslashes($rowPayment->APISignature);
						$API_KEY 	  = stripslashes($rowPayment->SecretAPIKey);
						$domainPayment = 'api-gateway.ngenius-payments.com';
					}
					else{
						$API_USERNAME = stripslashes($rowPayment->APIUsernameDev);
						$API_PASSWORD = stripslashes($rowPayment->APIPasswordDev);
						$outlet_id    = stripslashes($rowPayment->APISignatureDev);
						$API_KEY 	  = stripslashes($rowPayment->SecretAPIKeyDev);
						$domainPayment = 'api-gateway.sandbox.ngenius-payments.com';
					}
				}

								
				// Implementing Tokenization
				$apikey = $API_KEY;

				$ch1 = curl_init();
				curl_setopt_array($ch1, [
					CURLOPT_URL => 'https://'.$domainPayment.'/identity/auth/access-token',
					CURLOPT_POST => 1,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_SSL_VERIFYPEER => false,
					CURLOPT_SSL_VERIFYHOST => false,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_POSTFIELDS => "{\"NetworkInternational\":\"ni\"}",
					CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
					CURLOPT_HTTPHEADER => array(
						"accept: application/vnd.ni-identity.v1+json",
						"authorization: Basic ".$apikey,
						"content-type: application/vnd.ni-identity.v1+json"
					  )
				]);
				$e = curl_exec($ch1);
				if(curl_error($ch1)) {
					exit(curl_error($ch1));
				}
				$ed = json_decode($e, true);
				
				$access_token = $ed['access_token'];
				
				curl_close ($ch1);
				// Creating Order
				$postData = new StdClass(); 
				$postData->action = "SALE"; 
				$postData->amount = new StdClass();
				$postData->amount->currencyCode = "AED"; 
				
				$INV_AMOUNT = str_replace(',','',$totalAmount);
				$INV_AMOUNT = number_format($INV_AMOUNT, 2);
				$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
				//$INV_AMOUNT = $INV_AMOUNT * 100; 
				
				$rstrctdCurrId = 2;
				if($rstrctdCurrId > 0){
					
					$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
					if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
					{
						$cCurr = $rwCurr->CurrencyAbb;
						$cRate = $rwCurr->ConversionRate;
					}
					
					$INV_CURRENCY = $cCurr;
					$INV_AMOUNT = roundMe($INV_AMOUNT * $cRate);
					//$totalAmountAED = number_format($INV_AMOUNT, 2);
					//$totalAmountAED = str_replace(',','',$totalAmountAED);
					//$totalAmountAED = number_format($totalAmountAED, 2);
					
				}
				
				//echo intval(round($INV_AMOUNT)) * 100;
				//exit;

				$postData->amount->value = intval(round($INV_AMOUNT)) * 100;
				
				$postData->language = "en"; 
				$postData->emailAddress = $userEmail; 
				$postData->merchantAttributes = new StdClass();
				$postData->merchantAttributes->redirectUrl = $CallBackURL; 
				$postData->merchantAttributes->skipConfirmationPage = true; 
				$random_id = $invId;
				$invoiceConcat = 'Invoice-' . $invId;
				$postData->billingAddress = new StdClass();
				$postData->billingAddress->firstName = $fName; 
				$postData->billingAddress->lastName = $lName; 
				$postData->billingAddress->address1 = $address; 
				$postData->billingAddress->city = $city; 
				$postData->billingAddress->state = $state; 
				$postData->billingAddress->countryCode = $countryISO; 
				$postData->merchantOrderReference = $invoiceConcat;
				$outlet = $outlet_id;
				$token  =  $access_token;
				
				$json = json_encode($postData);
				
				$ch = curl_init(); 
				curl_setopt($ch, CURLOPT_URL, "https://".$domainPayment."/transactions/outlets/".$outlet."/orders"); 
				curl_setopt($ch, CURLOPT_HTTPHEADER, array(
					"Authorization: Bearer ".$token, 
					"Content-Type: application/vnd.ni-payment.v2+json", 
					"x-dhru-callback: 912ec803b2ce49e4a541068d495ab570", 
					"Accept: application/vnd.ni-payment.v2+json")); 
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
				curl_setopt($ch, CURLOPT_POST, 1); 
				curl_setopt($ch, CURLOPT_POSTFIELDS, $json); 
				 
				$output = json_decode(curl_exec($ch)); 

				/* 
					echo "<pre>";
					print_r($output);
					exit;
				*/
				
				$order_reference = $output->reference; 
				$order_paypage_url = $output->_links->payment->href; 
				$cardpay_url = $output->_embedded->payment[0]->_links->self->href;
				$_SESSION['cardpay_url'] 		= $cardpay_url;
				$_SESSION['order_reference'] 	= $order_reference;

				$_SESSION['redirect_invoice'] 	= 1;

				//$abc = $output->_links->payment->href;
				//header("Location:".$abc.'&slim=true');
				curl_close ($ch);	
				$parameters = '&invId='.$invId.'&token='.$token.'&order_reference='.$order_reference;
				$url_network = $order_paypage_url;
				if($cardpay_url){
					//header("Location: " . $order_paypage_url.'?ref='.$order_reference);
					echo "<script>window.location.href = '".$url_network."'</script>";
				}


		    }
			
			//$arr = getEmailDetails($objDBCD14);
			//newShopStoreOrderEmail($orderId, $arr, $objDBCD14, 'ahmedjavedsw15@gmail.com');
			
			$urlSuccess = $BASE_URL.'shop/history?invId='.$invId;
			$message = "Order has been placed successfully. Please <a href='".$urlSuccess."'> click here</a> to check order details!";
		}
	}
	else
		$errorMsg = '<p>Your shopping cart is empty!</p>';
}


$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

include "template$THEME/shop-checkout.php";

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