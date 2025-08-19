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

$paymentId  = base64_decode($_GET['invId']);
$accKey 	= base64_decode($_GET['accKey']);

if($paymentId != '' && $paymentId != ''){
	
	$row = $objDBCD14->queryUniqueObject("SELECT A.ShippingFName,A.PaymentStatus,A.CryptoAmount,A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 AND A.PaymentMethod = '44' AND IsStore = '0' AND  IsRakCronProcess = 0 AND OrderPaymentId = $paymentId AND PKey = '$accKey' ");

	$arr = getEmailDetails($objDBCD14);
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
		
		
		// check amount of user and response rakbank payment amount is equal
		$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
		
		$amountCnvtAED = roundMe_2Digits($row->Amount * $rwCurr->ConversionRate);
		$amount = $row->Amount;
		$order_id = $row->OrderPaymentId;
		$transaction_id = '';
		$API_UserName = $row->APIUsername;
		$API_Password = $row->APIPassword;
		//$authorization = '';
		$shpFname = $row->ShippingFName;
		$shpEmail = $row->ShippingEmail;
		$responseRakPayment	= $row->CryptoAmount;
		
		
		$transactionId = date('Ymdhis');
		
		$process = true;
		
		if($process == true){
			
			$makePayment = true;
			$isMisMatch = 0;
			//var_dump($makePayment);
			
			//$arr[4] = 'ahmedjavedsw15@gmail.com';
			
			if (isset($row->CustomerId) && $row->CustomerId != '')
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
					
					$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' WHERE OrderPaymentId = '$paymentId'");
					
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

					//$details = " Cron Invoice Added " . $paymentId . " Please check statement";
					//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
					//debugInfo('7859995@gmail.com',$objDBCD14,$details);
				}
				else
				{
					
					$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5' WHERE OrderPaymentId = '$paymentId'");
					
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

?>