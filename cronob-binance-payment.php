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
	
	$rs = $objDBCD14->query("SELECT A.MerchantTradeNoBinance, A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 AND A.PaymentMethod = '41' AND MerchantTradeNoBinance > 0 AND PaymentDtTm > (NOW() - INTERVAL 15 MINUTE)");
	
	$api_key = stripslashes($rowPayment->APIUsername);
	$secret_key = stripslashes($rowPayment->APIPassword);
    $timestamp = round(microtime(true) * 1000);
	$nonce = nonce();
	
	$totalSkipInvoices = $objDBCD14->numRows($rs);	
	if($totalSkipInvoices > 0){
		while($row = $objDBCD14->fetchNextObject($rs))
		{
			$mtno = $row->MerchantTradeNoBinance;
			$response = query_order_binance(base64_encode($mtno),$nonce,$timestamp,$secret_key,$api_key);
			$invId = $row->OrderPaymentId;
			
			$status = $response['status'];		
			
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsRakCronProcess = '1'  WHERE OrderPaymentId = '$invId'");
			
			if($status == 'FAIL'){
				echo 'Failed';
				exit;
			}
			else if($status == 'EXPIRED'){
				// Send Review Email

				$reason = 'Auto payment not added due to additional proof for Invoice# ' . $invId;
				failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $invId, $reason,$objDBCD14);
			}
			else if($status == 'SUCCESS'){
				
				//$msgEmail = 'Cron Run on Invoice# ' . $invId . ' ---------- ' . json_encode($response);
				//debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$msgEmail);
			
				$paymentStatus = $response['data']['status'];
				//$invId = $response['data']['invoiceNo'];
				
				if($paymentStatus == 'PAID'){
					
					$transactionId = $response['data']['prepayId'];
					$orderAmount = $response['data']['orderAmount'];
					$currency = $response['data']['currency'];
							
					// Check if transaction Id is already added.
					$rowTransaction = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId FROM tbl_gf_order_payments WHERE TransactionId = '" . $transactionId . "'");
					
					if(!isset($rowTransaction->OrderPaymentId)){
						
						$rs = $objDBCD14->queryUniqueObject("SELECT IsStore,BinanceCurrency,ShippingFName,A.Flat,A.Vat,OrderPrice AS Credits, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, 
						UnlockInvoiceId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' 
						AND PaymentStatus = 1 AND MerchantTradeNoBinance = '$mtno'");
					
						$isStore = $rs->IsStore;
						
						$customerId = $rs->CustomerId;
						$shpFname = $rs->ShippingFName;
						$rowPaymentMethod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 41");
						$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '" . $customerId . "'");
						$fees = 0;
						$netAmount = $INV_AMOUNT = $rs->Amount;
						$rstrctdCurrId = 2;
						$INV_CURRENCY = '$';
						$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
						$userName = $rs->CustName;
						$myCredits = $rs->Credits;
						$flat = $rs->Flat;
						$vat = $rs->Vat;
						$invCurrency = $rs->BinanceCurrency;
						$arr = getEmailDetails($objDBCD14);
						$paymentMtdName = $rowPaymentMethod->PaymentMethod;
				
						if($row){
							
							if($isStore == 1){
								// Store Order
										
								$rwCustomer = $objDBCD14->queryUniqueObject("SELECT SecretAPIKeyURL,UserName,FirstName,LastName FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
								
								$merchantName = $rwCustomer->FirstName . ' '. $rwCustomer->LastName;
								
								$cmnts = 'Order Invoice# ' . $invId;

								// Customer Email
								newMainSiteShopOrderEmailPayer($invId, $arr, $objDBCD14, '',$BASE_URL);
								
								// Admin Email
								newMainSiteShopOrderEmailAdmin($invId, $arr, $objDBCD14, '',$BASE_URL);
								
								// get store owners for the invoice.
								$arrayStoreIds = array();
								
								$rwStores = $objDBCD14->query("SELECT DISTINCT(StoreId) FROM `tbl_gf_store_order_payments` WHERE PaymentId = '$invId'");
								$rwStoresCount = $objDBCD14->numRows($rwStores);
								
								
								// Update invoice to paid
								$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentStatus = '2' , TransactionId = '$transactionId', IsRakCronProcess = '1'  WHERE OrderPaymentId = '$invId'");
								
								
								// Loop to get all stores Ids
								if($rwStoresCount > 0){
									foreach($rwStores as $singleOrder){
										$arrayStoreIds[] = $singleOrder->StoreId;
									}
								}
								$finalStoreIds = array_unique($arrayStoreIds);
								
								// Email to Store Owners
								foreach($finalStoreIds as $singleStoreId){
									
									// Add balance to store owner.
									updateCustomerBalanceForStoreOrder($invId, $singleStoreId, 'add-order-payment', $objDBCD14,'',$cmnts,'',2);
									
									// Store Owners
									newMainSiteShopOrderEmailStoreOwners($invId, $arr, $objDBCD14, '',$BASE_URL,$singleStoreId);
								}
								
								// After All emails sent then unset items from session
								//unset($_SESSION["CART_PRODUCTS_MAINWEB"]);
								
							}
							else{
									
								// Normal Invoice	
								$AUTO_FILL = $rowPaymentMethod->AutoPayment;
								$isMisMatch = 0;
								$PAYMENT_METHOD = $rowPaymentMethod->PaymentMethod;
								$INV_DT = date('Y-m-d H:i:s');
								
								$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
								$amountCnvtAED = roundMe_2Digits($INV_AMOUNT * $rwCurr->ConversionRate);
								$responseRakPayment = $amountCnvtAED;
								
								// New mismatch logic
								$differnce =  roundMe_2Digits(abs($orderAmount - $INV_AMOUNT));	
								if($differnce > 3){	
									$AUTO_FILL = 0;
									$isMisMatch = 1;
								}
		
								/* 
								
								Old Mis match logic
								if(round($orderAmount,2) != round($INV_AMOUNT,2)){
									$AUTO_FILL = 0;
									$isMisMatch = 1;
								} 
								*/
								
								// Check Currency Match
								/* if($currency != $invCurrency){
									$AUTO_FILL = 0;
									$isMisMatch = 1;
								} */
								
								if($AUTO_FILL == '1')
								{
									$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2', IsRakCronProcess = '1'  WHERE OrderPaymentId = '$invId'");
									invoiceEmail($arr[4], 'Admin', $invId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch,$flat,$vat);
									
									$message = "Credits Payment has been made successfully!";
									$comments = cleanText($shpFname) . ' Credits added';
									
									if($UNLOCKING_INV_ID > 0){
										updateUnlockingWebInvoice($invId, $customerId, $objDBCD14);
									}

									//updateUnlockingWebInvoice($invId, $customerId, $objDBCD14);
									updateCustomerBalance($invId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
									$ac = 1;

								}
								else
								{
									$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '5', IsRakCronProcess = '1'  WHERE OrderPaymentId = '$invId'");
									invoiceEmail($arr[4], 'Admin', $invId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 5, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseRakPayment,0,$flat,$vat);
									
									$message = "Payment has been completed successfully but has been marked as REVIEW!";
									$ac = 0;
								}
							}
							
							
							
							$details = " Cron Binance Invoice Added " . $invId . " Please check statement";
							debugInfo('ahmedjavedsw15@gmail.com',$objDBCD14,$details);
							debugInfo('7859995@gmail.com',$objDBCD14,$details);

						}
						
					}
				}
			}
		}
	}
}

?>
