<?
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$INV_LOGO = '';
$validTransaction = false;
$amountPaid = 0;
$invGenerate = '';
$id = isset($_REQUEST['invId']) ? $purifier->purify(check_input($_REQUEST['invId'], $objDBCD14->dbh)) : '0';
$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';

$rowSettings = $objDBCD14->queryUniqueObject("SELECT Company, ToEmail,ContactUsEmail FROM tbl_gf_email_settings");



$withDrawInvoice = 0;			
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT APIUsername, APIPassword, A.PaymentMethod as 'PPaymentMethodId',RecieverId,QRCode,CreatedAt,ShippingPhoneNo, ShippingFname, ShippingEmail, ShippingState, ShippingCity, ShippingZip, ShippingCountry, ShippingAddress, ProductName, FirstName, LastName, OrderPaymentId, OrderPrice, CustomerId, A.Amount, SOP.Amount as 'StoreOrderAount', B.PaymentMethod AS PaymentMode,  PaymentStatus, PayerEmail, A.Vat, A.Flat,A.Fee as 'FeeInv',A.ShippingAmount, A.RadarFee as 'RadarFeeInv', A.Discount, A.DiscountReason, A.CreatedAt, TransactionId, A.IsWithDraw, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate, Currency, ByAdmin, PaymentMethodId, InvGenerate , IsStore, B.Signature FROM tbl_gf_order_payments A LEFT JOIN tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) LEFT JOIN tbl_gf_store_order_payments SOP ON (A.OrderPaymentId = SOP.PaymentId) AND (SOP.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."') WHERE OrderPaymentId = '$id' AND (CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' OR RecieverId = '".$_SESSION['GSM_FUS_ECustomerId']."' OR StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."')");
	

	if(!isset($row->OrderPaymentId)){
		echo "<script>window.location = 'shop/orders'</script>";
	}
	if($row->PayMethodTypeId == 29){
		$withDrawInvoice = 1;
	}
	
	if (isset($row->OrderPaymentId) && $row->OrderPaymentId != '')
	{

		
		$paymentId = $id;

		$PAYMENT_METHOD = $row->PPaymentMethodId;
		$pngAbsoluteFilePath = $row->QRCode;
		$INV_PAY_TO = '';
		$name = $userName = $row->FirstName . ' ' . $row->LastName;
		$createdAt = $row->CreatedAt;
		$invCredits = $row->OrderPrice;
		$invAmount = $INV_AMOUNT = $invCredits + $row->FeeInv + $row->Vat + $row->Flat;
		if($invAmount == '')
			$invAmount = '0';
		$payerEmail = $row->PayerEmail == '' ? '-' : $row->PayerEmail;
		$pMethod = $PAYMENT_METHOD_Name = $row->PaymentMode;
		$pStatusId = $paymentStatus = $row->PaymentStatus;
		$transactionId = $row->TransactionId;
		$comments = stripslashes($row->Comments);
		$invDate = date('Y-m-d');
		$currency = $row->Currency;
		$paidDtTm = '';
		$byAdmin = $row->ByAdmin;
		$balance = $row->Amount == '' ? 0 : $row->Amount;
		$validTransaction = true;
		$pMethodId = $row->PaymentMethodId;
		$pMethodTypeId = $row->PayMethodTypeId;
		$isPackage = $row->IsPckgPurchase;
		$isWithDraw = $row->IsWithDraw;
		$invGenerate = $row->InvGenerate;
		$isStore = $row->IsStore;
		$feeInv = $row->FeeInv;
		$radarFee = $row->RadarFeeInv;
		$vat = $row->Vat;
		$flat = $row->Flat;
		$discount = $row->Discount;
		$discountReason = $row->DiscountReason;
		$productName = $row->ProductName;
		$signature = $row->Signature;
		$shpAmount = $row->ShippingAmount;
		
		if($row->StoreOrderAount > 0){
			$feeInv = 0;
			$flat = 0;
			$invAmount = $invCredits;
		}
		
		$firstNameShp = stripslashes($row->ShippingFname);
		$emailShp = stripslashes($row->ShippingEmail);
		$addressShp = stripslashes($row->ShippingAddress);
		$phoneShp = stripslashes($row->ShippingPhoneNo);
		$countryShp = stripslashes($row->ShippingCountry);	
		$cityShp = stripslashes($row->ShippingCity);	
		$zipShp = stripslashes($row->ShippingZip);
		
		$clientIdV2 = $row->APIUsername;
		$secretKey = $row->APIPassword;
		$domainPayment = 'openplatform.gateapi.io';
	}
	
	
}



if(isset($_POST['txtChain'])){

	$txtCurrency1 = isset($_POST['txtCurrency']) ? $purifier->purify(check_input($_POST['txtCurrency'], $objDBCD14->dbh)) : '';
	$txtChain = isset($_POST['txtChain']) ? $purifier->purify(check_input($_POST['txtChain'], $objDBCD14->dbh)) : '';

	$valuesGateIo = explode('||',$txtChain);
	
	// Over ride values
	$txtCurrency	= $valuesGateIo[0];
	$txtChain	= $valuesGateIo[1];


	$currentTimeSeconds = microtime(true);
	$timestamp = round($currentTimeSeconds * 1000); // use milliseconds as timestamp
	$nonce = "futuelink-payment-".$timestamp; // random string, whatever you want, no more than 32 characters
	//$secretKey = 'x6iz3S2Vy6IW3hYM8nm1J0Bsf-g7jJz1sb0dyvwXyRQ=';
	//$clientIdV2 = 'McnGvKvozOogWVRT';

	// create order as example
	// URL to which the POST request will be sent
	$url = 'https://'.$domainPayment.'/v1/pay/checkout/order';
	// Data to be sent in the request body

	$amount = number_format($INV_AMOUNT,2);
	$amount = str_replace(',','',$amount);

	$returnUrlgateIo = $urlMain = "https://$_SERVER[HTTP_HOST]/";
	$cancelnUrlgateIo = "https://$_SERVER[HTTP_HOST]/";

	$cancelnUrlgateIo = $urlMain.'/invoice.php?id='.$id;
	$returnUrlgateIo = $urlMain.'verifygateIoBuyCredits.php';

	$tradeNo = time() . ' Futue-'.$id;
	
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
			'goodsName' => "Product Number " . $id,
			'goodsDetail' => 'Product Number ' . $id
		),
		'chain' => "$txtCurrency",
		'fullCurrType' => "$txtChain",
		'returnUrl' => $returnUrlgateIo,
		'cancelUrl' => $cancelnUrlgateIo
	);

	// Convert the data to JSON format
	$jsonData = json_encode($dataGateIO);
	//echo "jsonData: $jsonData\n";

	$signature = generateSignature($timestamp, $nonce, $jsonData, $secretKey);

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
		
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$prepayId' WHERE OrderPaymentId = '$id'");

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
	

	echo "<script>window.location.href = '".$redirectUrl."'</script>";
	exit;
}

$myCurrency = $myCurrSymbol = '$';
$CONVERSION_RATE = 1;
$MIN_CREDITS = '';
$MAX_CREDITS = '';
$minCr = $MIN_CREDITS;
$maxCr = $MAX_CREDITS;
if(is_numeric($MIN_CREDITS))
	$minCr = $MIN_CREDITS * $CONVERSION_RATE;
if(is_numeric($MAX_CREDITS))
	$maxCr = $MAX_CREDITS * $CONVERSION_RATE;

$message = '';
if(isset($_REQUEST['mc']))
{
	$message = '<p>Invalid value for credits!';
	if(isset($_REQUEST['mic']) && $_REQUEST['mic'] != '')
	{
		$message .= ' Credits can not be lesser than '.$_REQUEST['mic'];
	}
	if(isset($_REQUEST['mxc']) && $_REQUEST['mxc'] != '')
	{
		$message .= ' Credits can not be greater than '.$_REQUEST['mxc'];
	}
	$message .= '</p>';
}


include 'inv_gateio-credits.php';

include 'clientfooter.php';
?>
<script>

</script>