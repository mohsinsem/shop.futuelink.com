<?php

	/* echo 'No Access';
	exit;
	 */
	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	$reason = 'All Good';
	$paymentId = '107665';
	$transaction_id = '';
	$API_UserName = 'FUTUELINKTRA';
	$API_Password = 'c120570d63fcd8d204af1d766f54d58b';
	//$authorization = '';
	$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);


	$url = "https://rakbankpay.gateway.mastercard.com/api/rest/version/61/merchant/{$API_UserName}/order/{$paymentId}?apiOperation=RETRIEVE_ORDER";

	$ch = curl_init($url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		
	$headers = array();
	$headers[] = 'Authorization: Basic '. $authorization;
	$headers[] = 'Cache-Control: no-cache';
	$headers[] = 'Content-Type: application/json';

	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	$response = curl_exec($ch);

	$ed3 = json_decode(utf8_encode($response), true);

	$transactionId  = isset($ed3['transaction'][0]['transaction']['acquirer']['transactionId']) ? $ed3['transaction'][0]['transaction']['acquirer']['transactionId'] : '';
					
	$statusFinal  = isset($ed3['transaction'][0]['order']['status']) ? $ed3['transaction'][0]['order']['status'] : '';
	$resultFinal  = isset($ed3['transaction'][0]['result']) ? $ed3['transaction'][0]['result'] : '';

	$ipAddress = $ed3['device']['ipAddress'];
	
	
	$responseRakPayment = $ed3['transaction'][0]['transaction']['amount'];
	$makePayment = false;
	$isMisMatch = 1;
	
	
/********************************************************* ADDING CREDITS *******************************************/
	$rs = $objDBCD14->queryUniqueObject("SELECT PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$paymentId' AND PayMethodTypeId = '18'");
	

	$payerEmail = $rs->PayerEmail;	
	//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, 'Test Email',$objDBCD14);
			
	// check amount of user and response rakbank payment amount is equal
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	$amountCnvtAED = roundMe_2Digits($rs->Amount * $rwCurr->ConversionRate);
	
	/* echo $amountCnvtAED . '<br>';
	echo roundMe_2Digits($responseRakPayment) . '<br>';
	echo floor(roundMe_2Digits($responseRakPayment)) . '<br>';
	echo floor($amountCnvtAED) . '<br>';
	exit;
	 */
	if(roundMe_2Digits(floor($responseRakPayment)) == floor($amountCnvtAED)){
		$makePayment = true;
		$isMisMatch = 0;
	}
	else{
		// If Customer have AutoPayment enable but due to payment amount not matched email to admin
		if($rs->AutoPayment == 1){
			$reason = 'Auto payment not added due to additional proof for Invoice# ' . $paymentId;
			//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		}
	}
	
	if(isset($ed3['error'])){
		if($ed3['error']['explanation'] == 'Unable to find order transaction for merchant FUTUELINKTRA' || $ed3['error']['explanation'] == 'Request does not match any supported operation'){
			$reason = 'Auto payment not added due to additional proof for Invoice# ' . $paymentId;
			//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		}
		else if(strpos($ed3['error']['explanation'], 'Unable to find order') !== false){
			$reason = 'Auto payment not added due to additional proof for Invoice# ' . $paymentId;
			//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		}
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
		//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
	}
	else if(checkFraudEmail($payerEmail,$objDBCD14) != 1){
		
		$reasonCard = checkFraudEmail($payerEmail,$objDBCD14);
		$isReview = 1;
		$makePayment = false;
		$reason = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';
		//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
	}
	else if(verifyMaxmind($paymentId,$objDBCD14) != 1){
		
		
		$isReview = 1;
		$makePayment = false;
		$reason = 'Auto payment not added due to Suspicious activity has been seen on this IP ('.$_SERVER['REMOTE_ADDR'].') across MAXMIND minimum fraud customers,  please check Invoice# '.$paymentId.' manually';
		//failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);
	}
	
	//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId, $rs->AutoPayment,$transactionId,$resultFinal,$statusFinal,$objDBCD14,'Before Condition',$ed,$ed3);
	/* 
	echo 'End - ' . $reason;
	exit;
	
	
	 */
	
	
	/* 
	echo "<pre>";
	print_r($transactionId);
	exit;
	*/
	
	 $emailShp = $shpEmail = $rs->PayerEmail;
	 $shpAddress = cleanText($ed3['billing']['address']['street']);
	 $shpCity = cleanText($ed3['billing']['address']['city']);
	 $shpState = cleanText($ed3['billing']['address']['stateProvince']);
	 $shpZip = cleanText($ed3['billing']['address']['postcodeZip']);
	 $shpCountry = cleanText($ed3['billing']['address']['country']);
	 $shpIp = getRealUserIp();
	
	 $shpFname = cleanText($ed3['customer']['firstName']) . ' ' .cleanText($ed3['customer']['lastName']);
	 $billFname = cleanText($shpFname);
	 $billEmail = $shpEmail;
	 $billAddress = cleanText($shpAddress);
	 $billCity = cleanText($shpCity);
	 $billState = cleanText($shpState);
	 $billZip = cleanText($shpZip);
	 $billCountry = cleanText($shpCountry);
	
	 
	if (isset($rs->CustomerId) && $rs->CustomerId != '' && $resultFinal == 'SUCCESS'  && $statusFinal == 'CAPTURED')
	{
		// All Okay
		
		echo "UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' WHERE OrderPaymentId = '$paymentId'";
		exit;
		
		
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' WHERE OrderPaymentId = '$paymentId'");
			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
			
		
	}

?>