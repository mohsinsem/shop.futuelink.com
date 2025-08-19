<?php
	// echo 'On Maintainance';
	// exit;

    session_start();
    $urlMain = "https://$_SERVER[HTTP_HOST]/";

    $merchantUrl = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    
    //$BACKEND_FOLDER = $urlMain.$BACKEND_FOLDER;
    include('../include/php/config.php');
    include('../'.$BACKEND_FOLDER.'include/php/config.php');
    include('../'.$BACKEND_FOLDER.'include/php/crypt.php');
    
    include('../'.$BACKEND_FOLDER.'include/php/functions.php');
    include('../'.$BACKEND_FOLDER.'include/php/db_c_n_f_g.php');
    include('../'.$BACKEND_FOLDER.'include/php/cd14db.class.php');
    
    $objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
    $connection = new mysqli($DB_SERVER, $DB_USER, $DB_PASS, $DB_BASE);

    require_once '../include/php/htmlpurifier/library/HTMLPurifier.auto.php';
    $BASEURL = getDomainName();
    $purifier = new	HTMLPurifier(); 
    
    $LOGO_PATH = '';
    $THEME     = 1;
	$rSetLogo = $objDBCD14->query("SELECT LogoId, LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId IN (4)");
	while($rw = $objDBCD14->fetchNextObject($rSetLogo))
	{
		if (isset($rw->LogoPath) && $rw->LogoPath != '')
		{
			if($rw->LogoId == '4')
				$LOGO_PATH = "uplds$THEME/".$rw->LogoPath;
		}
	}

	$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
    if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
    {
        $cCurr = $rwCurr->CurrencyAbb;
        $cRate = $rwCurr->ConversionRate;
    }

	$arr = getEmailDetails($objDBCD14);

    $row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PayMethodTypeId = '38'");
    $mode = $row->IsLiveMode;

    if($mode == 1){
        $MerchantID = $row->APIUsername;
        $Password 	= $row->APIPassword;
        $HashKey 	= $row->APISignature;

        $JAZZCASH_HTTP_POST_URL = 'https://payments.jazzcash.com.pk/ApplicationAPI/API/PaymentInquiry/Inquire';

        $domain = 'shop.futuelink.com';
    }
    else{
        $MerchantID = $row->APIUsernameDev;
        $Password 	= $row->APIPasswordDev;
        $HashKey 	= $row->APISignatureDev;

        $JAZZCASH_HTTP_POST_URL = 'https://sandbox.jazzcash.com.pk/ApplicationAPI/API/PaymentInquiry/Inquire';
        $domain = 'shopvseven.futuelink.com';
    }


    if(isset($_REQUEST['id']) && $_REQUEST['id'] != ''){	

        $invId = $paymentId = base64_decode($_REQUEST['id']);
       
        
        $detailsLogs = 'IPN is called for Invoice ' . $invId;
		$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$invId','$detailsLogs')");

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
				include '../responsesuccess.php';
				exit;
				
			}
            if(isset($rsIdDetails->OrderPaymentId) && ($rsIdDetails->PaymentStatus == 1)){

				echo "<script>window.location = '".$BASEURL."'</script>";
				
			}
		}

        
        $rs = $objDBCD14->queryUniqueObject("SELECT JazzRefNo,A.IsAddFunds,IsStore, BillingAddress,ShippingIp,ShippingFname, ShippingCity, RakPaymentVersion,OrderNoCustom, RakSessionId, OrderPaymentId, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' AND PaymentStatus = 1 AND PayMethodTypeId = '38' AND IsRakCronProcess = 0");

        // Initialize refund parameters
        $txnRefNo   = $rs->JazzRefNo; // Original transaction reference number
        $amount     = $rs->Amount; // Amount to refund in paisas (i.e., 1000 = 10 PKR)
        $merchantId = $MerchantID; // Your merchant ID
        $password   = $Password; // Merchant password
        $integritySalt = $HashKey; // Provided by JazzCash

        // Inquire payment.
        $INV_CURRENCY = $cCurr;
        $INV_AMOUNT = roundMe($amount * $cRate);


        // Prepare refund request payload
        $requestData1 = [
            'pp_MerchantID' => $merchantId,
            'pp_Password' => $password,
            'pp_TxnRefNo' => $txnRefNo,            
        ];

        $secretKey = $HashKey; // Provided by JazzCash
        $hashString = $secretKey.'';
        ksort($requestData1);

        foreach ($requestData1 as $key => $value) {
            $hashString .= '&' . $value;
        }

        $secureHash = hash_hmac('sha256', ltrim($hashString, '&'), $secretKey);
        $requestData1['pp_SecureHash'] = $secureHash; // Add secure hash to the data array

        // echo 'Invoice Id ' . $invId;
        // echo "<pre>";
        // print_r($requestData1);

        // Initialize cURL
        $curl1 = curl_init();

        curl_setopt_array($curl1, array(
            CURLOPT_URL => $JAZZCASH_HTTP_POST_URL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($requestData1),
        ));

        // Execute cURL request
        $response1 = curl_exec($curl1);
        $json = json_decode($response1);


        $detailsLogs	= str_replace("'",'',json_encode($response1));
		$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$invId','$detailsLogs')");
        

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

        // response code is ok
      
        // echo "<pre>";
        // print_r($json);
        // exit;

        
        if($json->pp_ResponseCode == 000 && $json->pp_PaymentResponseCode == 121 && $json->pp_Status == 'Completed'){
           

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
            // else if(checkInvoicesCountFile($paymentId,$objDBCD14) > 0){
                        
            //     $detailsLogs = ' Multiple Invoices with the indicator used in Invoice # ' . $paymentId . ' Please verify manually';
            //     $objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$paymentId','$detailsLogs')");

            //     debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$detailsLogs);

            //     $isReview = 1;
            //     $makePayment = false;
            //     $reason = $detailsLogs;
            //     failurePaymentEmailToAdmin($paymentId, $reason,$objDBCD14);
                
            // }
            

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

            include '../responsesuccess.php';
			exit;

            
        }
        else if($json->pp_ResponseCode == 110){
            
            echo $details = $json->pp_PaymentResponseMessage . " Invoice# " . $paymentId;
            debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
            exit;

            if($BASEURL != ''){
                echo "<script>window.location = '".$BASEURL."'</script>";
            }
        }
        else if($json->pp_ResponseCode == 199){
            
            echo $details = $json->pp_PaymentResponseMessage . " Invoice# " . $paymentId;
            debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
            exit;

            if($BASEURL != ''){
                echo "<script>window.location = '".$BASEURL."'</script>";
            }
        }
        else if($json->pp_ResponseCode == 000 && $json->pp_Status == 'Dropped'){
            
            //$details = $json->pp_ResponseMessage . " Invoice# " . $paymentId;
            //debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);

            if($BASEURL != ''){
                echo "<script>window.location = '".$BASEURL."'</script>";
            }
        }
        else{
             echo $details = $json->pp_PaymentResponseMessage . " Invoice# " . $paymentId;
            debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
            exit;
            
            if($BASEURL != ''){
                echo "<script>window.location = '".$BASEURL."'</script>";
            }
        }

    }
   
?>