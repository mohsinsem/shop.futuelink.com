<?php
$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$PAYMENT_METHOD_ID'");

$BASE_URL = getBaseUrl();

if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
{
	$mode = $row->IsLiveMode;
	$CallBackURL  = $BASE_URL.'callback_package.php';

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
}

$bFName = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : $fName;
$bLName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : $lName;
$bEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : $UserName;
$bPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : $Phone;
$addressCC = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : $Address;
$stateCC = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : $State;
$cityCC = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : $City;
$zipCC = isset($_POST['txtZip']) ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : $Zip;
$countryISO = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : $Country;
// Set up your API credentials, PayPal end point, and API version.

$rstrctdCurrId = 2;
if($rstrctdCurrId > 0)
{
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
	if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
	{
		$cCurr = $rwCurr->CurrencyAbb;
		$cRate = $rwCurr->ConversionRate;
	}
	//$INV_AMOUNT = 1;
	$INV_AMOUNT = $finalAmount = roundMe_2Digits($INV_AMOUNT * $cRate);
		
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
if($access_token){
	$_SESSION['access_token'] = $access_token;
}
curl_close ($ch1);
// Creating Order
$postData = new StdClass(); 
$postData->action = "SALE"; 
$postData->amount = new StdClass();
$postData->amount->currencyCode = "AED"; 
//$postData->amount->value = round($INV_AMOUNT) * 100; 
/* $INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
$INV_AMOUNT = number_format($INV_AMOUNT, 2);
$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
$finalAmount = $INV_AMOUNT * 100; 


 */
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
?>