<?php
	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>';
	
	$rvs = '0';
	/* error_reporting(0);

	ini_set('display_errors', 0);

	 */

	$session_id				=  $_SESSION['session_id'];
	$version				=  $_SESSION['session_version']; 	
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
	$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/61/merchant/'.$API_UserName.'/session/'.$session_id;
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
		
	
	// https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/
	//$transactionId  = $ed['transaction']['id'];
	$order_id 		= $ed['order']['id'];
	$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/61/merchant/'.$API_UserName.'/order/'.$order_id.'/transaction/'.$ed['transaction']['id'];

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
	
/********************************************************* ADDING CREDITS *******************************************/
	// Order Details
	$rs = $objDBCD14->queryUniqueObject("SELECT OP.*,O.StoreId,O.Id, OS.OrderStatus, PS.PaymentStatus as PaymentStatusName,PS.PaymentStatusId, P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders O 
	JOIN tbl_gf_order_payments OP ON O.InvoiceId = OP.OrderPaymentId 
	JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
	JOIN tbl_gf_payment_status PS ON PS.PaymentStatusId = OP.PaymentStatus 
	JOIN tbl_gf_order_status OS ON OS.OrderStatusId = O.OrderStatusId
	WHERE OP.OrderPaymentId = '".$paymentId."' GROUP BY O.Id ORDER BY O.Id DESC");
	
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
		$storeId = $rs->StoreId;
		
		$emailShp = $rs->Email;
		unset($_SESSION['E_invId']);
		unset($_SESSION['SHIPPING_ADDR']);
		unset($_SESSION['PAYER_EMAIL']);	
		unset($_SESSION['RECEIVER_EMAIL']);
		$arr = getEmailDetails($objDBCD14);
		
		
		$shpFname = cleanText($ed['customer']['firstName']) . ' ' . cleanText($ed['customer']['lastName']);
		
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
		
		$cardNo = $ed3['sourceOfFunds']['provided']['card']['number'];
		//$cardNoLast4Digits = substr($cardNo, -4);
		
		$paymentStatus = 5;
		if($makePayment == true)
		{
			$paymentStatus = 2;
		}
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsStore = 1, TransactionId = '$transactionId', PaymentStatus = '$paymentStatus' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname' WHERE OrderPaymentId = '$paymentId'");
			
			
		//$message = "Payment has been completed successfully! Your order no: is " . $orderId . '&ord_id='.$orderId;
		$ac = 0;
		
		$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL,UserName,FirstName,LastName FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		
		$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
		//checkKYCLimit($merchantName,$rwCustomer->UserName,$shpEmail,$objDBCD14,$paymentId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
		//ReviewEmailLink($shpFname,$shpEmail,$paymentId,$objDBCD14);
		
		newShopStoreOrderEmail($orderId, $arr, $objDBCD14, '',$BASE_URL);
		
		$rwCust = $objDBCD14->queryUniqueObject("SELECT FirstName,LastName FROM tbl_gf_customers WHERE CustomerId = '".$storeId."'");
		$fullNameLink = $rwCust->FirstName . '_' . $rwCust->LastName;
		$fullNameLink = str_replace(' ','-',strtolower($fullNameLink));
		
		$message = "Payment has been completed successfully!";
		$message = str_replace(" ",'_',$message);
		$siteUrlWithMsg = @$BASE_URL.'web/'.$fullNameLink.'/storecheckout?msg='.$message.'&ord_id='.
				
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