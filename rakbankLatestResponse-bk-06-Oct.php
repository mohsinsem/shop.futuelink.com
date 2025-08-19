<?php

	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>';
	
	$rvs = '0';
	/* error_reporting(0);

	ini_set('display_errors', 0);

	 */
	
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
	
	
	
	// For demo logic so that payment dont go in Review
	if($_SERVER['HTTP_HOST'] == 'shopvseven.futuelink.com'){
		$mode = 1;
	}
	
	$session_id				=  $_SESSION['session_id'];
	//$version				=  $_SESSION['session_version']; 	
	$paymentId				=  $_SESSION['invId_rakbank'];
	$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
/*	if(!$session_id){
		//header("Location: buycredits.php");
		echo "<script>window.location = 'buycredits.php'</script>";
	}*/
	
	$detailsLogs = 'IPN is called';
	$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");


	$customArrayInEmail = array();
	$customArrayInEmail['session_id'] 		= $_SESSION['session_id'];
	$customArrayInEmail['session_version'] 	= $_SESSION['session_version'];
	$customArrayInEmail['invId_rakbank'] 	= $_SESSION['invId_rakbank'];
	$customArrayInEmail['API_UserName'] 	= $API_UserName;
	$customArrayInEmail['API_Password'] 	= $API_Password;
	$customArrayInEmail['url'] 				= 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/session/'.$session_id;;
	
	//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session'.$session_id;
	$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/session/'.$session_id;
	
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
    $ed = json_decode(utf8_encode($e), true);
	
	//$edJsonDb1 = cleanText(utf8_encode($e));

	$edJsonDb1	= str_replace("'",'',utf8_encode($e));
	$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$edJsonDb1', '$paymentId', 1)");

	$detailsLogs = 'Payment Response has been captured, and session has been sent for verification.';
	$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

	//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId,1,1,1,1,$objDBCD14,'Session Array',$customArrayInEmail,$ed);
	$error_msg = $url = '';
	curl_close($ch2);
	
	
	if(isset($ed['result']) && $ed['result'] == 'ERROR'){
		$error_msg = $ed['result'];
	}
	else{
	
	// https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/
	//$transactionId  = $ed['transaction']['id'];
	$order_id 		= $ed['order']['id'];
	$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/order/'.$order_id.'/transaction/'.$ed['transaction']['id'];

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

    $ed3 = json_decode(utf8_encode($e), true);
	

	$jsonDb = utf8_encode($e);
	$browserInfo = cleanText($_SERVER['HTTP_USER_AGENT']);

	//	$jsonDb	= cleanText($jsonDb);
	$jsonDb	= str_replace("'",'',$jsonDb);

	// Save Rak response and browser info 
	//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET RakJsonResponse = '$jsonDb', BrowserInfo = '$browserInfo' WHERE OrderPaymentId = '$paymentId'");

	$objDBCD14->execute("INSERT INTO cron_payment_logs (JsonResponse, InvId, ActualResponse) VALUES ('$jsonDb', '$paymentId', 2)");

	$detailsLogs = $jsonDb;
	$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

	
	$transactionId  = $ed3['transaction']['acquirer']['transactionId'];

	$ipAddress = $ed3['device']['ipAddress'];
	
	$statusFinal  = $ed3['order']['status'];
	$resultFinal  = $ed3['result'];
	
	$responseRakPayment = $ed['order']['amount'];
	$makePayment = false;
	$isMisMatch = 1;
	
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
	
	/********************************************************* ADDING CREDITS *******************************************/
	$rs = $objDBCD14->queryUniqueObject("SELECT OrderNoCustom, RakSessionId, OrderPaymentId, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderNoCustom = '$order_id' AND RakSessionId = '$session_id' AND PaymentStatus = 1 AND PayMethodTypeId = '18' AND IsRakCronProcess = 0");

	if(!isset($rs->OrderPaymentId)){
		echo "<script>window.location = '/'</script>";
		exit;

	}
		
	$payerEmail = $rs->PayerEmail;	
	//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, 'Test Email',$objDBCD14);
			
	// check amount of user and response rakbank payment amount is equal
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	$amountCnvtAED = roundMe_2Digits($rs->Amount * $rwCurr->ConversionRate);
	
	if(roundMe_2Digits(floor($responseRakPayment)) == floor($amountCnvtAED)){
		$makePayment = true;
		$isMisMatch = 0;
	}
	else{
		// If Customer have AutoPayment enable but due to payment amount not matched email to admin
		if($rs->AutoPayment == 1){
			$reason = 'Auto payment not added due to additional proof for Invoice# ' . $paymentId;
			failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		}
	}
	
	if(isset($ed3['error'])){
		if($ed3['error']['explanation'] == 'Unable to find order transaction for merchant FUTUELINKTRA' || $ed3['error']['explanation'] == 'Request does not match any supported operation'){
			$reason = 'Auto payment not added due to additional proof for Invoice# ' . $paymentId;
			failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		}
		else if(strpos($ed3['error']['explanation'], 'Unable to find order') !== false){
			$reason = 'Auto payment not added due to additional proof for Invoice# ' . $paymentId;
			failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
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
		failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
	}
	else if(checkFraudEmail($payerEmail,$objDBCD14) != 1){
		
		$reasonCard = checkFraudEmail($payerEmail,$objDBCD14);
		$isReview = 1;
		$makePayment = false;
		$reason = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';
		failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
	}
	else if(verifyMaxmind($paymentId,$objDBCD14) != 1){
						
		$isReview = 1;
		$makePayment = false;
		$reason = 'Auto payment not added due to Suspicious activity has been seen on this IP ('.$_SERVER['REMOTE_ADDR'].') across MAXMIND minimum fraud customers,  please check Invoice# '.$paymentId.' manually';
		failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);
	}
	
	//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId, $rs->AutoPayment,$transactionId,$resultFinal,$statusFinal,$objDBCD14,'Before Condition',$ed,$ed3);
	
	if (isset($rs->CustomerId) && $rs->CustomerId != '' && $transactionId != '' && $resultFinal == 'SUCCESS'  && $statusFinal == 'CAPTURED')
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
		
		$emailShp = $rs->PayerEmail;
		unset($_SESSION['E_invId']);
		unset($_SESSION['SHIPPING_ADDR']);
		unset($_SESSION['PAYER_EMAIL']);	
		unset($_SESSION['RECEIVER_EMAIL']);
		$arr = getEmailDetails($objDBCD14);
		
		$shpFname = cleanText($ed['interaction']['merchant']['name']);
		
		$shpEmail = $emailShp;
		if(isset($rs->UnlockUserEmail)){
			$shpEmail = $rs->UnlockUserEmail;
		}
		$shpAddress = $rs->ShippingAddress;
		$shpCity = cleanText($ed['billing']['address']['city']);
		$shpState = cleanText($ed['billing']['address']['stateProvince']);
		$shpZip = cleanText($ed['billing']['address']['postcodeZip']);
		$shpCountry = $rs->ShippingCountry;
		$shpIp = getRealUserIp();
		
		$billFname = cleanText($shpFname);
		$billEmail = $shpEmail;
		$billAddress = cleanText($shpAddress);
		$billCity = cleanText($shpCity);
		$billState = cleanText($shpState);
		$billZip = cleanText($shpZip);
		$billCountry = cleanText($shpCountry);
		
		//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId, $rs->AutoPayment,$transactionId,$resultFinal,$statusFinal,$objDBCD14,'Inside Condition');
		if($AUTO_FILL == '1' && $makePayment == true && $mode == 1)
		{
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' WHERE OrderPaymentId = '$paymentId'");

			//invoiceEmail('ahmedjavedsw15@gmail.com', 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'','',$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch);
			
			$message = "Credits Payment has been made successfully!";
			$comments = cleanText($shpFname) . ' Credits added';
			
			
			updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
			$ac = 1;

			
			if($UNLOCKING_INV_ID > 0){
				updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
			}
			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' WHERE OrderPaymentId = '$paymentId'");

			invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
			
			//invoiceEmail('ahmedjavedsw15@gmail.com', 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'','',$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch);
			
			$message = "Payment has been completed successfully but has been marked as REVIEW!";
			$ac = 0;
		}
		
		
		$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL, UserName, FirstName, LastName, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		
		$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
		checkKYCLimit($merchantName,$rwCustomer->UserName,$shpEmail,$objDBCD14,$paymentId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
		//ReviewEmailLink($shpFname,$shpEmail,$paymentId,$objDBCD14);
		//ReviewEmailLink($shpFname,'ahmedjavedsw15@gmail.com',$paymentId,$objDBCD14);
		
		if(isset($_SESSION['transactionMsg']) && $_SESSION['transactionMsg'] == 1){
			/* echo '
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
									<h3>Name = '.cleanText($ed['interaction']['merchant']['name']) .'</h3> <br/>';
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
				'; */
				
				$statusResponse 	= $resultFinal;
				$invResponse 		= $ed['order']['id'];
				$amountResponse 	= $ed['order']['currency'] .''.$ed['order']['amount'];
				$descResponse 		= cleanText($ed['order']['description']);
				$cityResponse 		= cleanText($ed['billing']['address']['city']);
				$countryResponse 	= cleanText($rs->ShippingCountry);
				$nameResponse 		= cleanText($ed['interaction']['merchant']['name']);
				$addressResponse 	= cleanText($billAddress);
				$ipResponse 		= $ed3['device']['ipAddress'];
				
				include 'responsesuccess.php';
				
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
						<h3>Name = '.$ed['interaction']['merchant']['name'] .'</h3> <br/>';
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
	
	}
	if($error_msg != ''){	
		echo 
		'<div class="clearfix"></div>
		<div class="page-header">
			<div class="container">
				<div class="row">
					<div class="col-md-9">
						<div class="product-view">
							<h2>'.$error_msg.'</h2>
						</div>	
					</div>	
				</div>	
			</div>		
		</div>';
	}
	include 'footer.php';
?>