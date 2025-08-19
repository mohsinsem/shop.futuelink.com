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
		$domainPayment = 'rakbankpay.gateway';
		$version = '61';
	}
	else{
		$domainPayment = 'rakbankpay.gateway';
		$version = '56';
	}
	
	$session_id				=  $_SESSION['session_id_pckg'];
	$version				=  $_SESSION['session_version_pckg']; 	
	$paymentId				=  $_SESSION['invId_rakbank_pckg'];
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
	//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId,1,1,1,1,$objDBCD14,'Session Array',$customArrayInEmail,$ed);
	
	curl_close($ch2);
	if($ed['result'] == 'ERROR'){
		$error_msg = $ed['result'];
	}
	else{
		
		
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
	
	$responseRakPayment = $ed['order']['amount'];
	$makePayment = false;
	$isMisMatch = 1;
	
/********************************************************* ADDING CREDITS *******************************************/
	$rs = $objDBCD14->queryUniqueObject("SELECT IsPckgPurchase,OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$paymentId' 
				AND PaymentStatus = 1 AND PayMethodTypeId = '18'");
		
	$pckgId = $rs->IsPckgPurchase;	
	$rowPckg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_plans_packages_prices WHERE Id = '$pckgId'");
	$isStore = $rowPckg->IsStore;
	$noOfServices = $rowPckg->NoOfServices;
			
	//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, 'Test Email',$objDBCD14);
			
	// check amount of user and response rakbank payment amount is equal
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	$amountCnvtAED = roundMe_2Digits($rs->Amount * $rwCurr->ConversionRate);
	
	if(roundMe_2Digits($responseRakPayment) == $amountCnvtAED){
		$makePayment = true;
		$isMisMatch = 0;
	}
	if (isset($rs->CustomerId) && $rs->CustomerId != '' && $transactionId != '' && $resultFinal == 'SUCCESS'  && $statusFinal == 'CAPTURED' && $makePayment == true)
	{
		$customerId = $rs->CustomerId;
		$myCredits = $rs->Credits;
		$INV_AMOUNT = $rs->Amount;
		$INV_CURRENCY = $rs->Currency;
		$INV_DT = $rs->PaymentDtTm;
		$PAYMENT_METHOD = $rs->PaymentMethod;
		$AUTO_FILL = $rs->AutoPayment;
		
		//If isReview = 1 means its payment has been done from blocked card list.
		if($isReview == 1){
			$AUTO_FILL = 0;
		}
		$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
		$fees = $rs->Fee;
		$userName = $rs->CustName;
		
		$emailShp = $_SESSION['PAYER_EMAIL'];
		unset($_SESSION['E_invId']);
		unset($_SESSION['SHIPPING_ADDR']);
		unset($_SESSION['PAYER_EMAIL']);	
		unset($_SESSION['RECEIVER_EMAIL']);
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
		
		$billFname = $shpFname;
		$billEmail = $shpEmail;
		$billAddress = $shpAddress;
		$billCity = $shpCity;
		$billState = $shpState;
		$billZip = $shpZip;
		$billCountry = $shpCountry;
		
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionID',ShippingFName = '$shpFname',ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',BillingCountry = '$billCountry',PayerEmail = '$shpEmail',Fee = '$fees', PaymentStatus = '2' WHERE OrderPaymentId = '$paymentId'");
				
		invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName);
		//packageOrder($paymentId,$arr,$objDBCD14);
		$message = "Payment has been made successfully! Package has been purchased successfully!";
		
		// is its store package then add no of services in user table. infact update the column
		if($isStore == 1){
			$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = StoreNoOfProductsCanAdd + '$noOfServices' WHERE CustomerId = '$customerId';");
		}	
		
		unset($_SESSION['session_id_pckg']);
		unset($_SESSION['session_version_pckg']);
		unset($_SESSION['invId_rakbank_pckg']);
		unset($_SESSION['API_UserName']);
		unset($_SESSION['API_Password']);
	
		$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
		$url = getBaseUrl().'invoice.php?id='.$paymentId.'&msg='.$message;
		echo "<script>window.location = '" . $url . "'</script>";
		
	}
	else if($makePayment = false){
		
		
		unset($_SESSION['session_id_pckg']);
		unset($_SESSION['session_version_pckg']);
		unset($_SESSION['invId_rakbank_pckg']);
		unset($_SESSION['API_UserName']);
		unset($_SESSION['API_Password']);
		
		$message = 'Please contact with admin';
		$url = getBaseUrl().'invoice.php?id='.$paymentId.'&msg='.$message;
		echo "<script>window.location = '" . $url . "'</script>";
	}
	else{
		
		unset($_SESSION['session_id_pckg']);
		unset($_SESSION['session_version_pckg']);
		unset($_SESSION['invId_rakbank_pckg']);
		unset($_SESSION['API_UserName']);
		unset($_SESSION['API_Password']);
			
		$message = $ed3['response']['acquirerMessage'];
		$url = getBaseUrl().'invoice.php?id='.$paymentId.'&msg='.$message;
		echo "<script>window.location = '" . $url . "'</script>";
	}
	
	
	}
	include 'footer.php';
?>