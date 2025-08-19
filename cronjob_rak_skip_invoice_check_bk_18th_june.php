<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

ini_set('memory_limit', '1024M');

include('include/php/config.php');

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

runEmails($objDBCD14);


$return = '';
//$objDBCD14->close();
/* backup the db OR just a table */
function runEmails($objDBCD14, $tables = '*')
{
	$rs = $objDBCD14->query("SELECT A.PaymentStatus,A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 AND A.PaymentMethod = '28' AND IsStore = '0' AND  IsRakCronProcess = 0 AND PaymentDtTm > (NOW() - INTERVAL 15 MINUTE)");
	
	// Send Email for ids to track the skip ID'S 
	// $rsIds = $objDBCD14->queryUniqueObject("SELECT GROUP_CONCAT(A.OrderPaymentId) as 'IDS' FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 AND PayMethodTypeId = '18' AND IsStore = '0' AND PaymentDtTm > (NOW() - INTERVAL 25 MINUTE)");
	// if(isset($rsIds->IDS)){
		
	// 	$ids = $rsIds->IDS;
	// 	CRONTEST('ahmedjavedsw15@gmail.com',$objDBCD14,$ids);
	// }
	
	
	$arr = getEmailDetails($objDBCD14);
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	
	$totalSkipInvoices = $objDBCD14->numRows($rs);	
	if($totalSkipInvoices > 0){
		while($row = $objDBCD14->fetchNextObject($rs))
		{	
			if(isset($row->OrderPaymentId) && $row->PaymentStatus == 1){
				
				$paymentId	=  $row->OrderPaymentId;
				$customerId = $row->CustomerId;
				$myCredits = $row->Credits;
				$INV_AMOUNT = $row->Amount;
				$INV_CURRENCY = $row->Currency;
				$INV_DT = $row->PaymentDtTm;
				$PAYMENT_METHOD = $row->PaymentMethod;
				$AUTO_FILL = $row->AutoPayment;
				$flat = $row->Flat;
				$vat = $row->Vat;
				$UNLOCKING_INV_ID = $row->UnlockInvoiceId;
				$fees = $row->Fee;
				$userName = $row->CustName;
				
				
				$amountCnvtAED = roundMe_2Digits($row->Amount * $rwCurr->ConversionRate);
				$amount = $row->Amount;
				$order_id = $row->OrderPaymentId;
				$transaction_id = '';
				$API_UserName = $row->APIUsername;
				$API_Password = $row->APIPassword;;
				//$authorization = '';
				$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);


				$url = "https://rakbankpay.gateway.mastercard.com/api/rest/version/61/merchant/{$API_UserName}/order/{$order_id}?apiOperation=RETRIEVE_ORDER";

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

				$json = json_decode(utf8_encode($response), true);
				
				$json = utf8_encode($response);
				$json = json_decode($json);
				
				
				$process = false;
				
				


				if(isset($json->transaction[1]->transaction->acquirer->transactionId)){
					
						$statusFinal  = isset($json->transaction[1]->order->status) ? $json->transaction[1]->order->status : '';
						$resultFinal  = isset($json->transaction[1]->result) ? $json->transaction[1]->result : '';
						$transactionId = isset($json->transaction[1]->transaction->acquirer->transactionId) ? $json->transaction[1]->transaction->acquirer->transactionId : '';
						
						$shpFname = cleanText($json->customer->firstName) . ' ' .cleanText($json->customer->lastName);
						
						$shpEmail = $row->PayerEmail;
						if(isset($row->UnlockUserEmail)){
							$shpEmail = $row->UnlockUserEmail;
						}
						
						$shpAddress = cleanText(isset($json->transaction[1]->billing->address->street) ? $json->transaction[1]->billing->address->street : '');
						$shpCity = cleanText(isset($json->transaction[1]->billing->address->city) ? $json->transaction[1]->billing->address->city : '');
						$shpState = cleanText(isset($json->transaction[1]->billing->address->stateProvince) ? $json->transaction[1]->billing->address->stateProvince : '');
						$shpZip = cleanText(isset($json->transaction[1]->billing->address->postcodeZip) ? $json->transaction[1]->billing->address->postcodeZip : '');
						$shpCountry = cleanText(isset($json->transaction[1]->billing->address->country) ? $json->transaction[1]->billing->address->country : '');
						
						
						$responseRakPayment = $json->transaction[1]->order->amount;
						
						$process = true;
				}
				else if(isset($json->transaction[0]->transaction->acquirer->transactionId)){
					
						$statusFinal  = isset($json->transaction[0]->order->status) ? $json->transaction[0]->order->status : '';
						$resultFinal  = isset($json->transaction[0]->result) ? $json->transaction[0]->result : '';
						$transactionId = isset($json->transaction[0]->transaction->acquirer->transactionId) ? $json->transaction[0]->transaction->acquirer->transactionId : '';
						
						$shpFname = cleanText($json->customer->firstName) . ' ' .cleanText($json->customer->lastName);
						
						$shpEmail = $row->PayerEmail;
						if(isset($row->UnlockUserEmail)){
							$shpEmail = $row->UnlockUserEmail;
						}
						
						$shpAddress = cleanText(isset($json->transaction[0]->billing->address->street) ? $json->transaction[0]->billing->address->street : '');
						$shpCity = cleanText(isset($json->transaction[0]->billing->address->city) ? $json->transaction[0]->billing->address->city : '');
						$shpState = cleanText(isset($json->transaction[0]->billing->address->stateProvince) ? $json->transaction[0]->billing->address->stateProvince : '');
						$shpZip = cleanText(isset($json->transaction[0]->billing->address->postcodeZip) ? $json->transaction[0]->billing->address->postcodeZip : '');
						$shpCountry = cleanText(isset($json->transaction[0]->billing->address->country) ? $json->transaction[0]->billing->address->country : '');
						
						$responseRakPayment = $json->transaction[0]->order->amount;
						
						$process = true;
				}
				/* else if(isset($json['transaction'][0]['transaction']['acquirer']['transactionId'])){
					
						$transactionId  = isset($json['transaction'][0]['transaction']['acquirer']['transactionId']) ? $json['transaction'][0]['transaction']['acquirer']['transactionId'] : '';
					
						$statusFinal  = isset($json['transaction'][0]['order']['status']) ? $json['transaction'][0]['order']['status'] : '';
						$resultFinal  = isset($json['transaction'][0]['result']) ? $json['transaction'][0]['result'] : '';
						
						$shpFname = cleanText($json['transaction'][0]['customer']['firstName']) . ' ' .cleanText($json['transaction'][0]['customer']['lastName']);
						
						$shpEmail = $row->PayerEmail;
						if(isset($row->UnlockUserEmail)){
							$shpEmail = $row->UnlockUserEmail;
						}
						
						$shpAddress = cleanText(isset($json['transaction'][0]['billing']['address']['street']) ? $json['transaction'][0]['billing']['address']['street'] : '');
						$shpCity = cleanText(isset($json['transaction'][0]['billing']['address']['city']) ? $json['transaction'][0]['billing']['address']['city'] : '');
						$shpState = cleanText(isset($json['transaction'][0]['billing']['address']['stateProvince']) ? $json['transaction'][0]['billing']['address']['stateProvince'] : '');
						$shpZip = cleanText(isset($json['transaction'][0]['billing']['address']['postcodeZip']) ? $json['transaction'][0]['billing']['address']['postcodeZip'] : '');
						$shpCountry = cleanText(isset($json['transaction'][0]['billing']['address']['country']) ? $json['transaction'][0]['billing']['address']['country'] : '');
						
						$responseRakPayment = $json['transaction'][0]['order']['amount'];
						$process = true;
				} */
				
				else{
					
					$message = 'Failed, payment is not paid! Please check manually';
				}
				
				if($process == true){
					
					$shpIp = getRealUserIp();
					$billFname = cleanText($shpFname);
					$billEmail = $shpEmail;
					$billAddress = cleanText($shpAddress);
					$billCity = cleanText($shpCity);
					$billState = cleanText($shpState);
					$billZip = cleanText($shpZip);
					$billCountry = cleanText($shpCountry);
					
					$makePayment = true;
					$isMisMatch = 0;
					//var_dump($makePayment);
					
					if (isset($row->CustomerId) && $row->CustomerId != '' && $transactionId != '' && $resultFinal == 'SUCCESS' && $statusFinal == 'CAPTURED')
					{
						
						$comments = cleanText($shpFname) . ' Credits added';
						
						if(checkFraudEmail($shpEmail,$objDBCD14) != 1){
	
							$reasonCard = checkFraudEmail($shpEmail,$objDBCD14);
							$isReview = 1;
							$makePayment = false;
							$reason = $message = 'Auto payment not added due to ('.$reasonCard.'),  please check Invoice# '.$paymentId.' manually';
							failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
						}
						else if(verifyMaxmind($paymentId,$objDBCD14) != 1){
											
							$isReview = 1;
							$makePayment = false;
							$reason = $message = 'Auto payment not added due to Suspicious activity has been seen on this IP ('.$_SERVER['REMOTE_ADDR'].') across MAXMIND minimum fraud customers,  please check Invoice# '.$paymentId.' manually';
							failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);
						}
						
						if($AUTO_FILL == '1' && $makePayment == true){
							
							$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0,IsRakCronProcess = 1 WHERE OrderPaymentId = '$paymentId'");
							
							invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
							
							if($UNLOCKING_INV_ID > 0){
								updateUnlockingWebInvoice($paymentId, $customerId, $objDBCD14);
							}
							
							// Check statement is already generated of this invoice with add funds. Run function only when its not generated.
							$checkstatement = $objDBCD14->queryUniqueObject("SELECT * FROM `tbl_gf_customer_statement` WHERE `Description` LIKE '%".$paymentId."%' AND `Description` LIKE '%Add Funds%' AND CustomerId = '".$customerId."'");

							if(!isset($checkstatement->HistoryId )){
								updateCustomerBalance($paymentId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
							}
								
							$ac = 1;
							$message = "Payment has been completed successfully";

							$details = " Cron Invoice Added " . $paymentId . " Please check statement";
							debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
							debugInfo('7859995@gmail.com',$objDBCD14,$details);
						}
						else
						{
							
							$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',PayerEmail = '$shpEmail',ShippingFname = '$shpFname',PMethdRespAmount = '$responseRakPayment' ,IsSkip = 0,IsRakCronProcess = 1  WHERE OrderPaymentId = '$paymentId'");
							
							invoiceEmail($arr[4], 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
						
							$message = "Payment has been completed successfully but has been marked as REVIEW! Please check manually";
							$ac = 0;
						}
					} 
					else{

						$message = 'Failed, payment is not paid! Please check manually';

						$reason = 'Auto payment not added due to some rakbank payment different response,  please check Invoice# '.$paymentId.' manually';
						//failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);

					}
				}
				else{
					$message = 'Failed, payment is not paid! Please check manually';
				}
			}
			
		}	
	}	
}

?>