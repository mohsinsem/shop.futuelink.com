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
$invId = $_POST['invoiceId'];
$pMethodId = $_POST['pMethod'];
$grandTotal = $_POST['grdTotal'];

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

$countryISO = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
$rowPaymentMethodForFlat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = " . $pMethodId);
$paymentMethodId    = stripslashes($rowPaymentMethodForFlat->PaymentMethodId);
$paymentMethodName    = stripslashes($rowPaymentMethodForFlat->PaymentMethod);

$allowCountryVat = isset($rowPaymentMethodForFlat->AllowCountryVat) ? $rowPaymentMethodForFlat->AllowCountryVat : 0;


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
			
$vat = 0;
$flat = 0;
$radarFee = 0;
if($countryISO){
	$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$countryISO."'");
	if($rowCountryWithVat){
		$vatPercent = $rowCountryWithVat->Vat;
		$vat = ($grandTotal * $vatPercent) / 100;
	}
}
//over ride vat and vat percent if payment method Allow Country Vat is 0
if($allowCountryVat == 0){
	$vatPercent = $vat = 0;
}

$vat = 0;
$feeActual = $credits * ($rowPaymentMethodForFlat->FeeReal/100);
$feeActual = $feeActual + $rowPaymentMethodForFlat->FlatReal;
$flatPercent = $rowPaymentMethodForFlat->FeeTax;
$vat = $feeActual * ($rowPaymentMethodForFlat->FeeTax/100);

$flat = $rowPaymentMethodForFlat->Flat;
$radarFee = $rowPaymentMethodForFlat->RadarFee;
$amount = $grandTotal + $vat + $flat + $radarFee;
			
if($_SESSION['gsmfsnShop_CSRFToken'] == $csrfTkn)
{
	if (isset($_REQUEST['btnBuyCredits']))
	{
			
		$baseURL = getBaseUrl();
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		$transactionId = isset($_POST['txtTransactionId'])? $purifier->purify(check_input($_POST['txtTransactionId'], $objDBCD14->dbh)) : '';
		
		$offerId = 0;
		if(isset($_REQUEST['isOffer']))
		{
			// IS OFFER
			$credits = $purifier->purify(check_input($_REQUEST['txtBOCredits'], $objDBCD14->dbh));
			$amount = $purifier->purify(check_input($_REQUEST['grdTotalBO'], $objDBCD14->dbh));
			$paymentMethod = $purifier->purify(check_input($_REQUEST['offerType'], $objDBCD14->dbh));
			$offerId = $purifier->purify(check_input($_REQUEST['offerId'], $objDBCD14->dbh));
		}
		else
		{
			
			// IS NOT AN OFFER
			$credits = $purifier->purify(check_input($_POST['txtCredits'], $objDBCD14->dbh));
			//$amount = check_input($_REQUEST['grdTotal'], $objDBCD14->dbh);
			$paymentMethod = $purifier->purify(check_input($_REQUEST['pMethod'], $objDBCD14->dbh));
		}

		$rstrctdCurrId = $vatPercentage = 0;
		$rstrctdCurr = '';
		$myCurrency = isset($_REQUEST['myCurrency']) ? $purifier->purify(check_input($_REQUEST['myCurrency'], $objDBCD14->dbh)) : '';
		$row = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, Username, Fee, PayMethodTypeId, APIUsername, APIPassword, APISignature, PaymentMethod, Vat, CurrencyAbb, 
				RestrictedCurrency, PaymentURL, SecretAPIKey, PaymentMethodSubTypeId, MinCredits, MaxCredits FROM tbl_gf_payment_methods A LEFT JOIN tbl_gf_currency B 
				ON (A.RestrictedCurrency = B.CurrencyId) WHERE PaymentMethodId = '$paymentMethod' AND DisablePaymentMethod = 0");
	
		$payMethId = $row->PaymentMethodId;
		
		$itsOrder = 0;
		if(isset($_POST['itsOrder'])){
			$itsOrder = $_POST['itsOrder'];
		}
					
		if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
		{
			
			// Apply these checks only if its buy credits. and not an shop order
			
			if($itsOrder == 0){
				
				if($countryISO == '' && isset($_POST['invoiceId'])){
					if($itsOrder == 1){
						//echo "<script>window.location = 'order_details.php?msg_error=Please Select Country &id=".$invId."'</script>";
						//exit;
					}
					else{
						echo "<script>window.location = 'invoice.php?msg_error=Please Select Country &id=".$invId."'</script>";
						exit;
					}	
				}
				
				// Check the redirect File
				$redirectFile = '';
				$redirectFile = $purifier->purify(check_input($_POST['hdFileName'], $objDBCD14->dbh));
				
				// CHECK MIN CREDITS RESTRICTION
				if(is_numeric($row->MinCredits) && $row->MinCredits > 0)
				{
					$MIN_CREDITS = $row->MinCredits * $_POST['clcr'];
					
					if($credits < $MIN_CREDITS)
					{
						$urlRedirect = $redirectFile."mc=1&mic=".$MIN_CREDITS;
						echo "<script>window.location = '".str_replace('&amp;','&',$urlRedirect)."'</script>";		
						exit;
					}
				}
				else
				{
					$rwStngs = $objDBCD14->queryUniqueObject('SELECT MinCredits FROM tbl_gf_email_settings WHERE Id = 1');
					$MIN_CREDITS = $rwStngs->MinCredits * $_POST['clcr'];
					if($credits < $MIN_CREDITS)
					{
						$urlRedirect = $redirectFile."mc=1&mic=".$MIN_CREDITS;
						echo "<script>window.location = '".str_replace('&amp;','&',$urlRedirect)."'</script>";		
						exit;
					}
				}

				// CHECK MAX CREDITS RESTRICTION
				if(is_numeric($row->MaxCredits) && $row->MaxCredits > 0)
				{
					$MAX_CREDITS = $row->MaxCredits * $_POST['clcr'];
					
					if($credits > $MAX_CREDITS)
					{
						$urlRedirect = $redirectFile."mc=1&mxc=".$MAX_CREDITS;
						echo "<script>window.location = '".str_replace('&amp;','&',$urlRedirect)."'</script>";
						exit;
					}
				}
				else
				{
					// CHECK IF MIN or MAX CREDITS IS SET IN SETTINGS
					$rwStngs = $objDBCD14->queryUniqueObject('SELECT MaxCredits	FROM tbl_gf_email_settings WHERE Id = 1');
					$MAX_CREDITS = $rwStngs->MaxCredits * $_POST['clcr'];
					if($credits > $MAX_CREDITS)
					{
						$urlRedirect = $redirectFile."mc=1&mxc=".$MAX_CREDITS;
						echo "<script>window.location = '".str_replace('&amp;','&',$urlRedirect)."'</script>";
						exit;
					}
				}
			}
			
			
			$accountId = $row->Username;
			$percentage = $credits * ($row->Fee/100);
			$amount = roundMe($amount);
			$payTypeId = $row->PayMethodTypeId;			
			$API_UserName = $row->APIUsername;
			$API_Password = $row->APIPassword;
			$API_Signature = $row->APISignature;
			$pmntMthd = $row->PaymentMethod;
			$paymentURL = $row->PaymentURL;
			$apiKey = $row->SecretAPIKey;
			$subPayTypeId = $row->PaymentMethodSubTypeId;
			
			if($row->RestrictedCurrency > 0)
			{
				$rstrctdCurrId = $row->RestrictedCurrency;
				$rstrctdCurr = $row->CurrencyAbb;
			}
			/***********************************************************************/
			/* if($row->Vat > 0)
			{
				$vatPercentage = $amount * ($row->Vat/100);
				$amount = roundMe($percentage + $credits + $vatPercentage);
			} */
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
			
			// update Amount Total with VAT and Flat
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Vat = '$vat', RadarFee = '$radarFee', Amount = '$amount', IsAddFunds = 1  WHERE OrderPaymentId = '$invId'");
			
			if(isset($_POST['invoiceId'])){
				
				$fName = $_POST['fname'];
				$lName = $_POST['lname'];
				$Address = $_POST['address'];
				$shpCity = $_POST['city'];
				$invId = $_POST['invoiceId'];
				
				if($payTypeId == '25' || $payTypeId == '26' || $payTypeId == '27'){
					$transactionId  = $_POST['transactionId'];
					if($transactionId == ''){
						echo "<script>window.location = 'invoice.php?msg_error=Please Add Transaction ID &id=".$invId."'</script>";
						exit;
					}
				}
			}
			else{
				$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, CustomerId,TransactionId,PayerEmail,Fee,ShippingFName,ShippingEmail,ShippingAddress,ShippingState,ShippingCity,ShippingZip,ShippingCountry,ShippingIp,Flat) VALUES ('$encCredits', '$encAmount', '$fName', '$lName', '$userEmail', '$payMethId', '$currDtTm', 'USD', '$paymentStatus', '$id', '$transactionID','$shpEmail','$percentage','$shpFname','$shpEmail','$shpAddress','$shpState','$shpCity','$shpZip','$shpCountry','$shpIp','$flat')");
				
				$invId = $objDBCD14->lastInsertedId();
				
				echo "<script>window.location = 'invoice.php?id=".$invId."'</script>";
				exit;
				
			}
			$arr = getEmailDetails($objDBCD14);
			/*
			if($invId != '')
			{
				invoiceEmail($_SESSION['UserEmail'], $_SESSION['UserName'], $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14);
			}
		    */
			
			if($payTypeId == '25' || $payTypeId == '26' || $payTypeId == '27'){
				
				// Bank Transfers
				$transactionId  = $_POST['transactionId'];
				$payMethId 		= $_POST['pMethod'];
				
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId' , PaymentMethod = '$payMethId', PaymentStatus = '5' WHERE OrderPaymentId = '$invId'");
                
				$arr = getEmailDetails($objDBCD14);
				invoiceEmail($arr[4], 'Admin', $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14, 5, $BACKEND_FOLDER, $shpFname,'','',$transactionId);
                $message = "Payment has been completed successfully but has been marked as REVIEW!";
                $ac = 0;
				
				//invoiceEmail($_SESSION['UserEmail'], $_SESSION['UserName'], $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14);
				echo "<script>window.location = 'invoice.php?id=".$invId."&msg=".$message."'</script>";
				exit;
				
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

				$rowPayment = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '35'");

				if (isset($rowPayment->PaymentMethodId) && $rowPayment->PaymentMethodId != '')
				{
					$mode = $rowPayment->IsLiveMode;
					if($mode == 1){
						$API_USERNAME = stripslashes($rowPayment->APIUsername);
						$API_PASSWORD = stripslashes($rowPayment->APIPassword);
						$outlet_id    = stripslashes($rowPayment->APISignature);
						$API_KEY 	  = stripslashes($rowPayment->SecretAPIKey);
						$domainPayment = 'api-gateway.ngenius-payments.com';
					}
					else{
						$API_USERNAME = stripslashes($rowPayment->APIUsernameDev);
						$API_PASSWORD = stripslashes($rowPayment->APIPasswordDev);
						$outlet_id    = stripslashes($rowPayment->APISignatureDev);
						$API_KEY 	  = stripslashes($rowPayment->SecretAPIKeyDev);
						$domainPayment = 'api-gateway.sandbox.ngenius-payments.com';
					}
				}

				// Network ngenius
				$rowPayment = $objDBCD14->queryUniqueObject("SELECT Amount FROM tbl_gf_order_payments WHERE OrderPaymentId  = '$invId'");	
				$INV_AMOUNT = $rowPayment->Amount;			
				// Implementing Tokenization
				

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
						"authorization: Basic ".$API_KEY,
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
					$INV_AMOUNT = $finalAmount = roundMe_2Digits($INV_AMOUNT * $cRate);
						
				} 
				$CallBackURL = $BASE_URL.'callback_funds.php';
				$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
				$INV_AMOUNT = number_format($INV_AMOUNT, 2);
				$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
				$finalAmount = $INV_AMOUNT * 100; 

				$postData->amount->value = intval(round($finalAmount));
				
				$postData->language = "en"; 
				$postData->emailAddress = $_SESSION['UserEmail']; 
				$postData->merchantAttributes = new StdClass();
				$postData->merchantAttributes->redirectUrl = $CallBackURL; 
				$postData->merchantAttributes->skipConfirmationPage = true; 
				$random_id = $invId;
				$invoiceConcat = 'Invoice-' . $invId;
				$postData->billingAddress = new StdClass();
				$postData->billingAddress->firstName = $_SESSION['EFName']; 
				$postData->billingAddress->lastName = $_SESSION['ELName']; 
				$postData->billingAddress->address1 = $Address; 
				$postData->billingAddress->city = $Cit; 
				$postData->billingAddress->state = $state; 
				$postData->billingAddress->countryCode = $Country; 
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
			else if($payTypeId == '37')
			{
				require_once ("walletus_php.php");
				$walletus_portal = new WalletUS_Portal();

				// Api Settings
				$email      = 'futue@gmail.com';
				$apiKey     = 'H3S7-X8R1-M7O6-Q5V0-R8P8'; //66232b6be2c3766232b6

				// Customer Details
				$userName   = $_SESSION['EFName'] . ' ' . $_SESSION['ELName']; // Logged In Customer Email
				$userEmail  = $_SESSION['EUserName']; // Logged In Customer Email
				$amount     = $amount;  //AMOUNT IN FORMAT, 50.20
				$invoiceId  = $invId;
				
				$walletus_portal->set_access($email, $apiKey);
				$unique_code		= date('ymdhis');
				
				$walletus_portal->set_order($userEmail, $userName,  $amount, $invoiceId, $unique_code,  "PAYMENT_SUCCESS_REDIRECT_URL", "PAYMENT_CANCELED_REDIRECT_URL");

				
				$token	=	'';
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OrderToken = '$unique_code' WHERE OrderPaymentId = '$invId'");

				$new_payment = $walletus_portal->generate_link();

				if($new_payment->status == 1){
					echo "<script>window.location = '".$new_payment->redirectUrl."'</script>";
					exit;
				}	

			}
			else if($payTypeId == '18')
			{
				/***************************************** REDIRECTION TO OTHER PAYMENT WEBSITE ********************************************/
				//============================= ENCRYPT DATA IN FORM ================================//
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
				$_SESSION['UserFullName'] = $_SESSION['EUserName'];
				
				
				$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
				

				unset($_SESSION['session_id']);
				unset($_SESSION['session_version']);

				$curl = curl_init();
				
				//$url_curl = 'https://rakbankpay.gateway.mastercard.com/api/rest/version/56/merchant/'.$API_UserName.'/session';
				//$url_curl = 'https://test-rakbankpay.mtf.gateway.mastercard.com/api/rest/version/61/merchant/'.$API_UserName.'/session';
				$url_curl = 'https://'.$domainPayment.'.mastercard.com/api/rest/version/'.$version.'/merchant/'.$API_UserName.'/session';
				
				$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
				$amountCnvtAED = roundMe_2Digits($amount * $rwCurr->ConversionRate);
	
	
				// authorization Key will be generated base64_encode merchant.MerchantID:Password
				$random_id = $invId;
				/* curl_setopt_array($curl, array(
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
				)); */
					
				$CANCEL_URL = $BASE_URL.'/invoice.php?id='.$invId;	
				// curl_setopt_array($curl, array(
				//   CURLOPT_URL => $url_curl,
				//   CURLOPT_RETURNTRANSFER => true,
				//   CURLOPT_ENCODING => "",
				//   CURLOPT_MAXREDIRS => 10,
				//   CURLOPT_TIMEOUT => 30,
				//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				//   CURLOPT_CUSTOMREQUEST => "POST",
				//   //CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",

				//   CURLOPT_POSTFIELDS => '{ "apiOperation": "INITIATE_CHECKOUT", "interaction": { "cancelUrl": "'.$CANCEL_URL.'", "merchant": { "name": "'.$FirstName.'", "email": "'.$userEmail.'"},  "operation": "PURCHASE","displayControl": { "billingAddress": "HIDE", "shipping": "HIDE" }, "returnUrl": "'.$BASE_URL.'/rakbank.php" } , "order": { "amount": "'.$amountCnvtAED.'", "currency": "AED", "description": "Credits purchase", "id": "'.$uniqueNumber.'" } }',
				//   CURLOPT_HTTPHEADER => array(
				// 	"authorization: Basic " . $authorization,
				// 	"cache-control: no-cache",
				// 	"content-type: application/json"
				//   ),
				// ));

				if($city == ''){
					$city = 'empty';
				}
				if($zip == ''){
					$zip = '12345';
				}
				$uniqueNumber = strtoupper('FT-CREDITS-'.date('dM').$invId);  // Random number between 100000 and 999999
				
				$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);
				curl_setopt_array($curl, array(
					CURLOPT_URL => $url_curl,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => "",
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 30,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => "POST",
					//CURLOPT_POSTFIELDS => "{\r\n\"apiOperation\": \"CREATE_CHECKOUT_SESSION\",\r\n\"order\": {\r\n \"currency\": \"AED\",\r\n \"id\": \"{$random_id}\"\r\n},\r\n\"interaction\": {\r\n \"operation\": \"PURCHASE\"\r\n}}",

					CURLOPT_POSTFIELDS => '{ "apiOperation": "INITIATE_CHECKOUT", "interaction": { "cancelUrl": "'.$CANCEL_URL.'", "merchant": { "name": "'.$FirstName.'", "email": "'.$userEmail.'", "phone": "" , "address": {"line1":"'.$Address.'"} },  "operation": "PURCHASE","displayControl": { "billingAddress": "HIDE", "shipping": "HIDE" }, "returnUrl": "'.$BASE_URL.'/rakbankLatestResponse.php" }, "billing" : { "address" : { "city": "'.$city.'", "postcodeZip": "'.$zip.'" } } , "order": { "amount": "'.$amountCnvtAED.'", "currency": "AED", "description": "Credits purchase", "id": "'.$uniqueNumber.'" } }',
					CURLOPT_HTTPHEADER => array(
					  "authorization: Basic " . $authorization,
					  "cache-control: no-cache",
					  "content-type: application/json"
					),
				  ));

				
				$response = curl_exec($curl);

				// echo "<pre>";
				// print_r($response);
				// exit;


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
				$_SESSION['fee'] 				= $percentage;
				$_SESSION['currency'] 			= $myCurrency;
				$_SESSION['invId_rakbank'] 		= $invId;
				
				$versionId 			= '';
				$successIndicator 	= '';

				if(isset($responseDecode->session)){
					
					$versionId			= $responseDecode->session->version;
					$successIndicator	= $responseDecode->successIndicator;
				}

				
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET OrderNoCustom = '$uniqueNumber' , RakSessionId = '$session_id'  , RakIndicator = '$successIndicator'  , RakPaymentVersion = '$versionId' WHERE OrderPaymentId = '$invId'");


				if($responseDecode->session->id){
					echo "<script>window.location = 'rakbank.php'</script>";
				}
				else{
					echo "<script>window.location = '".$redirectFile."'</script>";
				}
			}
			
			/***************************************** REDIRECTION TO OTHER PAYMENT WEBSITE ********************************************/
			else if($payTypeId == '33'){
				
				// Update Amount Total with VAT and Flat
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Vat = '$vat', Flat = '$flat', Amount = '$amount', Fee = '$fee', ShippingFName = '$shpFNameLname', ShippingEmail = '$shpEmail' , PayerEmail = '$shpEmail', CustPhone = '$shpPhone', ShippingAddress = '$shpaddressCC', ShippingState = '$shpstateCC', ShippingCity = '$shpcityCC', ShippingZip = '$shpzipCC', ShippingCountry = '$countryISO' WHERE OrderPaymentId = '$invId'");

				$jsonId = base64_encode($invId);
				$tronUrl = $BASE_URL.'tron-laravel/tron-sdk/checkout?invId='.$jsonId;

				echo "<script>window.location.href = '".$tronUrl."'</script>";
				exit;
			}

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
				$itmNm = $frmName.' Credits';
				echo '<div>
					<form name="frmMyOrder" id="frmMyOrder" action="'.$BASE_URL.'stripe_new/index.php" method="POST">
						<input type="hidden" name="customer_email" value="'.$_SESSION['UserEmail'].'"/>
						<input type="hidden" name="invId" value="'.$invId.'"/>
						<input type="hidden" name="pMId" value="'.$payTypeId.'"/>
						<input type="hidden" name="isBuyCredits" value="1"/>
					</form>
				</div><script language="javascript" type="text/javascript">document.getElementById("frmMyOrder").submit();</script>';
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
				 $serverKey = $rowPaymentMedhod->APISignature;
				 $profile_id = $rowPaymentMedhod->APIUsername;
				 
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
				 $return = $BASE_URL.'paytabs_payments/response_paytabs_buy_credits.php?text='.base64_encode($idWithName.'|'.$amount.'|'.$invId);
				 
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
			else if($payTypeId == '32') //FomoPay - Binance Pay Ignore
			  {
				
				// Old Integration with fee
				/* include('phpqrcode/qrlib.php');
			    $rowPaymentMedhod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 39");
				
				if($itsOrder == 1){
					$rowInv = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId,OrderNoAtMerchant FROM tbl_gf_order_payments WHERE OrderNoAtMerchant = " . $invId);
					
					// over ride invoice id
					$invId = $rowInv->OrderPaymentId;
					$orderNoAtMerchant = $rowInv->OrderNoAtMerchant;
				}
				
				
				$currencyCode = "BUSD";
				$notifyUrl = $BASE_URL.'notify_web_hook.php';
				$returnUrl = $BASE_URL.'dashboard.php';
				$backUrl = $BASE_URL.'order_cancelled.php';
				$sourceOfFund = "BINANCEPAY";
				$order_number = $invId;
				$subject = 'Buy Credits Invoice# ' . $invId;
				$description = 'Buy Credits Invoice# ' . $invId;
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
							// Update Amount Total with VAT and Flat
							$objDBCD14->execute("UPDATE tbl_gf_order_payments SET QRCode = '$pngAbsoluteFilePath' WHERE OrderPaymentId = '$invId'");
				
							$notOtherSite = 1;
							include('binance.php');
						}
				} */
				unset($_SESSION['currencyBinanceLink']);
				 $rowPaymentMedhod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 41");
				$currencyBinance = isset($_POST['currencyBinance']) ? $_POST['currencyBinance'] : 'USDT';
				
				if(!isset($_SESSION['currencyBinanceLink'])){
					$_SESSION['currencyBinanceLink'] = $currencyBinance;
				}
				
				$productName = 'FutueLink';
	   
			   $return_url = getBaseUrl().'callback_binance_new_invoice.php?event=return';
			   $cancel_url = getBaseUrl().'callback_binance_new_invoice.php?event=cancel';
			   $nonce = nonce();
			   $timestamp = round(microtime(true) * 1000);
			   $api_key = $rowPaymentMedhod->APIUsername;
			   $secret_key = $rowPaymentMedhod->APIPassword;
			   $currency = isset($_SESSION['currencyBinanceLink']) ? $_SESSION['currencyBinanceLink'] : 'USDT';
			   $shpIp = $_SERVER['REMOTE_ADDR'];
			   $description = 'Futuelink Invoice# ' . $invId;
			   
			   $merchantTradeNo = time();
			   $objDBCD14->execute("UPDATE tbl_gf_order_payments SET MerchantTradeNoBinance = '$merchantTradeNo' WHERE OrderPaymentId = '$invId'");
				
			   $response = create_order_binance($merchantTradeNo, $amount, $currency,$description,$productName,$invId,$return_url,$cancel_url,$nonce,$timestamp,$secret_key,$api_key);
			   
			
			
			
			   if($response['status'] == 'SUCCESS'){
				   
				   $checkoutUrl = $response['data']['checkoutUrl'];
				   $expireTime = $response['data']['expireTime'];
				   $expireTimeMinutes = date('m',$expireTime); 
				   echo '<script>window.location.href = "'.$checkoutUrl.'";</script>';
				   exit;
				   
			   }
		
			  }
			 else if($payTypeId == '34'){
							
					$apiKey 	= $API_UserName;
					$apiVersion	= '2018-03-22';

					$ch = curl_init();
					curl_setopt($ch, CURLOPT_URL, "https://api.commerce.coinbase.com/charges/");
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
					$post = array(
						"name" => "E currency exchange",
						"description" => "Product Number " . $invId,
						"local_price" => array(
							'amount' => $credits,
							'currency' => 'USD'
						),
						"pricing_type" => "fixed_price",
						"metadata" => array(
							'customer_id' => $id,
							'name' => $_SESSION['UserName'],
							'invoice_id' => $invId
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
				
				else if($payTypeId == '35'){

					$tronUrl = $BASE_URL.'gateio-credits.php?invId='.$invId;
	
					echo "<script>window.location.href = '".$tronUrl."'</script>";
					exit;

				}
			else
			{
				invoiceEmail($_SESSION['UserEmail'], $_SESSION['UserName'], $invId, $credits, $amount, $myCurrency, $dtTm, $pmntMthd, $objDBCD14);
				$urlRedirect = $redirectFile."pId=".$MIN_CREDITS;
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
	}	
}
else
	$message = 'Please Try Again';
?>