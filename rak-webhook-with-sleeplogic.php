<?php

// Define your expected Webhook Secret here for verification


require('include/php/startsession.php');
include 'header_includes.php';

// Dev Account Key
//$expectedSecret = '9C6D17159507A443BB40689B296DD873';

//file_put_contents('webhook_log.txt', 'File Hit through webhook' , FILE_APPEND);

// Get all headers sent in the request
$headers = getallheaders();


$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
$arr = getEmailDetails($objDBCD14);


$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '28'");
$mode = $row->IsLiveMode;
if($mode == 1){
    $API_UserName = $row->APIUsername;
    $API_Password = $row->APIPassword;
    $domainPayment = 'rakbankpay-nam.gateway';
    $version = '81';
    $expectedSecret = $row->APISignature;
}
else{
    $API_UserName = $row->APIUsernameDev;
    $API_Password = $row->APIPasswordDev;
    $domainPayment = 'rakbankpay-nam.gateway';
    $version = '81';
    $expectedSecret = $row->APISignatureDev;
}

file_put_contents('webhook_rak_log.txt', "Webhook file Processing " . date('d M Y h:i:s a'). PHP_EOL, FILE_APPEND);

// Check for the X-Notification-Secret header
if (isset($headers['X-Notification-Secret']) && $headers['X-Notification-Secret'] === $expectedSecret) {
    
    // Retrieve JSON payload from the request
    $inputData = file_get_contents('php://input');
    
    //$inputData = '{"authentication":{"3ds":{"acsEci":"05","authenticationToken":"kHyn+7YFi1EUAREAAAAvNUe6Hv8=","transactionId":"38abc997-da95-4467-b510-cc88f11fab5b"},"3ds2":{"3dsServerTransactionId":"ac202e6f-427a-48a2-bdff-88c4d36cbaff","acsReference":"MPGS_ACS_SANDBOX","acsTransactionId":"1987c112-a231-4c8c-a9ac-a4a1817597ba","authenticationScheme":"VISA","directoryServerId":"A999999999","dsReference":"VISA_DS_SANDBOX","dsTransactionId":"38abc997-da95-4467-b510-cc88f11fab5b","methodSupported":"NOT_SUPPORTED","protocolVersion":"2.2.0","requestorId":"10065253*NATESTFUTUELINKTR_MPGS","requestorName":"Futuelink Trading FZE","transactionStatus":"Y"},"acceptVersions":"3DS1,3DS2","amount":78.77,"channel":"PAYER_BROWSER","method":"OUT_OF_BAND","payerInteraction":"REQUIRED","psd2":{"trustedMerchantStatus":"ON_LIST"},"purpose":"PAYMENT_TRANSACTION","redirect":{"domainName":"na.gateway.mastercard.com"},"time":"2024-11-09T18:41:51.178Z","version":"3DS2"},"billing":{"address":{"city":"Adipisicing dolorem quia sit illo consectetur id ","postcodeZip":"76232","stateProvince":"Aliquam dignissimos "}},"device":{"browser":"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36","ipAddress":"182.188.50.50"},"merchant":"TESTFUTUELINKTRA","order":{"amount":78.77,"authenticationStatus":"AUTHENTICATION_SUCCESSFUL","chargeback":{"amount":0,"currency":"AED"},"creationTime":"2024-11-09T18:41:51.162Z","currency":"AED","description":"Product purchase","id":"FT-LINK-09NOV213706","lastUpdatedTime":"2024-11-09T18:42:04.162Z","merchantAmount":78.77,"merchantCategoryCode":"4816","merchantCurrency":"AED","status":"CAPTURED","totalAuthorizedAmount":0,"totalCapturedAmount":0,"totalDisbursedAmount":0,"totalRefundedAmount":0,"valueTransfer":{"accountType":"NOT_A_TRANSFER"}},"orderEventPKBucket":"20241109.184200","orderEventPKInsertionTime":"55b432f1-9eca-11ef-98f9-e7a9096a855c","response":{"gatewayCode":"APPROVED","gatewayRecommendation":"PROCEED"},"result":"SUCCESS","sourceOfFunds":{"provided":{"card":{"brand":"VISA","expiry":{"month":"12","year":"25"},"fundingMethod":"DEBIT","nameOnCard":"Developer","number":"411111xxxxxx1111","scheme":"VISA"}},"type":"CARD"},"timeOfLastUpdate":"2024-11-09T18:42:01.374Z","timeOfRecord":"2024-11-09T18:41:50.231Z","transaction":{"acquirer":{"merchantId":"465500000001008"},"amount":78.77,"authenticationStatus":"AUTHENTICATION_SUCCESSFUL","currency":"AED","id":"trans-367","stan":"0","type":"AUTHENTICATION"},"version":"81"}{"authentication":{"3ds":{"acsEci":"05","authenticationToken":"kHyn+7YFi1EUAREAAAAvNUe6Hv8=","transactionId":"38abc997-da95-4467-b510-cc88f11fab5b"},"3ds2":{"acsReference":"MPGS_ACS_SANDBOX","acsTransactionId":"1987c112-a231-4c8c-a9ac-a4a1817597ba","authenticationScheme":"VISA","dsReference":"VISA_DS_SANDBOX","dsTransactionId":"38abc997-da95-4467-b510-cc88f11fab5b","protocolVersion":"2.2.0","transactionStatus":"Y"},"amount":78.77,"time":"2024-11-09T18:41:51.178Z","transactionId":"trans-367","version":"3DS2"},"authorizationResponse":{"cardLevelIndicator":"88","commercialCard":"888","commercialCardIndicator":"3","marketSpecificData":"8","posData":"1025100006600","posEntryMode":"812","processingCode":"003000","responseCode":"00","returnAci":"8","stan":"153368","transactionIdentifier":"123456789012345","validationCode":"6789"},"billing":{"address":{"city":"Adipisicing dolorem quia sit illo consectetur id ","postcodeZip":"76232","stateProvince":"Aliquam dignissimos "}},"device":{"browser":"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36","ipAddress":"182.188.50.50"},"gatewayEntryPoint":"CHECKOUT_VIA_WEBSITE","merchant":"TESTFUTUELINKTRA","order":{"amount":78.77,"authenticationStatus":"AUTHENTICATION_SUCCESSFUL","chargeback":{"amount":0,"currency":"AED"},"creationTime":"2024-11-09T18:41:51.162Z","currency":"AED","description":"Product purchase","id":"FT-LINK-09NOV213706","lastUpdatedTime":"2024-11-09T18:42:04.162Z","merchantAmount":78.77,"merchantCategoryCode":"4816","merchantCurrency":"AED","status":"CAPTURED","totalAuthorizedAmount":78.77,"totalCapturedAmount":78.77,"totalDisbursedAmount":0.00,"totalRefundedAmount":0.00},"orderEventPKBucket":"20241109.184200","orderEventPKInsertionTime":"571a0482-9eca-11ef-a14d-c3b25e18978e","response":{"acquirerCode":"00","acquirerMessage":"Approved","gatewayCode":"APPROVED","gatewayRecommendation":"NO_ACTION"},"result":"SUCCESS","sourceOfFunds":{"provided":{"card":{"brand":"VISA","expiry":{"month":"12","year":"25"},"fundingMethod":"DEBIT","nameOnCard":"Developer","number":"411111xxxxxx1111","scheme":"VISA","storedOnFile":"NOT_STORED"}},"type":"CARD"},"timeOfLastUpdate":"2024-11-09T18:42:04.162Z","timeOfRecord":"2024-11-09T18:42:04.081Z","transaction":{"acquirer":{"batch":20241109,"date":"1109","id":"RAK_S2I","merchantId":"465500000001008","settlementDate":"2024-11-09","timeZone":"+0400","transactionId":"123456789012345"},"amount":78.77,"authenticationStatus":"AUTHENTICATION_SUCCESSFUL","authorizationCode":"153368","currency":"AED","id":"1","receipt":"431418153368","source":"INTERNET","stan":"153368","terminal":"RAK00005","type":"PAYMENT"},"version":"81"}';

    //$inputData = '{"authentication":{"3ds":{"acsEci":"05","authenticationToken":"kHyn+7YFi1EUAREAAAAvNUe6Hv8=","transactionId":"0923c0b1-c6fe-4443-b288-911ae39e3092"},"3ds2":{"acsReference":"MPGS_ACS_SANDBOX","acsTransactionId":"411ba78b-0b8d-4e89-b746-6b20ce508b70","authenticationScheme":"VISA","dsReference":"VISA_DS_SANDBOX","dsTransactionId":"0923c0b1-c6fe-4443-b288-911ae39e3092","protocolVersion":"2.2.0","transactionStatus":"Y"},"amount":117.43,"time":"2024-11-09T18:58:58.925Z","transactionId":"trans-17","version":"3DS2"},"authorizationResponse":{"cardLevelIndicator":"88","commercialCard":"888","commercialCardIndicator":"3","marketSpecificData":"8","posData":"1025100006600","posEntryMode":"812","processingCode":"003000","responseCode":"00","returnAci":"8","stan":"153477","transactionIdentifier":"123456789012345","validationCode":"6789"},"billing":{"address":{"city":"Consequatur Fugiat quidem necessitatibus quod omn","postcodeZip":"47645","stateProvince":"Consequatur Quibusd"}},"device":{"browser":"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36","ipAddress":"182.188.50.50"},"gatewayEntryPoint":"CHECKOUT_VIA_WEBSITE","merchant":"TESTFUTUELINKTRA","order":{"amount":117.43,"authenticationStatus":"AUTHENTICATION_SUCCESSFUL","chargeback":{"amount":0,"currency":"AED"},"creationTime":"2024-11-09T18:58:58.913Z","currency":"AED","description":"Product purchase","id":"FT-LINK-09NOV213707","lastUpdatedTime":"2024-11-09T18:59:05.949Z","merchantAmount":117.43,"merchantCategoryCode":"4816","merchantCurrency":"AED","status":"CAPTURED","totalAuthorizedAmount":117.43,"totalCapturedAmount":117.43,"totalDisbursedAmount":0.00,"totalRefundedAmount":0.00},"orderEventPKBucket":"20241109.185800","orderEventPKInsertionTime":"b7aefbf0-9ecc-11ef-a14d-c3b25e18978e","response":{"acquirerCode":"00","acquirerMessage":"Approved","gatewayCode":"APPROVED","gatewayRecommendation":"NO_ACTION"},"result":"SUCCESS","sourceOfFunds":{"provided":{"card":{"brand":"VISA","expiry":{"month":"12","year":"25"},"fundingMethod":"DEBIT","nameOnCard":"Developer","number":"411111xxxxxx1111","scheme":"VISA","storedOnFile":"NOT_STORED"}},"type":"CARD"},"timeOfLastUpdate":"2024-11-09T18:59:05.949Z","timeOfRecord":"2024-11-09T18:59:05.867Z","transaction":{"acquirer":{"batch":20241109,"date":"1109","id":"RAK_S2I","merchantId":"465500000001008","settlementDate":"2024-11-09","timeZone":"+0400","transactionId":"123456789012345"},"amount":117.43,"authenticationStatus":"AUTHENTICATION_SUCCESSFUL","authorizationCode":"153477","currency":"AED","id":"1","receipt":"431418153477","source":"INTERNET","stan":"153477","terminal":"RAK00005","type":"PAYMENT"},"version":"81"}';
    $data = json_decode($inputData, true);

    if(isset($data['order']['id']) && $data['order']['id'] != '' && isset($data['result']) && $data['result'] == 'SUCCESS'){	

			
		file_put_contents('webhook_rak_log.txt', "Webhook file Processing " . date('d M Y h:i:s a'). PHP_EOL, FILE_APPEND);
		// echo "<pre>";
		// print_r($data);
		// exit;
		
		// Log or process the received data as needed
		//file_put_contents('webhook_log.txt', PHP_EOL . PHP_EOL , FILE_APPEND);
		file_put_contents('webhook_rak_log.txt', $inputData, FILE_APPEND);
		//exit;

		// Send a success response to acknowledge receipt

		
        $orderId = $data['order']['id'];
		$detailsWebHook = 'Order ID: ' . $orderId . ' ---- Date: ' . date('d M Y h:i:s a') . PHP_EOL . FILE_APPEND;
		file_put_contents('webhook_rak_log.txt', $detailsWebHook . PHP_EOL, FILE_APPEND);
		
		// Maximum number of retries
		$maxRetries = 5; 
		$retryCount = 0;
		$sleepTime = 5; // Time to sleep between checks (in seconds)
		sleep(4);		
		sleep(7);		
	
		while ($retryCount < $maxRetries) {
			// Check if the invoice is already being processed
			$checkProcessingQuery = "SELECT IsRakCronProcess, IsProcessing FROM tbl_gf_order_payments WHERE OrderNoCustom = '$orderId' AND PaymentStatus = 1 AND PaymentMethod = '28'";
			$processingResult = $objDBCD14->queryUniqueObject($checkProcessingQuery);

			file_put_contents('webhook_rak_log.txt', "Retry attempt #".$retryCount." at " .date('d M Y h:i:s a') . " for Order ID: $orderId " . PHP_EOL, FILE_APPEND);
			
			if ($processingResult && $processingResult->IsProcessing == 1) {
				// Invoice is in process, wait and retry
				sleep($sleepTime);
				$retryCount++;
			} 
			else {
				// Mark the invoice as being processed
				$markProcessingQuery = "UPDATE tbl_gf_order_payments SET IsProcessing = 1 WHERE OrderNoCustom = '$orderId'";
				$objDBCD14->query($markProcessingQuery);
				break;
			}
			if ($retryCount >= $maxRetries) {
				// Log that maximum retries have been reached
				file_put_contents('webhook_rak_log.txt', "Max retries reached for Order ID: $orderId" . PHP_EOL, FILE_APPEND);
				exit;
			}
		}
		
		$rs = $objDBCD14->queryUniqueObject("SELECT A.IsAddFunds,IsStore, BillingAddress,ShippingIp,ShippingFname, ShippingCity, RakPaymentVersion,OrderNoCustom, RakSessionId, OrderPaymentId, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderNoCustom = '$orderId' AND PaymentStatus = 1 AND PayMethodTypeId = '18' AND IsRakCronProcess = 0");
		
		if(!isset($rs->OrderPaymentId)){
			$details = " Cronjob Invoice already paid  " . $orderId;
			//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);	
		}
		
		// 
		$isAddFunds 	 	= $rs->IsAddFunds;
		$paymentId 	 		= $rs->OrderPaymentId;
		$orderNoCustom 	 	= $rs->OrderNoCustom;
		$session_id 	 	= $rs->RakSessionId;
		$myCredits 	 		= $rs->Credits;
		$amount 	 		= $rs->Amount;
		$payerEmail 	 	= $rs->PayerEmail;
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
		
        
		$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
		
		$detailsLogs = 'IPN is called for Indicater ' . $_REQUEST['resultIndicator'];
		$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

		//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session'.$session_id;
		$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/order/'.$orderNoCustom.'?apiOperation=RETRIEVE_ORDER';
		

		// Check Rak Details
		$responseVerification = checkOrderDetailsFromRakFile($url_curl,$authorization,$objDBCD14,$paymentId, $orderNoCustom);


		$detailsLogs	= str_replace("'",'',json_encode($responseVerification));
		$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

        

		// Check response and verify the details of payment in system and response information.
		if(isset($responseVerification['id']) && $responseVerification['id'] != ''){

			$detailsLogs = 'Order Id found in response.';
			$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

			// Check if order Id based on indicator and response from rakbank is same.
			if($responseVerification['id'] == $orderNoCustom){


				$detailsLogs = 'Order Id matches with the invoice order number.';
				$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

				// check payment session and response session
				if($session_id){

					$jsonObj = (object) $responseVerification;

					$responseRakPayment = 0;
					$process = false;
					$transactionAttempts = count($jsonObj->transaction);
					
					if($transactionAttempts > 0){				
						for($i = 1; $i<=$transactionAttempts; $i++){
							
							if(isset($jsonObj->transaction[$i]['transaction']['acquirer'])){
							
								$statusFinal  = isset($jsonObj->transaction[$i]['order']['status']) ? $jsonObj->transaction[$i]['order']['status'] : '';

								$resultFinal  = isset($jsonObj->transaction[$i]['result']) ? $jsonObj->transaction[$i]['result'] : '';

								$transactionId = isset($jsonObj->transaction[$i]['transaction']['acquirer']['transactionId']) ? $jsonObj->transaction[$i]['transaction']['acquirer']['transactionId'] : '';
								
								$responseCode 		= isset($jsonObj->transaction[$i]['response']['acquirerCode']) ? $jsonObj->transaction[$i]['response']['acquirerCode'] : '';
								
								if(isset($transactionId) && $transactionId != '' && $responseCode == '00' && $statusFinal == 'CAPTURED' && $resultFinal == 'SUCCESS'){
									
									$responseRakPayment = $jsonObj->transaction[$i]['order']['amount'];
									$process = true;
								
								}
							}
						}
					}

					$emailShp 			= $payerEmail;
					//$shpFname 			= cleanText($responseVerification['interaction']['merchant']['name']);
					$shpEmail			= $payerEmail;

					if(isset($rs->UnlockUserEmail)){
						$shpEmail 		= $rs->UnlockUserEmail;
					}

					$shpAddress			= $rs->ShippingAddress;
					$shpCountry 		= $rs->ShippingCountry;

					$shpCity 			= cleanText($responseVerification['billing']['address']['city']);
					$shpState 			= cleanText($responseVerification['billing']['address']['stateProvince']);
					$shpZip 			= cleanText($responseVerification['billing']['address']['postcodeZip']);
					
					$shpIp 				= getRealUserIp();
					
					$billFname 			= cleanText($shpFname);
					$billEmail 			= $shpEmail;
					$billAddress 		= cleanText($shpAddress);
					$billCity 			= cleanText($shpCity);
					$billState 			= cleanText($shpState);
					$billZip 			= cleanText($shpZip);
					$billCountry 		= cleanText($shpCountry);
					
					$makePayment 		= true;
					$isMisMatch 		= 0;

					$detailsLogs = 'Ready for processing in our system.';
					$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

					
					// Check amount of user and response rakbank payment amount is equal
					$amountCnvtAED 	= roundMe_2Digits($amount * $rwCurr->ConversionRate);							
					$difference 	= abs($amountCnvtAED - $responseRakPayment);
					

					if($process == true){
						if (isset($rs->CustomerId) && $rs->CustomerId != '' && $transactionId != '' && $responseCode == '00'  && $resultFinal == 'SUCCESS' && $statusFinal == 'CAPTURED')
						{

							file_put_contents('webhook_rak_log.txt', $detailsWebHook , FILE_APPEND);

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
							else if($difference > 3){

								$detailsLogs = 'Amount mismatch. Amount difference ' .$difference . ' AED';
								$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

								debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$detailsLogs);

								$isReview = 1;
								$isMisMatch = 1;
								$makePayment = false;
								$reason = $detailsLogs;
								failurePaymentEmailToAdmin($paymentId, $reason,$objDBCD14);
							}

							$INV_AMOUNT			= $amount;
							$statusResponse 	= $resultFinal;
							$invResponse 		= $orderNoCustom;


							if($AUTO_FILL == '1' && $makePayment == true){
							
								$randomSleepTime = rand(1, 6);
								// Sleep for the random duration
								sleep($randomSleepTime);
								
								$rsRecheck = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_order_payments WHERE PaymentStatus = 1 AND OrderPaymentId = '$paymentId'");
	
								if(isset($rsRecheck->OrderPaymentId)){

									$ac = 1;
									$message = "Payment has been completed successfully";

									$detailsLogs = $message;
									$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");
	
									
									// Check statement is already generated of this invoice with add funds. Run function only when its not generated.
									$checkstatement = $objDBCD14->queryUniqueObject("SELECT * FROM `tbl_gf_customer_statement` WHERE `Description` LIKE '%".$paymentId."%' AND `Description` LIKE '%Add Funds%' AND CustomerId = '".$customerId."'");
		

									// For Normal payment
									if(!isset($checkstatement->HistoryId) && $isStore == 0){
										
										$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0, IsProcessing = 2 WHERE OrderPaymentId = '$paymentId'");
										
										if($UNLOCKING_INV_ID > 0 && $_SERVER['HTTP_HOST'] != 'shopvseven.futuelink.com'){
											updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
										}
										
										updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);

										invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
										
									}

									else if(isset($checkstatement->HistoryId) && $isStore == 0){

										$reason	= 'Duplicate statements, This Invoice will be unpaid, please check it manually.';
										failurePaymentEmailToAdmin($paymentId, $reason,$objDBCD14);

									}

									// For Store Order
									if(!isset($checkstatement->HistoryId) && $isStore == 1){

										$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0, IsProcessing = 2 WHERE OrderPaymentId = '$paymentId'");
										
										$detailsLogs = 'Getting Srote Details.';
										$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

										$rsStoreDetails = $objDBCD14->queryUniqueObject("SELECT P.AutoPayment, OP.OrderPrice as 'Credits', OP.*,O.StoreId,O.Id, OS.OrderStatus, PS.PaymentStatus as PaymentStatusName,PS.PaymentStatusId, P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders O 
										JOIN tbl_gf_order_payments OP ON O.InvoiceId = OP.OrderPaymentId 
										JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
										JOIN tbl_gf_payment_status PS ON PS.PaymentStatusId = OP.PaymentStatus 
										JOIN tbl_gf_order_status OS ON OS.OrderStatusId = O.OrderStatusId
										WHERE OP.OrderPaymentId = '".$paymentId."' GROUP BY O.Id ORDER BY O.Id DESC");
										
										$storeId = $rsStoreDetails->StoreId;
										$cmnts = 'Order Invoice# ' . $paymentId;
										// Add balance to store owner.
										updateCustomerBalance($paymentId, $storeId, 'add-order-payment', $objDBCD14,'',$cmnts,'',2);

										$dtTm = setDtTmWRTYourCountry($objDBCD14);
										$customerIdSt = $rsStoreDetails->CustomerId ?? '';

										$balanceSt = '';
										$ARR_KEYS = getDataEncKeys($objDBCD14);		
										$rsCreditsSt = $objDBCD14->queryUniqueObject("SELECT Balance FROM tbl_gf_customers WHERE CustomerId = '$customerIdSt'");

										if (isset($rsCreditsSt->Balance) && $rsCreditsSt->Balance != '')
										{
											$balanceSt = decryptFormData($rsCreditsSt->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
										}
										
										$newCreditsSt	= $balanceSt + $myCredits; 
										// generate customer statement
										$hstDesc = "- Add Store Order (Invoice# " . $paymentId .')';
										$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$customerIdSt', Credits = '$newCreditsSt', Description = '$hstDesc', 
   										HistoryDtTm = '$dtTm', CreditsLeft = '$balanceSt', Comments = '$cmnts', Fee = '$fees'");
	
									}

								}
							}
							else
							{

								$message = "Payment has been completed successfully but has been marked as REVIEW! Please check manually";
								$ac = 0;

								$detailsLogs = $message;
								$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");
	

								$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0 , IsProcessing = 2  WHERE OrderPaymentId = '$paymentId'");
								
								invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
							
								
							}
							
							// If its store payment
							if($isStore == 1 && $AUTO_FILL == '1' && $makePayment == true){

								$orderId				=  $_SESSION['orderId_rakbank'];
								$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL,UserName,FirstName,LastName FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
								$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;


								newShopStoreOrderEmail($orderId, $arr, $objDBCD14, '',$BASE_URL);
		
								$message = "Payment has been completed successfully!";
								$message = str_replace(" ",'_',$message);
								$siteUrlWithMsg = $BASE_URL.'shop/checkout?msg='.$message.'&invId='.$paymentId;
								echo "<script>window.location = '" . $siteUrlWithMsg . "'</script>";
								exit;
								
							}

							// For Add Funds from client panel.
							if($isAddFunds == 1){

								$ac = 2;
								if($makePayment == true){
									$ac = 1;
								}
								$url = $BASE_URL.'/invoice.php?id='.$paymentId.'&success='.$ac;
								//echo "<script>window.location = '" . $url . "'</script>";
								//exit;
							}


							$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL, UserName, FirstName, LastName, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
			
							$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
							
							if($_SERVER['HTTP_HOST'] != 'shopvseven.futuelink.com'){
								checkKYCLimit($merchantName,$rwCustomer->UserName,$shpEmail,$objDBCD14,$paymentId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
							}	
							$amountResponse 	= $responseVerification['order']['currency'] .''.$responseVerification['order']['amount'];
							$descResponse 		= cleanText($responseVerification['order']['description']);
							$cityResponse 		= cleanText($responseVerification['billing']['address']['city']);
							$countryResponse 	= cleanText($rs->ShippingCountry);
							$nameResponse 		= cleanText($billFname);
							$addressResponse 	= cleanText($billAddress);
							$ipResponse 		= $responseVerification['device']['ipAddress'];
							
							$url = '';
							if($rwCustomer->ReturnURL != '' && $UNLOCKING_INV_ID > 0){
								$url = stripslashes($rwCustomer->ReturnURL).'?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
							}
							else if($rwCustomer->SecretAPIKeyURL != '' && $UNLOCKING_INV_ID > 0){
								//$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
							}

							if($url != ''){
								//echo "<script>window.location = '".$url."'</script>";
							}
								
							
							//include 'responsesuccess.php';
							//exit;
							
							
						}
					}
				}
				else{
					// Send Email of sessions not found

					$details = " Session not found " . $paymentId;
					debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

					if($BASEURL != ''){
						//echo "<script>window.location = '".$BASEURL."'</script>";
					}

				}
			}
			else{
				// Send Email of Order Ids not match
				$details = " Rakbank Order ID and our System Order ID not match.";
				debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
					
				if($BASEURL != ''){
					//echo "<script>window.location = '".$BASEURL."'</script>";
				}

			}

		}
	
	}

   // http_response_code(200);
   // echo json_encode(['status' => 'success', 'message' => 'Webhook received and verified.']);

   } 


   
	function checkOrderDetailsFromRakFile($url_curl = '', $authorization  = '', $objDBCD14  = '', $paymentId  = '', $orderNo  = '') {

		$attempts = 0;            // Initialize attempts
		$maxAttempts = 5;         // Maximum number of attempts
		$response = false;        // Initialize response
		$ch = curl_init();        // Initialize cURL
	
		
		// Keep trying until we get a response or reach max attempts
		while ($attempts < $maxAttempts && !$response) {
			$attempts++;
			
			$ch = curl_init($url_curl);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
				
			$headers = array();
			$headers[] = 'Authorization: Basic '. $authorization;
			$headers[] = 'Cache-Control: no-cache';
			$headers[] = 'Content-Type: application/json';

			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			$response = curl_exec($ch);
			
			// Execute cURL request
			$e = curl_exec($ch);
			
			// Check if there was an error in the cURL request
			if (curl_errno($ch)) {
				$msg = "cURL error: " . curl_error($ch) . "\n";

				$edJsonDb1	= str_replace("'",'', $msg);
				$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$edJsonDb1', '$paymentId', 1)");

				
				$response = false; // Set to false to retry
			} else {
				// Decode the JSON response
				$ed = json_decode(utf8_encode($e), true);
				
				$edJsonDb1	= str_replace("'",'',utf8_encode($e));
				$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$edJsonDb1', '$paymentId', 1)");


				// Check if the response data is valid
				if ($ed && !empty($ed)) {
					// Data found, set response and break the loop
					$response = str_replace("'",'',$ed);
					break;
				}
			}
	
			// Optional: Delay between retries (e.g., 2 seconds)
			sleep(2);
		}
	
		// Close cURL session
		curl_close($ch);
	
		// Return the response (or false if no valid response found)
		return $response ? $response : false;
	}

	function checkInvoicesCountFile($indicatorId,$objDBCD14){
		$rsCount = $objDBCD14->queryUniqueObject("SELECT COUNT(*) as RecordCount FROM tbl_gf_order_payments WHERE PaymentStatus = 2 AND RakIndicator = '$indicatorId'");
		return isset($rsCount->RecordCount) ? $rsCount->RecordCount : 0;
	}
    
?>
