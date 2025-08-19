<?php
	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>';
	
	$rvs = '0';
	/* error_reporting(0);

	ini_set('display_errors', 0);

	 */
	 
	$rowPaymentMethodDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '28'");
	$mode = $rowPaymentMethodDetails->IsLiveMode;
	if($mode == 1){
		$domainPayment = 'rakbankpay-nam.gateway';
		$version = '81';
	}
	else{
		$domainPayment = 'rakbankpay-nam.gateway';
		$version = '81';
	}
	$session_id				=  $_SESSION['session_id'];
	//$version				=  $_SESSION['session_version']; 	
	$paymentId				=  $_SESSION['invId_rakbank'];
	$orderId				=  $_SESSION['orderId_rakbank'];
	
	$API_UserName  			=  $_SESSION['API_UserName'];
	$API_Password  			=  $_SESSION['API_Password'];
	
	$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
/*	if(!$session_id){
		//header("Location: buycredits.php");
		echo "<script>window.location = 'buycredits.php'</script>";
	}*/
	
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
    $ed = json_decode($e, true);
	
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

    $ed3 = json_decode($e, true);
	$transactionId  = $ed3['transaction']['acquirer']['transactionId'];

	$ipAddress = $ed3['device']['ipAddress'];
	
	$statusFinal  = $ed3['order']['status'];
	$resultFinal  = $ed3['result'];
	
	$cardNo = $ed3['sourceOfFunds']['provided']['card']['number'];
	
/********************************************************* ADDING CREDITS *******************************************/
	$rs = $objDBCD14->queryUniqueObject("SELECT ShippingEmail,OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$paymentId' 
				AND PaymentStatus = 1 AND PayMethodTypeId = '18'");
	
	$shpEmail = $rs->ShippingEmail;
	$makePayment = true;
	$isReview = 0;
	//check if card is blocked
	if(checkBlockedCards($cardNo,$objDBCD14) != 1){
		
		$reasonCard = checkBlockedCards($cardNo,$objDBCD14);
		$isReview = 1;
		$makePayment = false;
		$reason = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';
		failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
	}
	else if(checkFraudEmail($shpEmail,$objDBCD14) != 1){
		
		$reasonCard = checkFraudEmail($shpEmail,$objDBCD14);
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
	
	
	if (isset($rs->CustomerId) && $rs->CustomerId != '' && $transactionId != '' && $resultFinal == 'SUCCESS'  && $statusFinal == 'CAPTURED' )
	{
		$customerId = $rs->CustomerId;
		$myCredits = $rs->Credits;
		$INV_AMOUNT = $rs->Amount;
		$INV_CURRENCY = $rs->Currency;
		$INV_DT = $rs->PaymentDtTm;
		$PAYMENT_METHOD = $rs->PaymentMethod;
		$AUTO_FILL = $rs->AutoPayment;
		$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
		$fees = $rs->Fee;
		$userName = $rs->CustName;
		
		$emailShp = $rs->Email;
		unset($_SESSION['E_invId']);
		unset($_SESSION['SHIPPING_ADDR']);
		unset($_SESSION['PAYER_EMAIL']);	
		unset($_SESSION['RECEIVER_EMAIL']);
		$arr = getEmailDetails($objDBCD14);
		
		$shpFname = '';
		if(isset($ed['customer']['firstName'])){
			$shpFname .= cleanText($ed['customer']['firstName']) ;
		}
		if(isset($ed['customer']['lastName'])){
			$shpFname .= ' ' . cleanText($ed['customer']['lastName']) ;
		}

		
		$shpEmail = $emailShp;
		if(isset($rs->UnlockUserEmail)){
			$shpEmail = $rs->UnlockUserEmail;
		}
		$shpAddress = cleanText($ed['billing']['address']['street']);
		$shpCity = cleanText($ed['billing']['address']['city']);
		$shpState = cleanText($ed['billing']['address']['stateProvince']);
		$shpZip = cleanText($ed['billing']['address']['postcodeZip']);
		$shpCountry = cleanText($ed['billing']['address']['country']);
		$shpIp = getRealUserIp();
		
		$billFname = $shpFname;
		$billEmail = $shpEmail;
		$billAddress = $shpAddress;
		$billCity = $shpCity;
		$billState = $shpState;
		$billZip = $shpZip;
		$billCountry = $shpCountry;
		
		$paymentStatus = 5;
		if($makePayment == true)
		{
			$paymentStatus = 2;
		}
		
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '$paymentStatus' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname' WHERE OrderPaymentId = '$paymentId'");
		
		$invId = $paymentId;
		
		$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL,UserName,FirstName,LastName FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		
		$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
		
		$cmnts = 'Order Invoice# ' . $invId;

		// Customer Email
		newMainSiteShopOrderEmailPayer($invId, $arr, $objDBCD14, '',$BASE_URL);
		
		// Admin Email
		newMainSiteShopOrderEmailAdmin($invId, $arr, $objDBCD14, '',$BASE_URL);
		
		$arrayStoreIds = array();
		// Loop to get all stores Ids
		if(isset($_SESSION["CART_PRODUCTS_MAINWEB"]) && count($_SESSION["CART_PRODUCTS_MAINWEB"]) > 0){
			foreach($_SESSION["CART_PRODUCTS_MAINWEB"] as $singleOrder){
				$arrayStoreIds[] = $singleOrder['StoreId'];
			}
		}
		$finalStoreIds = array_unique($arrayStoreIds);
		
		foreach($finalStoreIds as $singleStoreId){
			
			// Add balance to store owner.
			updateCustomerBalanceForStoreOrder($invId, $singleStoreId, 'add-order-payment', $objDBCD14,'',$cmnts,'',2);
			
			// Store Owners
			newMainSiteShopOrderEmailStoreOwners($invId, $arr, $objDBCD14, '',$BASE_URL,$singleStoreId);
		}
		
		// After All emails sent then unset items from session
		unset($_SESSION["CART_PRODUCTS_MAINWEB"]);
		
		$idWithName = $_SESSION['GSM_FUS_ECustomerId'];
		//$url = $BASE_URL.'shop/checkout?invId='.$invId.'&msg=Order has been placed';
		$url = $BASE_URL.'shop/checkout?text='.base64_encode($idWithName.'|'.$INV_AMOUNT.'|'.$invId);
 

		echo '<script>
		$( document ).ready(function() {
				setTimeout(function(){ 
					window.location = "'.$url.'";
				}, 1000);
			});
		</script>';

		
		unset($_SESSION['transactionMsg']);
		unset($_SESSION['RakPayerEmail']);
		exit;
		
	}
	else{
		$message = $ed3['response']['acquirerMessage'];
	}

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