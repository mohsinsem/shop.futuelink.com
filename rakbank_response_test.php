<?php

	/* echo 'No Access';
	exit;
	 */
	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	$paymentId = '105196';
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
	$rs = $objDBCD14->queryUniqueObject("SELECT ShippingIp,PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat , ShippingEmail FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$paymentId'");
	

	$payerEmail = $rs->PayerEmail;	
	//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, 'Test Email',$objDBCD14);
			
	// check amount of user and response rakbank payment amount is equal
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	$amountCnvtAED = roundMe_2Digits($rs->Amount * $rwCurr->ConversionRate);
	
	// echo $amountCnvtAED . '<br>';
	// echo roundMe_2Digits($responseRakPayment) . '<br>';
	// echo floor(roundMe_2Digits($responseRakPayment)) . '<br>';
	// echo floor($amountCnvtAED) . '<br>';
	// exit;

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
		$reason = 'Auto payment not added due to Suspicious activity has been seen on this IP ('.$rs->ShippingIp.') across MAXMIND minimum fraud customers,  please check Invoice# '.$paymentId.' manually';
		//failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);
	}
	
	echo $reason;
	exit;


	//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId, $rs->AutoPayment,$transactionId,$resultFinal,$statusFinal,$objDBCD14,'Before Condition',$ed,$ed3);


	if (isset($rs->CustomerId) && $rs->CustomerId != '' && $resultFinal == 'SUCCESS'  && $statusFinal == 'CAPTURED')
	{
		//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId, $rs->AutoPayment,$transactionId,$resultFinal,$statusFinal,$objDBCD14,'Inside Condition of Valid','','');
		
		$customerId = $rs->CustomerId;
		$myCredits = $rs->Credits;
		$INV_AMOUNT = $rs->Amount;
		$INV_CURRENCY = $rs->Currency;
		$INV_DT = $rs->PaymentDtTm;
		$PAYMENT_METHOD = $rs->PaymentMethod;
		$AUTO_FILL = $rs->AutoPayment;
		$flat = $rs->Flat;
		$vat = $rs->Vat;
		
		//If isReview = 1 means its payment has been done from blocked card list.
		if($isReview == 1){
			$AUTO_FILL = 0;
		}
		$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
		$fees = $rs->Fee;
		$userName = $rs->CustName;
		
		$emailShp = $rs->ShippingEmail;
		$arr = getEmailDetails($objDBCD14);
		
		
		$shpFname = cleanText($ed3['customer']['firstName']) . ' ' .cleanText($ed3['customer']['lastName']);
		
		$shpEmail = $emailShp;
		if(isset($rs->UnlockUserEmail)){
			$shpEmail = $rs->UnlockUserEmail;
		}
		$shpAddress = cleanText($ed3['billing']['address']['street']);
		$shpCity = cleanText($ed3['billing']['address']['city']);
		$shpState = cleanText($ed3['billing']['address']['stateProvince']);
		$shpZip = cleanText($ed3['billing']['address']['postcodeZip']);
		$shpCountry = cleanText($ed3['billing']['address']['country']);
		$shpIp = getRealUserIp();
		
		$billFname = cleanText($shpFname);
		$billEmail = $shpEmail;
		$billAddress = cleanText($shpAddress);
		$billCity = cleanText($shpCity);
		$billState = cleanText($shpState);
		$billZip = cleanText($shpZip);
		$billCountry = cleanText($shpCountry);
		
		
		//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId, $rs->AutoPayment,$transactionId,$resultFinal,$statusFinal,$objDBCD14,'Inside Condition');
		if($AUTO_FILL == '1' && $makePayment == true)
		{
			//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' WHERE OrderPaymentId = '$paymentId'");
			//invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
			
			//invoiceEmail('ahmedjavedsw15@gmail.com', 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'','',$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch);
			
			$message = "Credits Payment has been made successfully!";
			$comments = cleanText($shpFname) . ' Credits added';
			
			//updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
			//updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
			$ac = 1;
		}
		else
		{
			//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' WHERE OrderPaymentId = '$paymentId'");

				//invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
			
			//invoiceEmail('ahmedjavedsw15@gmail.com', 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'','',$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch);
			
			$message = "Payment has been completed successfully but has been marked as REVIEW!";
			$ac = 0;
		}
		

		echo $message;
		exit;

		
		$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL, UserName, FirstName, LastName, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		
		$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
		checkKYCLimit($merchantName,$rwCustomer->UserName,$shpEmail,$objDBCD14,$paymentId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
		ReviewEmailLink($shpFname,$shpEmail,$paymentId,$objDBCD14);
		//ReviewEmailLink($shpFname,'ahmedjavedsw15@gmail.com',$paymentId,$objDBCD14);
		
		if(isset($_SESSION['transactionMsg']) && $_SESSION['transactionMsg'] == 1){
			echo '
				<style>
					h3 , h2{
						margin: 7px 5px !important;
					}
				</style>
				<div class="clearfix"></div>
				<div class="page-header">
					<div class="container">
						<div class="row">
							<div class="col-md-9">
								<div class="product-view">
									<h2>Order Details: </h2>
									<h3>Response Status = '.$statusFinal.'</h3>
									<h3>Response Result = '.$resultFinal.'</h3>
									<h3>Status = '.$message.'</h3>
									<h3 style="background-color: #32CD32; color: #fff; padding: 4px; ">Invoice Id = '.$ed['order']['id'].'</h3>
									<h3>Amount = '.$ed['order']['amount'].'</h3>
									<h3>Currency = '.$ed['order']['currency'].'</h3> 
									<h3>Description = '.cleanText($ed['order']['description']).'</h3> 
									<br/>';
									echo '
									<h2>Billing Address: </h2>
									<h3>City = '.cleanText($ed['billing']['address']['city']).'</h3>
									<h3>Country = '.cleanText($ed['billing']['address']['country']).'</h3> <br/>';
									echo '
									<h2>Customer Information: </h2>
									<h3>Name = '.cleanText($ed['customer']['firstName']) .'</h3> <br/>';
									echo '
									<h2>Source Of Funds: </h2>
									<h3>Brand = '.$ed['sourceOfFunds']['provided']['card']['brand'] .'</h3>
									<h3>Funding Method = '.$ed['sourceOfFunds']['provided']['card']['fundingMethod'] .'</h3> <br/>
									<h3>IP Address = '.$ed3['device']['ipAddress'] .'</h3> <br/>
								</div>	
							</div>	
						</div>	
					</div>		
				</div>
				';
				
				unset($_SESSION['transactionMsg']);
				unset($_SESSION['RakPayerEmail']);
				exit;
		}
		else if($_SESSION['ShopInvoices'] != '')
		{
			$page = $_SESSION['ShopInvoices'];
			unset($_SESSION['ShopInvoices']);
			$url = $page. '?message='.$message;
		}
		else if($rwCustomer->ReturnURL != '')
		{
			$url = stripslashes($rwCustomer->ReturnURL).'?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
		}
		else
		{
			$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
		}
		echo "<script>window.location = '".$url."'</script>";
		
	}
	else if($makePayment = false){
		$message = 'Credits not trasfered please contact with admin';
	}
	else{
		$message = $ed3['response']['acquirerMessage'];
	}

	echo '
	<style>
		h3 , h2{
			margin: 7px 5px !important;
		}
	</style>
	<div class="clearfix"></div>
	<div class="page-header">
		<div class="container">
			<div class="row">
				<div class="col-md-9">
					<div class="product-view">
						<h2>Order Details: </h2>
						<h3>Response Status = '.$statusFinal.'</h3>
						<h3>Response Result = '.$resultFinal.'</h3>
						
						<h3>Status = '.$message.'</h3>
						<h3 style="background-color: #32CD32; color: #fff; padding: 4px; ">Invoice Id = '.$ed['order']['id'].'</h3>
						<h3>Amount = '.$ed['order']['amount'].'</h3>
						<h3>Currency = '.$ed['order']['currency'].'</h3> 
						<h3>Description = '.$ed['order']['description'].'</h3> 
						<br/>';
						echo '
						<h2>Billing Address: </h2>
						<h3>City = '.$ed['billing']['address']['city'].'</h3>
						<h3>Country = '.$ed['billing']['address']['country'].'</h3> <br/>';
						echo '
						<h2>Customer Information: </h2>
						<h3>Name = '.$ed['customer']['firstName'] .'</h3> <br/>';
						echo '
						<h2>Source Of Funds: </h2>
						<h3>Brand = '.$ed['sourceOfFunds']['provided']['card']['brand'] .'</h3>
						<h3>Funding Method = '.$ed['sourceOfFunds']['provided']['card']['fundingMethod'] .'</h3> <br/>
						<h3>IP Address = '.$ed3['device']['ipAddress'] .'</h3> <br/>
					</div>	
				</div>	
			</div>	
		</div>		
	</div>
	';
	unset($_SESSION['session_id']);
	unset($_SESSION['session_version']);
	unset($_SESSION['invId_rakbank']);
	unset($_SESSION['API_UserName']);
	unset($_SESSION['API_Password']);
	
	if($url != ''){
		echo '<script>
			$( document ).ready(function() {
				//alert('.$url.');
				setTimeout(function(){ 
					window.location = "'.$url.'";
				}, 5000);
			});
		</script>';
	}

?>