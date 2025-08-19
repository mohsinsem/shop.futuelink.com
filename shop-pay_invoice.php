<?php
error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';
/* 
echo 'Fee: ' . $fees = (500 * 3.9) / 100 . '<br>';
echo 'Vat: ' . $vat = (101 * 3.9) / 100 . '<br>';
echo 'Flat: ' . 1;
exit;
 */
$fee = 0;
$message = $customerId = '';
$errorMsg = '';
$email = $firstName = $lastName = $phone = $email = $state = $city = $zip = $address = '';
//$full_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

if(!isset($_REQUEST['f'])){
	echo "<script>window.location = '" .$BASE_URL . "'</script>";
}
$message = isset($_GET["message"]) ? $purifier->purify(check_input($_GET["message"], $objDBCD14->dbh)) : '';
$payTypeId = isset($_POST["pMethod"]) ? $purifier->purify(check_input($_POST["pMethod"], $objDBCD14->dbh)) : '';
$invIdDecode = isset($_REQUEST["f"]) ? $purifier->purify(check_input($_REQUEST["f"], $objDBCD14->dbh)) : '';
$invId = base64_decode($invIdDecode);

$rs = $objDBCD14->queryUniqueObject("SELECT IsAdminCreated,OrderPaymentId, Email,FirstName,LastName , Fee, OrderPrice, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,A.Vat,A.Flat,A.Discount,A.DiscountReason FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1 AND InvGenerate = 1");

if(isset($rs)){
	$isAdminCreated = $rs->IsAdminCreated;
	$customerId = $rs->CustomerId;
	$customerId = $rs->CustomerId;
	$firstName = $rs->FirstName;
	$lastName = $rs->LastName;
	$email = $rs->ShippingEmail;
	$address = $rs->ShippingAddress;
	$city = $rs->ShippingCity;
	$country = $rs->ShippingCountry;
	$phone = $rs->ShippingPhoneNo;
	$date = $rs->PaymentDtTm;
	$price  = $rs->OrderPrice;
	//$amount = $rs->Amount;
	$vat =    $rs->Vat;
	$row = $objDBCD14->queryUniqueObject("SELECT A.* , B.Country  FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId = '".$customerId."'");
}

$vatPercent = $feePercent = 0;
$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$country."'");
if($rowCountryWithVat){
	$vatPercent = $rowCountryWithVat->Vat;
}
	
$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '".$payTypeId."'");

if(isset($rowPaymentMethod)){
	
	
/* echo "<pre>";
print_r($rs);
exit;
 */

	$oaymentMeth = $rowPaymentMethod->PaymentMethodId;
	$fee = $rowPaymentMethod->Fee;
	$serverKey = $rowPaymentMethod->APISignature;
	$profile_id = $rowPaymentMethod->APIUsername;
	$feePercent = $rowPaymentMethod->Fee;
	
	$feeActual = $price * ($rowPaymentMethod->FeeReal/100);
	$feeActual = $feeActual + $rowPaymentMethod->FlatReal;
	$flatPercent = $rowPaymentMethod->FeeTax;
	$vat = $feeActual * ($rowPaymentMethod->FeeTax/100);
	
	$fees = ($price * ($rowPaymentMethod->Fee ? $rowPaymentMethod->Fee : 0)) / 100;
	$amountUser2 = $price + $fees + $vat +  $rowPaymentMethod->Flat;
	//$netAmount = roundMe($amountUser2 * $cRate);
	$netAmount = roundMe($amountUser2);
	$netAmount = number_format($netAmount, 2);

	$netAmount = str_replace(',','',$netAmount);
	
	$flat = $rowPaymentMethod->Flat;
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$netAmount' , flat = '$flat' , Fee = '$fees', PaymentMethod = '$oaymentMeth' WHERE OrderPaymentId = '$invId'");
}	
if (isset($row->CustomerId) && $row->CustomerId != '')
{
	$email = $row->UserName;
	$custfirstName = stripslashes($row->FirstName);
	$custlastName = stripslashes($row->LastName);
	$custaddress = stripslashes($row->Address);
	$custphone = stripslashes($row->Phone);
	$custcountry = stripslashes($row->Country);
	$custcity = stripslashes($row->City);
	$custstate = stripslashes($row->State);
	$custzip = stripslashes($row->Zip);
	$balance = 0;
	if($row->Balance != '')
	{
		$ARR_KEYS = getDataEncKeys($objDBCD14);
		$balanceUser = roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1]));
	//	echo '<li><a href="JavaScript:void(0);">'.$balance.'</a></li>';
	}
	
}

 
 
if($payTypeId == '31')// PAYTABS.COM - MERCHANT
{
	
	$urlMain = "https://$_SERVER[HTTP_HOST]/";
	$siteUrl = "https://$_SERVER[HTTP_HOST]/";
	
	 //$serverKey = 'SBJNL9LRKM-HZMWMHMLR6-Z2D2TZR9JN';

	 
	 $url = 'https://secure.paytabs.com/payment/request';
	 $amount = $rs->OrderPrice;
	 $UserName = $rs->Email;
	 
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
			$fees = ($amount * $rowPaymentMethod->Fee) / 100;
			$amount = $amount + $fees + $vat + $rowPaymentMethod->Flat;
			$INV_AMOUNT = roundMe($amount * $cRate);
			$amountPayTabs = number_format($INV_AMOUNT, 2);
			
	 }   
	 
	 //$profile_id = 48572;
	 $tran_type = 'sale';
	 $tran_class = 'ecom';
	 //$cart_id = '4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca';
	 $cart_id = date('YmdHis').'-'.$amount;
	 $cart_description = $UserName . ' amount';
	 $Email 			= $UserName;
	 $cart_currency = 'AED';
	 //$callback = $siteUrl.'yourcallback.php';
	 //$return = $siteUrl.'paytabs_payments/response_paytabs_site.php';
	 
	 $idWithName = $customerId;
	 $return = $BASE_URL.'paytabs_payments/response_paytabs_invoice.php?text='.base64_encode($idWithName.'|'.$amount.'|'.$invId);
	 
	 $ch = curl_init();
	 
	 $fields = array( 'profile_id'=>$profile_id
	 , 'tran_type'=>$tran_type 
	 , 'tran_class'=>$tran_class 
	 , 'cart_id'=>$cart_id 
	 , 'cart_description'=>$cart_description
	 , 'cart_currency'=>$cart_currency 
	 , 'cart_amount'=>$amountPayTabs  
	 , 'callback'=>'' 
	 , 'return'=>$return,
		 "customer_details" => array (		            
			"street1" => $address,  
			 "city" => $city,
			 "country" => "",
			 "email" =>  $rs->ShippingEmail,            
			 "full_name" =>  $firstName . ' ' .$lastName,            
			 "name" =>  $firstName,
			 "phone" => $phone,            
			 "state" => $state,
			 "province" => "ON",
			 "zip" => $zip
		 ),
		 "shipping_details" => array (            
			"city" => $city,            
			"country" => "",            
			"email" =>  $rs->ShippingEmail,            
			"full_name" =>  $firstName . ' ' .$lastName,            
			"name" =>  $firstName,        
			"phone" => $phone,            
			"state" => $state,           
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
else if($payTypeId == '38')// Stripe
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '.$payTypeId.'");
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
		$fees = ($price * ($rowPaymentMethod->Fee ? $rowPaymentMethod->Fee : 0)) / 100;
		$amountUser2 = $price + $fees + $vat +  $rowPaymentMethod->Flat;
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
	
	//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$netAmount' , flat = '$flat' , Fee = '$fees', PaymentMethod = '38' WHERE OrderPaymentId = '$invId'");
	$orderId = date('ms');
	echo '<div>
		<form name="frmMyOrder" id="frmMyOrder" action="'.$BASE_URL.'stripe_new/index.php" method="POST">
			<input type="hidden" name="customer_email" value="'.$email.'"/>
			<input type="hidden" name="invId" value="'.$invId.'"/>
			<input type="hidden" name="order_id" value="'.$orderId.'"/>
			<input type="hidden" name="pMId" value="'.$payTypeId.'"/>
			<input type="hidden" name="isCollect" value="1"/>
		</form>
	</div><script language="javascript" type="text/javascript">document.getElementById("frmMyOrder").submit();</script>';
	exit;
	
}
else if($payTypeId == '28')// Rakbank
{
	

// echo "<pre>";
// print_r($rs);
// exit;


	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '28'");
	$mode = $row->IsLiveMode;
	if($mode == 1){
		$API_USERNAME = $row->APIUsername;
		$API_PASSWORD = $row->APIPassword;
		$domainPayment = 'rakbankpay-nam.gateway';
		$version = '81';
	}
	else{
		$API_USERNAME = $row->APIUsernameDev;
		$API_PASSWORD = $row->APIPasswordDev;
		$domainPayment = 'rakbankpay-nam.gateway';
		$version = '81';
	}
	
	
	$_SESSION['API_UserName'] = $API_USERNAME;
	$_SESSION['API_Password'] = $API_PASSWORD;
	$_SESSION['UserFullName'] = $rs->FirstName . ' ' . $rs->LastName;

	$authorization = base64_encode('merchant.'.$API_USERNAME.':'.$API_PASSWORD);

	unset($_SESSION['session_id']);
	unset($_SESSION['session_version']);
	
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
		$fees = ($price * ($rowPaymentMethod->Fee ? $rowPaymentMethod->Fee : 0)) / 100;
		$amountUser2 = $price + $fees + $vat + $rowPaymentMethod->Flat;
		//$netAmount = roundMe($amountUser2 * $cRate);
		$netAmount = roundMe($amountUser2);
		//$netAmount = number_format($netAmount, 2);
		
		$amountCnvtAED = roundMe($netAmount * $cRate);
		$amountCnvtAED = number_format($amountCnvtAED, 2);
		$amountCnvtAED	= str_replace(',','',$amountCnvtAED);
		
	}
	
	$flat = $rowPaymentMethod->Flat;
	$uniqueNumber = strtoupper('FT-PAY-INVOICE-'.date('dM').$invId); 
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$netAmount' , flat = '$flat' , Fee = '$fees',OrderNoCustom = '$uniqueNumber' WHERE OrderPaymentId = '$invId'");
	
	$curl = curl_init();
	$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_USERNAME.'/session';
	
	// authorization Key will be generated base64_encode merchant.MerchantID:Password
	//$random_id = $invId;
	 // Random number between 100000 and 999999
		
	 // Check if HTTPS is enabled
	$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
	
	
	// Get the host and request URI
	$host = $_SERVER['HTTP_HOST'];
	$requestUri = $_SERVER['REQUEST_URI'];

	// Combine to form the complete URL
	$CANCEL_URL = $protocol . "://" . $host . $requestUri;
	
	$zip = $zip ? $zip : '12345';
	$authorization = base64_encode('merchant.'.$API_USERNAME.':'.$API_PASSWORD);
	$info = 'Product Number ' . $invId;

	curl_setopt_array($curl, array(
		CURLOPT_URL => $url_curl,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => "",
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 30,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => "POST",
		//CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",

		CURLOPT_POSTFIELDS => '{ "apiOperation": "INITIATE_CHECKOUT", "interaction": { "cancelUrl": "'.$CANCEL_URL.'", "merchant": { "name": "'.$firstName.'", "email": "'.$email.'", "phone": "" , "address": {"line1":"'.$Address.'"} },  "operation": "PURCHASE","displayControl": { "billingAddress": "HIDE", "shipping": "HIDE" }, "returnUrl": "'.$BASE_URL.'/rakbankLatestResponse.php" }, "billing" : { "address" : { "city": "'.$city.'", "postcodeZip": "'.$zip.'" } } , "order": { "amount": "'.$amountCnvtAED.'", "currency": "AED", "description": "'.$info.'", "id": "'.$uniqueNumber.'" } }',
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
	$successIndicator	= $responseDecode->successIndicator;

	$_SESSION['session_id'] 	= $session_id;
	$_SESSION['session_version'] 	= $version;
	$_SESSION['amount'] 			= $amountCnvtAED;
	
	$_SESSION['fee'] 				= $fees;
	$_SESSION['vat'] 				= $vat;
	$_SESSION['currency'] 			= 'AED';
	$_SESSION['invId_rakbank'] 	= $invId;

	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET RakSessionId = '$session_id'  , RakIndicator = '$successIndicator'  , RakPaymentVersion = '$version' WHERE OrderPaymentId = '$invId'");

	if($responseDecode->session->id){
		echo "<script>window.location = '".$BASE_URL."rakbank.php'</script>";
	}
	else{
		
		$return = $BASE_URL.'shop/pay_invoice?f='.base64_encode($invId).'&msg_error= Failed due to some reason, please try again';
		echo "<script>window.location = '".$return."'</script>";
	}
}
if($payTypeId == 35)
{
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
		$fees = ($price * ($rowPaymentMethod->Fee ? $rowPaymentMethod->Fee : 0)) / 100;
		$amountUser2 = $price + $fees + $vat +  $rowPaymentMethod->Flat;
		//$netAmount = roundMe($amountUser2 * $cRate);
		$netAmount = roundMe($amountUser2);
		$netAmount = number_format($netAmount, 2);
		
		$amountCnvtAED = roundMe($netAmount * $cRate);
		$amountCnvtAED = number_format($amountCnvtAED, 2);
		
		
	}
	include 'process_bitmap_form.php';
}

$rsProducts = $objDBCD14->query("SELECT * FROM tbl_gf_order_payments_products WHERE OrderPaymentId = " . $invId);
$totalRecords = $objDBCD14->numRows($rsProducts);


$rowCustomer = $objDBCD14->queryUniqueObject("SELECT UserName,CustomerId, FirstName, LastName,Phone,Address,City,State,Zip, Balance FROM tbl_gf_customers WHERE CustomerId = '$customerId'");



// PaymentMethodId = 28 temporarry only enable rak
$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1'  AND IsWithDraw = '0' AND PaymentMethodId = 28 AND  PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods WHERE CustomerId = '".$customerId."') ORDER BY OrderBy");
$rsPMethodsCount = $objDBCD14->numRows($rsPMethods);
			
$rowSettings = $objDBCD14->queryUniqueObject('SELECT TransferFunds,AddFunds FROM tbl_gf_email_settings WHERE Id = 1');

$rsCountries = $objDBCD14->query("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country");
//$IP = $_SERVER['REMOTE_ADDR'];
$IP = getRealUserIp();
$countryISO = '';
if($IP != '')
	$countryISO = getLocationInfoByIp($IP);
include "template$THEME/shop-pay_invoice.php";
?>
<script language="javascript" src="<? echo $BASE_URL; ?>include/js/functions.js"></script>
<? include "footer.php"; ?>