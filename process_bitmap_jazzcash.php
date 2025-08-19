<?php 

require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';



require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';

$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier();

function removeSpecificCharacters($string) {
    // Define the characters you want to remove
    $charactersToRemove = array(',', "'", '"', '`');
    
    // Replace them with an empty string
    return str_replace($charactersToRemove, '', $string);
}



$bFName  = isset($_POST['txtFName']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtFName']), $objDBCD14->dbh)) : '';
$bLName = isset($_POST['txtLName']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtLName']), $objDBCD14->dbh)) : '';
$bEmail = $shpEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
$bPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : '';
$addressCC = $shpAddress = isset($_POST['txtAddress']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtAddress']), $objDBCD14->dbh)) : '';
$stateCC = $shpState = isset($_POST['txtState']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtState']), $objDBCD14->dbh)) : '';
$cityCC = $shpCity = isset($_POST['txtCity']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtCity']), $objDBCD14->dbh)) : '';
$zipCC = $shpZip = isset($_POST['txtZip']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtZip']), $objDBCD14->dbh)) : '';
$countryISO = $shpCountry = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
$shpIp = getRealUserIp();
$shpFname = $bFName . ' ' . $bLName;
$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';
$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
$bPhone = '+'.$code.$bPhone;


$arr = getEmailDetails($objDBCD14);

$rsIdDetails = $objDBCD14->queryUniqueObject("SELECT TransactionId,Amount,ShippingFname,ShippingCity,ShippingCountry,ShippingIp,BillingAddress,OrderNoCustom, PaymentStatus, RakSessionId, OrderPaymentId FROM tbl_gf_order_payments WHERE OrderPaymentId = '$invId'");

if(isset($rsIdDetails->OrderPaymentId)){
	$paymentId = isset($rsIdDetails->OrderPaymentId) ? $rsIdDetails->OrderPaymentId : 0;

	if(isset($rsIdDetails->OrderPaymentId) && ($rsIdDetails->PaymentStatus == 2 || $rsIdDetails->PaymentStatus == 5)){

		$transactionId 		= $rsIdDetails->TransactionId;
		$amountResponse 	= $rsIdDetails->Amount;
		$descResponse 		= '';
		$cityResponse 		= cleanText($rsIdDetails->ShippingCity);
		$countryResponse 	= cleanText($rsIdDetails->ShippingCountry);
		$nameResponse 		= cleanText($rsIdDetails->ShippingFname);
		$addressResponse 	= cleanText($rsIdDetails->BillingAddress);
		$ipResponse 		= $rsIdDetails->ShippingIp;
		$countryResponse 	= cleanText($rsIdDetails->ShippingCountry);
		$INV_AMOUNT			= $rsIdDetails->Amount;
		
		$message			= ($rsIdDetails->PaymentStatus == 2 ? 'Payment is Paid' : ($rsIdDetails->PaymentStatus == 5 ? 'Payment is in Review' : 'Payment is unpaid'));
		include 'responsesuccess.php';
		exit;
		
	}
}

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PayMethodTypeId = '38'");
$mode = $row->IsLiveMode;

if($mode == 1){
	$MerchantID = $row->APIUsername;
	$Password 	= $row->APIPassword;
	$HashKey 	= $row->APISignature;

	$JAZZCASH_HTTP_POST_URL = 'https://payments.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform';

	$domain = 'shop.futuelink.com';
	$Version = '1.1';

	$MPAY = 'MPAY';
}
else{
	$MerchantID = $row->APIUsernameDev;
	$Password 	= $row->APIPasswordDev;
	$HashKey 	= $row->APISignatureDev;

	$JAZZCASH_HTTP_POST_URL = 'https://sandbox.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/';
	$domain = 'shopvseven.futuelink.com';
	$Version = '2.0';
	$MPAY 	= '';
}



date_default_timezone_set("Asia/karachi");

$Amount = $pp_Amount; //Last two digits will be considered as Decimal thats the reason we are multiplying amount with 100 in line number 11
$BillReference = "billRef"; //use AlphaNumeric only
$Description = "Purchase product"; //use AlphaNumeric only
$IsRegisteredCustomer = "No"; // do not change it
$Language = 'EN'; // do not change it
$TxnCurrency = 'PKR'; // do not change it
$TxnDateTime = date('YmdHis');
$TxnExpiryDateTime = date('YmdHis', strtotime('+1 Days'));
$orderNoCustom = strtoupper('FT-LINK-'.date('dM').$invId);
//$TxnRefNumber = 'EHB'.date('YmdHis') . mt_rand(10, 100);
//$TxnRefNumber = 'T'.date('YmdHis') . mt_rand(10, 100);
$TxnType = ""; // Leave it empty
//$Version = '2.0';
$SubMerchantID = ""; // Leave it empty
$BankID = ""; // Leave it empty
$ProductID = ""; // Leave it empty
$ppmpf_1 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_2 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_3 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_4 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_5 = ""; // use to store extra details (use AlphaNumeric only)

//$ReturnURL = 'https://'.$domain.'/jazz-cash/ipn.php?id='.base64_encode($invId);


$ReturnURL = 'https://'.$domain.'/jazzcash/confirmed.php?id='.base64_encode($invId);


$allowCountryVat 	= $row->AllowCountryVat;
$paymentMethodId    = stripslashes($row->PaymentMethodId);
$paymentMethodName  = stripslashes($row->PaymentMethod);


// Maintain logs
if($invId){
	$detailsLogs = 'Request has been initiated for payment to pay.';
	$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$invId','$detailsLogs')");
}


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


$rs = $objDBCD14->queryUniqueObject("SELECT A.Fee, TransactionId, OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");

$trxId = $rs->TransactionId;
$invAmount = $rs->Amount;
$credits = $rs->OrderPrice;
$fee = $rs->Fee;
$invVat = $rs->Vat;
$flat = $row->Flat;
$CustomerIdCustom = $rs->CustomerId;

$rstrctdCurrId = 2;
$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
{
	$cCurr = $rwCurr->CurrencyAbb;
	$cRate = $rwCurr->ConversionRate;
}

$newAmount = ($invAmount);
$INV_CURRENCY = $cCurr;
$INV_AMOUNT = roundMe($newAmount * $cRate);
//$INV_AMOUNT = number_format($INV_AMOUNT, 2);

// logic for other webs
if(isset($_POST['updateData']) && $_POST['updateData'] == 'no'){
   $objDBCD14->execute("UPDATE tbl_gf_order_payments SET OrderNoCustom = '$uniqueNumber'  WHERE OrderPaymentId = '$invId'");
}
else{
   $objDBCD14->execute("UPDATE tbl_gf_order_payments SET ShippingEmail = '$shpEmail', ShippingPhoneNo='$bPhone',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',PayerEmail = '$shpEmail',ShippingFname = '$shpFname', OrderNoCustom = '$uniqueNumber'  WHERE OrderPaymentId = '$invId'");
}

if($trxId == ''){
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OrderNoCustom = '$orderNoCustom' WHERE OrderPaymentId = '$invId'");
}
// This logic is becuase when because of round2Digit function its adding , in amount which is 260$ greter and commma is not supported in rak amoun.
$INV_AMOUNT = str_replace(',','',ceil($INV_AMOUNT)) * 100;

//$INV_AMOUNT = 10000;

// Wallet
if($_POST['txtCurrencyJazz'] == 2){
	
	
	if($trxId == ''){
		
		$TxnRefNumber = 'EHB'.date('YmdHis') . mt_rand(10, 100);
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET JazzRefNo = '$TxnRefNumber' WHERE OrderPaymentId = '$invId'");
	}

	date_default_timezone_set("Asia/karachi");

	$Amount = $pp_Amount; //Last two digits will be considered as Decimal thats the reason we are multiplying amount with 100 in line number 11
	$BillReference = "billRef"; //use AlphaNumeric only
	$Description = "Product purchase]"; //use AlphaNumeric only
	$IsRegisteredCustomer = "No"; // do not change it
	$Language = 'EN'; // do not change it
	$TxnCurrency = 'PKR'; // do not change it
	$TxnDateTime = date('YmdHis');
	$TxnExpiryDateTime = date('YmdHis', strtotime('+1 Days'));
	
	$TxnType = ""; // Leave it empty
	$Version = '2.0';
	$SubMerchantID = ""; // Leave it empty
	$BankID = ""; // Leave it empty
	$ProductID = ""; // Leave it empty
	$ppmpf_1 = ""; // use to store extra details (use AlphaNumeric only)
	$ppmpf_2 = ""; // use to store extra details (use AlphaNumeric only)
	$ppmpf_3 = ""; // use to store extra details (use AlphaNumeric only)
	$ppmpf_4 = ""; // use to store extra details (use AlphaNumeric only)
	$ppmpf_5 = ""; // use to store extra details (use AlphaNumeric only)


	$data = [
        'pp_Amount'           => $rs->Amount * 1000, // Amount in paisa (1000 means 10 PKR)
        'pp_BillReference'    => 'billRef1234', // Amount in paisa (1000 means 10 PKR)
        'pp_CNIC'             => isset($_POST['cnic']) ? $_POST['cnic'] : '', // CNIC number of the wallet holder
        'pp_Description'      => 'Product Purchase', // Description for the transaction
        'pp_Language'         => 'EN', // Language (EN for English)
        'pp_MerchantID'       => $MerchantID, // Your JazzCash Merchant ID
        'pp_MobileNumber'     => isset($_POST['mobile']) ? $_POST['mobile'] : '', // Customer's mobile number (in format 923XXXXXXXXX)
        'pp_Password'         => $Password, // Your JazzCash API password
        'pp_TxnCurrency'      => "PKR", 
        'pp_TxnDateTime'      => $TxnDateTime, 
        'pp_TxnExpiryDateTime'  => $TxnExpiryDateTime, 
        'pp_TxnRefNo'         => RAND(100000,9999999), // Unique Transaction Reference Number
        //'pp_Version'          => '2.0', // API version
        //'pp_TxnType'          => 'MWALLET', // Mobile wallet transaction type
    ];

	// JazzCash requires you to calculate the secure hash using HMAC-SHA256 and your secret key
    $secretKey = $HashKey; // Provided by JazzCash
    $hashString = $secretKey.'';
    foreach ($data as $key => $value) {
        $hashString .= '&' . $value;
    
    }

    $secureHash = hash_hmac('sha256', ltrim($hashString, '&'), $secretKey);
    $data['pp_SecureHash'] = $secureHash; // Add secure hash to the data array

    //echo "<pre>";
    //print_r($data);
    //exit;


    // Initialize cURL session
    $ch = curl_init();

	if($mode == 1){
		$url = "https://payments.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction";
	}
	else{
		$url = "https://sandbox.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction";
	}
    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $url); // API endpoint
    curl_setopt($ch, CURLOPT_POST, true); // Sending POST request
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response as a string
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Send data as form-urlencoded

    // Execute cURL request and capture the response
    $response = curl_exec($ch);

    $json_response = json_decode($response);

    $data = array();
    
    
	if($json_response->pp_ResponseCode == '000'){

		
		$rs = $objDBCD14->queryUniqueObject("SELECT JazzRefNo,A.IsAddFunds,IsStore, JazzRefNo, BillingAddress,ShippingIp,ShippingFname, ShippingCity, RakPaymentVersion,OrderNoCustom, RakSessionId, OrderPaymentId, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' AND PaymentStatus = 1 AND PayMethodTypeId = '38' AND IsRakCronProcess = 0");

        // Initialize refund parameters
        $txnRefNo   = $rs->JazzRefNo; // Original transaction reference number
        $amount     = $rs->Amount; // Amount to refund in paisas (i.e., 1000 = 10 PKR)
        $merchantId = $MerchantID; // Your merchant ID
        $password   = $Password; // Merchant password
        $integritySalt = $HashKey; // Provided by JazzCash

        // Inquire payment.
        $INV_CURRENCY = $cCurr;
        $INV_AMOUNT = roundMe($amount * $cRate);

		$isAddFunds 	 	= $rs->IsAddFunds;
		$paymentId 	 		= $rs->OrderPaymentId;
		$orderNoCustom 	 	= $rs->OrderNoCustom;
		$session_id 	 	= $rs->RakSessionId;
		$myCredits 	 		= $rs->Credits;
		$amount 	 		= $rs->Amount;
		$payerEmail 	 	= $shpEmail = $rs->PayerEmail;
		$rakPaymentVersion 	= $rs->RakPaymentVersion;
		$customerId 		= $rs->CustomerId;
		$INV_CURRENCY 		= $rs->Currency;
		$INV_DT 			= $rs->PaymentDtTm;
		$PAYMENT_METHOD 	= $rs->PaymentMethod;
		$AUTO_FILL 			= $rs->AutoPayment;
		$flat 				= $rs->Flat;
		$vat 				= $rs->Vat;
		$UNLOCKING_INV_ID 	= $rs->UnlockInvoiceId;
		$fees 				= $rs->Fee;
		$userName 			= $rs->CustName;
		$shpFname 			= $rs->ShippingFname;
		$shpCity 			= $rs->ShippingCity;
		$shpIp 				= $rs->ShippingIp;
		$billAddress 		= $rs->BillingAddress;
		$isStore 			= $rs->IsStore;

        $makePayment 		= true;
		$isMisMatch 		= 0;


		$transactionId      = $rs->JazzRefNo;
		$amountResponse 	= $rs->Amount;
		$descResponse 		= '';
		$cityResponse 		= cleanText($rs->ShippingCity);
		$countryResponse 	= cleanText($rs->ShippingCountry);
		$nameResponse 		= cleanText($rs->ShippingFname);
		$addressResponse 	= cleanText($rs->BillingAddress);
		$ipResponse 		= $rs->ShippingIp;
		$countryResponse 	= cleanText($rsIdDetails->ShippingCountry);
		$INV_AMOUNT			= $rs->Amount;
		
		$detailsLogs = 'All checks are clear.';
		$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

		$comments = cleanText($shpFname) . ' Credits added';
		
		if(checkFraudEmail($shpEmail,$objDBCD14) != 1){

			$detailsLogs = 'Frand Email ' . $shpEmail;
			$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

			$reasonCard = checkFraudEmail($shpEmail,$objDBCD14);
			$isReview = 1;
			$makePayment = false;
			$reason = $message = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';
			failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		}
		else if(verifyMaxmind($paymentId,$objDBCD14) != 1){
				
			$detailsLogs = 'Frand MAxmind IP ' . $_SERVER['REMOTE_ADDR'];
			$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");


			$isReview = 1;
			$makePayment = false;
			$reason = $message = 'Auto payment not added due to Suspicious activity has been seen on this IP ('.$_SERVER['REMOTE_ADDR'].') across MAXMIND minimum fraud customers,  please check Invoice# '.$paymentId.' manually';
			failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);
		}

		if($AUTO_FILL == '1' && $makePayment == true){
            
			$rsRecheck = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_order_payments WHERE PaymentStatus = 1 AND OrderPaymentId = '$paymentId'");

			if(isset($rsRecheck->OrderPaymentId)){

				$ac = 1;
				$message = "Payment has been completed successfully";

				$detailsLogs = $message;
				$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

				
				// Check statement is already generated of this invoice with add funds. Run function only when its not generated.
				$checkstatement = $objDBCD14->queryUniqueObject("SELECT * FROM `tbl_gf_customer_statement` WHERE `Description` LIKE '%".$paymentId."%' AND `Description` LIKE '%Add Funds%' AND CustomerId = '".$customerId."'");


				$rwCurr             = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
				$amountCnvtAED 	    = roundMe_2Digits($amount * $rwCurr->ConversionRate);
				$responseRakPayment = $amountCnvtAED;

				// For Normal payment
				if(!isset($checkstatement->HistoryId) && $isStore == 0){
					
					$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2'  WHERE OrderPaymentId = '$paymentId'");
					
					invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
					
					updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
				}

				else if(isset($checkstatement->HistoryId) && $isStore == 0){

					$reason	= 'Duplicate statements, This Invoice will be unpaid, please check it manually.';
					failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);

				}
			}
		}
		else
		{

			$message = "Payment has been completed successfully but has been marked as REVIEW! Please check manually";
			$ac = 0;

			$detailsLogs = $message;
			$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");


			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' WHERE OrderPaymentId = '$paymentId'");
			
			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
		
			
		}

		include 'responsesuccess.php';
		exit;


	}


    // Check for errors
    if (curl_errno($ch)) {
        
        $data['msg'] = 'Error:' . curl_error($ch);
        $data['code'] = 1;

    } else {
        $data['msg'] = $json_response->pp_ResponseMessage;
        $data['code'] = $json_response->pp_ResponseCode;
    }

    // Close cURL session
    curl_close($ch);

    
    echo json_encode($data);
    exit;


}
else{

   //echo $TxnRefNumber;
   
	// Credit card
	if($trxId == ''){
		$TxnRefNumber = 'T'.date('YmdHis') . mt_rand(10, 100);
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET JazzRefNo = '$TxnRefNumber' WHERE OrderPaymentId = '$invId'");
	}
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script
      src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
      integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
      integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"
      integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
      crossorigin="anonymous"
    ></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.min.js"></script>

    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"
      integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>

<script>
      window.onload = function () {
        getDynamicValues();
      };
      function getDynamicValues() {
        // let amount = Math.floor(Math.random() * 100);

        // let amount;
        // document.getElementsByName("pp_Amount")[0].value = amount * 100;

        let amount = <? echo $INV_AMOUNT; ?>;
        document.getElementsByName("pp_Amount")[0].value = amount;

        let billRef = Math.floor(Math.random() * 1000);
        document.getElementsByName("pp_BillReference")[0].value =
          "billRef" + billRef;
        let description = Math.floor(Math.random() * 1000);
        document.getElementsByName("pp_Description")[0].value = description;
        let transID = "T" + Math.floor(Math.random() * 1000000000000);
        
        document.getElementsByName("pp_TxnRefNo")[0].value = '<?php echo $TxnRefNumber; ?>';

        document.getElementsByName("pp_TxnDateTime")[0].value =
          moment().format("YYYYMMDDHHmmss");
        document.getElementsByName("pp_TxnExpiryDateTime")[0].value = moment()
          .add(1, "days")
          .format("YYYYMMDDHHmmss");
      }
      function getTxnType() {
        document.getElementsByName("pp_TxnType2")[0].value =
          document.getElementsByName("pp_TxnType")[0].value;
      }
	</script>

	<!-- <form method="post" action="<?php echo $JAZZCASH_HTTP_POST_URL; ?>" >
			 -->

<? if($mode == 0){ ?>			 
	<form method="post" action="<?php echo $JAZZCASH_HTTP_POST_URL; ?>" >
		<input type="hidden" name="pp_Version" value="<?php echo $Version; ?>" />
		<input type="hidden" name="pp_TxnType" placeholder="TxnType" value="<?php echo $TxnType; ?>" />
		<input type="hidden" name="pp_Language" value="<?php echo $Language; ?>" />
		<input type="hidden" name="pp_MerchantID" value="<?php echo $MerchantID; ?>" />
		<input type="hidden" name="pp_SubMerchantID" value="<?php echo $SubMerchantID; ?>" />
		<input type="hidden" name="pp_Password" value="<?php echo $Password; ?>" />
		<input type="hidden" name="pp_TxnRefNo" value="<?php echo $TxnRefNumber; ?>" />
		<input type="hidden" name="pp_Amount" value="<?php echo $INV_AMOUNT; ?>" />
		<input type="hidden" name="pp_TxnCurrency" value="<?php echo $TxnCurrency; ?>" />
		<input type="hidden" name="pp_TxnDateTime" value="<?php echo $TxnDateTime; ?>" />
		<input type="hidden" name="pp_BillReference" value="<?php echo $BillReference ?>" />
		<input type="hidden" name="pp_Description" value="<?php echo $Description; ?>" />
		<input type="hidden" name="pp_IsRegisteredCustomer" value="<?php echo $IsRegisteredCustomer; ?>" />
		<input type="hidden" id="pp_BankID" name="pp_BankID" value="<?php echo $BankID ?>">
		<input type="hidden" id="pp_ProductID" name="pp_ProductID" value="<?php echo $ProductID ?>">
		<input type="hidden" name="pp_TxnExpiryDateTime" value="<?php echo $TxnExpiryDateTime; ?>" />
		<input type="hidden" name="pp_ReturnURL" value="<?php echo $ReturnURL; ?>" />
		<input type="hidden" name="pp_SecureHash" value="<?php echo $Securehash; ?>" />
		<input type="hidden" name="ppmpf_1" placeholder="ppmpf_1" value="<?php echo $ppmpf_1; ?>" />
		<input type="hidden" name="ppmpf_2" placeholder="ppmpf_2" value="<?php echo $ppmpf_2; ?>" />
		<input type="hidden" name="ppmpf_3" placeholder="ppmpf_3" value="<?php echo $ppmpf_3; ?>" />
		<input type="hidden" name="ppmpf_4" placeholder="ppmpf_4" value="<?php echo $ppmpf_4; ?>" />
		<input type="hidden" name="ppmpf_5" placeholder="ppmpf_5" value="<?php echo $ppmpf_5; ?>" />

		<div class="row margin-top-5">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="text-center" style="margin-top: 5%;">
                    <button type="submit" id="submitButton" class="btn btn-info py-2"></button>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </form>

	<script>
	setTimeout(function() { 
        $('#submitButton').trigger('click');
    }, 500);

	$('input, select, button, textarea').attr('hidden', true);

	</script>

<? }else { ?>
	



	<form
   name="jsform"
   method="post"
   action="<?php echo $JAZZCASH_HTTP_POST_URL; ?>"
   >

   <label id="integritySalt" style="display: none"><? echo $HashKey; ?></label>
   
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_Version"
               placeholder="pp_Version"
               value="<? echo $Version; ?>"
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <select
               class="custom-select"
               name="pp_TxnType"
               onchange="getTxnType()"
               >
               <option value="MPAY" selected>Credit/Debit Card</option>
            </select>
            <input
               type="text"
               class="form-control mt-2"
               name="pp_TxnType2"
               placeholder="pp_TxnType"
               value="<? echo $MPAY;?>"
               readonly
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_Language"
               placeholder="pp_Language"
               value="EN"
               readonly
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_MerchantID"
               placeholder="pp_MerchantID"
               value="<? echo $MerchantID; ?>"
               required
               readonly
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_SubMerchantID"
               placeholder="pp_SubMerchantID"
               value=""
               readonly
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               class="form-control"
               name="pp_Password"
               placeholder="pp_Password"
               value="<? echo $Password; ?>"
               type="password"
               required
               readonly
               />
         </div>
      </div>
   </div>
   <!-- bank id and product id  -->
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_BankID"
               placeholder="pp_BankID"
               value=""
               readonly
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_ProductID"
               placeholder="pp_ProductID"
               value=""
               readonly
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_TxnRefNo"
               id="pp_TxnRefNo"
               placeholder="pp_TxnRefNo"
               value=""
               readonly
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_Amount"
               placeholder="pp_Amount"
               value=""
               min="1"
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_TxnCurrency"
               placeholder="pp_TxnCurrency"
               value="PKR"
               readonly
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_TxnDateTime"
               placeholder="pp_TxnDateTime"
               value=""
               readonly
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_BillReference"
               placeholder="pp_BillReference"
               value="billRefOFTransaction<?echo date('YmdHis') . mt_rand(10, 100); ?>"
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_Description"
               placeholder="pp_Description"
               value="<? echo $Description; ?>"
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_TxnExpiryDateTime"
               placeholder="pp_TxnExpiryDateTime"
               value=""
               readonly
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_ReturnURL"
               placeholder="pp_ReturnURL"
               value="<? echo $ReturnURL?>"
               required
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="pp_SecureHash"
               placeholder="pp_SecureHash"
               value=""
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="ppmpf_1"
               placeholder="ppmpf_1"
               value=""
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="ppmpf_2"
               placeholder="ppmpf_2"
               value=""
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="ppmpf_3"
               placeholder="ppmpf_3"
               value=""
               />
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="ppmpf_4"
               placeholder="ppmpf_4"
               value=""
               />
         </div>
      </div>
      <div class="col-md-6">
         <div class="form-group">
            <input
               type="text"
               class="form-control"
               name="ppmpf_5"
               placeholder="ppmpf_5"
               value=""
               />
         </div>
      </div>

	<? if($mode == 0){ ?>  
	  <input type="text" name="pp_IsRegisteredCustomer" value="No">
	<? }else{ ?>	
		<input type="text" name="pp_IsRegisteredCustomer" value="">
	<? } ?>	
   </div>
   <!-- button row -->
   <div class="row">
      <div class="col-md-6">
         <button
            type="button"
            onclick="submitForm()"
            class="btn btn-primary"
			id="submitButton"
            >
         Submit
         </button>
      </div>
   </div>
</form>
<!-- testarea -->
<textarea
   class="w-50 mt-3"
   id="sorted_string"
   name="sorted_string"
   cols="30"
   rows="5"
   ></textarea>
	
   <script>
      function CalculateHash() {
        var pp_Amount = document.getElementsByName("pp_Amount")[0].value;
        var pp_BankID = document.getElementsByName("pp_BankID")[0].value;
        var pp_BillReference =
          document.getElementsByName("pp_BillReference")[0].value;
        var pp_Description =
          document.getElementsByName("pp_Description")[0].value;
        var pp_Language = document.getElementsByName("pp_Language")[0].value;
        var pp_MerchantID =
          document.getElementsByName("pp_MerchantID")[0].value;
        var pp_Password = document.getElementsByName("pp_Password")[0].value;
        var pp_ProductID = document.getElementsByName("pp_ProductID")[0].value;
        var pp_ReturnURL = document.getElementsByName("pp_ReturnURL")[0].value;
        var pp_TxnCurrency =
          document.getElementsByName("pp_TxnCurrency")[0].value;
        var pp_TxnDateTime =
          document.getElementsByName("pp_TxnDateTime")[0].value;
        var pp_TxnExpiryDateTime = document.getElementsByName(
          "pp_TxnExpiryDateTime"
        )[0].value;

        var pp_TxnRefNo = document.getElementsByName("pp_TxnRefNo")[0].value;

        var pp_TxnType = document.getElementsByName("pp_TxnType")[0].value;
        var pp_Version = document.getElementsByName("pp_Version")[0].value;
        var ppmpf_1 = document.getElementsByName("ppmpf_1")[0].value;
        var ppmpf_2 = document.getElementsByName("ppmpf_2")[0].value;
        var ppmpf_3 = document.getElementsByName("ppmpf_3")[0].value;
        var ppmpf_4 = document.getElementsByName("ppmpf_4")[0].value;
        var ppmpf_5 = document.getElementsByName("ppmpf_5")[0].value;
        var reg = document.getElementsByName("pp_IsRegisteredCustomer")[0].value;

        var pp_SubMerchantID =
          document.getElementsByName("pp_SubMerchantID")[0].value;
        var pp_SecureHash =
          document.getElementsByName("pp_SecureHash")[0].value;

        var IntegritySalt = document.getElementById("integritySalt").innerText;
        hashString = "";

        hashString += IntegritySalt + "&";

        if (pp_Amount != "") {
          hashString += pp_Amount + "&";
        }
        if (pp_BankID != "") {
          hashString += pp_BankID + "&";
        }
        if (pp_BillReference != "") {
          hashString += pp_BillReference + "&";
        }
        if (pp_Description != "") {
          hashString += pp_Description + "&";
        }
		if (reg != "") {
          hashString += reg + "&";
        }
        if (pp_Language != "") {
          hashString += pp_Language + "&";
        }
        if (pp_MerchantID != "") {
          hashString += pp_MerchantID + "&";
        }
        if (pp_Password != "") {
          hashString += pp_Password + "&";
        }
        if (pp_ProductID != "") {
          hashString += pp_ProductID + "&";
        }
        if (pp_ReturnURL != "") {
          hashString += pp_ReturnURL + "&";
        }
        if (pp_SubMerchantID != "") {
          hashString += pp_SubMerchantID + "&";
        }
        if (pp_TxnCurrency != "") {
          hashString += pp_TxnCurrency + "&";
        }
        if (pp_TxnDateTime != "") {
          hashString += pp_TxnDateTime + "&";
        }
        if (pp_TxnExpiryDateTime != "") {
          hashString += pp_TxnExpiryDateTime + "&";
        }
        if (pp_TxnRefNo != "") {
          hashString += pp_TxnRefNo + "&";
        }
        if (pp_TxnType != "") {
          hashString += pp_TxnType + "&";
        }
        if (pp_Version != "") {
          hashString += pp_Version + "&";
        }
        if (ppmpf_1 != "") {
          hashString += ppmpf_1 + "&";
        }
        if (ppmpf_2 != "") {
          hashString += ppmpf_2 + "&";
        }
        if (ppmpf_3 != "") {
          hashString += ppmpf_3 + "&";
        }
        if (ppmpf_4 != "") {
          hashString += ppmpf_4 + "&";
        }
        if (ppmpf_5 != "") {
          hashString += ppmpf_5 + "&";
        }

        hashString = hashString.slice(0, -1);
        document.getElementById("sorted_string").value = hashString;

        console.log("hashString [" + hashString + "]");
      }

      // *********************************** //
      // *********** form submit *********** //
      // *********************************** //

      function submitForm() {
        CalculateHash();
        //sha256 hash encoding
        var IntegritySalt = document.getElementById("integritySalt").innerText;
        var hash = CryptoJS.HmacSHA256(
          document.getElementById("sorted_string").value,
          IntegritySalt
        );

        document.getElementsByName("pp_SecureHash")[0].value = hash + "";
        document.jsform.submit();
      }

	setTimeout(function() { 
        $('#submitButton').trigger('click');
    }, 500);

	$('input, select, button, textarea').attr('hidden', true);

   // $(document).ready(function() {
   //    $('input[placeholder]').each(function() {
   //       // Get the placeholder text
   //       var placeholderText = $(this).attr('placeholder');
         
   //       // Create a label with the placeholder text
   //       var label = $('<label>').text(placeholderText);
         
   //       // Insert the label above the input field
   //       $(this).before(label);
         
   //       // Optionally, you can remove the placeholder from the input field after creating the label
   //       $(this).removeAttr('placeholder');
   //    });
   // });

    </script>

<? }  } ?>	
<?php include 'footer.php'; ?>