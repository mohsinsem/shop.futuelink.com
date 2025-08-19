<?php

	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>';
	
	$rvs = '0';
	
	/* ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL); */

	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '28'");
	$mode = $row->IsLiveMode;
	if($mode == 1){
		$API_UserName = $row->APIUsername;
		$API_Password = $row->APIPassword;
		$domainPayment = 'rakbankpay-nam.gateway';
		$version = '81';
	}
	else{
		$API_UserName = $row->APIUsernameDev;
		$API_Password = $row->APIPasswordDev;
		$domainPayment = 'rakbankpay-nam.gateway';
		$version = '81';
	}
	
	$LOGO_PATH = '';
	$rSetLogo = $objDBCD14->query("SELECT LogoId, LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId IN (4)");
	while($rw = $objDBCD14->fetchNextObject($rSetLogo))
	{
		if (isset($rw->LogoPath) && $rw->LogoPath != '')
		{
			if($rw->LogoId == '4')
				$LOGO_PATH = "uplds$THEME/".$rw->LogoPath;
		}
	}

	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");

	$arr = getEmailDetails($objDBCD14);


	if(isset($_REQUEST['resultIndicator']) && $_REQUEST['resultIndicator'] != ''){	

		// Get payment based on indicater return from Rakbank.
		$indicatorId 	= $_REQUEST['resultIndicator'];

		$rsIdDetails = $objDBCD14->queryUniqueObject("SELECT TransactionId,Amount,ShippingFname,ShippingCity,ShippingCountry,ShippingIp,BillingAddress,OrderNoCustom, PaymentStatus, RakSessionId, OrderPaymentId FROM tbl_gf_order_payments WHERE RakIndicator = '$indicatorId'");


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
		

		$rs = $objDBCD14->queryUniqueObject("SELECT A.IsAddFunds,IsStore, BillingAddress,ShippingIp,ShippingFname, ShippingCity, RakPaymentVersion,OrderNoCustom, RakSessionId, OrderPaymentId, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND RakIndicator = '$indicatorId' AND PaymentStatus = 1 AND PayMethodTypeId = '18' AND IsRakCronProcess = 0");
		
		if(!isset($rs->OrderPaymentId)){
			$details = " Invoice Details not found  " . $paymentId;
			debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

			if($BASEURL != ''){
				echo "<script>window.location = '".$BASEURL."'</script>";
			}	
		}
		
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
		//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

		//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session'.$session_id;
		$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/order/'.$orderNoCustom.'?apiOperation=RETRIEVE_ORDER';
		
		// Check Rak Details
		$responseVerification = checkOrderDetailsFromRakFile($url_curl,$authorization,$objDBCD14,$paymentId, $orderNoCustom);

		$detailsLogs	= str_replace("'",'',json_encode($responseVerification));
		//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

		// Check response and verify the details of payment in system and response information.
		if(isset($responseVerification['id']) && $responseVerification['id'] != ''){

			$detailsLogs = 'Order Id found in response.';
			//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

			// Check if order Id based on indicator and response from rakbank is same.
			if($responseVerification['id'] == $orderNoCustom){

				$detailsLogs = 'Order Id matches with the invoice order number.';
				//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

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
					//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

					
					// Check amount of user and response rakbank payment amount is equal
					$amountCnvtAED 	= roundMe_2Digits($amount * $rwCurr->ConversionRate);							
					$difference 	= abs($amountCnvtAED - $responseRakPayment);
					
					if($process == true){
						if (isset($rs->CustomerId) && $rs->CustomerId != '' && $transactionId != '' && $responseCode == '00'  && $resultFinal == 'SUCCESS' && $statusFinal == 'CAPTURED')
						{

							$detailsLogs = 'All checks are clear.';
							//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

							$comments = cleanText($shpFname) . ' Credits added';
							
							if(checkFraudEmail($shpEmail,$objDBCD14) != 1){
		
								$detailsLogs = 'Frand Email ' . $shpEmail;
								//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

								$reasonCard = checkFraudEmail($shpEmail,$objDBCD14);
								$isReview = 1;
								$makePayment = false;
								$reason = $message = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';
								//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
							}
							else if(verifyMaxmind($paymentId,$objDBCD14) != 1){
									
								$detailsLogs = 'Frand MAxmind IP ' . $_SERVER['REMOTE_ADDR'];
								//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");


								$isReview = 1;
								$makePayment = false;
								$reason = $message = 'Auto payment not added due to Suspicious activity has been seen on this IP ('.$_SERVER['REMOTE_ADDR'].') across MAXMIND minimum fraud customers,  please check Invoice# '.$paymentId.' manually';
								//failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);
							}
							else if(checkInvoicesCountFile($indicatorId,$objDBCD14) > 0){
										
								$detailsLogs = ' Multiple Invoices with the indicator used in Invoice # ' . $paymentId . ' Please verify manually';
								//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

								//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$detailsLogs);

								$isReview = 1;
								$makePayment = false;
								$reason = $detailsLogs;
								//failurePaymentEmailToAdmin($paymentId, $reason,$objDBCD14);
								
							}
							else if($difference > 3){

								$detailsLogs = 'Amount mismatch. Amount difference ' .$difference . ' AED';
								//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

								//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$detailsLogs);

								$isReview = 1;
								$isMisMatch = 1;
								$makePayment = false;
								$reason = $detailsLogs;
								//failurePaymentEmailToAdmin($paymentId, $reason,$objDBCD14);
							}

							$INV_AMOUNT			= $amount;
							$statusResponse 	= $resultFinal;
							$invResponse 		= $orderNoCustom;

							if($AUTO_FILL == '1' && $makePayment == true){
							
								$rsRecheck = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_order_payments WHERE PaymentStatus = 1 AND OrderPaymentId = '$paymentId'");
	
								if(isset($rsRecheck->OrderPaymentId)){

									$ac = 1;
									$message = "Payment has been completed successfully";

									$detailsLogs = $message;
									//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");
	
									
									// Check statement is already generated of this invoice with add funds. Run function only when its not generated.
									$checkstatement = $objDBCD14->queryUniqueObject("SELECT * FROM `tbl_gf_customer_statement` WHERE `Description` LIKE '%".$paymentId."%' AND `Description` LIKE '%Add Funds%' AND CustomerId = '".$customerId."'");
		

									// For Normal payment
									if(!isset($checkstatement->HistoryId) && $isStore == 0){
										
										//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0 WHERE OrderPaymentId = '$paymentId'");
										
										if($UNLOCKING_INV_ID > 0 && $_SERVER['HTTP_HOST'] != 'shopvseven.futuelink.com'){
											//updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
										}
										
										//updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);

										//invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
										
									}

									else if(isset($checkstatement->HistoryId) && $isStore == 0){

										$reason	= 'Duplicate statements, This Invoice will be unpaid, please check it manually.';
										//failurePaymentEmailToAdmin($paymentId, $reason,$objDBCD14);

									}

									// For Store Order
									if(!isset($checkstatement->HistoryId) && $isStore == 1){

										//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0 WHERE OrderPaymentId = '$paymentId'");
										
										$detailsLogs = 'Getting Srote Details.';
										//$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

										$rsStoreDetails = $objDBCD14->queryUniqueObject("SELECT P.AutoPayment, OP.OrderPrice as 'Credits', OP.*,O.StoreId,O.Id, OS.OrderStatus, PS.PaymentStatus as PaymentStatusName,PS.PaymentStatusId, P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders O 
										JOIN tbl_gf_order_payments OP ON O.InvoiceId = OP.OrderPaymentId 
										JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
										JOIN tbl_gf_payment_status PS ON PS.PaymentStatusId = OP.PaymentStatus 
										JOIN tbl_gf_order_status OS ON OS.OrderStatusId = O.OrderStatusId
										WHERE OP.OrderPaymentId = '".$paymentId."' GROUP BY O.Id ORDER BY O.Id DESC");
										
										$storeId = $rsStoreDetails->StoreId;
										$cmnts = 'Order Invoice# ' . $paymentId;
										// Add balance to store owner.
										//updateCustomerBalance($paymentId, $storeId, 'add-order-payment', $objDBCD14,'',$cmnts,'',2);
									}

								}
							}
							else
							{

								$message = "Payment has been completed successfully but has been marked as REVIEW! Please check manually";
								$ac = 0;

								$detailsLogs = $message;
								$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");
	

								//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0  WHERE OrderPaymentId = '$paymentId'");
								
								//invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
							
								
							}
							
							// If its store payment
							if($isStore == 1 && $AUTO_FILL == '1' && $makePayment == true){

								$orderId				=  $_SESSION['orderId_rakbank'];
								$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL,UserName,FirstName,LastName FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
								$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;


								//newShopStoreOrderEmail($orderId, $arr, $objDBCD14, '',$BASE_URL);
		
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
								echo "<script>window.location = '" . $url . "'</script>";
								exit;
							}


							$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL, UserName, FirstName, LastName, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
			
							$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
							
							if($_SERVER['HTTP_HOST'] != 'shopvseven.futuelink.com'){
								//checkKYCLimit($merchantName,$rwCustomer->UserName,$shpEmail,$objDBCD14,$paymentId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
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
								$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
							}

							if($url != ''){
								echo "<script>window.location = '".$url."'</script>";
							}
								
							
							include 'responsesuccess.php';
							exit;
							
							
						}
					}
				}
				else{
					// Send Email of sessions not found

					$details = " Session not found " . $paymentId;
					debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

					if($BASEURL != ''){
						echo "<script>window.location = '".$BASEURL."'</script>";
					}

				}
			}
			else{
				// Send Email of Order Ids not match
				$details = " Rakbank Order ID and our System Order ID not match.";
				debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
					
				if($BASEURL != ''){
					echo "<script>window.location = '".$BASEURL."'</script>";
				}

			}

		}
		include 'footer.php';
	
	}
	else{

		$details = " Rak Response file has been fit without indicator.";
		debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

		if($BASEURL != ''){
			echo "<script>window.location = '".$BASEURL."'</script>";
		}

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