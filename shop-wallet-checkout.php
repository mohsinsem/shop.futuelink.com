<?php
require('include/php/startsession.php');
if(isset($_POST))
{
	include 'header_includes.php';

	// if($_SERVER['REMOTE_ADDR'] != '202.163.64.121'){
	// 	echo 'Wait please we are working';
	// 	exit;
	// }

	$userName_ENC = isset($_POST['business']) ? $purifier->purify(check_input($_POST['business'], $objDBCD14->dbh)) : '';
	$invId_ENC = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
	$credits_ENC = isset($_POST['credits']) ? $purifier->purify(check_input($_POST['credits'], $objDBCD14->dbh)) : '';
	//$amount_ENC = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
	//$fee_ENC = isset($_POST['fee']) ? $purifier->purify(check_input($_POST['fee'], $objDBCD14->dbh)) : '';
	$currency_ENC = isset($_POST['currency']) ? $purifier->purify(check_input($_POST['currency'], $objDBCD14->dbh)) : '';
	$token = isset($_POST['token']) ? $purifier->purify(check_input($_POST['token'], $objDBCD14->dbh)) : '';
	$apiKey_ENC = isset($_POST['ak']) ? $purifier->purify(check_input($_POST['ak'], $objDBCD14->dbh)) : '';
	$vat = isset($_POST['hdVat']) ? $purifier->purify(check_input($_POST['hdVat'], $objDBCD14->dbh)) : '';

	$uName_ENC = isset($_POST['uName']) ? $purifier->purify(check_input($_POST['uName'], $objDBCD14->dbh)) : '';
	$uEmail_ENC = isset($_POST['uEmail']) ? $purifier->purify(check_input($_POST['uEmail'], $objDBCD14->dbh)) : '';
	
	$paymentMethodId = isset($_POST['pMethod']) ? $purifier->purify(check_input($_POST['pMethod'], $objDBCD14->dbh)) : '0';
	$FUTUELINK_OTHER_API = isset($_POST['futuelink']) ? $purifier->purify(check_input($_POST['futuelink'], $objDBCD14->dbh)) : '0';
	$SuccessUrl = isset($_POST['successUrl']) ? $purifier->purify(check_input($_POST['successUrl'], $objDBCD14->dbh)) : '';
	
	$ARR_KEYS = getDataEncKeys($objDBCD14);
	
	$bFName = (isset($_POST['txtFName']) && $_POST['txtFName'] != '') ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : $purifier->purify(check_input($_POST['uName'], $objDBCD14->dbh));
	$bLName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
	$fullname = cleanText($bFName . ' ' . $bLName);
	$bEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
	$bPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : '';
	$addressCC = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
	$stateCC = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : 'No State';
	$cityCC = (isset($_POST['txtCity']) && $_POST['txtCity'] != '') ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : 'No City ';
	$zipCC =  (isset($_POST['txtZip']) && $_POST['txtZip'] != '') ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : 'No Zip';
	$countryISO = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
	$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
	$bPhone = '+'.$code.$bPhone;
	
	if($FUTUELINK_OTHER_API == '0')
	{
		$userName = decryptFormData($userName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		$invId = decryptFormData($invId_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		$credits = decryptFormData($credits_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		//$fee = decryptFormData($fee_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		//$amount = decryptFormData($amount_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		$currency = decryptFormData($currency_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		$apiKey = decryptFormData($apiKey_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		$uName = decryptFormData($uName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		$uEmail = decryptFormData($uEmail_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	}
	else if($FUTUELINK_OTHER_API == '1')
	{
		$userName = $userName_ENC;
		$invId = $invId_ENC;
		$credits = $credits_ENC;
		//$fee = decryptFormData($fee_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		//$amount = decryptFormData($amount_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
		$currency = $currency_ENC;
		$apiKey = $apiKey_ENC;
		$uName = $uName_ENC;
		$uEmail = $uEmail_ENC;
	}
	
	if($paymentMethodId > 0)
	{
		$rs = $objDBCD14->queryUniqueObject("SELECT CustomerId, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE UserName = '$userName'");
		
		
		if (isset($rs->CustomerId) && $rs->CustomerId != '')
		{	
			$customerId = $rs->CustomerId;
			$url = $rs->SecretAPIKeyURL;
			if(decryptFormData($rs->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]) == $apiKey)
			{
				$row = $objDBCD14->queryUniqueObject("SELECT ProductId, ProductName FROM tbl_gf_products WHERE ProductId = '1'");
				
				if (isset($row->ProductName) && $row->ProductName != '')
				{
					$prodId = $row->ProductId;
					$prodName = stripslashes($row->ProductName);
				}
				
				//$row = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, Username, PayMethodTypeId, APIUsername, APIPassword, APISignature, PaymentMethod, PayMethodTypeId, ShopFee ,Fee,Flat,RadarFee, MinCredits,MaxCredits,AllowCountryVat,FeeReal,FlatReal,FeeTax FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$paymentMethodId' AND DisablePaymentMethod = 0");
				

				$row = $objDBCD14->queryUniqueObject("SELECT tbl_gf_payment_methods.PaymentMethodId, Username, PayMethodTypeId, APIUsername, APIPassword, APISignature, PaymentMethod, PayMethodTypeId, ShopFee ,Fee,Flat,RadarFee, MinCredits,MaxCredits,AllowCountryVat,FeeReal,FlatReal,FeeTax FROM tbl_gf_payment_methods LEFT JOIN tbl_gf_customer_payment_methods as cm on tbl_gf_payment_methods.PaymentMethodId = cm.PaymentMethodId WHERE tbl_gf_payment_methods.PaymentMethodId = '$paymentMethodId' AND cm.CustomerId = '$customerId' AND DisablePaymentMethod = 0");

				if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
				{
					
					$paymentMethodId    = stripslashes($row->PaymentMethodId);
					$paymentMethodName    = stripslashes($row->PaymentMethod);

								
					$commFee = 0;
					if(isset($paymentMethodId)){
						$commFee = calculateAdminCommFee($paymentMethodId, $credits, $objDBCD14);
					}
					
					// Check if payment method is blocked in country
					$isPMethodBlocked = false;
					$checkIfPaymentMethodBlocked = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_countries WHERE ISO = '".$countryISO."'");

					if(isset($checkIfPaymentMethodBlocked->BlockedPMethodIds)){
						$explodePaymentMethodIds = explode(',',$checkIfPaymentMethodBlocked->BlockedPMethodIds);
						if (in_array($paymentMethodId, $explodePaymentMethodIds)) {
							$isPMethodBlocked = true;
						}
					}
					if($isPMethodBlocked == true){
						$msgCountry = $paymentMethodName . ' is blocked in ' .$checkIfPaymentMethodBlocked->Country . ', Please proceed again.';
						echo "<script>window.location.href = 'no_more_link.php?block_p_method=1&ct=".$msgCountry."'</script>";
						exit;
					}
	
	
					// Check Min Max Credit Limits.
					$minCredits = $row->MinCredits;
					$maxCredits = $row->MaxCredits;
					
					$redirectFile = $url.'/buycredits.php?';
					
					// CHECK MIN CREDITS RESTRICTION
					if(is_numeric($minCredits) && $minCredits > 0)
					{
						if($credits < $minCredits)
						{
							$urlRedirect = $redirectFile."mc=1&mic=".$minCredits;
							echo "<script>window.location = '".str_replace('&amp;','&',$urlRedirect)."'</script>";		
							exit;
						}
					}
					// CHECK MAX CREDITS RESTRICTION
					if(is_numeric($maxCredits) && $maxCredits > 0)
					{
						if($credits > $maxCredits)
						{
							$urlRedirect = $redirectFile."mc=1&mxc=".$maxCredits;
							echo "<script>window.location = '".str_replace('&amp;','&',$urlRedirect)."'</script>";
							exit;
						}
					}
					
					
					$accountId = $row->Username;
					$payTypeId = $row->PayMethodTypeId;
					$API_UserName = $row->APIUsername;
					$API_Password = $row->APIPassword;
					$API_Signature = $row->APISignature;
					$pmntMthd = $row->PaymentMethod;
					$paymentFee = $row->Fee;
					$flat = $row->Flat;
					$radarFee = $row->RadarFee;
					
					$allowCountryVat = isset($row->AllowCountryVat) ? $row->AllowCountryVat : 0;
					//over ride vat and vat percent if payment method Allow Country Vat is 0
					if($allowCountryVat == 0){
						$vatPercent = $vat = 0;
					}
					
					$vat = 0;
					$feeActual = $credits * ($row->FeeReal/100);
					$feeActual = $feeActual + $row->FlatReal;
					$flatPercent = $row->FeeTax;
					$vat = $feeActual * ($row->FeeTax/100);
					
					// Over riding it because I have changed the columns
					
					if($row->PaymentMethodId == 31){
						$API_UserName = $row->APIUsername;
						$API_Password = $row->APIPassword;
						$API_Signature = $row->APISignature;
					}
					//============================================== PAYMENT FEE =====================================//
					$fee = 0;
					if($paymentFee > 0)
						$fee = ($credits * $paymentFee)/100;
				
					$amount = $credits + $fee + $flat + $vat + $radarFee;
					$amount = roundMe_2Digits($amount);
					
					//============================================== PAYMENT FEE =====================================//
                    
					$rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, Comments, FirstName, LastName, UserName, Phone, Address, State, City, Zip, CountryId FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
					if(isset($rowUser->CustomerId) && $rowUser->CustomerId != '')
					{
						//	$IP = $_SERVER['REMOTE_ADDR'];
						$customerId = $rowUser->CustomerId;
						$fName = cleanText(stripslashes($rowUser->FirstName));
						$lName = cleanText(stripslashes($rowUser->LastName));
						$userEmail = $rowUser->UserName;
						$mobile = $rowUser->Phone;
						$address = cleanText($rowUser->Address);
						$state = cleanText($rowUser->State);
						$city = cleanText($rowUser->City);
						$zip = cleanText($rowUser->Zip);
						$countryId = $rowUser->CountryId;
			
						$currDtTm = setDtTmWRTYourCountry($objDBCD14);
						
						$amount	= $amount + $commFee;
						
						$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, 
									CustomerId, CustPhone, ShippingAmount, Fee, BillingFName, BillingLName, BillingPhone, BillingAddress, BillingState, BillingCity, BillingZip,
									BillingCountry, UnlockInvoiceId, OrderToken, UnlockUserName, UnlockUserEmail , Flat, Vat , FutueLinkOtherAPI, RadarFee, SuccessUrlOtherSite,OwnerFeeComm)
									VALUES ('$credits', '$amount', '$fName', '$lName', '$userEmail', '$paymentMethodId', '$currDtTm', 'USD', '1', '$customerId', '$mobile', '0',
									'$fee', '$fName', '$lName', '$mobile', '$address', '$city', '$state', '$zip', '$countryId', '$invId', '$token', '$uName', '$uEmail','$flat','$vat', '$FUTUELINK_OTHER_API', '$radarFee','$SuccessUrl','$commFee')");
								
						//checkKYCLimit($userEmail,$uEmail,$objDBCD14);
						
						$eInvId = $objDBCD14->lastInsertedId();
						
						// Update Shipping Info
						$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PayerEmail = '$bEmail', ShippingAddress = '$addressCC', ShippingFName = '$fullname', ShippingEmail = '$bEmail', ShippingState = '$stateCC', ShippingCity = '$cityCC' , ShippingZip = '$zipCC', CustPhone = '$bPhone', ShippingCountry = '$countryISO' WHERE OrderPaymentId = '$eInvId'");
						
						if($payTypeId == '1')
						{
							$autoFill = 0;
							/*
							$row = $objDBCD14->queryUniqueObject('SELECT AutoFillCredits FROM tbl_gf_users WHERE UserId = '.$_SESSION['GSM_FUS_UserId']);
							if (isset($row->AutoFillCredits) && $row->AutoFillCredits != '')
								$autoFill = $row->AutoFillCredits;
								*/
							$successRetPage = $baseURL.'dashboard.php';
							$cancelRetPage  = $baseURL.'order_cancelled.php';
							echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://www.paypal.com/cgi-bin/webscr' method='post'>
									<input type='hidden' name='rm' value='2' />
									<input type='hidden' name='no_shipping' value='2' />
									<input type='hidden' name='cmd' value='_xclick'>
									<input type='hidden' name='business' value='".$accountId."'>
									<input type='hidden' name='item_name' value='".$prodName."'>
									<input type='hidden' name='item_number' value='".$eInvId."'>
									<input type='hidden' name='amount' value=".$amount.">
									<input type='hidden' name='currency_code' value='USD'>
									<input type='hidden' name='charset' value='utf-8'>
									<input type='hidden' name='return' value='".$successRetPage."'>
									<input type='hidden' name='cancel_return' value='".$cancelRetPage."'>";
							/*
							if($autoFill == 1)
							{
								$notificationPage = $baseURL.'paymentnotification.php';
								echo "<input type='hidden' name='notify_url' value='".$notificationPage."'>";
							}
							else
							{
								$notificationPage = $baseURL.'paymentnotificationviaemailonly.php';
								echo "<input type='hidden' name='notify_url' value='".$notificationPage."'>";
							}*/
							echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
							exit;
						}					
						if($payTypeId == '31')// Stripe
						{
							$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 38");
							
							if (isset($row->IsLiveMode) && $row->IsLiveMode == '1'){

								if (isset($row->APIUsername) && $row->APIUsername != '')
								{
									$API_USERNAME = stripslashes($row->APIUsername); // This is secret key
									$API_PASSWORD = stripslashes($row->APIPassword); // This is Publich key
									
								}
							}
							else{
								if (isset($row->APIUsernameDev) && $row->APIUsernameDev != '')
								{
									$API_USERNAME = stripslashes($row->APIUsernameDev); // This is secret key
									$API_PASSWORD = stripslashes($row->APIPasswordDev); // This is Publich key
									
								}
							}
							
							require_once('stripe_new/keys.php');
							
							$UserName 	= $userEmail;
                    		$FirstName 	= $fName;
                    		$LastName 	= $lName;
                    		$Phone 		= $rowUser->Phone;
                    		$Address 	= $rowUser->Address;
                    		$City 		= $rowUser->City;
                    		$State 		= $rowUser->State;
                    		$Zip 		= $rowUser->Zip;
							
							//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PayerEmail = '$UserName',ShippingAddress = '$Address',ShippingFName = '$FirstName',ShippingEmail = '$userEmail',ShippingCity = '$City',ShippingZip = '$Zip',ShippingState = '$State', PaymentMethod = '38' WHERE OrderPaymentId = '$eInvId'");
							$orderId = date('ms');
							echo '<div>
								<form name="frmMyOrder" id="frmMyOrder" action="'.$BASE_URL.'stripe_new/index.php" method="POST">
									<input type="hidden" name="customer_email" value="'.$UserName.'"/>
									<input type="hidden" name="invId" value="'.$eInvId.'"/>
									<input type="hidden" name="order_id" value="'.$orderId.'"/>
									<input type="hidden" name="pMId" value="'.$payTypeId.'"/>
									<input type="hidden" name="isOtherWeb" value="1"/>
								</form>
							</div><script language="javascript" type="text/javascript">document.getElementById("frmMyOrder").submit();</script>';
							exit;
							
						}
						if($payTypeId == '32') //FomoPay - Binance Pay New
						  {
							  /* 
							include('phpqrcode/qrlib.php');
							$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 39");
							
							
							//Fomo order variables	
							$currencyCode = "BUSD";
							$notifyUrl = $BASE_URL.'notify_web_hook_other_sites.php';
							$returnUrl = $BASE_URL.'dashboard.php';
							$backUrl = $BASE_URL.'order_cancelled.php';
							$sourceOfFund = "BINANCEPAY";
							$order_number = $eInvId;
							$subject = 'Buy Credits Invoice# ' . $eInvId;
							$description = 'Buy Credits Invoice# ' . $eInvId;
							$mid = $rowPaymentMethod->APIUsername;
							$psk = $rowPaymentMethod->APIPassword;
							$auth_header = base64_encode($mid.":".$psk);
							$fomo_request_json_string = '{"mode":"DIRECT","orderNo":"'.$order_number.'","subMid":"00000000","subject":"'.$subject.'","description":"'.$description.'","amount":"'.$amount.'","currencyCode":"'.$currencyCode.'","notifyUrl":"'.$notifyUrl.'","returnUrl":"'.$returnUrl.'","backUrl":"'.$backUrl.'","sourceOfFund":"'.$sourceOfFund.'","transactionOptions": {"timeout":7200,"txnType":"WEB"}}';
						  
							$curl = curl_init();
							curl_setopt_array($curl, array(
							  CURLOPT_URL => "https://ipg.fomopay.net/api/orders",	//Hammad: Payment URL
							  CURLOPT_RETURNTRANSFER => true,
							  CURLOPT_ENCODING => "",
							  CURLOPT_MAXREDIRS => 10,
							  CURLOPT_TIMEOUT => 30,
							  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							  CURLOPT_CUSTOMREQUEST => "PUT",
							  CURLOPT_POSTFIELDS => $fomo_request_json_string,
							  CURLOPT_HTTPHEADER => array(
								"authorization: Basic ".$auth_header."",
								"cache-control: no-cache",
								"content-type: application/json"
							  ),
							));
							$fomo_response = curl_exec($curl);
							
							//print_r($fomo_response);
							$err = curl_error($curl);
							curl_close($curl);
						  
							if ($err) {
								echo "Error #:" . $err;
							} else {
								
								//parsing and displaying only primaryTransactionId
								$parsed = json_decode($fomo_response, true);
								
								//Generating QR Code for codeUrl
								$tempDir = "qrcodes/";
								$codeContents = $parsed['codeUrl'];
								$fileName = '005_file_'.time().'.png';
								$pngAbsoluteFilePath = $tempDir.$fileName;
								QRcode::png($codeContents, $pngAbsoluteFilePath);
								//Hammad: Remove saving file, instead display image using base64 data in variable $codeContents
								
								if($parsed['primaryTransactionId']){
									$isHideLink = 1;
									include('binance.php');
								}
							} */
							
							$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 41");
							$currencyBinance = isset($_POST['currencyBinance']) ? $_POST['currencyBinance'] : 'BUSD';
							
							if(!isset($_SESSION['currencyBinanceLink'])){
								$_SESSION['currencyBinanceLink'] = $currencyBinance;
							}
							
							$description = 'Futuelink Invoice# ' . $eInvId;
				   
						   $return_url = getBaseUrl().'callback_binance_other_webs.php?event=return';
						   $cancel_url = getBaseUrl().'callback_binance_other_webs.php?event=cancel';
						   $nonce = nonce();
						   $timestamp = round(microtime(true) * 1000);
						   $api_key = $rowPaymentMethod->APIUsername;
						   $secret_key = $rowPaymentMethod->APIPassword;
						   $currency = isset($_SESSION['currencyBinanceLink']) ? $_SESSION['currencyBinanceLink'] : 'USDT';
						   $shpIp = $_SERVER['REMOTE_ADDR'];
						   $productName = 'Credits Purchase';
						   
						   $merchantTradeNo = time();
						   
						   
						   $objDBCD14->execute("UPDATE tbl_gf_order_payments SET MerchantTradeNoBinance = '$merchantTradeNo' WHERE OrderPaymentId = '$eInvId'");
						 
						 
						   //$amount;
						   //exit;
						   
						   $response = create_order_binance($merchantTradeNo, $amount, $currency,$description,$productName,$eInvId,$return_url,$cancel_url,$nonce,$timestamp,$secret_key,$api_key);
						   
						   if($response['status'] == 'SUCCESS'){
							   
							   $checkoutUrl = $response['data']['checkoutUrl'];
							   $expireTime = $response['data']['expireTime'];
							   $expireTimeMinutes = date('m',$expireTime); 
							   echo '<script>window.location.href = "'.$checkoutUrl.'";</script>';
							   exit;
							   
						   }
							
						  }
						if($payTypeId == '24')
						{
						    // ==================================
							// Paytabs
							// ==================================
							
						    $urlMain = "https://$_SERVER[HTTP_HOST]/";
                            $siteUrl = "https://$_SERVER[HTTP_HOST]/";
                            
						    $UserName 	= $userEmail;
                    		$FirstName 	= $fName;
                    		$LastName 	= $lName;
                    		$Phone 		= $rowUser->Phone;
                    		$Address 	= $rowUser->Address;
                    		$City 		= $rowUser->City;
                    		$State 		= $rowUser->State;
                    		$Zip 		= $rowUser->Zip;
                    		
                    		 //$serverKey = 'SBJNL9LRKM-HZMWMHMLR6-Z2D2TZR9JN';
							$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = $paymentMethodId");
							$mode = $rowPaymentMethod->IsLiveMode;
							if($mode == 1){
								$serverKey = $rowPaymentMethod->APISignature;
								$profile_id = $rowPaymentMethod->APIUsername;
							}
							else{
								$serverKey = $rowPaymentMethod->APISignatureDev;
								$profile_id = $rowPaymentMethod->APIUsernameDev;
							}
							$amountDollar = $amount;
                    		 $url = 'https://secure.paytabs.com/payment/request';
                    		 $rstrctdCurrId = 2;
                        	 if($rstrctdCurrId > 0)
                                {
                                	$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
                                	if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
                                	{
                                		$cCurr = $rwCurr->CurrencyAbb;
                                		$cRate = $rwCurr->ConversionRate;
                                	}
                                	$INV_CURRENCY = $cCurr;
                        			$INV_AMOUNT = roundMe($amount * $cRate);
                        			$amount = number_format($INV_AMOUNT, 2);
                             }   
                              
							 //$profile_id = 48572;
                    		 $tran_type = 'sale';
                    		 $tran_class = 'ecom';
                    		 //$cart_id = '4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca';
                    		 $cart_id = date('YmdHis').'-'.$amountDollar;
                    		 $cart_description = $eInvId;
                    		 $Email 			= $UserName;
                    		 $cart_currency = 'AED';
                    		 //$callback = $siteUrl.'yourcallback.php';
                    		 //$return = $siteUrl.'paytabs_payments/response_paytabs_site.php';
							 
							 $idWithName = $customerId;
                    		 $return = $BASE_URL.'paytabs_payments/response_paytabs_site.php?text='.base64_encode($idWithName.'|'.$amount.'|'.$eInvId);
                    		 
                    		 $ch = curl_init();	
                    		 
                    		 $fields = array( 'profile_id'=>$profile_id
                    		 , 'tran_type'=>$tran_type 
                    		 , 'tran_class'=>$tran_class 
                    		 , 'cart_id'=>$cart_id 
                    		 , 'cart_description'=> 'Invoice# ' . $cart_description
                    		 , 'cart_currency'=>$cart_currency 
                    		 , 'cart_amount'=>$amount  
                    		 , 'callback'=>'' 
                    		 , 'return'=>$return,
                    			 "customer_details" => array (		            
                    				"street1" => $Address,  
                    				 "city" => $City,
                    				 "country" => "",
                    				 "email" =>  "",            
                    				 "full_name" =>  "",            
                    				 "name" =>  "",
                    				 "phone" => "",            
                    				 "state" => $state,
                    				 "province" => "ON",
                    				 "zip" => $Zip
                    			 ),
                    			 "shipping_details" => array (            
                    				"city" => $City,            
                    				"country" => "",            
                    				"email" =>  "",            
                    				"full_name" =>  "",            
                    				"name" =>  "",        
                    				"phone" => "",            
                    				"state" => $state,           
                    				"province" => "ON",			
                    				"street1" => $Address,            
                    				"zip" => $Zip
                    			 ));
                    		
                    		 $json_encode = json_encode($fields);
                    		
                    		 curl_setopt($ch, CURLOPT_URL, $url);
                    		 curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    		 curl_setopt($ch, CURLOPT_POST, 1);            //0 for a get request
                    		 curl_setopt($ch,CURLOPT_POSTFIELDS,$json_encode);
                    		 
                    		 $headers = array();
                    		 $headers[] = 'Authorization: '. $serverKey;
                    		 $headers[] = 'Content-Type: application/json';
                    		 curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    		 
                    		 $result = curl_exec($ch);
                    		 
                    		 $resultDecode = json_decode($result);
                    		
                    		 if (curl_errno($ch)) {
                    			 echo 'Error:' . curl_error($ch);
                    		 }
                    		 else{	
                    		    //session_start();  
                    		    //$_SESSION['amountPayTabs'] = $amountPayTabs;
                    		      
                    			header("location:".$resultDecode->redirect_url."");
                    		 }
                    		 curl_close($ch);
                    	   	 exit();
						}
						if($payTypeId == '9')
						{
							require_once ("paypalfunctions.php");
							// ==================================
							// PayPal Express Checkout Module
							// ==================================
							$_SESSION["E_Payment_Amount"] = $amount;
							$_SESSION["E_API_UserName"] = $API_UserName;
							$_SESSION["E_API_Password"] = $API_Password;
							$_SESSION["E_API_Signature"] = $API_Signature;
							$returnURL = $BASE_URL.'ppexpresscheckoutrvw.php';
							$cancelURL = $BASE_URL.'order_cancelled.php';
							//$amount = roundMe_2Digits($amount);
							$resArray = CallShortcutExpressCheckout ($amount, 'USD', "Sale", $returnURL, $cancelURL, $eInvId, $prodName);
							$ack = strtoupper($resArray["ACK"]);
							if($ack=="SUCCESS" || $ack=="SUCCESSWITHWARNING")
							{
								RedirectToPayPal ( $resArray["TOKEN"] );
							} 
							else  
							{
								//Display a user friendly Error on the page using any of the following error information returned by PayPal
								$ErrorCode = urldecode($resArray["L_ERRORCODE0"]);
								$ErrorShortMsg = urldecode($resArray["L_SHORTMESSAGE0"]);
								$ErrorLongMsg = urldecode($resArray["L_LONGMESSAGE0"]);
								$ErrorSeverityCode = urldecode($resArray["L_SEVERITYCODE0"]);
								
								echo "SetExpressCheckout API call failed. ";
								echo "Detailed Error Message: " . $ErrorLongMsg;
								echo "Short Error Message: " . $ErrorShortMsg;
								echo "Error Code: " . $ErrorCode;
								echo "Error Severity Code: " . $ErrorSeverityCode;
							}
						}
						else if($payTypeId == '18')
						{
							$rowPaymentMethodDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '28'");
							$mode = $rowPaymentMethodDetails->IsLiveMode;
							if($mode == 1){
								$API_UserName = $rowPaymentMethodDetails->APIUsername;
								$API_Password = $rowPaymentMethodDetails->APIPassword;
								$domainPayment = 'rakbankpay-nam.gateway';
								$version = '81';
							}
							else{
								$API_UserName = $rowPaymentMethodDetails->APIUsernameDev;
								$API_Password = $rowPaymentMethodDetails->APIPasswordDev;
								$domainPayment = 'rakbankpay-nam.gateway';
								$version = '81';
							}	
							
							$_SESSION['API_UserName'] = $API_UserName;
							$_SESSION['API_Password'] = $API_Password;
							
							
							$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
							
							$rstrctdCurrId = 2;
							if($rstrctdCurrId > 0)
							{
								$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
								if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
								{
									$cCurr = $rwCurr->CurrencyAbb;
									$cRate = $rwCurr->ConversionRate;
								}
								//$INV_AMOUNT = 1;
								$INV_AMOUNT = $finalAmount = roundMe_2Digits($amount * $cRate);
									
							}
							
							unset($_SESSION['session_id']);
							unset($_SESSION['session_version']);
			
							$curl = curl_init();
							
							// Maintain logs
							if($eInvId){
								$detailsLogs = 'Request has been initiated for payment to pay.';
								$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$eInvId','$detailsLogs')");
							}

							$prefix = "FT-";  // Prefix for your unique number
							//$uniqueNumber = $prefix . mt_rand(100000, 9999999).time().$invId;  // Random number between 100000 and 999999
							$uniqueNumber = strtoupper('FT-WEB-'.date('dM').$eInvId);  // Random number between 100000 and 999999
	

							$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/session';
							
							curl_setopt_array($curl, array(
							  CURLOPT_URL => $url_curl,
							  CURLOPT_RETURNTRANSFER => true,
							  CURLOPT_ENCODING => "",
							  CURLOPT_MAXREDIRS => 10,
							  CURLOPT_TIMEOUT => 30,
							  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							  CURLOPT_CUSTOMREQUEST => "POST",
							  //CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",

							  CURLOPT_POSTFIELDS => '{ "apiOperation": "INITIATE_CHECKOUT", "interaction": { "cancelUrl": "'.$BASE_URL.'", "merchant": { "name": "'.$bFName.'", "email": "'.$bEmail.'", "phone": "'.$bPhone.'" , "address": {"line1":"'.$addressCC.'"} },  "operation": "PURCHASE","displayControl": { "billingAddress": "HIDE", "shipping": "HIDE" }, "returnUrl": "'.$BASE_URL.'/rakbankLatestResponse.php" }, "billing" : { "address" : { "city": "'.$cityCC.'", "postcodeZip": "'.$zipCC.'" } } , "order": { "amount": "'.$INV_AMOUNT.'", "currency": "AED", "description": "Product purchase", "id": "'.$uniqueNumber.'" } }',
							  CURLOPT_HTTPHEADER => array(
								"authorization: Basic " . $authorization,
								"cache-control: no-cache",
								"content-type: application/json"
							  ),
							));
			
							$response = curl_exec($curl);
							$err = curl_error($curl);
			
							curl_close($curl);
			
							if ($err) {
							  echo "cURL Error #:" . $err;
							} else {
							  $response;
							}
			
							$responseDecode = json_decode($response);
						
							$session_id = $responseDecode->session->id;
							$version = $responseDecode->session->version;
			
							$_SESSION['session_id'] 		= $session_id;
							$_SESSION['session_version'] 	= $version;
							$_SESSION['amount'] 			= $amount;
							$_SESSION['fee'] 				= $fee;
							$_SESSION['currency'] 			= $currency;
							$_SESSION['invId_rakbank'] 		= $eInvId;
							$_SESSION['UserFullName'] 		= $fName . ' ' .$lName;
							
							$versionId 			= '';
							$successIndicator 	= '';

							if(isset($responseDecode->session)){
					
								$versionId			= $responseDecode->session->version;
								$successIndicator	= $responseDecode->successIndicator;
							}

							$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OrderNoCustom = '$uniqueNumber' , RakSessionId = '$session_id' , RakIndicator = '$successIndicator'  , RakPaymentVersion = '$versionId' WHERE OrderPaymentId = '$eInvId'");

							if($responseDecode->session->id){
								echo "<script>window.location = 'rakbank.php'</script>";
							}
							else{
								echo "<script>window.location = 'buycredits.php'</script>";
							}
						}
						if($payTypeId == '20')
						{
											
							$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '35'");
							$mode = $row->IsLiveMode;	
							$BASE_URL = getBaseUrl();

							$mode = $row->IsLiveMode;
							
							if($mode == 1){
								$API_USERNAME = stripslashes($row->APIUsername);
								$API_PASSWORD = stripslashes($row->APIPassword);
								$outlet_id    = stripslashes($row->APISignature);
								$API_KEY 	  = stripslashes($row->SecretAPIKey);
								$domainPayment = 'api-gateway.ngenius-payments.com';
							}
							else{
								$API_USERNAME = stripslashes($row->APIUsernameDev);
								$API_PASSWORD = stripslashes($row->APIPasswordDev);
								$outlet_id    = stripslashes($row->APISignatureDev);
								$API_KEY 	  = stripslashes($row->SecretAPIKeyDev);
								$domainPayment = 'api-gateway.sandbox.ngenius-payments.com';
							}
						

							$rstrctdCurrId = 2;
							if($rstrctdCurrId > 0)
							{
								$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
								if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
								{
									$cCurr = $rwCurr->CurrencyAbb;
									$cRate = $rwCurr->ConversionRate;
								}
								//$INV_AMOUNT = 1;
								$INV_AMOUNT = $finalAmount = roundMe_2Digits($amount * $cRate);
									
							}
							//$INV_AMOUNT = 10; 

								// Implementing Tokenization
								$apikey = $API_KEY;

								$ch1 = curl_init();
								curl_setopt_array($ch1, [
									CURLOPT_URL => 'https://'.$domainPayment.'/identity/auth/access-token',
									CURLOPT_POST => 1,
									CURLOPT_RETURNTRANSFER => true,
									CURLOPT_SSL_VERIFYPEER => false,
									CURLOPT_SSL_VERIFYHOST => false,
									CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
									CURLOPT_POSTFIELDS => "{\"NetworkInternational\":\"ni\"}",
									CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
									CURLOPT_HTTPHEADER => array(
										"accept: application/vnd.ni-identity.v1+json",
										"authorization: Basic ".$apikey,
										"content-type: application/vnd.ni-identity.v1+json"
									)
								]);
								$e = curl_exec($ch1);
								if(curl_error($ch1)) {
									exit(curl_error($ch1));
								}
								$ed = json_decode($e, true);
									
								$access_token = $ed['access_token'];
								
								curl_close ($ch1);
								// Creating Order
								$postData = new StdClass(); 
								$postData->action = "SALE"; 
								$postData->amount = new StdClass();
								$postData->amount->currencyCode = "AED"; 
								//$postData->amount->value = round($INV_AMOUNT) * 100; 
								/* $INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
								$INV_AMOUNT = number_format($INV_AMOUNT, 2);
								$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
								$finalAmount = $INV_AMOUNT * 100; 


								*/

								$callback = $BASE_URL.'callback_otherwebs.php';
								
								$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
								$INV_AMOUNT = number_format($INV_AMOUNT, 2);
								$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
								$finalAmount = $INV_AMOUNT * 100; 
								$postData->amount->value = intval(round($finalAmount));
								
								$postData->language = "en"; 
								$postData->emailAddress = $userEmail; 
								$postData->merchantAttributes = new StdClass();
								$postData->merchantAttributes->redirectUrl = $callback; 
								$postData->merchantAttributes->skipConfirmationPage = true; 
								$random_id = $invId;
								$invoiceConcat = 'Invoice-' . $invId;
								$postData->billingAddress = new StdClass();
								$postData->billingAddress->firstName = $fName; 
								$postData->billingAddress->lastName = $lName; 
								$postData->billingAddress->address1 = $address; 
								$postData->billingAddress->city = $city; 
								$postData->billingAddress->state = $state; 
								$postData->billingAddress->countryCode = $country; 
								$postData->merchantOrderReference = $invoiceConcat;
								$outlet = $outlet_id;
								$token  =  $access_token;
						
								$json = json_encode($postData);
								$ch = curl_init(); 
								curl_setopt($ch, CURLOPT_URL, "https://".$domainPayment."/transactions/outlets/".$outlet."/orders"); 
								curl_setopt($ch, CURLOPT_HTTPHEADER, array(
									"Authorization: Bearer ".$token, 
									"Content-Type: application/vnd.ni-payment.v2+json", 
									"x-dhru-callback: 912ec803b2ce49e4a541068d495ab570", 
									"Accept: application/vnd.ni-payment.v2+json")); 
								curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
								curl_setopt($ch, CURLOPT_POST, 1); 
								curl_setopt($ch, CURLOPT_POSTFIELDS, $json); 
								
								$output = json_decode(curl_exec($ch)); 


								$order_reference = $output->reference; 
								$order_paypage_url = $output->_links->payment->href; 
								$cardpay_url = $output->_embedded->payment[0]->_links->self->href;
								$_SESSION['cardpay_url'] 		= $cardpay_url;
								$_SESSION['order_reference'] 	= $order_reference;

								$_SESSION['redirect_invoice'] 	= 1;

								//$abc = $output->_links->payment->href;
								//header("Location:".$abc.'&slim=true');
								curl_close ($ch);	
								$parameters = '&invId='.$invId.'&token='.$token.'&order_reference='.$order_reference;
								$url_network = $order_paypage_url;
								if($cardpay_url){
									//header("Location: " . $order_paypage_url.'?ref='.$order_reference);
									echo "<script>window.location.href = '".$url_network."'</script>";
								}

						}
						if($payTypeId == '34')
						{
									
							$apiKey 	= $API_UserName;
							$apiVersion	= '2018-03-22';

							$ch = curl_init();
							curl_setopt($ch, CURLOPT_URL, "https://api.commerce.coinbase.com/charges/");
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
							$post = array(
								"name" => "E currency exchange",
								"description" => "Other webs payment Invoice " . $invId,
								"local_price" => array(
									'amount' => $credits,
									'currency' => 'USD'
								),
								"pricing_type" => "fixed_price",
								"metadata" => array(
									'customer_id' => $customerId,
									'name' => $fName . ' ' . $lName,
									'invoice_id' => $eInvId
								)
							);

							$post = json_encode($post);
							curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
							curl_setopt($ch, CURLOPT_POST, 1);

							$headers = array();
							$headers[] = "Content-Type: application/json";
							$headers[] = "X-Cc-Api-Key: " . $apiKey;
							$headers[] = "X-Cc-Version: " . $apiVersion;
							curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

							$result = curl_exec($ch);

							curl_close ($ch);
							$response = json_decode($result);


							if(isset($response->data->hosted_url)){
								$redirectUrl = $response->data->hosted_url;
							}
							else{
								$redirectUrl = $urlMain;
							}


							echo "<script>window.location.href = '".$redirectUrl."'</script>";
							exit;


						}

						if($payTypeId == '35'){

							// Gate IO
							$jsonId = base64_encode($eInvId);
							
							$tronUrl = $BASE_URL.'gate-io-currencies.php?invId='.$jsonId;
			
							echo "<script>window.location.href = '".$tronUrl."'</script>";
							exit;

						}
						
						if($payTypeId == '33'){
							
							$jsonId = base64_encode($eInvId);
							
							$tronUrl = $BASE_URL.'tron-laravel/tron-sdk/checkout?invId='.$jsonId;
			
							echo "<script>window.location.href = '".$tronUrl."'</script>";
							exit;
						}
						if($paymentMethodId == 46){
							$jsonId = base64_encode($eInvId);
							
							$tronUrl = $BASE_URL.'jazzcash-otherwebs.php?invId='.$jsonId;
			
							echo "<script>window.location.href = '".$tronUrl."'</script>";
							exit;
						}
					}
				}
				else
				{
					die("<br /><br />NO Payment Method allowed!");
				}
			}
			else
			{
				die("Invalid API Key");
			}
		}
		else
		{
			die("Invalid User!");
		}
	}
	else
	{
		die("Invalid Payment Method!");
	}
}
?>