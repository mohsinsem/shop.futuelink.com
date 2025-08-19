<?php
require('include/php/startsession.php');
//require("include/php/checkexpiry.php");
require("include/php/config.php");
include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER.'include/php/functions.php');
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
require_once $HTML_PURIFIER_TYPE == '0' ? 'include/php/htmlpurifier/library/HTMLPurifier.auto.php' : 'include/php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier(); 
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';
error_reporting(0);
$id = $_SESSION['GSM_FUS_ECustomerId'];

$rowUser = $objDBCD14->queryUniqueObject("SELECT A.* , B.Country  FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId = '$id'");

$fName 	   = 	$_SESSION['EFName'];
$lName 	   = 	$_SESSION['ELName'];
$userEmail = 	$_SESSION['EUserName'];

$UserName 	= $userEmail;
$FirstName 	= $fName;
$LastName 	= $lName;
$customerId = $rowUser->CustomerId;
$Phone 		= $rowUser->Phone;
$Address 	= $rowUser->Address;
$City 		= $rowUser->City;
$State 		= $rowUser->State;
$Zip 		= $rowUser->Zip;
$Country 	= $rowUser->Country;

if($_SESSION['gsmfsnShop_CSRFToken'] == $csrfTkn)
{
	
	if (isset($_REQUEST['btnBuyCredits']))
	{
			
		$baseURL = getBaseUrl();
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		$pckgId = isset($_POST['pckgId'])? $purifier->purify(check_input($_POST['pckgId'], $objDBCD14->dbh)) : '';
		$paymentMethod = $purifier->purify(check_input($_REQUEST['pMethod'], $objDBCD14->dbh));

		$rstrctdCurrId = $vatPercentage = 0;
		$rstrctdCurr = '';
		
		if (isset($paymentMethod) && $paymentMethod != '')
		{
			
			$rowPckg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_plans_packages_prices WHERE Id = '$pckgId'");
			
			$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$paymentMethod' AND DisablePaymentMethod = 0");
			
			
			$isStore = $rowPckg->IsStore;
			$credits = $rowPckg->Price;
			$noOfServices = $rowPckg->NoOfServices;
			$accountId = $row->Username;
			$percentage = $credits * ($row->Fee/100);
			$amount = roundMe($percentage + $credits);
			$payTypeId = $row->PayMethodTypeId;			
			$API_UserName = $row->APIUsername;
			$API_Password = $row->APIPassword;
			$API_Signature = $row->APISignature;
			$pmntMthd = $row->PaymentMethod;
			$paymentURL = $row->PaymentURL;
			$apiKey = $row->SecretAPIKey;
			$subPayTypeId = $row->PaymentMethodSubTypeId;
			$radarFee = $row->RadarFee;
			
			/***********************************************************************/
			if($row->Vat > 0)
			{
				$vatPercentage = $amount * ($row->Vat/100);
				$amount = roundMe($percentage + $credits + $vatPercentage + $radarFee);
			}
			/***********************************************************************/
		}
		else
		{
			echo "<br /><br />Wrong Payment Method" . '<br/>';
			echo '<button class="btn btn-primary" onclick="goBack()">Go Back</button>
					<script>
					function goBack() {
					  window.history.back();
					}
					</script>';
			exit;
		}		
		
		if($credits > 0 && $amount > 0)
		{
			
			$row = $objDBCD14->queryUniqueObject('SELECT FromName, SiteURL FROM tbl_gf_email_settings');
			if (isset($row->FromName) && $row->FromName != '')
			{
				$frmName = $row->FromName;
			}
			include($BACKEND_FOLDER."include/php/crypt.php");
			$crypt = new crypt;
			@$crypt->crypt_key($_SESSION['GSM_FUS_ECustomerId']);
			$encCredits = $credits;
			$encAmount = $amount;
			$token = rand_string(20);
			$paymentStatus = '1';
			
			$transactionID = $currDtTm = '';
			$id = $_SESSION['GSM_FUS_ECustomerId'];
			
			
			// This is to redirect the url to shop-invoices page when he buy credits
			$_SESSION['ShopInvoices'] 	= '/shop-invoices.php';
			$_SESSION['GoBack'] 		= $redirectFile;
			
			$shpFname = $fName . ' ' . $lName;
			$shpEmail = $UserName;
			$shpAddress = $Address;
			$shpState = $State;
			$shpCity = $City;
			$shpZip = $Zip;
			$shpCountry = $Country;
			$shpIp = getRealUserIp();
			$currDtTm = date('Y-m-d H:i:s');
			
			if(isset($_POST['pckgId'])){
				
				$redirectFile = 'package.php?id='.$_POST['pckgId'];
				$fName = $_POST['fname'];
				$lName = $_POST['lname'];
				$Address = $_POST['address'];
				$shpCity = $_POST['city'];
				$invId = $_POST['invoiceId'];
				$pckgId = $_POST['pckgId'];
				
				$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, CustomerId,TransactionId,PayerEmail,Fee,ShippingFName,ShippingEmail,ShippingAddress,ShippingState,ShippingCity,ShippingZip,ShippingCountry,ShippingIp,RadarFee,IsPckgPurchase) VALUES ('$encCredits', '$encAmount', '$fName', '$lName', '$shpEmail', '$paymentMethod', '$currDtTm', 'USD', '$paymentStatus', '$id', '$transactionID','$shpEmail','$percentage','$shpFname','$shpEmail','$shpAddress','$shpState','$shpCity','$shpZip','$shpCountry','$shpIp','$radarFee','$pckgId')");
				
				$invId = $objDBCD14->lastInsertedId();
				
				//echo "<script>window.location = 'invoice.php?id=".$invId."'</script>";
				//exit;
				
			}
			$arr = getEmailDetails($objDBCD14);
			/*
			if($invId != '')
			{
				invoiceEmail($_SESSION['UserEmail'], $_SESSION['UserName'], $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14);
			}
		    */
			
			
			if($payTypeId == '28')// Futue Wallet
			{
			   $ARR_KEYS = getDataEncKeys($objDBCD14);
			   $userBalance = 0;
			   if (isset($rowUser->Balance) && $rowUser->Balance != '')
			   {
				   // user balance
				$userBalance = decryptFormData($rowUser->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
			   }
			   $orderAmount = roundMe($encAmount);
			   $userBalance = roundMe($userBalance);
			   
			   if($orderAmount < $userBalance){
				   // If user have balance
				
				$comments = $rowUser->FirstName . ' ' . $rowUser->LastName . ' Purchased ' . $rowPckg->Title . ' Package.';
				//$transId = isset($_POST['txtTransactionId']) ? check_input($_POST['txtTransactionId'], $objDBCD14->dbh) : '';
				$pStatusId = 2;
				$pMethodId = 36;
				$fName = $rowUser->FirstName;
				$lName = $rowUser->LastName;
				$currDtTm = setDtTmWRTYourCountry($objDBCD14);
				$arrCurrDt = explode(' ', $currDtTm);
				$currDt = $arrCurrDt[0];
				$arr = getEmailDetails($objDBCD14);
				$userName = $rowUser->FirstName . ' ' . $rowUser->LastName;
				/********************************************************* ADDING CREDITS *******************************************/
				$rs = $objDBCD14->queryUniqueObject("SELECT OrderPrice AS Credits, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, B.PaymentMethod, 
										UnlockInvoiceId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' 
										AND PaymentStatus = 1 AND PayMethodTypeId = '28'");
				
				
				if (isset($rs->CustomerId) && $rs->CustomerId != '')
				{
					$customerId = $rs->CustomerId;
					$myCredits = $rs->Credits;
					$INV_AMOUNT = $rs->Amount;
					$INV_CURRENCY = $rs->Currency;
					$INV_DT = $rs->PaymentDtTm;
					$PAYMENT_METHOD = $rs->PaymentMethod;
					$AUTO_FILL = $rs->AutoPayment;
					$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
					$userName = '';
					$arr = getEmailDetails($objDBCD14);
				
					$merchantName = $fName . ' ' .$lName;
					
					$message = "Package has been purchased successfully!";
					$siteUrlWithMsg = $siteUrl.'invoice.php?id='.$invId.'&msg='.str_replace('','_',$message);		
					
					$transactionID = date('Ymdhis');
					$shpFname = cleanText($merchantName);
					$shpEmail = cleanText($rowUser->UserName);
					$shpAddress = cleanText($rowUser->Address);
					$shpCountry = $rowUser->CountryId;
					$shpState = cleanText($rowUser->State);
					$shpCity = cleanText($rowUser->City);
					$shpZip = cleanText($rowUser->Zip);
					$shpIp = getRealUserIp();
					
					$objDBCD14->execute("UPDATE tbl_gf_order_payments SET CustPhone = '$Phone',TransactionId = '$transactionID',PayerEmail = '$userEmail',ShippingFName = '$shpFname',ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',BillingFName = '$billFname',BillingEmail = '$billEmail',BillingAddress = '$billAddress',BillingState = '$billState',BillingCity = '$billCity',BillingZip = '$billZip',BillingCountry = '$billCountry',PayerEmail = '$shpEmail',Fee = '$fees', PaymentStatus = '2', IsPckgPurchase = '$pckgId' WHERE OrderPaymentId = '$invId'");
					
					//$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
					//$url = 'https://www.gsmfastest.com/invoice.php?id=' . $UNLOCKING_INV_ID . '&ac=' . $ac;
					
					
					$cmnts = 'Package Purchased ' . $rowPckg->Title . ' From Wallet';
					updateCustomerBalance($invId, $customerId, 'package-purchase', $objDBCD14,'',$cmnts,'',5);
					//unset($_SESSION['CART_PRODUCTS']);
					
					$arr = getEmailDetails($objDBCD14);
					$rstrctdCurrId = 2;
					if ($rstrctdCurrId > 0)
					{
						$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
						if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
						{
							$cCurr = $rwCurr->CurrencyAbb;
							$cRate = $rwCurr->ConversionRate;
						}
						$INV_CURRENCY = $cCurr;
						$netAmount = roundMe($INV_AMOUNT);
						$netAmount = number_format($netAmount, 2);
						
						$amountCnvtAED = roundMe($netAmount * $cRate);
						$amountCnvtAED = number_format($amountCnvtAED, 2);
						
					}
					//invoiceEmail($arr[4], 'Admin', $invId, $INV_AMOUNT, $INV_AMOUNT, $INV_CURRENCY, $currDtTm, $PAYMENT_METHOD, $objDBCD14, 8, $BACKEND_FOLDER, $shpEmail,'',0,$transactionID,'','',$amountCnvtAED,$amountCnvtAED,0,0,0);
					
					packageOrder($invId,$arr,$objDBCD14);
					
					// is its store package then add no of services in user table. infact update the column
					if($isStore == 1){
						$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = StoreNoOfProductsCanAdd + '$noOfServices' WHERE CustomerId = '$customerId';");
					}
					
					$objDBCD14->execute("INSERT INTO tbl_gf_users_packages_prices (PackageId, CustId, Price,InvId,IsStore) VALUES ('$pckgId', '$customerId', '$amount', '$invId', '$isStore')");
					
					//packageEmail($invId, $arr, $objDBCD14, '',$BASE_URL);
					
					echo "<script>window.location = '" . $siteUrlWithMsg . "'</script>";
				}
				//echo '<script>document.location = "' . $redirectUrl . '";</script>';
				
			   }
			   else{
				   echo "<script>window.location = 'package.php?id=".$pckgId."&msg_error=Dnt have enough balance in wallet to proceed this order.'</script>";
			   }
			}
			
			else if($payTypeId == '32'){ //FomoPay - Binance Pay
			
				$rowPaymentMedhod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 41");
				$currencyBinance = isset($_POST['currencyBinance']) ? $_POST['currencyBinance'] : 1;
				
				if(!isset($_SESSION['currencyBinanceLink'])){
					$_SESSION['currencyBinanceLink'] = $currencyBinance;
				}
				
				$description = 'Futuelink Package Purchase Invoice# ' . $invId;
	   
			   $return_url = getBaseUrl().'callback_binance_new_package.php?event=return';
			   $cancel_url = getBaseUrl().'callback_binance_new_package.php?event=cancel';
			   $nonce = nonce();
			   $timestamp = round(microtime(true) * 1000);
			   $api_key = $rowPaymentMedhod->APIUsername;
			   $secret_key = $rowPaymentMedhod->APIPassword;
			   $currency = isset($_SESSION['currencyBinanceLink']) ? $_SESSION['currencyBinanceLink'] : 'USDT';
			   $shpIp = $_SERVER['REMOTE_ADDR'];
			   $productName = $rowPckg->Title . ' package';
			   
			   $merchantTradeNo = time();
			   $objDBCD14->execute("UPDATE tbl_gf_order_payments SET MerchantTradeNoBinance = '$merchantTradeNo' WHERE OrderPaymentId = '$invId'");
			 
			   //$amount;
			   //exit;
			   
			   $response = create_order_binance($merchantTradeNo, $amount, $currency,$description,$productName,$invId,$return_url,$cancel_url,$nonce,$timestamp,$secret_key,$api_key);
			   
			   if($response['status'] == 'SUCCESS'){
				   
				   $checkoutUrl = $response['data']['checkoutUrl'];
				   $expireTime = $response['data']['expireTime'];
				   $expireTimeMinutes = date('m',$expireTime); 
				   echo '<script>window.location.href = "'.$checkoutUrl.'";</script>';
				   exit;
				   
			   }
			}
			else if($payTypeId == '8') //FomoPay - Binance Pay Ignore
			  {
				  
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsPckgPurchase = '$pckgId' WHERE OrderPaymentId = '$invId'");
				
				include('phpqrcode/qrlib.php');
			    $rowPaymentMedhod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 39");
				
				//Fomo order variables	
				$currencyCode = "BUSD";
				$notifyUrl = $BASE_URL.'notify_web_hook_package.php';
				$returnUrl = $BASE_URL.'dashboard.php';
				$backUrl = $BASE_URL.'order_cancelled.php';
				$sourceOfFund = "BINANCEPAY";
				$order_number = $invId;
				$subject = 'Package Purchase Invoice# ' . $invId;
				$description = 'Package Purchase Invoice# ' . $invId;
				$mid = $rowPaymentMedhod->APIUsername;
				$psk = $rowPaymentMedhod->APIPassword;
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
						include('binance.php');
						exit;
					}
				}
			  }
			else if($payTypeId == '17')
			{
				/***************************************** REDIRECTION TO OTHER PAYMENT WEBSITE ********************************************/
				if($subPayTypeId == '2' || $subPayTypeId == '22') // if payment type is Mass Payment or gsm tool credits transfer
				{
					echo "<script>window.location = 'invoice.php?id=".$invId."'</script>";
				}
				//============================= ENCRYPT DATA IN FORM ================================//
				$ARR_KEYS = getDataEncKeys($objDBCD14);
				//$apiKey = encryptFormData($apiKey, $ARR_KEYS[0], $ARR_KEYS[1]);
				$invId = encryptFormData($invId, $ARR_KEYS[0], $ARR_KEYS[1]);
				$cRate = '1';
				$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = '$myCurrency'");
				if (isset($rwCurr->ConversionRate) && $rwCurr->ConversionRate != '')
				{
					//$curcode = $rwCurr->Currency;
					$cRate = $rwCurr->ConversionRate;
				}
				$fee = $percentage + $vatPercentage;

				$credits = $credits / $cRate;
				$fee = 0;//$fee * $cRate;
				$amount = $amount / $cRate;
				
				$credits = encryptFormData(roundMe($credits), $ARR_KEYS[0], $ARR_KEYS[1]);
				$fee = encryptFormData(roundMe($fee), $ARR_KEYS[0], $ARR_KEYS[1]);
				$amount = encryptFormData(roundMe($amount), $ARR_KEYS[0], $ARR_KEYS[1]);
				$myCurrency = encryptFormData($myCurrency, $ARR_KEYS[0], $ARR_KEYS[1]);
				$token = encryptFormData($token, $ARR_KEYS[0], $ARR_KEYS[1]);
				$encAccountId = encryptFormData($accountId, $ARR_KEYS[0], $ARR_KEYS[1]);
				$encUName = encryptFormData($_SESSION['UserName'], $ARR_KEYS[0], $ARR_KEYS[1]);
				$encUEmail = encryptFormData($_SESSION['UserEmail'], $ARR_KEYS[0], $ARR_KEYS[1]);
				$paymentURL = $paymentURL.'/shop-product-pv.php';
				//============================= ENCRYPT DATA IN FORM ================================//

				echo "	<html><body><form name='frmMyOrder' id='frmMyOrder' action='".$paymentURL."' method='post'>
						<input type='hidden' name='business' value='".$encAccountId."'>
						<input type='hidden' name='ak' value='".$apiKey."'>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='credits' value=".$credits.">
						<input type='hidden' name='amount' value=".$amount.">
						<input type='hidden' name='fee' value=".$fee.">
						<input type='hidden' name='token' value=".$token.">
						<input type='hidden' name='uName' value=".$encUName.">
						<input type='hidden' name='uEmail' value=".$encUEmail.">
						<input type='hidden' name='uNameUser' value=".$_SESSION['UserFullName'].">
						<input type='hidden' name='currency' value='".$myCurrency."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmMyOrder').submit();</script>";
				exit;
			}
			
			if($payTypeId == '20')
			{
                $one = 1;
				$_SESSION['invId'] = $invId;
				echo "	<html><body><form name='frmMyOrder' id='frmMyOrder' action='bitmap_php.php' method='post'>
						<input type='hidden' name='business' value='".$encAccountId."'>
						<input type='hidden' name='ak' value='".$apiKey."'>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='credits' value=".$credits.">
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='rstrctdCurrId' value='".$rstrctdCurrId."'>
						<input type='hidden' name='amount' value=".$amount.">
						<input type='hidden' name='fee' value=".$fee.">
						<input type='hidden' name='token' value=".$token.">
						<input type='hidden' name='uName' value=".$encUName.">
						<input type='hidden' name='uEmail' value=".$encUEmail.">
						<input type='hidden' name='uNameUser' value=".$_SESSION['UserFullName'].">
					    <input type='hidden' name='newNetwork' value=".$one.">
						<input type='hidden' name='currency' value='".$myCurrency."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmMyOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '18')
			{
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsPckgPurchase = '$pckgId' WHERE OrderPaymentId = '$invId'");
				/***************************************** REDIRECTION TO OTHER PAYMENT WEBSITE ********************************************/
				//============================= ENCRYPT DATA IN FORM ================================//
				
								
				$rowPaymentMethodDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '28'");
				$mode = $rowPaymentMethodDetails->IsLiveMode;
				if($mode == 1){
					$API_UserName = $rowPaymentMethodDetails->APIUsername;
					$API_Password = $rowPaymentMethodDetails->APIPassword;
					$domainPayment = 'rakbankpay.gateway';
					$version = '61';
				}
				else{
					$API_UserName = $rowPaymentMethodDetails->APIUsernameDev;
					$API_Password = $rowPaymentMethodDetails->APIPasswordDev;
					$domainPayment = 'rakbankpay.gateway';
					$version = '56';
				}

				$_SESSION['API_UserName'] = $API_UserName;
				$_SESSION['API_Password'] = $API_Password;
				$_SESSION['UserFullName'] = $_SESSION['EUserName'];
				
				
				$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
				
				unset($_SESSION['session_id']);
				unset($_SESSION['session_version']);

				$curl = curl_init();
				
				$url_curl = 'https://'.$domainPaymen.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/session';
				//$url_curl = 'https://test-rakbankpay.mtf.gateway.mastercard.com/api/rest/version/61/merchant/'.$API_UserName.'/session';
				
				// authorization Key will be generated base64_encode merchant.MerchantID:Password
				$random_id = $invId;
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

				$_SESSION['session_id_pckg'] 		= $session_id;
				$_SESSION['session_version_pckg'] 	= $version;
				$_SESSION['amount_pckg'] 			= $amount;
				$_SESSION['fee_pckg'] 				= $percentage;
				$_SESSION['currency_pckg'] 			= $myCurrency;
				$_SESSION['invId_rakbank_pckg'] 	= $invId;
				
				if($responseDecode->session->id){
					echo "<script>window.location = 'package_rakbank.php'</script>";
				}
				else{
					echo "<script>window.location = '".$redirectFile."'</script>";
				}
			}
			
			/***************************************** REDIRECTION TO OTHER PAYMENT WEBSITE ********************************************/

			else if($payTypeId == '1')
			{
				$autoFill = 0;
				$row = $objDBCD14->queryUniqueObject('SELECT AutoFillCredits FROM tbl_gf_users WHERE UserId = '.$_SESSION['GSM_FUS_UserId']);
				if (isset($row->AutoFillCredits) && $row->AutoFillCredits != '')
					$autoFill = $row->AutoFillCredits;
					
				$successRetPage = $baseURL.'dashboard.php';
				$cancelRetPage  = $baseURL.'order_cancelled.php';
				$itmNm = 'Add Store Credits';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://www.paypal.com/cgi-bin/webscr' method='post'>
						<input type='hidden' name='rm' value='2' />
						<input type='hidden' name='no_shipping' value='2' />
						<input type='hidden' name='cmd' value='_xclick'>
						<input type='hidden' name='business' value='".$accountId."'>
						<input type='hidden' name='item_name' value='".$itmNm."'>
						<input type='hidden' name='item_number' value='".$invId."'>
						<input type='hidden' name='amount' value=".roundMe($amount).">
						<input type='hidden' name='currency_code' value='".$myCurrency."'>
						<input type='hidden' name='charset' value='utf-8'>
						<input type='hidden' name='return' value='".$successRetPage."'>
						<input type='hidden' name='cancel_return' value='".$cancelRetPage."'>";
				if($autoFill == 1)
				{
					$notificationPage = $baseURL.'paymentnotification.php';
					echo "<input type='hidden' name='notify_url' value='".$notificationPage."'>";
				}
				else
				{
					$notificationPage = $baseURL.'paymentnotificationviaemailonly.php';
					echo "<input type='hidden' name='notify_url' value='".$notificationPage."'>";
				}
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			elseif($payTypeId == '2')
			{
				invoiceEmail($_SESSION['UserEmail'], $_SESSION['UserName'], $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14);
				echo "<script>window.location = 'invoice.php?id=".$invId."'</script>";
			}
			else if($payTypeId == '5')
			{
				$autoFill = 0;
				$row = $objDBCD14->queryUniqueObject('SELECT AutoFillCredits FROM tbl_gf_users WHERE UserId = '.$_SESSION['GSM_FUS_UserId']);
				if (isset($row->AutoFillCredits) && $row->AutoFillCredits != '')
					$autoFill = $row->AutoFillCredits;
				$successRetPage = $baseURL.'order_placed.php';
				$cancelRetPage  = $baseURL.'order_cancelled.php';
				$itmNm = $frmName.' Credits';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://www.moneybookers.com/app/payment.pl' method='post'>
						<input type='hidden' name='pay_to_email' value='".$accountId."'>
						<input type='hidden' name='language' value='EN'>
						<input type='hidden' name='amount' value=".roundMe($amount).">
						<input type='hidden' name='currency' value='".$myCurrency."'>
						<input type='hidden' name='detail1_description' value='".$itmNm."'>
						<input type='hidden' name='detail1_text' value='".$itmNm."'>";
						if($autoFill == 1)
						{
							$notificationPage = $baseURL.'ipn_skrill.php?pId='.urlsafe_b64encode($invId);
							echo "<input type='hidden' name='status_url' value='".$notificationPage."'>";
						}
				echo "	</body></html></form><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '9')
			{
				require_once ("paypalfunctions.php");
				// ==================================
				// PayPal Express Checkout Module
				// ==================================
				
				//'------------------------------------
				//' The paymentAmount is the total value of 
				//' the shopping cart, that was set 
				//' earlier in a session variable 
				//' by the shopping cart page
				//'------------------------------------
				
				$_SESSION["Payment_Amount"] = $amount;
				$_SESSION["API_UserName"] = $API_UserName;
				$_SESSION["API_Password"] = $API_Password;
				$_SESSION["API_Signature"] = $API_Signature;
				
				//'------------------------------------
				//' The currencyCodeType and paymentType 
				//' are set to the selections made on the Integration Assistant 
				//'------------------------------------
				//$myCurrency = "USD";
				
				//'------------------------------------
				//' The returnURL is the location where buyers return to when a
				//' payment has been succesfully authorized.
				//'
				//' This is set to the value entered on the Integration Assistant 
				//'------------------------------------
				$returnURL = $baseURL.'ppexpresscheckoutrvw.php';
				
				//'------------------------------------
				//' The cancelURL is the location buyers are sent to when they hit the
				//' cancel button during authorization of payment during the PayPal flow
				//'
				//' This is set to the value entered on the Integration Assistant 
				//'------------------------------------
				$cancelURL = $baseURL.'order_cancelled.php';
				
				//'------------------------------------
				//' Calls the SetExpressCheckout API call
				//'
				//' The CallShortcutExpressCheckout function is defined in the file PayPalFunctions.php,
				//' it is included at the top of this file.
				//'-------------------------------------------------
				$amount = roundMe_2Digits($amount);
				$resArray = CallShortcutExpressCheckout ($amount, $myCurrency, "Sale", $returnURL, $cancelURL, $invId, 'Add Store Credits');
				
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
			else if($payTypeId == '10') // DAL PAY
			{
				$itmNm = $frmName.' Credits';
				$val = $invId.'|'.$paymentMethod;
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://secure.dalpay.is/cgi-bin/order2/processorder1.pl' method='post'>
						<INPUT NAME='mer_id' TYPE='HIDDEN' VALUE='".$accountId."'>
						<INPUT NAME='pageid' TYPE='HIDDEN' VALUE='1'>
						<INPUT NAME='cust_country_code' TYPE='HIDDEN' VALUE='".$myCurrency."'>
						<INPUT NAME='cust_email' TYPE='HIDDEN' VALUE='".$_SESSION['UserEmail']."'>
						<INPUT NAME='item1_desc' TYPE='HIDDEN' VALUE='".$itmNm."'>
						<INPUT NAME='item1_price' TYPE='HIDDEN' VALUE='".roundMe($amount)."'>
						<INPUT NAME='item1_qty' TYPE='HIDDEN' VALUE='1'>
						<INPUT NAME='user1' TYPE='HIDDEN' VALUE='".$itmNm."'>
						<INPUT NAME='user2' TYPE='HIDDEN' VALUE='$val'>";
				echo "	</body></html></form><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '31')// STRIPE
			{
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsPckgPurchase = '$pckgId' WHERE OrderPaymentId = '$invId'");
				$itmNm = $frmName.' Credits';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='stripe_new/index.php' method='post'>
						<input type='hidden' name='pckg_id' value='".$pckgId."'/>
						<input type='hidden' name='amount' value='".$amount."'/>
						<input type='hidden' name='service' value='".$itmNm."'/>
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='email' value='".$UserName."'>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='currency' value='".$myCurrency."'/>";						
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '12')// PAYPAL PRO
			{
				$itmNm = $frmName.' Credits';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='paypalpro.php' method='post'>
						<input type='hidden' name='amount' value='".$amount."'/>
						<input type='hidden' name='service' value='".$itmNm."'/>
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='currency' value='".$myCurrency."'/>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '13') // WORLD PAY
			{
				$itmNm = $frmName.' Credits';
				$val = $invId.'|'.$paymentMethod;
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://secure.worldpay.com/wcc/purchase' method='post'>
						<INPUT NAME='instId' TYPE='HIDDEN' VALUE='".$accountId."'>
						<input type='hidden' name='cartId' value='".$invId."'>
						<INPUT NAME='currency' TYPE='HIDDEN' VALUE='".$myCurrency."'>
						<INPUT NAME='desc' TYPE='HIDDEN' VALUE='".$itmNm."'>
						<INPUT NAME='amount' TYPE='HIDDEN' VALUE='".roundMe($amount)."'>
						<INPUT NAME='name' TYPE='HIDDEN' VALUE='".$itmNm."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '14')// BITMAP
			{
				$itmNm = $frmName.' Credits';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='bitmap_php.php' method='post'>
						<input type='hidden' name='amount' value='".$amount."'/>
						<input type='hidden' name='service' value='".$itmNm."'/>
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='rstrctdCurrId' value='".$rstrctdCurrId."'>
						<input type='hidden' name='currency' value='".$myCurrency."'/>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '15')// URL REDIRECTION
			{
				echo "<script>window.location.href = '".$accountId."'</script>";
			}
			else if($payTypeId == '21') // WALLETES.COM
			{
				$merchanturl = "https://walletes.com/merchant/index.php";
				
				$curcode = 'USD';
				//$amount = 10.10;
				$description = 'Invoice #' . $invId;
				$cRate = '1';
				if($rstrctdCurrId > 0)
				{
					$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = '$myCurrency'");
					$cRate = $rwCurr->ConversionRate;
					$INV_AMOUNT = roundMe_2Digits($amount/$cRate);
				}

/*
				$siteaddress = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
				$cancelurl = $siteaddress . "?status=cancel";
				$successurl = $siteaddress . '?status=success&invoiceid=' . ($invoiceid);
*/
				$successurl = $baseURL.'walletes-ipn.php?status=success&invoiceid='.$invId;
				$cancelurl  = $baseURL.'walletes-ipn.php?status=cancel&invoiceid='.$invId;
				$itmNm = 'Add Store Credits';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://walletes.com/merchant/index.php' method='post'>
						<input type='hidden' name='cancelurl' value='".$cancelurl."' />
						<input type='hidden' name='walletes' value='1' />
						<input type='hidden' name='successurl' value='$successurl' />
						<input type='hidden' name='merchantkey' value='".$API_UserName."' />
						<input type='hidden' name='currency' value='".$curcode."' />
						<input type='hidden' name='item' value='".$description."' />
						<input type='hidden' name='customid' value='".$invId."' />
						<input type='hidden' name='amount' value='".$INV_AMOUNT."' />";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '16')
			{
				// BTC payment Start
				DEFINE('PATH', __DIR__);

				//$http = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') ? 'https' : 'http';
				//DEFINE('SITE_URL',$http.'://'.$_SERVER['SERVER_NAME']);
				DEFINE("CRYPTOBOX_PHP_FILES_PATH", PATH."/btc/lib/");
				DEFINE("CRYPTOBOX_IMG_FILES_PATH", $BASE_URL."/btc/images/");
				DEFINE("CRYPTOBOX_JS_FILES_PATH", $BASE_URL."/btc/js/");
				DEFINE("CRYPTOBOX_LANGUAGE_HTMLID", PATH."/btc/alang");
				DEFINE("CRYPTOBOX_COINS_HTMLID", PATH."/btc/acoin");
				DEFINE("CRYPTOBOX_PREFIX_HTMLID", "acrypto_");

				require_once(CRYPTOBOX_PHP_FILES_PATH . "cryptobox.class.php");

				$userID = $_SESSION['GSM_FUS_UserId'];
				$userFormat	= "COOKIE";
				$orderID = $invId;
				$_SESSION['GTL_INVOICE_ID'] = $invId;
				$amountUSD = $_POST['grdTotal'];
				$period	= "NOEXPIRY";
				$def_language = "en";
				$def_coin = "bitcoin";
				$coins = array('bitcoin');
				$all_keys = array("bitcoin" => array("public_key" => "47529AAkW9ofBitcoin77BTCPUBMYASD85vpmiHZRmBCf5zk1H", "private_key" => "47529AAkW9ofBitcoin77BTCPRVcSynjwI1wGCWA1BbWuQvKb6"));
				$def_coin = strtolower($def_coin);
			//	echo '<br><br>';
				//echo PATH."<pre>";
				//print_r($_SESSION);
				//echo "</pre>";
			   
				if (!in_array($def_coin, $coins)) $coins[] = $def_coin;
				foreach($coins as $v)
				{
					if (!isset($all_keys[$v]["public_key"]) || !isset($all_keys[$v]["private_key"])) die("Please add your public/private keys for '$v' in \$all_keys variable");
					elseif (!strpos($all_keys[$v]["public_key"], "PUB"))  die("Invalid public key for '$v' in \$all_keys variable");
					elseif (!strpos($all_keys[$v]["private_key"], "PRV")) die("Invalid private key for '$v' in \$all_keys variable");
					elseif (strpos(CRYPTOBOX_PRIVATE_KEYS, $all_keys[$v]["private_key"]) === false)
						die("Please add your private key for '$v' in variable \$cryptobox_private_keys, file /lib/cryptobox.config.php.");
				}
				$coinName = cryptobox_selcoin($coins, $def_coin);
				$public_key  = $all_keys[$coinName]["public_key"];
				$private_key = $all_keys[$coinName]["private_key"];

				$options = array(
					"public_key"  	=> $public_key,	// your public key from gourl.io
					"private_key" 	=> $private_key,	// your private key from gourl.io
					"webdev_key"  	=> "", 			// optional, gourl affiliate key
					"orderID"     	=> $orderID, 		// order id or product name
					"userID"      	=> $userID, 		// unique identifier for every user
					"userFormat"  	=> $userFormat, 	// save userID in COOKIE, IPADDRESS, SESSION  or MANUAL
					"amount"   	  	=> 0,			// product price in btc/bch/bsv/ltc/doge/etc OR setup price in USD below
					"amountUSD"   	=> $amountUSD,	// we use product price in USD
					"period"      	=> $period, 		// payment valid period
					"language"	  	=> $def_language  // text on EN - english, FR - french, etc
				);

				//print_r($options);
				// Initialise Payment Class
				$box = new Cryptobox ($options);

				// coin name
				$coinName = $box->coin_name();
				echo "<!DOCTYPE html>";
				echo '<html lang="en">';
				echo '<head>';
				echo '<meta charset="utf-8">
					  <meta name="viewport" content="width=device-width, initial-scale=1">
					  <meta http-equiv="X-UA-Compatible" content="IE=edge">
					  <meta name="description" content="">
					  <title>Payment Box</title>';
				echo '<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" crossorigin="anonymous">';
				echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js" crossorigin="anonymous"></script>
					  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js" crossorigin="anonymous"></script>
					  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" crossorigin="anonymous"></script>
					  <script defer src="https://use.fontawesome.com/releases/v5.12.0/js/all.js" crossorigin="anonymous"></script>
					  <script src="'.$BASE_URL.'/btc/js/support.min.js" crossorigin="anonymous"></script>';
				echo '<style>
						html { font-size: 14px; }
						@media (min-width: 768px) { html { font-size: 16px; } .tooltip-inner { max-width: 350px; } }
						.mncrpt .container { max-width: 980px; }
						.mncrpt .box-shadow { box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .05); }
						img.radioimage-select { padding: 7px; border: solid 2px #ffffff; margin: 7px 1px; cursor: pointer; box-shadow: none; }
						img.radioimage-select:hover { border: solid 2px #a5c1e5; }
						img.radioimage-select.radioimage-checked { border: solid 2px #7db8d9; background-color: #f4f8fb; }
					</style>';
				echo '</head>';
				echo '<body>';
				$custom_text .= "<p class='lead'>Please contact us for any questions on aaa@example.com</p>";
				echo $box->display_cryptobox_bootstrap($coins, $def_coin, $def_language, $custom_text, 70, 200, false, $BASE_URL."/btc/images/your_logo.png", "default", 250, "", "curl", false);
				echo '</body></html>';
			}
			else if($payTypeId == '19')// CC-PPT
			{
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='cc-ppt.php' method='post'>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='rstrctdCurrId' value='".$rstrctdCurrId."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '23')// PAYTABS.COM
			{
				//$_SESSION['invId'] = $invId;
				echo "	<html><body><form name='frmMyOrder' id='frmMyOrder' action='paytabs.php' method='post'>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='credits' value=".$credits.">
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='rstrctdCurrId' value='".$rstrctdCurrId."'>
						<input type='hidden' name='amount' value=".$amount.">
						<input type='hidden' name='currency' value='".$myCurrency."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmMyOrder').submit();</script>";
				exit;
			}
			else if($payTypeId == '24')// PAYTABS.COM - MERCHANT
			{
				
				
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET IsPckgPurchase = '$pckgId' WHERE OrderPaymentId = '$invId'");
				
				//$_SESSION['invId'] = $invId;
				/* echo "	<html><body><form name='frmMyOrder' id='frmMyOrder' action='paytabs_mrc.php' method='post'>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='credits' value=".$credits.">
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='rstrctdCurrId' value='".$rstrctdCurrId."'>
						<input type='hidden' name='amount' value=".$amount.">
						<input type='hidden' name='currency' value='".$myCurrency."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmMyOrder').submit();</script>";
				exit; */
				
				// ==================================
				// Paytabs
				// ==================================
				
				$urlMain = "https://$_SERVER[HTTP_HOST]/";
				$siteUrl = "https://$_SERVER[HTTP_HOST]/";
				
				
				 //$serverKey = 'SBJNL9LRKM-HZMWMHMLR6-Z2D2TZR9JN';
				 $rowPaymentMedhod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 31");
				 $mode = $rowPaymentMedhod->IsLiveMode;
				 if($mode == 1){
					$serverKey = $rowPaymentMedhod->APISignature;
					$profile_id = $rowPaymentMedhod->APIUsername;
				}
				else{
					$serverKey = $rowPaymentMedhod->APISignatureDev;
					$profile_id = $rowPaymentMedhod->APIUsernameDev;
				}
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
						$fees = ($amount * $rowPaymentMedhod->Fee) / 100;
						$amount = $amount + $fees;
						$INV_AMOUNT = roundMe($amount * $cRate);
						$amountPayTabs = number_format($INV_AMOUNT, 2);
						
				 }   
				 
				 //$profile_id = 48572;
				 $tran_type = 'sale';
				 $tran_class = 'ecom';
				 //$cart_id = '4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca';
				 $cart_id = date('YmdHis').'-'.$credits;
				 $cart_description = $UserName . ' amount';
				 $Email 			= $UserName;
				 $cart_currency = 'AED';
				 //$callback = $siteUrl.'yourcallback.php';
				 //$return = $siteUrl.'paytabs_payments/response_paytabs_site.php';
				 
				 $idWithName = $customerId;
				 $return = getBaseUrl().'thank_you_package.php?id='.$pckgId.'&text='.base64_encode($idWithName.'|'.$amount.'|'.$invId);
				 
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
			else
			{
				invoiceEmail($_SESSION['UserEmail'], $_SESSION['UserName'], $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14);
				$urlRedirect = $redirectFile."&pId=".$MIN_CREDITS;
				echo "<script>window.location.href = '".str_replace('&amp;','&',$urlRedirect)."'</script>";
			}

/*
			if($offlinePayment == '0')
			{
			}
			else
			{
				invoiceEmail($_SESSION['UserEmail'], $_SESSION['UserName'], $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14);
				echo "<script>window.location.href = '$redirectFilepId=".$paymentMethod."'</script>";
				
			}*/
		}
		else{
			 echo "<script>window.location = 'package.php?id=".$pckgId."&msg_error=Package price should be more than 0, you are not allow to buy this package.'</script>";	
		}
	}	
}
else
	$message = 'Please Try Again';
?>