<?php
if ($apiKey == $API_KEY && $ACTION == 'process')
{
	$feeType = $pMFee = $AUTO_PAYMENT = 0;
	$payer_email = '';
	$processPayment = true;
	$row = $objDBCD14->queryUniqueObject("SELECT APIUsername, APIPassword, APISignature, MassPaymentTime, Fee, FeeType, PaymentMethodId, AutoPayment
				FROM tbl_gf_payment_methods WHERE Username = '$pmntGWID' AND PayMethodTypeId = '2'");
	if (isset($row->PaymentMethodId) && $row->PaymentMethodId!= '')
	{
		$paymentMethodId = $row->PaymentMethodId;
		$apiUN = stripslashes($row->APIUsername);
		$apiPwd = stripslashes($row->APIPassword);
		$apiSign = stripslashes($row->APISignature);
		$massPayDays = $row->MassPaymentTime;
		$pMFee = $row->Fee;
		$feeType = $row->FeeType;
		$AUTO_PAYMENT = $row->AutoPayment;
	}
	else
	{
		$processPayment = false;
		$apiResult['ERROR'][] = array( 'MESSAGE' => 'Invalid PayPal ID!');
	}
	if($processPayment)
	{
		$info =  'USER='.$apiUN
				.'&PWD='.$apiPwd
				.'&SIGNATURE='.$apiSign
				.'&VERSION=94'
				.'&METHOD=GetTransactionDetails'
				.'&STARTDATE=2012-01-01T05:38:48Z'
				.'&ENDDATE=2030-01-01T05:38:48Z'
				.'&TRANSACTIONID='.$transID;
		$curl = curl_init('https://api-3t.paypal.com/nvp');
		curl_setopt($curl, CURLOPT_FAILONERROR, true);
		curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);		
		curl_setopt($curl, CURLOPT_POSTFIELDS,  $info);
		curl_setopt($curl, CURLOPT_HEADER, 0);
		curl_setopt($curl, CURLOPT_POST, 1);
		$rsBuyerStatus = curl_exec($curl);
		parse_str($rsBuyerStatus, $rsBuyerStatus);
		/*echo '<pre>';
		print_r($rsBuyerStatus);
		echo '</pre>';*/
		//$rsBuyerStatus['ACK'] = ''; //NEED TO REMOVE THIS LINE
		if(isset($rsBuyerStatus['ACK']) && $rsBuyerStatus['ACK'] == 'Failure')
		{
			$apiResult['ERROR'][] = array( 'MESSAGE' => $rsBuyerStatus['L_SHORTMESSAGE0'].' '.$rsBuyerStatus['L_LONGMESSAGE0']);
		}
		else
		{
			$transDtTm = str_replace('T', ' ', $rsBuyerStatus['ORDERTIME']);
			$transDtTm = str_replace('Z', '', $transDtTm);
			if($massPayDays != '0')
			{
				$currDtTm = setDtTmWRTYourCountry($objDBCD14);
				$days = daysBetweenTwoDates(trim($transDtTm), $currDtTm);
				if($days > $massPayDays)
				{
					$processPayment = false;
				}
			}
			if($processPayment)
			{
				//$rsBuyerStatus['PAYERSTATUS'] = 'verified'; //NEED TO REMOVE THIS LINE
				if($rsBuyerStatus['PAYERSTATUS'] == 'verified' || $rsBuyerStatus['PAYERSTATUS'] == 'unverified')
				{
					$info =  'USER='.$apiUN
							.'&PWD='.$apiPwd
							.'&SIGNATURE='.$apiSign
							.'&VERSION=94'
							.'&METHOD=TransactionSearch'
							.'&STARTDATE=2012-01-01T05:38:48Z'
							.'&ENDDATE=2030-01-01T05:38:48Z'
							.'&TRANSACTIONID='.$transID;
					$curl = curl_init('https://api-3t.paypal.com/nvp');
					curl_setopt($curl, CURLOPT_FAILONERROR, true);
					curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
					curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
					curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($curl, CURLOPT_POSTFIELDS,  $info);
					curl_setopt($curl, CURLOPT_HEADER, 0);
					curl_setopt($curl, CURLOPT_POST, 1);
					$result = curl_exec($curl);
				
					$result1 = $result;
					parse_str($result1, $result1);
			
					$result = explode("&", $result);
					
					foreach($result as $value){
						$value = explode("=", $value);
						$temp[$value[0]] = $value[1];
					}
					/*echo '<pre>';
					print_r($result1);
					echo '</pre>';*/
					$counter = intval(count($temp)/11);
					for($i = 0; $i < $counter; $i++)
					{
						//$timestamp		=    urldecode($result1["L_TIMESTAMP".$i]);
						//$timezone         =    urldecode($result1["L_TIMEZONE".$i]);
						//$type             =    urldecode($result1["L_TYPE".$i]);
						$payer_email		=    urldecode($result1["L_EMAIL".$i]);
						//$name             =    urldecode($result1["L_NAME".$i]);
						$transactionId		=    urldecode($result1["L_TRANSACTIONID".$i]);
						$ppPmntStatus       =    urldecode($result1["L_STATUS".$i]);
						$invAmount			=    urldecode($result1["L_AMT".$i]);
						$currency_code    	=    urldecode($result1["L_CURRENCYCODE".$i]);
						$fee_amount       	=    urldecode($result1["L_FEEAMT".$i]);
						$invCredits			=    urldecode($result1["L_NETAMT".$i]);
					}
/*
					$invCredits = 8; //NEED TO REMOVE THIS LINE
					$invAmount = 10; //NEED TO REMOVE THIS LINE
					$fee_amount = '2'; //NEED TO REMOVE THIS LINE
					$ppPmntStatus = 'Completed'; //NEED TO REMOVE THIS LINE
					$currency_code = 'USD'; //NEED TO REMOVE THIS LINE
					$transactionId = 'J4E7LJH798TJHYREJUTJH'; //NEED TO REMOVE THIS LINE*/
					if(($ppPmntStatus == 'Completed' || $ppPmntStatus == 'Cleared') && $currency_code == $currency && $transactionId != '')
					{
						$rs = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId AS PaymentId FROM tbl_gf_order_payments WHERE TransactionId = '$transactionId'");
						if (isset($rs->PaymentId) && $rs->PaymentId != '')
						{
							$apiResult['ERROR'][] = array( 'MESSAGE' => "Transaction ID - $transactionId has already been added in the system!");
						}
						else
						{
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
								$fee = $amountToBeDeducted = 0;
								
								/************************************* CHECK IN UNCLOKING WEBSITE IF TRANSACTION ID ALREADY EXISTS ***************************/
								$rwAPI = $objDBCD14->queryUniqueObject("SELECT UserName, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
								if(isset($rwAPI->SecretAPIKey) && $rwAPI->SecretAPIKey != '')
								{
									$ARR_KEYS = getDataEncKeys($objDBCD14);
									//$apiKey = decryptFormData($rwAPI->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]);
									$apiKey = $rwAPI->SecretAPIKey;
									$url = $rwAPI->SecretAPIKeyURL;
									$userName = encryptFormData($rwAPI->UserName, $ARR_KEYS[0], $ARR_KEYS[1]);
							
									$para = array();
									$para['transactionId'] = encryptFormData($transactionId, $ARR_KEYS[0], $ARR_KEYS[1]);

									$objUCurl = curl_init();
									curl_setopt($objUCurl, CURLOPT_HEADER, false );
									curl_setopt($objUCurl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
									@curl_setopt($objUCurl, CURLOPT_FOLLOWLOCATION, true );
									curl_setopt($objUCurl, CURLOPT_RETURNTRANSFER, true );
									if(is_array($para)):
										$vars = implode( '&', $para);
									endif;
									curl_setopt( $objUCurl, CURLOPT_URL, $url.'/inv_api/check_transactionID.php');
									curl_setopt( $objUCurl, CURLOPT_POST, true );
									curl_setopt( $objUCurl, CURLOPT_POSTFIELDS, $para);
									$response = curl_exec( $objUCurl );
									if (curl_errno($objUCurl) != CURLE_OK)
									{
										curl_error($objUCurl);
										curl_close($objUCurl);
									}
									else
									{
										curl_close($objUCurl);
										$arrResponse = json_decode($response, true);
									}
									if(isset($arrResponse['SUCCESS'][0]) && $arrResponse['SUCCESS'][0]['MESSAGE'] == '0') // Transaction NOT found
									{
										/* ============================== CHECK IF ANY FEE IS NOT SET ================================*/
										if(is_numeric($fee_amount) && $fee_amount < 0)
										{
											$fee = $invAmount * 0.05;
											$invCredits = roundMe($invAmount - $fee);
										}
										/* ============================== CHECK IF ANY FEE IS NOT SET ================================*/
										/* ============================== CHECK IF FEE TYPE IS FROM BACKEND ================================*/
										if($feeType == '1' && is_numeric($pMFee) && $pMFee > 0)
										{
											$fee = $invAmount * ($pMFee/100);
											$invCredits = roundMe($invAmount - $fee);
										}
										/*
										else
										{
											$fee = $fee_amount;
											$invCredits = roundMe($invAmount - $fee);
										}*/
										/* ============================== CHECK IF FEE TYPE IS FROM BACKEND ================================*/
										$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency,
											PaymentStatus, CustomerId, CustPhone, ShippingAmount, Fee, BillingFName, BillingLName, BillingPhone, BillingAddress, BillingState, 
											BillingCity, BillingZip, BillingCountry, UnlockInvoiceId, OrderToken, UnlockUserName, UnlockUserEmail, TransactionId, PayerEmail)
											VALUES ('$invCredits', '$invAmount', '$fName', '$lName', '$userEmail', '$paymentMethodId', '$currDtTm', 'USD', '1', '$customerId', 
											'$mobile', '0', '$fee', '$fName', '$lName', '$mobile', '$address', '$city', '$state', '$zip', '$countryId', '$invId', '$token',
											'$UNLOCK_USER_NAME', '$USER_EMAIL', '$transactionId', '$payer_email')");
										$eInvId = $objDBCD14->lastInsertedId();
		
										if ($AUTO_PAYMENT == '1')
										{
											// UPDATE STATUSES
											$rs = $objDBCD14->queryUniqueObject("SELECT OrderPrice AS Credits, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm,
												AutoPayment, B.PaymentMethod, UnlockInvoiceId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B 
												WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$eInvId' AND PaymentStatus = 1");
											if (isset($rs->CustomerId) && $rs->CustomerId != '')
											{
												$customerId = $rs->CustomerId;
												$myCredits = $rs->Credits;
												$INV_AMOUNT = $rs->Amount;
												$INV_CURRENCY = $rs->Currency;
												$INV_DT = $rs->PaymentDtTm;
												$PAYMENT_METHOD = $rs->PaymentMethod;
												$AUTO_FILL = $rs->AutoPayment;
												
												$arr = getEmailDetails($objDBCD14);
												if($AUTO_FILL == '1')
												{
													$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentStatus = '2' WHERE OrderPaymentId = '$eInvId'");
							
													invoiceEmail($arr[4], 'Admin', $eInvId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, '');
													$message = updateUnlockingWebInvoice($eInvId, $customerId, $objDBCD14, 'mass-paypal-inv-ipn');
													updateCustomerBalance($eInvId, $customerId, 'add', $objDBCD14);
													$apiResult['SUCCESS'][] = array( 'MESSAGE' => $message);
												}
												else
												{
													$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentStatus = '5' WHERE OrderPaymentId = '$eInvId'");
													invoiceEmail($arr[4], 'Admin', $eInvId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, '');
													$apiResult['SUCCESS'][] = array( 'MESSAGE' => "Payment has been completed successfully but has been marked as REVIEW! Please contact Admin!");
												}
											}
										}
									}
									else
									{
										if (isset($arrResponse['ERROR'][0]))
											$apiResult['ERROR'][] = array( 'MESSAGE' => htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']));
										if(isset($arrResponse['SUCCESS'][0]) && $arrResponse['SUCCESS'][0]['MESSAGE'] > 0) // Transaction NOT found	
											$apiResult['ERROR'][] = array( 'MESSAGE' => "Transaction ID $transactionId already exists in the system against invoice # ".$arrResponse['SUCCESS'][0]['MESSAGE'].", please contact Admin!");
											
									}
									
								}
								else
								{
									$apiResult['ERROR'][] = array( 'MESSAGE' => "Invalid API details!");
								}
							}
							else
							{
								$apiResult['ERROR'][] = array( 'MESSAGE' => "Invalid Customer details!");
							}
						}
					}
					else
					{
						$apiResult['ERROR'][] = array( 'MESSAGE' => "Transaction ID - $transactionId has not been paid yet!");
					}
				}
				else
				{
					$apiResult['ERROR'][] = array( 'MESSAGE' => 'Your payment is not a verified one, please contact admin!');
				}
			}
			else
			{
				$apiResult['ERROR'][] = array( 'MESSAGE' => 'Paypal transaction has been expired, please contact Admin!');
			}
		}
	}
}
?>