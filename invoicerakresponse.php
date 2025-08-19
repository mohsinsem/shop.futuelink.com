<?php
	include 'header_includes.php';
	include 'shop-header.php';
	
	session_start();
	echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>';
	if(!isset($_SESSION['session_id_link'])){		echo "<script>window.location = '" .$BASE_URL . "'</script>";	}
	$session_id				=  $_SESSION['session_id_link'];
	$version				=  $_SESSION['session_version']; 	
	$paymentId				=  $_SESSION['invId_rakbankLink'];
	
	$API_UserName  			=  $_SESSION['API_UserName'];
	$API_Password  			=  $_SESSION['API_Password'];
	$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
/*	if(!$session_id){
		//header("Location: buycredits.php");
		echo "<script>window.location = 'buycredits.php'</script>";
	}*/
	
	//For testing use version 60 like https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant
	
	$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session/'.$session_id;
	$ch2 = curl_init();
    curl_setopt_array($ch2, [
        CURLOPT_URL => $url_curl,
        CURLOPT_POST => false,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
        CURLOPT_HTTPHEADER => array(
            "authorization: Basic " . $authorization,
          )
    ]);
    $e = curl_exec($ch2);
    if(curl_error($ch2)) {
        exit(curl_error($ch2));
    }
    $ed = json_decode($e, true);	
	curl_close($ch2);
	if($ed['result'] == 'ERROR'){
		$error_msg = $ed['result'];
	}
	else{
		
		
	//$transactionId  = $ed['transaction']['id'];
	$order_id 		= $ed['order']['id'];
	$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/order/'.$order_id.'/transaction/'.$ed['transaction']['id'];

	$ch3 = curl_init();
    curl_setopt_array($ch3, [
        CURLOPT_URL => $url_curl,
        CURLOPT_POST => false,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
        CURLOPT_HTTPHEADER => array(
            "authorization: Basic " . $authorization,
          )
    ]);
    $e = curl_exec($ch3);

    if(curl_error($ch3)) {
        exit(curl_error($ch3));
    }

    $ed3 = json_decode($e, true);
	
	$transactionId  = $ed3['transaction']['acquirer']['transactionId'];
	$ipAddress = $ed3['device']['ipAddress'];
	
	$statusFinal  = $ed3['order']['status'];
	$resultFinal  = $ed3['result'];
	
	$responseRakPayment = $ed['order']['amount'];
	$makePayment = false;
	$isMisMatch = 1;
	
	$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 28");	$flat_amount = $rowPaymentMethod->Flat;
	
/********************************************************* ADDING CREDITS *******************************************/
	$rs = $objDBCD14->queryUniqueObject("SELECT PayerEmail,OrderPrice AS Credits, CustomerId, Amount, Vat,Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId, Discount, DiscountReason FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$paymentId' AND PaymentStatus = 1");
	$payerEmail = $rs->PayerEmail;		
	//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, 'Test Email',$objDBCD14);
			
	// check amount of user and response rakbank payment amount is equal
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	$amountCnvtAED = roundMe_2Digits($rs->Amount * $rwCurr->ConversionRate);	
	if(roundMe_2Digits($responseRakPayment) == $amountCnvtAED){
		$makePayment = true;
		$isMisMatch = 0;
	}
	else{
		// If Customer have AutoPayment enable but due to payment amount not matched email to admin
		if($rowPaymentMethod->AutoPayment == 1){
			$reason = 'Auto payment not added due to amount mismatch please check Invoice# '.$paymentId.' manually';
			failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		}
	}
	
	if($ed3['error']['explanation'] == 'Unable to find order transaction for merchant FUTUELINKTRA' || $ed3['error']['explanation'] == 'Request does not match any supported operation'){
		$reason = 'Auto payment not added due to rakbank wrong response,  please check Invoice# '.$paymentId.' manually';
		failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
	}
	
	$cardNo = $ed3['sourceOfFunds']['provided']['card']['number'];
	//$cardNoLast4Digits = substr($cardNo, -4);
	
	$isReview = 0;
	//check if card is blocked
	if(checkBlockedCards($cardNo,$objDBCD14) != 1){
		
		$reasonCard = checkBlockedCards($cardNo,$objDBCD14);
		$isReview = 1;
		$makePayment = false;
		$reason = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';
		failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
	}	else if(checkFraudEmail($payerEmail,$objDBCD14) != 1){				$reasonCard = checkFraudEmail($payerEmail,$objDBCD14);		$isReview = 1;		$makePayment = false;		$reason = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';		failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);	}		else if(verifyMaxmind($paymentId,$objDBCD14) != 1){								$isReview = 1;		$makePayment = false;		$reason = 'Auto payment not added due to Suspicious activity has been seen on this IP ('.$_SERVER['REMOTE_ADDR'].') across MAXMIND minimum fraud customers,  please check Invoice# '.$paymentId.' manually';		failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);	}
	if (isset($rs->CustomerId) && $rs->CustomerId != '' && $transactionId != '' && $resultFinal == 'SUCCESS'  && $statusFinal == 'CAPTURED' && $makePayment == true)
	{
		$customerId = $rs->CustomerId;
		$myCredits = $rs->Credits;
		$INV_AMOUNT = $rs->Amount;
		$INV_CURRENCY = $rs->Currency;
		$INV_DT = $rs->PaymentDtTm;
		$PAYMENT_METHOD = $rowPaymentMethod->PaymentMethod;
		$AUTO_FILL = $rowPaymentMethod->AutoPayment;
		$flat = $rs->$flat_amount;
		$vat = $rs->Vat;				$discount = $rs->Discount;        $discountReason = $rs->DiscountReason;			
		//If isReview = 1 means its payment has been done from blocked card list.
		if($isReview == 1){
			$AUTO_FILL = 0;
		}
		$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
		$fees = $rs->Fee;
		$userName = $rs->CustName;
		
		$emailShp = $_SESSION['PAYER_EMAIL'];
		$arr = getEmailDetails($objDBCD14);
		
		$shpFname = $ed['customer']['firstName'] . ' ' .$ed['customer']['lastName'];
		
		$shpEmail = $emailShp;
		if(isset($rs->UnlockUserEmail)){
			$shpEmail = $rs->UnlockUserEmail;
		}
		$shpAddress = $ed['billing']['address']['street'];
		$shpCity = $ed['billing']['address']['city'];
		$shpState = $ed['billing']['address']['stateProvince'];
		$shpZip = $ed['billing']['address']['postcodeZip'];
		$shpCountry = $ed['billing']['address']['country'];
		$shpIp = getRealUserIp();
		
		$billFname = cleanText($shpFname);
		$billEmail = $shpEmail;
		$billAddress = cleanText($shpAddress);
		$billCity = cleanText($shpCity);
		$billState = cleanText($shpState);
		$billZip = cleanText($shpZip);
		$billCountry = cleanText($shpCountry);		
		if ($AUTO_FILL == '1')
            {
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentMethod = 28, TransactionId = '$transactionId', Amount = '$netAmount',ShippingFName = '$shpFname',ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',BillingCountry = '$billCountry',PayerEmail = '$shpEmail',Fee = '$fees',PaymentDtTm = '$currDtTm', PaymentStatus = '2', PMethdRespAmount = '$responseRakPayment', Flat = '$flat'  WHERE OrderPaymentId = '$paymentId'");
			
			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $netAmount, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMismatch,$flat,$vat,$discount,$discountReason);
			$message = "Payment has been made successfully!";
			$comments = $fName . ' Payment added';
			//updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
			updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
			$ac = 1;
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentMethod = 28, TransactionId = '$transactionId', Amount = '$netAmount,ShippingFName = '$shpFname',ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',BillingCountry = '$billCountry',PayerEmail = '$shpEmail',Fee = '$fees',PaymentDtTm = '$currDtTm', PaymentStatus = '5', PMethdRespAmount = '$responseRakPayment', Flat = '$flat'  WHERE OrderPaymentId = '$paymentId'");
			
			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $netAmount, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMismatch,$flat,$vat,$discount,$discountReason);
			$message = "Payment has been completed successfully but has been marked as REVIEW!";
			$ac = 0;
		}
	}
		unset($_SESSION['session_id_link']);
		unset($_SESSION['session_version']);
		unset($_SESSION['invId_rakbankLink']);
		unset($_SESSION['API_UserName']);
		unset($_SESSION['API_Password']);
		
		
	$return = $BASE_URL.'shop/pay_invoice?f='.base64_encode($paymentId).'&msg='.$message.'&tr_no='.$transactionId;
	echo "<script>window.location = '".$return."'</script>";
	}
?>