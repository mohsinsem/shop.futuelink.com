<?php
//error_reporting(1);


$urlMain = "https://$_SERVER[HTTP_HOST]/";
$siteUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/";

include('include/php/config.php');
$BACKEND_FOLDER_URL = $urlMain.$BACKEND_FOLDER;
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER.'include/php/functions.php');
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");

$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
$connection = new mysqli($DB_SERVER, $DB_USER, $DB_PASS, $DB_BASE);

require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';

$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier();

$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '35'");
$allowCountryVat = $row->AllowCountryVat;


if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
{
	$mode = $row->IsLiveMode;
	if($mode == 1){
		$API_USERNAME = stripslashes($row->APIUsername);
		$API_PASSWORD = stripslashes($row->APIPassword);
		$outlet_id    = stripslashes($row->APISignature);
		$API_KEY 	  = stripslashes($row->SecretAPIKey);
		$domainPayment = 'api-gateway.ngenius-payments.com';
	}
	else{
		$API_USERNAME = stripslashes($row->APIUsernameDev);
		$API_PASSWORD = stripslashes($row->APIPasswordDev);
		$outlet_id    = stripslashes($row->APISignatureDev);
		$API_KEY 	  = stripslashes($row->SecretAPIKeyDev);
		$domainPayment = 'api-gateway.sandbox.ngenius-payments.com';
	}

	
	$CallBackURL  = stripslashes(str_replace('http://','https://',$row->PaymentURL));
	$paymentMethodId    = stripslashes($row->PaymentMethodId);
	$paymentMethodName    = stripslashes($row->PaymentMethod);
}

$BASE_URL = getBaseUrl();
$shpFName = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : '';
$shpLName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
$shpFNameLname = $shpFName . ' ' . $shpLName;
$shpEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
$shpPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : '';
$shpaddressCC = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
$shpstateCC = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : '';
$shpcityCC = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : '';
$shpzipCC = isset($_POST['txtZip']) ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : '';
$countryISO = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';

// Check if payment method is blocked in country
$isPMethodBlocked = false;
$checkIfPaymentMethodBlocked = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_countries WHERE ISO = '".$countryISO."'");
if(isset($checkIfPaymentMethodBlocked->BlockedPMethodIds)){
	$explodePaymentMethodIds = explode(',',$checkIfPaymentMethodBlocked->BlockedPMethodIds);
	
	if (in_array($paymentMethodId, $explodePaymentMethodIds)) {
		$isPMethodBlocked = true;
	}
}

if($isPMethodBlocked == true){
	$msgCountry = $paymentMethodName . ' is blocked in ' .$checkIfPaymentMethodBlocked->Country . ', Please proceed again.';
	echo "<script>window.location.href = 'no_more_link.php?block_p_method=1&ct=".$msgCountry."'</script>";
	exit;
}

$vat = 0;
$flat = 0;
$fee = 0;
$paymentDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_order_payments WHERE OrderPaymentId = '".$invId."'");
$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$countryISO."'");
if($rowCountryWithVat){
	$vatPercent = $rowCountryWithVat->Vat;
	$vat = ($INV_AMOUNT_DOLLAR * $vatPercent) / 100;
}

//over ride vat and vat percent if payment method Allow Country Vat is 0
if($allowCountryVat == 0){
	$vatPercent = $vat = 0;
}

$flat = $row->Flat;
$fee = ($INV_AMOUNT_DOLLAR * $row->Fee)/100;
					
$amount = $INV_AMOUNT_DOLLAR + $vat + $flat + $fee;

/* // Set up your API credentials, PayPal end point, and API version.
$objDBCD14->execute("UPDATE tbl_gf_payments SET BillingFName = '$bFName', BillingLName = '$bLName', BillingEmail = '$bEmail', BillingPhone = '$bPhone', 
		BillingAddress = '$addressCC', BillingState = '$stateCC', BillingCity = '$cityCC', BillingZip = '$zipCC', BillingCountry = '$countryISO' WHERE PaymentId = '$invId'"); */
		
		
// Update Amount Total with VAT and Flat
$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Vat = '$vat', Flat = '$flat', Amount = '$amount', Fee = '$fee', ShippingFName = '$shpFNameLname', ShippingEmail = '$shpEmail' , PayerEmail = '$shpEmail', CustPhone = '$shpPhone', ShippingAddress = '$shpaddressCC', ShippingState = '$shpstateCC', ShippingCity = '$shpcityCC', ShippingZip = '$shpzipCC', ShippingCountry = '$countryISO' WHERE OrderPaymentId = '$invId'");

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

if($access_token){
	$_SESSION['access_token'] = $access_token;
}

$bEmail = $_POST['txtEmail'];
$bFName = $_POST['txtFName'];
$bLName = $_POST['txtLName'];
$addressCC = $_POST['txtAddress'];
$cityCC = $_POST['txtCity'];
$stateCC = $_POST['txtState'];

curl_close ($ch1);
// Creating Order
$postData = new StdClass(); 
$postData->action = "SALE"; 
$postData->amount = new StdClass();
$postData->amount->currencyCode = "AED"; 
//$postData->amount->value = round($INV_AMOUNT) * 100; 
$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
$INV_AMOUNT = number_format($INV_AMOUNT, 2);
$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);

$finalAmount = $INV_AMOUNT * 100; 
$postData->amount->value = intval(round($finalAmount)); 
$postData->language = "en"; 
$postData->emailAddress = $bEmail; 
$postData->merchantAttributes = new StdClass();
$postData->merchantAttributes->redirectUrl = $CallBackURL; 
$postData->merchantAttributes->skipConfirmationPage = true; 
$random_id = $invId;
$invoiceConcat = 'Invoice-' . $invId;
$postData->billingAddress = new StdClass();
$postData->billingAddress->firstName = $bFName; 
$postData->billingAddress->lastName = $bLName; 
$postData->billingAddress->address1 = $addressCC; 
$postData->billingAddress->city = $cityCC; 
$postData->billingAddress->state = $stateCC; 
$postData->billingAddress->countryCode = $countryISO; 
$postData->merchantOrderReference = $invoiceConcat;
$outlet = $outlet_id;
$token  =  $_SESSION['access_token'];
 
$json = json_encode($postData);
$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, "https://".$domainPayment."/transactions/outlets/".$outlet."/orders"); 
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
	"Authorization: Bearer ".$token, 
	"Content-Type: application/vnd.ni-payment.v2+json", 
	"x-dhru-callback: 912ec803b2ce49e4a541068d495ab570", 
	"Accept: application/vnd.ni-payment.v2+json")); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
curl_setopt($ch, CURLOPT_POST, 1); 
curl_setopt($ch, CURLOPT_POSTFIELDS, $json); 
 
$output = json_decode(curl_exec($ch)); 


$order_reference = $output->reference; 
$order_paypage_url = $output->_links->payment->href; 
$cardpay_url = $output->_embedded->payment[0]->_links->self->href;
$_SESSION['cardpay_url'] 		= $cardpay_url;
$_SESSION['order_reference'] 	= $order_reference;
//$abc = $output->_links->payment->href;
//header("Location:".$abc.'&slim=true');
curl_close ($ch);	
$parameters = '&invId='.$invId.'&token='.$token.'&order_reference='.$order_reference;
$url_network = $order_paypage_url;
if($cardpay_url){
	//header("Location: " . $order_paypage_url.'?ref='.$order_reference);
	echo "<script>window.location.href = '".$url_network."'</script>";
}
?>