<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

include('include/php/config.php');

$urlMain = "https://$_SERVER[HTTP_HOST]/";
$BACKEND_FOLDER_LINK = $urlMain.$BACKEND_FOLDER;

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

$arr = getEmailDetails($objDBCD14);

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '43'");
$sharedSecret = $row->APIPassword;

//$sharedSecret = '5ece02f4-708b-4e4c-b0dc-d9c7b521ec17'; // Replace with your actual shared secret
$payload = file_get_contents('php://input'); // Get the raw request payload

// Verify the signature
$signature = $_SERVER['HTTP_X_CC_WEBHOOK_SIGNATURE'];

if (!verifyWebhookSignature($signature, $payload, $sharedSecret)) {
    http_response_code(403); // Unauthorized
    exit;
}

// Process the webhook payload
$response = json_decode($payload, true);

// For Debugging purpose
$paymenyResponseEmail = json_encode($response);
$customArrayInEmail = array();
debuggingTransaction('ahmedjavedsw15@gmail.com', 1,1,1,1,1,$objDBCD14,'Coinbase Response ',$customArrayInEmail,$paymenyResponseEmail);


// Acknowledge receipt
http_response_code(200); // OK

function verifyWebhookSignature($signature, $payload, $sharedSecret)
{
    $expectedSignature = hash_hmac('sha256', $payload, $sharedSecret);
    return hash_equals($expectedSignature, $signature);
}

// Your code to handle the Coinbase event goes here

	
$metadata 		= $response['event']['data']['metadata'];
$invoiceId 		= $metadata['invoice_id'];

if(isset($metadata['invoice_id'])){
		
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentResponse = '$paymenyResponseEmail' WHERE OrderPaymentId = '$invoiceId'");
	
	$dataId 		= isset($response['event']['data']['id']) ? $response['event']['data']['id'] : '';
	$responseAmount = isset($response['event']['data']['payments'][0]['net']['local']['amount']) ? $response['event']['data']['payments'][0]['net']['local']['amount'] : '0';
	$status 		= isset($response['event']['data']['payments'][0]['status']) ? $response['event']['data']['payments'][0]['status'] : '';
	$paymentId 		= isset($response['event']['data']['payments'][0]['payment_id']) ? $response['event']['data']['payments'][0]['payment_id'] : '';
	$transactionId 	= isset($response['event']['data']['payments'][0]['transaction_id']) ? $response['event']['data']['payments'][0]['transaction_id'] : '';
	$walletNetwork 	= isset($response['event']['data']['payments'][0]['network'])  ? $response['event']['data']['payments'][0]['network'] : '';


	/********************************************************* ADDING CREDITS *******************************************/
	$rs = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId, ShippingFName, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invoiceId' AND PayMethodTypeId = '34' AND PaymentStatus = 1");

	$makePayment = false;
	$isMisMatch = 1;
		
	if(isset($rs->OrderPaymentId)){
		
		$payerEmail = $rs->PayerEmail;	
		$invAmount  = $rs->Amount;	
		
		if(roundMe_2Digits(floor($responseAmount)) == roundMe_2Digits(floor($invAmount))){
			$makePayment = true;
			$isMisMatch = 0;
		}
		
		if(checkFraudEmail($payerEmail,$objDBCD14) != 1){
			
			$reasonCard = checkFraudEmail($payerEmail,$objDBCD14);
			$isReview = 1;
			$makePayment = false;
			$reason = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$invoiceId.' manually';
			failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $invoiceId, $reason,$objDBCD14);
		}
		
		$customerId = $rs->CustomerId;
		$myCredits = $rs->Credits;
		$INV_AMOUNT = $rs->Amount;
		$INV_CURRENCY = $rs->Currency;
		$INV_DT = $rs->PaymentDtTm;
		$PAYMENT_METHOD = $rs->PaymentMethod;
		$AUTO_FILL = $rs->AutoPayment;
		$flat = $rs->Flat;
		$vat = $rs->Vat;
		
		$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
		$fees = $rs->Fee;
		$userName = $rs->CustName;
		$shpFname = cleanText($rs->ShippingFName);
		
		$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
		$amountCnvtAED = roundMe_2Digits($rs->Amount * $rwCurr->ConversionRate);
		
		if (isset($rs->CustomerId) && $rs->CustomerId != '' && $status == 'CONFIRMED' && $AUTO_FILL == '1' && $makePayment == true){
			
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' WHERE OrderPaymentId = '$invoiceId'");
			
			$message = "Credits Payment has been made successfully!";
			$comments = $shpFname . ' Credits added';

			updateCustomerBalance($invoiceId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
			$ac = 1;

			
			if($UNLOCKING_INV_ID > 0){
				updateUnlockingWebInvoice($invoiceId, $customerId, $objDBCD14);
			}
			invoiceEmail($arr[4], 'Admin', $invoiceId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseAmount,$isMisMatch,$flat,$vat);
		}
		else{
			
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' WHERE OrderPaymentId = '$invoiceId'");

			invoiceEmail($arr[4], 'Admin', $invoiceId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseAmount,$isMisMatch,$flat,$vat);
			
		}
		
	}
}

?>