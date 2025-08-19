<?php
require('include/php/startsession.php');
if(isset($_POST))
{
	include 'header_includes.php';
	$userName_ENC = isset($_POST['business']) ? $purifier->purify(check_input($_POST['business'], $objDBCD14->dbh)) : '';
	$invId_ENC = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
	$credits_ENC = isset($_POST['credits']) ? $purifier->purify(check_input($_POST['credits'], $objDBCD14->dbh)) : '';
	//$amount_ENC = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
	//$fee_ENC = isset($_POST['fee']) ? $purifier->purify(check_input($_POST['fee'], $objDBCD14->dbh)) : '';
	$currency_ENC = isset($_POST['currency']) ? $purifier->purify(check_input($_POST['currency'], $objDBCD14->dbh)) : '';
	$token = isset($_POST['token']) ? $purifier->purify(check_input($_POST['token'], $objDBCD14->dbh)) : '';
	$apiKey_ENC = isset($_POST['ak']) ? $purifier->purify(check_input($_POST['ak'], $objDBCD14->dbh)) : '';

	$uName_ENC = isset($_POST['uName']) ? $purifier->purify(check_input($_POST['uName'], $objDBCD14->dbh)) : '';
	$uEmail_ENC = isset($_POST['uEmail']) ? $purifier->purify(check_input($_POST['uEmail'], $objDBCD14->dbh)) : '';
	
	$paymentMethodId = isset($_POST['pMethod']) ? $purifier->purify(check_input($_POST['pMethod'], $objDBCD14->dbh)) : '0';
	$ARR_KEYS = getDataEncKeys($objDBCD14);
	$userName = decryptFormData($userName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$invId = decryptFormData($invId_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$credits = decryptFormData($credits_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	//$fee = decryptFormData($fee_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	//$amount = decryptFormData($amount_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$currency = decryptFormData($currency_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$apiKey = decryptFormData($apiKey_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$uName = decryptFormData($uName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$uEmail = decryptFormData($uEmail_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);

	if($paymentMethodId > 0)
	{
		$rs = $objDBCD14->queryUniqueObject("SELECT CustomerId, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE UserName = '$userName'");
		if (isset($rs->CustomerId) && $rs->CustomerId != '')
		{
			$customerId = $rs->CustomerId;
			if(decryptFormData($rs->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]) == $apiKey)
			{
				$row = $objDBCD14->queryUniqueObject("SELECT ProductId, ProductName FROM tbl_gf_products WHERE ProductId = '1'");
				
				if (isset($row->ProductName) && $row->ProductName != '')
				{
					$prodId = $row->ProductId;
					$prodName = stripslashes($row->ProductName);
				}
				
				$row = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, Username, PayMethodTypeId, APIUsername, APIPassword, APISignature, PaymentMethod, PayMethodTypeId, 
								ShopFee FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$paymentMethodId' AND DisablePaymentMethod = 0");
				
				if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
				{
					$accountId = $row->Username;
					$payTypeId = $row->PayMethodTypeId;
					$API_UserName = $row->APIUsername;
					$API_Password = $row->APIPassword;
					$API_Signature = $row->APISignature;
					$pmntMthd = $row->PaymentMethod;
					$paymentFee = $row->ShopFee;
					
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
		
					$amount = $credits + $fee;
					$amount = roundMe_2Digits($amount);
					//============================================== PAYMENT FEE =====================================//
                    
					$rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, Comments, FirstName, LastName, UserName, Phone, Address, State, City, Zip, CountryId 
									FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
					if(isset($rowUser->CustomerId) && $rowUser->CustomerId != '')
					{
			//			$IP = $_SERVER['REMOTE_ADDR'];
						$customerId = $rowUser->CustomerId;
						$fName = stripslashes($rowUser->FirstName);
						$lName = stripslashes($rowUser->LastName);
						$userEmail = $rowUser->UserName;
						$mobile = $rowUser->Phone;
						$address = $rowUser->Address;
						$state = $rowUser->State;
						$city = $rowUser->City;
						$zip = $rowUser->Zip;
						$countryId = $rowUser->CountryId;
			
						$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			
						$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, 
									CustomerId, CustPhone, ShippingAmount, Fee, BillingFName, BillingLName, BillingPhone, BillingAddress, BillingState, BillingCity, BillingZip,
									BillingCountry, UnlockInvoiceId, OrderToken, UnlockUserName, UnlockUserEmail)
									VALUES ('$credits', '$amount', '$fName', '$lName', '$userEmail', '$paymentMethodId', '$currDtTm', 'USD', '1', '$customerId', '$mobile', '0',
									'$fee', '$fName', '$lName', '$mobile', '$address', '$city', '$state', '$zip', '$countryId', '$invId', '$token', '$uName', '$uEmail')");
							
						//checkKYCLimit($userEmail,$uEmail,$objDBCD14);
						
						$eInvId = $objDBCD14->lastInsertedId();
				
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
							$rowPaymentMedhod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 31");
							$serverKey = $rowPaymentMedhod->APISignature;
							$profile_id = $rowPaymentMedhod->APIUsername;
							 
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
                        			$fees = ($amount * $row->Fee) / 100;
                        			$amount = $amount + $fees;
                        			$INV_AMOUNT = roundMe($amount * $cRate);
                        			$amountPayTabs = number_format($INV_AMOUNT, 2);
                        			
                             }   
                             
                    		 //$profile_id = 48572;
                    		 $tran_type = 'sale';
                    		 $tran_class = 'ecom';
                    		 //$cart_id = '4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca';
                    		 $cart_id = date('YmdHis').'-'.$amountPayTabs;
                    		 $cart_description = $userName . ' amount';
                    		 $Email 			= $UserName;
                    		 $cart_currency = 'AED';
                    		 //$callback = $siteUrl.'yourcallback.php';
                    		 //$return = $siteUrl.'paytabs_payments/response_paytabs_site.php';
							 
							 $idWithName = $customerId;
                    		 $return = $siteUrl.'paytabs_payments/response_paytabs_site.php?text='.base64_encode($idWithName.'|'.$amount.'|'.$eInvId);
                    		 
                    		 $ch = curl_init();
                    		 
                    		 $fields = array( 'profile_id'=>$profile_id
                    		 , 'tran_type'=>$tran_type 
                    		 , 'tran_class'=>$tran_class 
                    		 , 'cart_id'=>$cart_id 
                    		 , 'cart_description'=>$cart_description
                    		 , 'cart_currency'=>$cart_currency 
                    		 , 'cart_amount'=>$amountPayTabs  
                    		 , 'callback'=>'' 
                    		 , 'return'=>$return,
                    			 "customer_details" => array (		            
                    				"street1" => $Address,  
                    				 "city" => $City,
                    				 "country" => "",
                    				 "email" =>  $Email,            
                    				 "full_name" =>  $FirstName . ' ' .$LastName,            
                    				 "name" =>  $FirstName,
                    				 "phone" => $Phone,            
                    				 "state" => $state,
                    				 "province" => "ON",
                    				 "zip" => $Zip
                    			 ),
                    			 "shipping_details" => array (            
                    				"city" => $City,            
                    				"country" => "",            
                    				"email" =>  $Email,            
                    				"full_name" =>  $FirstName . ' ' .$LastName,            
                    				"name" =>  $FirstName,        
                    				"phone" => $Phone,            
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
							$_SESSION['API_UserName'] = $API_UserName;
							$_SESSION['API_Password'] = $API_Password;
							
							
							$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
							
							unset($_SESSION['session_id']);
							unset($_SESSION['session_version']);
			
							$curl = curl_init();
							
							$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session';
							// authorization Key will be generated base64_encode merchant.MerchantID:Password
							$random_id = $eInvId;
							curl_setopt_array($curl, array(
							  CURLOPT_URL => $url_curl,
							  CURLOPT_RETURNTRANSFER => true,
							  CURLOPT_ENCODING => "",
							  CURLOPT_MAXREDIRS => 10,
							  CURLOPT_TIMEOUT => 30,
							  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							  CURLOPT_CUSTOMREQUEST => "POST",
							  CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",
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
							
							if($responseDecode->session->id){
								echo "<script>window.location = 'rakbank.php'</script>";
							}
							else{
								echo "<script>window.location = 'buycredits.php'</script>";
							}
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