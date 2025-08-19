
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

// echo "<pre>";
// print_r($_POST);
// exit;


$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$txtCurrency1 = isset($_POST['txtCurrency']) ? $purifier->purify(check_input($_POST['txtCurrency'], $objDBCD14->dbh)) : '';
$txtChain = isset($_POST['txtChain']) ? $purifier->purify(check_input($_POST['txtChain'], $objDBCD14->dbh)) : '';

$valuesGateIo = explode('||',$txtChain);

// Over ride values
$txtCurrency	= $valuesGateIo[0];
$txtChain	= $valuesGateIo[1];

$INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '45'");
$allowCountryVat = $row->AllowCountryVat;
$mode = $row->IsLiveMode;

$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId,ProductName, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_order_payments WHERE OrderPaymentId = $invId");

$customerId = $rowCustomer->CustomerId;
$productName = $rowCustomer->ProductName;
$name = $rowCustomer->Name;

$link = stripslashes(base64_encode($customerId.'|'.$name));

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


$vat = 0;
$flat = 0;
$fee = 0;


$flat = $row->Flat;
$fee = ($INV_AMOUNT_DOLLAR * $row->Fee)/100;
					
$amount = $INV_AMOUNT_DOLLAR + $vat + $flat + $fee;

/* // Set up your API credentials, PayPal end point, and API version.
$objDBCD14->execute("UPDATE tbl_gf_payments SET BillingFName = '$bFName', BillingLName = '$bLName', BillingEmail = '$bEmail', BillingPhone = '$bPhone', 
		BillingAddress = '$addressCC', BillingState = '$stateCC', BillingCity = '$cityCC', BillingZip = '$zipCC', BillingCountry = '$countryISO' WHERE PaymentId = '$invId'"); */
		

$tradeNo = rand(10,1000) . ' Invoice #'.$invId;

if($mode == 1){
	$clientIdV2 = $row->APIUsername;
	$secretKey = $row->APIPassword;
	$domainPayment = 'openplatform.gateapi.io';
}
else{
	$clientIdV2 = $row->APIUsernameDev;
	$secretKey = $row->APIPasswordDev;
	$domainPayment = 'openplatform.gateapi.io';
}


$currentTimeSeconds = microtime(true);
$timestamp = round($currentTimeSeconds * 1000); // use milliseconds as timestamp
$nonce = "futuelink-payment-".$timestamp; // random string, whatever you want, no more than 32 characters
//$secretKey = 'x6iz3S2Vy6IW3hYM8nm1J0Bsf-g7jJz1sb0dyvwXyRQ=';
//$clientIdV2 = 'McnGvKvozOogWVRT';

// create order as example
// URL to which the POST request will be sent
$url = 'https://'.$domainPayment.'/v1/pay/checkout/order';
// Data to be sent in the request body

$amount = number_format($amount,2);
$amount = str_replace(',','',$amount);

$urlMain = "https://$_SERVER[HTTP_HOST]/";
$siteUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/";

//$txtCurrency = 'TRX';
//$txtChain = 'USDT_TRX';

$dataGateIO = array(
	'merchantTradeNo' => "$tradeNo",
	'env' => array(
		'terminalType' => 'APP'
	),
	'currency' => "$txtCurrency1",
	'orderAmount' => "$amount",
	'merchantUserId' => time() * 1000,
	'goods' => array(
		'goodsType' => '02',
		'goodsName' => "$productName",
		'goodsDetail' => 'Futue Trading Payment Id' . $invId
	),
	'chain' => "$txtCurrency",
	'fullCurrType' => "$txtChain",
	'returnUrl' => $urlMain.'verifygateIoPayment.php',
	'cancelUrl' => $urlMain.$link
);

// Convert the data to JSON format
$jsonData = json_encode($dataGateIO);
//echo "jsonData: $jsonData\n";

$signature = generateSignature($timestamp, $nonce, $jsonData, $secretKey);



// Update Amount Total with VAT and Flat
$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Vat = '$vat', Flat = '$flat', Amount = '$amount', Fee = '$fee', ShippingFName = '$shpFNameLname', ShippingEmail = '$shpEmail' , PayerEmail = '$shpEmail', CustPhone = '$shpPhone', ShippingAddress = '$shpaddressCC', ShippingState = '$shpstateCC', ShippingCity = '$shpcityCC', ShippingZip = '$shpzipCC', ShippingCountry = '$countryISO',MerchantTradeNoBinance = '$tradeNo', GoSignature = '$signature' WHERE OrderPaymentId = '$invId'");



//echo "Signature: " . $signature . "\n";
// Set the HTTP headers for the request
$headers = array(
	'Content-Type: application/json', // Set content type to JSON
	'Content-Length: ' . strlen($jsonData), // Set content length
	'X-GatePay-Certificate-ClientId: ' . $clientIdV2,
	'X-GatePay-Timestamp: '. $timestamp,
	'x-GatePay-Nonce: '. $nonce,
	'x-GatePay-Signature: '. $signature,
);


// Initialize cURL session
$ch = curl_init($url);
// Set cURL options
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST'); // Use POST method
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData); // Set the data in the request body
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); // Set the headers
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
// Execute the cURL session and get the response
$response = curl_exec($ch);

$ed = json_decode($response, true);


if(isset($ed['status']) && $ed['status'] == "SUCCESS"){

	$prepayId           = $ed['data']['prepayId'];
	$locationRedirect   = $ed['data']['location'];
	
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$prepayId' WHERE OrderPaymentId = '$invId'");

	$redirectFile = $locationRedirect;
	echo "<script>window.location = '".$redirectFile."'</script>";		
	exit;

}

// Check for cURL errors
if (curl_errno($ch)) {
		echo 'Error: ' . curl_error($ch);
}
// Close cURL session
curl_close($ch);
// Output the response
echo $response;
exit;

echo "<script>window.location.href = '".$redirectUrl."'</script>";
exit;

?>