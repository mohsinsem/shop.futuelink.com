<?php
require('include/php/startsession.php');
include 'header_includes.php';
	   
if(!isset($_SESSION['GSM_FUS_ECustomerId']))
{
	echo "<script>window.location = '" . $BASE_URL . "shop-login.php?login_msg=1'</script>";
}
$msg = '';
$message = '';
$paymentMsg = '';
$errorMsg = '';
$messageShp = '';

$bFName = '';
$bLName = '';
$bMobile = '';
$bAddress = '';
$bCity = '';
$bState = '';
$bZip = '';
$country = '';
$vat = $total = $flat = $radarFee = 0;

$customerId = $_SESSION['GSM_FUS_ECustomerId'];
$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, Comments, FirstName, LastName, UserName,Phone,Address,City,State,Zip, Balance,CountryId FROM tbl_gf_customers WHERE CustomerId = '$customerId'");

if(isset($_REQUEST['deleteId'])){
	$objDBCD14->execute("DELETE FROM tbl_gf_shipping_addresses WHERE ShipAddressId = '".$_REQUEST['deleteId']."'");
	$messageShp = 'Shipping address deleted successfully.';
}
if(isset($_REQUEST['text'])){
	unset($_SESSION['CART_PRODUCTS']);
	unset($_SESSION['CART_TOTAL']);
	unset($_SESSION['TOTAL_CART_ITEMS']); 
	include("shop_order_response.php");
}
if(isset($_POST['txtFName']) && isset($_POST['txtLName']) && isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	if(isset($_POST['txtFName']))
	{	
		$notes = isset($_POST['txtNotes']) ? $purifier->purify(check_input($_POST['txtNotes'], $objDBCD14->dbh)) : '';
		$shippingMethodId = isset($_POST['shippingMethod']) ? $purifier->purify(check_input($_POST['shippingMethod'], $objDBCD14->dbh)) : '0';
		$newShipping = isset($_POST['rdAddNewShipping']) ? $purifier->purify(check_input($_POST['rdAddNewShipping'], $objDBCD14->dbh)) : '0';
		$sAddrAlreadyExists = isset($_POST['ifShippingAddrs']) ? $purifier->purify(check_input($_POST['ifShippingAddrs'], $objDBCD14->dbh)) : '0';
		$addNewShippingAddress = 0;
		$defaultAddress = 0;
		$shippingAddressID = 0;
		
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
		$allowShipping = isset($_POST['allowShipping']) ? $purifier->purify(check_input($_POST['allowShipping'], $objDBCD14->dbh)) : '0';
		
		if($country == ''){
			 echo "<script>window.location = 'shop/checkout?errormsg=Please select Country.'</script>";
			 exit; 
		}
		
		if($allowShipping == 1){
			if($shippingMethodId == 0 || $shippingMethodId == '' || $shippingMethodId < 1){
				 echo "<script>window.location = 'shop/checkout?errormsg=Please select shipping address.'</script>";
				 exit; 
			}
		}
				
		$paymentMethodDt = isset($_POST['pMethod']) ? $purifier->purify(check_input($_POST["pMethod"], $objDBCD14->dbh)) : '1|1';
		$arrPM = explode('|', $paymentMethodDt);
		
		$pMethodType = $arrPM[0];
		$paymentMethod = $arrPM[1];
		
		include($BACKEND_FOLDER."include/php/validation.class.php");
		$objForm = new validation();
		
		
		if($pMethodType != '')
		{		
			// BILLING DETAILS
			$email = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
			$bFName = $fName = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : '';
			$bLName = $lName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
			$bMobile = $mobile = isset($_POST['txtMobile']) ? $purifier->purify(check_input($_POST['txtMobile'], $objDBCD14->dbh)) : '';
			$bAddress = $address = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
			$bCity = $city = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : '';
			$bState = $state = isset($_POST['txtBState']) ? $purifier->purify(check_input($_POST['txtBState'], $objDBCD14->dbh)) : '';
			$country = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
			
			if(trim($bFName == ''))
				$errorMsg .= '<p>Please Enter Billing First Name</p>';
			if(trim($bLName == ''))
				$errorMsg .= '<p>Please Enter Billing Last Name</p>';
			if(trim($country == ''))
				$errorMsg .= '<p>Please Select Billing Country</p>';
			if(trim($bMobile == ''))
				$errorMsg .= '<p>Please Enter Billing Mobile</p>';
			if(trim($bAddress == ''))
				$errorMsg .= '<p>Please Enter Billing Address</p>';
			if(trim($bCity == ''))
				$errorMsg .= '<p>Please Enter Billing City</p>';
			if(trim($country == ''))
				$errorMsg .= '<p>Please Select Country</p>';
		}
		
		$errorMsg .= $objForm->name_validation($fName, 'First Name', '3', '30');
		$errorMsg .= $objForm->name_validation($lName, 'Last Name', '3', '30');
		if(trim($mobile == ''))
			$errorMsg .= '<p>Please Enter Mobile No.</p>';
		if(trim($mobile == ''))
			$errorMsg .= '<p>Please Enter Street Address</p>';
		/* if(trim($state == ''))
			$errorMsg .= '<p>Please Enter State</p>';
		if(trim($city == ''))
			$errorMsg .= '<p>Please Enter City</p>';
		if(trim($zip == ''))
			$errorMsg .= '<p>Please Enter Zip/Postal Code</p>';
		if(trim($countryId == '0'))
			$errorMsg .= '<p>Please Select Country</p>'; */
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
			
			$row = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId,PayMethodTypeId, Username, Fee, Flat, RadarFee, APIUsername,APIPassword, Description, PaymentMethod, CurrencyAbb, RestrictedCurrency,AllowCountryVat FROM tbl_gf_payment_methods A LEFT JOIN tbl_gf_currency B ON (A.RestrictedCurrency = B.CurrencyId) WHERE PaymentMethodId = '$pMethodType'");
			$allowCountryVat = $row->AllowCountryVat;
			$paymentMethodId = $row->PaymentMethodId;
			
			$shippingAddressInfo = $objDBCD14->queryUniqueObject("SELECT A.* , B.ISO FROM tbl_gf_shipping_addresses A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE ShipAddressId = '".$shippingMethodId."'");
			
			if($shippingAddressInfo){
				$shpAddFName = cleanText($shippingAddressInfo->FirstName);
				$shpAddLName = cleanText($shippingAddressInfo->LastName);
				$shpAddFNameLName = cleanText($shpAddFName . ' ' . $shpAddLName);
				$shpAddMobile = $shippingAddressInfo->Mobile;
				$shpAddAddress = cleanText($shippingAddressInfo->Address);
				$shpAddCity = cleanText($shippingAddressInfo->City);
				$shpAddCountryId = $shippingAddressInfo->CountryId;
				$shpAddCountryISO = $shippingAddressInfo->ISO;
			}
			else{
				// ADD Shipping info and use its ID
				$objDBCD14->execute("INSERT INTO tbl_gf_shipping_addresses SET CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."', FirstName = '$fName', LastName = '$lName', 
					Mobile = '$mobile', Address = '$address', State = '$state', City = '$city', Zip = '$zip', CountryId = '$country', DefaultAddress = '0'");
				$shippingMethodId = $objDBCD14->lastInsertedId();
				
				$shippingAddressInfo = $objDBCD14->queryUniqueObject("SELECT A.* , B.ISO FROM tbl_gf_shipping_addresses A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE ShipAddressId = '".$shippingMethodId."'");
				
				if($shippingAddressInfo){
					$shpAddFName = cleanText($shippingAddressInfo->FirstName);
					$shpAddLName = cleanText($shippingAddressInfo->LastName);
					$shpAddFNameLName = cleanText($shpAddFName . ' ' . $shpAddLName);
					$shpAddMobile = $shippingAddressInfo->Mobile;
					$shpAddAddress = cleanText($shippingAddressInfo->Address);
					$shpAddCity = cleanText($shippingAddressInfo->City);
					$shpAddCountryId = $shippingAddressInfo->CountryId;
					$shpAddCountryISO = $shippingAddressInfo->ISO;
				}
				
			}
			
			// Check if payment method is blocked in country
			$isPMethodBlocked = false;
			$checkIfPaymentMethodBlocked = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_countries WHERE ISO = '".$country."'");
			if(isset($checkIfPaymentMethodBlocked->BlockedPMethodIds)){
				$explodePaymentMethodIds = explode(',',$checkIfPaymentMethodBlocked->BlockedPMethodIds);
				if (in_array($paymentMethodId, $explodePaymentMethodIds)) {
					$isPMethodBlocked = true;
				}
			}

			if($isPMethodBlocked == true){
				$paymentMethodName = $paymentMethod;
				$msgCountry = $paymentMethodName . ' is blocked in ' .$checkIfPaymentMethodBlocked->Country . ', Please proceed again.';
				echo "<script>window.location.href = 'no_more_link.php?block_p_method=1&ct=".$msgCountry."'</script>";
				exit;
			}

			// Get amount of order from cart session
			$subtotalconcat = 0;
			$total = 0;
			$cartItems = 0;
			if(isset($_SESSION["CART_PRODUCTS"]))
			{
				foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
				{
					$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
					$subtotalconcat+= $subtotal;
					$total = ($total + $subtotal);
				}
			}
			
			$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '2'");		
			if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
			{
				$cCurr = $rwCurr->CurrencyAbb;
				$cRate = $rwCurr->ConversionRate;
			}
			$INV_CURRENCY = $cCurr;
			$fees = ($total * $row->Fee) / 100;
			$flat = $row->Flat;
			$radarFee = $row->RadarFee;
			
			$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$country."'");
			if($rowCountryWithVat){
				$vatPercent = $rowCountryWithVat->Vat;
				$vat = ($total * $vatPercent) / 100;
			}
			//over ride vat and vat percent if payment method Allow Country Vat is 0
			if($allowCountryVat == 0){
				$vatPercent = $vat = 0;
			}
			
			$totalAmount = $vat + $total + $flat + $fees + $radarFee;
		
			if (isset($row->PaymentMethodId) && $row->PaymentMethodId > 0)
			{
				$accountId = $row->Username;
				$fee = $row->Fee;
				$apiPwd = $row->APIPassword;
				$paymentMsg = stripslashes($row->Description);
				$PAYMENT_METHOD = stripslashes($row->PaymentMethod);
				$PAYMENT_METHODID = stripslashes($row->PaymentMethodId);
				
				$API_UserName = $row->APIUsername;
				$API_Password = $row->APIPassword;
					
				if($row->RestrictedCurrency > 0)
				{
					$rstrctdCurrId = $row->RestrictedCurrency;
					$rstrctdCurr = $row->CurrencyAbb;
				}
			}
			$rowURL = $objDBCD14->queryUniqueObject('SELECT SiteURL FROM tbl_gf_email_settings');
			if (isset($rowURL->SiteURL) && $rowURL->SiteURL != '')
				$myURL = $rowURL->SiteURL;
	
			//============================================== CHECK FOR SHIPPING AMOUNT =====================================//
			$shippingAmount = 0;
			/* if($shippingMethodId > 0 && $countryId > 0)
				$shippingAmount = calculateShipping($shippingMethodId, $countryId, $_SESSION['CurrencyID'], $price, $objDBCD14);
 */
			//$price = $price + $shippingAmount;
			//============================================== CHECK FOR SHIPPING AMOUNT =====================================//
			
			//============================================== PAYMENT FEE =====================================//
			/* $percentAmnt = 0;
			if($fee > 0)
				$percentAmnt = (($price + $shippingAmount)* $fee)/100;

			$amount = $price + $shippingAmount + $percentAmnt; */
			
			
			//============================================== PAYMENT FEE =====================================//
			
			$customerId = isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' ? $_SESSION['GSM_FUS_ECustomerId'] : '0';
			$shippingName = $fName . ' ' . $lName;
			$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, 
			CustomerId, CustPhone, ShippingAmount, Fee, BillingFName, BillingLName, BillingPhone, BillingAddress, BillingState, BillingCity, BillingZip,
			BillingCountry,Flat,Vat,RadarFee,ShippingFName,ShippingEmail,ShippingCity,ShippingCountry,ShippingAddress,ShippingPhoneNo) VALUES ('$total', '$totalAmount', '$fName', '$lName', '".$_SESSION['EUserName']."', '$PAYMENT_METHODID', '$currDtTm', 
			'".$_SESSION['CurrencyAbb']."', '1', '$customerId', '$mobile', '".roundMe($shippingAmount)."', '".roundMe($fees)."', '$bFName', '$bLName', '$bMobile',
			'$bAddress', '$bCity', '$bState', '$bZip', '$country', '$flat', '$vat', '$radarFee', '$shpAddFNameLName', '".$_SESSION['EUserName']."', '$shpAddCity', '$shpAddCountryISO', '$shpAddAddress', '$shpAddMobile')");
			
			$invId = $objDBCD14->lastInsertedId();
			
			$rowCountry = $objDBCD14->queryUniqueObject("SELECT CountryId AS Id, Country AS Value FROM tbl_gf_countries WHERE ISO = '".$country."'");
			$countryId = $rowCountry->Id;
			
			$objDBCD14->execute("INSERT INTO tbl_gf_orders SET OrderStatusId = '1', OrderAmount = '$totalAmount', CartAmount = '$total', RequestedAt = '$currDtTm', 
			FirstName = '$fName', Email = '".$_SESSION['EUserName']."', LastName = '$lName', Currency = '".$_SESSION['CurrencyAbb']."', PaymentId = '$invId', Notes = '$notes', 
			IP = '$IP', CustomerId = '$customerId', Mobile = '$mobile', Address = '$address', City = '$city', State = '$state', Zip = '$zip', CountryId = '$countryId', 
			ShippingAmount = '".roundMe($shippingAmount)."', ShippingMethodId = '$shippingMethodId', PaymentFee = '".roundMe($fees)."'");
			$orderId = $objDBCD14->lastInsertedId();
			
			// Update OrderId column in Invoice table
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OrderNoAtMerchant = '".$orderId."' WHERE OrderPaymentId = '".$invId."'");
				
			if($addNewShippingAddress == '1')
			{
				$objDBCD14->execute("INSERT INTO tbl_gf_shipping_addresses SET CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."', FirstName = '$fName', LastName = '$lName', 
					Mobile = '$mobile', Address = '$address', State = '$state', City = '$city', Zip = '$zip', CountryId = '$country', DefaultAddress = '0'");
				$shippingAddressID = $objDBCD14->lastInsertedId();
			}
			if($defaultAddress == '1')
			{
				$objDBCD14->execute("UPDATE tbl_gf_shipping_addresses SET DefaultAddress = '0' WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
				$objDBCD14->execute("UPDATE tbl_gf_shipping_addresses SET DefaultAddress = '$defaultAddress' WHERE ShipAddressId = '$shippingAddressID'");
			}
			
			//============================= SAVING CART =====================================//
			$cartAmountItems = count($_SESSION["CART_PRODUCTS"]);
			if($cartAmountItems > 0 && isset($_SESSION["CART_PRODUCTS"]))
			{
				$cartAmount = 0;
				$strCart = '';
				foreach ($_SESSION["CART_PRODUCTS"] as $cartItm)
				{
					$itmTotal = roundMe($cartItm['productPrice']);// * $cartItm['productQty']);
					$itmQty = $cartItm['productQty'];
					$itmID = $cartItm['productId'];
					$itmDiscount = 0;
					if($cartItm['discountApplied'] == '1')
						$itmDiscount = $cartItm['promoDiscount'];
					if($strCart != '')
						$strCart .= ',';
					$cols_cfields = '';
					$vals_cfields = '';
					
					$rsFields = $objDBCD14->query("SELECT A.FieldId, FieldLabel, FieldType, FieldColName, MaxLength,Mandatory FROM tbl_gf_product_fields A, tbl_gf_efields B WHERE A.FieldId = B.FieldId AND ProductId = '$itmID' ORDER BY FieldLabel");
					$totalFields = $objDBCD14->numRows($rsFields);
		
					$objDBCD14->execute("INSERT INTO tbl_gf_cart (OrderId, ProductId, Price, PromoDiscount, Quantity $cols_cfields) VALUES ('$orderId', '$itmID', '$itmTotal', '$itmDiscount', '$itmQty' $vals_cfields)");
					$cartId = $objDBCD14->lastInsertedId();
					
					
					if($totalFields){
						$i = 1;
						$fields = $_SESSION['CART_PRODUCTS'][$itmID]['custom_fields'];
						if(isset($fields)){
							foreach($fields as $key=>$singleField){
								$MetaKey = $key;
								$MetaValue = $singleField;
								$CartId = $cartId;
								
								$objDBCD14->execute("INSERT INTO tbl_gf_cart_product_fields (MetaKey, MetaValue, CartId) VALUES ('$MetaKey	', '$MetaValue', '$CartId')");
								//$cartId = $objDBCD14->lastInsertedId();
								
								unset($_SESSION['CART_PRODUCTS']);	
							}
						}
						
					}
					
							
				}
			}
			//============================= SAVING CART =====================================//

			//===================== EMPTY THE CART FROM SESSION =======================//
			
			// Dnt unset the cart if payment method is wallet 36 is wallet ID.
			if($pMethodType != 36){
				//unset($_SESSION['CART_PRODUCTS']);	
			}
			//===================== EMPTY THE CART FROM SESSION =======================//
			
			if($pMethodType == '1') //PAY PAL
			{
				$myURL = 'http://'.$myURL;
				$successRetPage = $myURL . '/order_placed.php';
				$cancelRetPage  = $myURL . '/order_cancelled.php';
				$itemName = $packTitle .'-'. $orderId;
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://www.paypal.com/cgi-bin/webscr' method='post'>
						<input type='hidden' name='rm' value='2' />
						<input type='hidden' name='no_shipping' value='2' />
						<input type='hidden' name='cmd' value='_xclick'>
						<input type='hidden' name='business' value='".$accountId."'>
						<input type='hidden' name='item_name' value='".$itemName."'>
						<input type='hidden' name='item_number' value='".$invId."'>
						<input type='hidden' name='amount' value='".roundMe($amount)."'>
						<input type='hidden' name='currency_code' value='".$_SESSION['CurrencyAbb']."'>
						<input type='hidden' name='charset' value='utf-8'>
						<input type='hidden' name='return' value='".$successRetPage."'>
						<input type='hidden' name='cancel_return' value='".$cancelRetPage."'>";
				$notificationPage = $myURL . '/shop-paypal-ipn.php';
				echo "<input type='hidden' name='notify_url' value='".$notificationPage."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($pMethodType == '39') //FomoPay - Binance Pay Ignore
			  {
				include('phpqrcode/qrlib.php');
				$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 39");
				
				//Fomo order variables	
				$currencyCode = "BUSD";
				$notifyUrl = $BASE_URL.'notify_web_hook_shop_order.php';
				$returnUrl = $BASE_URL.'dashboard.php';
				$backUrl = $BASE_URL.'order_cancelled.php';
				$sourceOfFund = "BINANCEPAY";
				$order_number = $invId;
				$subject = 'Shop Order Invoice# ' . $invId;
				$description = 'Shop Order Invoice# ' . $invId;
				$mid = $rowPaymentMethod->APIUsername;
				$psk = $rowPaymentMethod->APIPassword;
				$auth_header = base64_encode($mid.":".$psk);
				$fomo_request_json_string = '{"mode":"DIRECT","orderNo":"'.$order_number.'","subMid":"00000000","subject":"'.$subject.'","description":"'.$description.'","amount":"'.$totalAmount.'","currencyCode":"'.$currencyCode.'","notifyUrl":"'.$notifyUrl.'","returnUrl":"'.$returnUrl.'","backUrl":"'.$backUrl.'","sourceOfFund":"'.$sourceOfFund.'","transactionOptions": {"timeout":7200,"txnType":"WEB"}}';
			  
				$curl = curl_init();
				curl_setopt_array($curl, array(
				  CURLOPT_URL => "https://ipg.fomopay.net/api/orders",	//Hammad: Payment URL
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => "",
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 30,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => "PUT",
				  CURLOPT_POSTFIELDS => $fomo_request_json_string,
				  CURLOPT_HTTPHEADER => array(
					"authorization: Basic ".$auth_header."",
					"cache-control: no-cache",
					"content-type: application/json"
				  ),
				));
				$fomo_response = curl_exec($curl);
				
				//print_r($fomo_response);
				$err = curl_error($curl);
				curl_close($curl);
			  
				if ($err) {
					echo "Error #:" . $err;
				} else {	
					
					//parsing and displaying only primaryTransactionId
					$parsed = json_decode($fomo_response, true);
					
					//Generating QR Code for codeUrl
						
						$tempDir = "qrcodes/";
						$codeContents = $parsed['codeUrl'];
						$fileName = '005_file_'.time().'.png';
						$pngAbsoluteFilePath = $tempDir.$fileName;
						QRcode::png($codeContents, $pngAbsoluteFilePath);
						//Hammad: Remove saving file, instead display image using base64 data in variable $codeContents
						
						$rowPayment = $objDBCD14->queryUniqueObject("SELECT OrderNoAtMerchant FROM tbl_gf_order_payments WHERE OrderPaymentId = '".$invId."'");
					
						if($parsed['primaryTransactionId']){
							$OrderNoAtMerchant = $rowPayment->OrderNoAtMerchant;
							$amount = $totalAmount;
							$notOtherSite = 1;
							include('binance.php');
							exit;
							
						}
				}
			  }
			 else if($pMethodType == '41') //FomoPay - Binance Pay New
			  {
			   
			   $rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 41");
			   $payTypeId = $pMethodType;
			   $description = 'Futuelink Shop Order, Invoice# ' . $invId;
			   
			   $return_url = getBaseUrl().'callback_binance_checkout.php?event=return';
			   $cancel_url = getBaseUrl().'callback_binance_checkout.php?event=cancel';
			   $nonce = nonce();
			   $timestamp = round(microtime(true) * 1000);
			   $api_key = $rowPaymentMethod->APIUsername;
			   $secret_key = $rowPaymentMethod->APIPassword;
			   $currency = 'USDT';
			   $shpIp = $_SERVER['REMOTE_ADDR'];
			   $productName = 'Futuelink Shop Order';
			   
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
			else if($pMethodType == '20')// NETWORK CC
			{
				$itmNm = $frmName.' Order';
				$action = $BASE_URL.'shop_networkcc.php';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='".$action."' method='post'>
						<input type='hidden' name='amount' value='".roundMe($amount)."'/>
						<input type='hidden' name='service' value='Shop Order'/>
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='rstrctdCurrId' value='".$rstrctdCurrId."'>
						<input type='hidden' name='currency' value='".$_SESSION['CurrencyAbb']."'/>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($pMethodType == '38')// Stripe
			{
				$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '.$pMethodType.'");
				if (isset($row->APIUsername) && $row->APIUsername != '')
				{
					$API_USERNAME = stripslashes($row->APIUsername); // This is secret key
					$API_PASSWORD = stripslashes($row->APIPassword); // This is Publich key
					require_once('stripe_new/keys.php');
				}
				
				$rstrctdCurrId = 2;
				if ($rstrctdCurrId > 0)
				{
					$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
					if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
					{
						$cCurr = $rwCurr->CurrencyAbb;
						$cRate = $rwCurr->ConversionRate;
					}
					$INV_CURRENCY = $cCurr;
					$fees = ($amount * ($rowPaymentMethod->Fee ? $rowPaymentMethod->Fee : 0)) / 100;
					$amountUser2 = $amount + $fees + $vat +  $rowPaymentMethod->Flat;
					//$netAmount = roundMe($amountUser2 * $cRate);
					$netAmount = roundMe($amountUser2);
					$netAmount = number_format($netAmount, 2);
					
					$amountCnvtAED = roundMe($netAmount * $cRate);
					$amountCnvtAED = number_format($amountCnvtAED, 2);
					
				}
				$flat = $rowPaymentMethod->Flat;
				if (isset($rowPaymentMethod->APIUsername) && $rowPaymentMethod->APIUsername != '')
				{
					$API_USERNAME = stripslashes($rowPaymentMethod->APIUsername); // This is secret key
					$API_PASSWORD = stripslashes($rowPaymentMethod->APIPassword); // This is Publich key
				}
				
				$UserName 	= $userEmail;
				$FirstName 	= $fName;
				$LastName 	= $lName;
				$Phone 		= $rowUser->Phone;
				$Address 	= $rowUser->Address;
				$City 		= $rowUser->City;
				$State 		= $rowUser->State;
				$Zip 		= $rowUser->Zip;
				
				$orderId = date('ms');
				echo '<div>
					<form name="frmMyOrder" id="frmMyOrder" action="'.$BASE_URL.'stripe_new/shop_stripe.php" method="POST">
						<input type="hidden" name="customer_email" value="'.$UserName.'"/>
						<input type="hidden" name="invId" value="'.$invId.'"/>
						<input type="hidden" name="order_id" value="'.$orderId.'"/>
						<input type="hidden" name="pMId" value="'.$pMethodType.'"/>
						<input type="hidden" name="isShopCheckout" value="1"/>
					</form>
				</div><script language="javascript" type="text/javascript">document.getElementById("frmMyOrder").submit();</script>';
				exit;
				
			}
			else if($pMethodType == '36')// Futue Wallet
			{
				
			   $ARR_KEYS = getDataEncKeys($objDBCD14);
			   $userBalance = 0;
			   if (isset($rowCustomer->Balance) && $rowCustomer->Balance != '')
			   {
				   // user balance
				$userBalance = decryptFormData($rowCustomer->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
			   }
			   
			   $orderAmount = roundMe($totalAmount);
			   $userBalance = roundMe($userBalance);
			 
			   if($orderAmount <= $userBalance){
				   // If user have balance
				
				$comments = $rowCustomer->FirstName . ' ' . $rowCustomer->LastName . ' Ecommerce Order #'.$orderId.' Payment.';
				//$transId = isset($_POST['txtTransactionId']) ? check_input($_POST['txtTransactionId'], $objDBCD14->dbh) : '';
				$pStatusId = 2;
				$pMethodId = 36;
				//$fName = $rowCustomer->FirstName;
				//$lName = $rowCustomer->LastName;
				$currDtTm = setDtTmWRTYourCountry($objDBCD14);
				$arrCurrDt = explode(' ', $currDtTm);
				$currDt = $arrCurrDt[0];
				$arr = getEmailDetails($objDBCD14);
				$userName = $rowCustomer->FirstName . ' ' . $rowCustomer->LastName;
				/********************************************************* ADDING CREDITS *******************************************/
				$rs = $objDBCD14->queryUniqueObject("SELECT OrderPrice AS Credits, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, B.PaymentMethod, 
										UnlockInvoiceId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' 
										AND PaymentStatus = 1 AND PayMethodTypeId = '28'");
				
				if (isset($rs->CustomerId) && $rs->CustomerId != '')
				{
					$customerId = $rs->CustomerId;
					$myCredits = $rs->Credits;
					$INV_AMOUNT = $rs->Amount;
					$INV_CURRENCY = $rs->Currency;
					$INV_DT = $rs->PaymentDtTm;
					$PAYMENT_METHOD = $rs->PaymentMethod;
					$AUTO_FILL = $rs->AutoPayment;
					$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
					$userName = '';
					$arr = getEmailDetails($objDBCD14);
				
					$merchantName = $fName . ' ' .$lName;
					
					$message = "Payment has been completed successfully! Your order no: is " . $orderId . '&ord_id='.$orderId;
					$siteUrlWithMsg = $siteUrl.'?msg='.str_replace(' ','_',$message);		
					
					$transactionID = date('Ymdhis');
					$shpFname = $merchantName;
					$shpEmail = $rowCustomer->UserName;
					$shpAddress = $address;
					$shpCountry = $country;
					$shpState = $rowCustomer->State;
					$shpCity = $city;
					$shpZip = $rowCustomer->Zip;
					$shpIp = getRealUserIp();
					
					
					$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionID',PayerEmail = '$userEmail',ShippingFName = '$shpFname',ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',BillingCountry = '$billCountry',PayerEmail = '$shpEmail',Fee = '$fees', PaymentStatus = '2' WHERE OrderPaymentId = '$invId'");
					
					//$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
					//$url = 'https://www.gsmfastest.com/invoice.php?id=' . $UNLOCKING_INV_ID . '&ac=' . $ac;
					
					
					$cmnts = 'Order# ' . $orderId;
					updateCustomerBalance($invId, $customerId, 'order-rebate', $objDBCD14,'',$cmnts,'',2);
					unset($_SESSION['CART_PRODUCTS']);
					
					$arr = getEmailDetails($objDBCD14);
					$rstrctdCurrId = 2;
					if ($rstrctdCurrId > 0)
					{
						$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
						if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
						{
							$cCurr = $rwCurr->CurrencyAbb;
							$cRate = $rwCurr->ConversionRate;
						}
						$INV_CURRENCY = $cCurr;
						$netAmount = roundMe($INV_AMOUNT);
						$netAmount = number_format($netAmount, 2);
						
						$amountCnvtAED = roundMe($netAmount * $cRate);
						$amountCnvtAED = number_format($amountCnvtAED, 2);
						
					}
					
					invoiceEmail($arr[4], 'Admin', $invId, $INV_AMOUNT, $INV_AMOUNT, $INV_CURRENCY, $currDtTm, $PAYMENT_METHOD, $objDBCD14, 8, $BACKEND_FOLDER, $shpEmail,'',0,$transactionID,'','',$amountCnvtAED,$amountCnvtAED,0,0,0);
					newShopOrderEmail($invId, $arr, $objDBCD14, '',$BASE_URL);
					
					unset($_SESSION['CART_PRODUCTS']);
					unset($_SESSION['CART_TOTAL']);
					unset($_SESSION['TOTAL_CART_ITEMS']); 
					
					echo "<script>window.location = '" . $siteUrlWithMsg . "'</script>";
				}
				//echo '<script>document.location = "' . $redirectUrl . '";</script>';
				
			   }
			   else{
				    echo "<script>window.location = 'shop/checkout?errormsg=Dnt have enough balance in wallet to proceed this order.'</script>";
					exit; 
				 
			   }
			}
			else if($pMethodType == '28')// Rakbank
			{
				
				//$amount = 1;
				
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
				 
				$_SESSION['API_UserName'] = $API_UserName;
				$_SESSION['API_Password'] = $API_Password;
				
				$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
				
				unset($_SESSION['session_id']);
				unset($_SESSION['session_version']);

				$curl = curl_init();
				
				//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session';
				$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/61/merchant/'.$API_UserName.'/session';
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
				  CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",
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
				$_SESSION['invId_rakbank'] 		= $invId;
				$_SESSION['orderId_rakbank'] 	= $orderId;
				
				if($responseDecode->session->id){
					$url_rak = $BASE_URL . 'shop-rakbank.php';
					echo "<script>window.location = '".$url_rak."'</script>";
				}
				else{
					echo "<script>window.location = 'shop/checkout'</script>";
				}
			}
			
			else if($pMethodType == '31')
			{
				
				// ==================================
				// Paytabs
				// ==================================
				
				$urlMain = "https://$_SERVER[HTTP_HOST]/";
				$siteUrl = "https://$_SERVER[HTTP_HOST]/";
				
				$UserName 	= $email;
				$FirstName 	= $fName;
				$LastName 	= $lName;
				$Phone 		= $mobile;
				$Address 	= $address;
				$City 		= $city;
				$State 		= '';
				$Zip 		= '';
				
				//$serverKey = 'SBJNL9LRKM-HZMWMHMLR6-Z2D2TZR9JN';
				//$profile_id = 48572;
				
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
				 
				$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = " . $pMethodType);
				
				
				$serverKey = $rowPaymentMethod->APISignature;
				$profile_id = $rowPaymentMethod->APIUsername;
				 
				 $url = 'https://secure.paytabs.com/payment/request';
				 
				 $tran_type = 'sale';
				 $tran_class = 'ecom';
				 //$cart_id = '4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca';
				 $cart_id = date('YmdHis').'-'.$totalAmount;
				 $cart_description = $UserName . ' amount';
				 $Email 			= $UserName;
				 $cart_currency = 'AED';
				 //$callback = $siteUrl.'yourcallback.php';
				 //$return = $siteUrl.'paytabs_payments/response_paytabs_site.php';
				 
				 $idWithName = $_SESSION['GSM_FUS_ECustomerId'];
				 $return = $siteUrl.'shop/checkout?text='.base64_encode($idWithName.'|'.$totalAmount.'|'.$invId.'|'.$orderId);
				 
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
						"street1" => $Address,  
						 "city" => $City,
						 "country" => "",
						 "email" =>  $Email,            
						 "full_name" =>  $FirstName . ' ' .$LastName,            
						 "name" =>  $FirstName,
						 "phone" => $Phone,            
						 "state" => $state,
						 "province" => "ON",
						 "zip" => $Zip
					 ),
					 "shipping_details" => array (            
						"city" => $City,            
						"country" => "",            
						"email" =>  $Email,            
						"full_name" =>  $FirstName . ' ' .$LastName,            
						"name" =>  $FirstName,        
						"phone" => $Phone,            
						"state" => $state,           
						"province" => "ON",			
						"street1" => $Address,            
						"zip" => $Zip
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
			
			//$arr = getEmailDetails($objDBCD14);
			//invoiceEmail($arr[4], 'Admin', $invId, $price, $amount, $_SESSION['CurrencyAbb'], $currDtTm, $PAYMENT_METHOD, $objDBCD14, 8, $BACKEND_FOLDER);
			//newShopOrderEmail($invId, $arr, $objDBCD14, 'ahmedjavedsw15@gmail.com');
			
			$message = "Order # $orderId has been placed successfully. We'll contact you soon for your order!";
		}
	}
	else
		$errorMsg = '<p>Your shopping cart is empty!</p>';
}
include 'shop-header.php';
$rsShippingMethods = $objDBCD14->query('SELECT * FROM tbl_gf_shipping_method WHERE DisableMethod = 0 ORDER BY Method');

$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, ShopFee, PayMethodTypeId FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 
				AND ForShop = '1' ORDER BY OrderBy");
/*$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, ShopFee, PayMethodTypeId FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 
				AND PayMethodTypeId IN (1, 3, 10, 11) AND ForShop = '1' ORDER BY OrderBy");*/
$totalPmntMthds = $objDBCD14->numRows($rsPMethods);

$rsShippingAddrs = $objDBCD14->query("SELECT A.*, Country,ISO FROM tbl_gf_shipping_addresses A, tbl_gf_countries B WHERE A.CountryId = B.CountryId AND 
							CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' ORDER BY ShipAddressId");
$ifShippingAddrs = $objDBCD14->numRows($rsShippingAddrs);

$rsCountries = $objDBCD14->query("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country");
//$IP = $_SERVER['REMOTE_ADDR'];
$IP = getRealUserIp();
$countryISO = '';
if($IP != '')
	$countryISO = getLocationInfoByIp($IP);

$customerId = $_SESSION['GSM_FUS_ECustomerId'];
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
				WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE IsWithDraw = 0 AND IsShopCheckout = 1 AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') ORDER BY OrderBy");
$totalPmntMthdscust = $objDBCD14->numRows($rsPMethods);	


$arrayProdIds = array();
$allowShipping = false;
if(isset($_SESSION["CART_PRODUCTS"])){
	foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
	{
		$arrayProdIds[] = $cartItem['productId'];
		$ids = join("','",$arrayProdIds);
	}	
	
	if(!empty($arrayProdIds)){
		$rowShpEnableCheck = $objDBCD14->queryUniqueObject("SELECT Count(ProductId) as 'EnableShp' FROM tbl_gf_products WHERE Shipping = '1' AND ProductId IN('$ids')");	
		
		if($rowShpEnableCheck->EnableShp > 0){
			$allowShipping = true;
		}
	}	
}		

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