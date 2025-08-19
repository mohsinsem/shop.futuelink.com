<?php

require 'include/php/startsession.php';
require "include/php/config.php";

include $BACKEND_FOLDER . 'include/php/config.php';
include $BACKEND_FOLDER . 'include/php/functions.php';
include $BACKEND_FOLDER . "include/php/db_c_n_f_g.php";
include $BACKEND_FOLDER . "include/php/cd14db.class.php";
require_once $HTML_PURIFIER_TYPE == '0'
    ? 'include/php/htmlpurifier/library/HTMLPurifier.auto.php'
    : 'include/php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';

$urlMain = getBaseUrl();	
$BACKEND_FOLDER_LINK = $urlMain.$BACKEND_FOLDER;

//$urlMain = $BASE_URL;
$purifier = new HTMLPurifier();
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

$rowPayment = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '41'");

if (isset($rowPayment->APIUsername) && $rowPayment->APIUsername != '')
{
	$api_key = stripslashes($rowPayment->APIUsername);
	$secret_key = stripslashes($rowPayment->APIPassword);
	$nonce = nonce();
    $timestamp = round(microtime(true) * 1000);
	
	if (isset($_REQUEST['event']) && $_REQUEST['event'] == 'return') {
		
		$response = query_order_binance($_REQUEST['mtno'],$nonce,$timestamp,$secret_key,$api_key);
		//$responseEmail = json_decode(utf8_encode($response), true);
		//debuggingTransaction('ahmedjavedsw15@gmail.com', 123, 1,1,1,1,$objDBCD14,'Binance Response',$responseEmail);
				
		$invId = base64_decode($_REQUEST['invId']);
		$merchantTradeNo = base64_decode($_REQUEST['mtno']);
		
		$status = $response['status'];
		
		if($status == 'FAIL'){
			echo 'Failed';
			exit;
		}
		else if($status == 'SUCCESS'){
			
			$paymentStatus = $response['data']['status'];
			//$invId = $response['data']['invoiceNo'];
			
			if($paymentStatus == 'PAID'){
				$transactionId = $response['data']['prepayId'];
				
				// Check if transaction Id is already added.
				$rowTransaction = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId FROM tbl_gf_order_payments WHERE TransactionId = '" . $transactionId . "'");
				
				
				if(!isset($rowTransaction->OrderPaymentId)){
					
					$rs = $objDBCD14->queryUniqueObject("SELECT ShippingFName,A.Flat,A.Vat,OrderPrice AS Credits, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, 
							UnlockInvoiceId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' 
							AND PaymentStatus = 1 
							AND IsOtherWeb = 1 AND MerchantTradeNoBinance = '$merchantTradeNo'");
				
					if(!isset($rs)){
						echo "<script>window.location = '".$urlMain."'</script>";
						exit;
					}
					
					$customerId = $rs->CustomerId;
					$shpFname = $rs->ShippingFName;
					$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '" . $customerId . "'");
					$fees = $rs->Fee;
					$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
					$netAmount = $INV_AMOUNT = $rs->Amount;
					$rstrctdCurrId = 2;
					$INV_CURRENCY = '$';
					$userName = $rs->CustName;
					$myCredits = $rs->Credits;
					$flat = $rs->Flat;
					$vat = $rs->Vat;
					
					$paymentMtdName = $rowPayment->PaymentMethod;
				
					 if ($row) {
						 
							$AUTO_FILL = $rowPayment->AutoPayment;
							$isMisMatch = 1;
							$PAYMENT_METHOD = $rowPayment->PaymentMethod;
							$INV_DT = date('Y-m-d H:i:s');
							$arr = getEmailDetails($objDBCD14);
							
							$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
							$amountCnvtAED = roundMe_2Digits($INV_AMOUNT * $rwCurr->ConversionRate);
							$responseRakPayment = $amountCnvtAED;
							
							
							if($AUTO_FILL == '1')
							{
								$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2'  WHERE OrderPaymentId = '$invId'");
								
								invoiceEmail($arr[4], 'Admin', $invId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER_LINK, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,0,$flat,$vat);
								
								$message = "Credits Payment has been made successfully!";
								$comments = cleanText($shpFname) . ' Credits added';
								
								if($UNLOCKING_INV_ID > 0){
									updateUnlockingWebInvoice($invId, $customerId, $objDBCD14);
								}

								updateCustomerBalance($invId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
								$ac = 1;
							}
							else
							{
								$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5'  WHERE OrderPaymentId = '$invId'");
									invoiceEmail($arr[4], 'Admin', $invId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER_LINK, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,0,$flat,$vat);
								
								$message = "Payment has been completed successfully but has been marked as REVIEW!";
								$ac = 0;
							}
							
							
							$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL, UserName, FirstName, LastName, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
			
							$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
							checkKYCLimit($merchantName,$rwCustomer->UserName,$shpEmail,$objDBCD14,$invId,$INV_AMOUNT,$fees,$PAYMENT_METHOD);
							ReviewEmailLink($shpFname,$shpEmail,$invId,$objDBCD14);
							
							$details = "Actualy Response Binance Invoice Added " . $invId . " Please check statement";
							debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
							debugInfo('7859995@gmail.com',$objDBCD14,$details);


							if($rwCustomer->ReturnURL != '')
							{
								$url = stripslashes($rwCustomer->ReturnURL).'?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
							}
							else
							{
								$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
							}
							echo "<script>window.location = '".$url."'</script>";
							
						}
					else{
							echo '<script>document.location = "'.$urlMain.'login.php?msg=1";</script>';
					}
				}
				else{
	
					// No neeed of this else
					exit;

					$IP = $_SERVER['REMOTE_ADDR'];
					$arr = getEmailDetails($objDBCD14);
					$emailMsg = '<p style="background:#eb5d54; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> A recent transaction with Transacton Id: '.$transactionId.' which is already exist in system. Please check it in details to avoid duplication. </p> <br />
					
					Details of the attempt are below <br />
					
					<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
					<table width="98%" cellspacing="0" cellpadding="0" border="0">
						<tbody>
						   <tr>
							  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
								 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Attempted At:</p>
							  </td>
							  <td valign="top" align="left">
								 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.setDtTmWRTYourCountry($objDBCD14).'</p>
							  </td>
						   </tr>
						   <tr>
							  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
								 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">IP Address</p>
							  </td>
							  <td valign="top" align="left">
								 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$IP.'</p>
							  </td>
						   </tr>
						</tbody>
					</table>
					<br />
					</div>';
					
					sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Duplicate Transaction ID ' .$transactionId. ' ' .$arr[2], '', $emailMsg, $objDBCD14);
					
				}
			}
		}
	}
	
	if ($_REQUEST['event'] == 'cancel') {
	   // will work on it later
	}
	
}

?>
