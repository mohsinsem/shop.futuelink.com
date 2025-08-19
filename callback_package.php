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
$BASE_URL = getBaseUrl();
$purifier = new HTMLPurifier();
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
error_reporting(0);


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

	
	$CallBackURL  = stripslashes(str_replace('http://','https://',$rowPayment->PaymentURL));
	$paymentMethodId    = stripslashes($rowPayment->PaymentMethodId);
	$paymentMethodName    = stripslashes($rowPayment->PaymentMethod);
}

$apikey = $API_KEY;

$ch = curl_init();
curl_setopt(
    $ch,
    CURLOPT_URL,
    "https://".$domainPayment."/identity/auth/access-token"
);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "accept: application/vnd.ni-identity.v1+json",
    "authorization: Basic " . $apikey,
    "content-type: application/vnd.ni-identity.v1+json",
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"NetworkInternational\":\"ni\"}");
$output = json_decode(curl_exec($ch));
$access_token = $output->access_token;
$outlet = $outlet_id;
$orderReference = $_REQUEST['ref'];

$ch1 = curl_init();
curl_setopt_array($ch1, [
    CURLOPT_URL =>
        'https://'.$domainPayment.'/transactions/outlets/' .
        $outlet .
        '/orders/' .
        $orderReference,
    CURLOPT_POST => 0,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
    CURLOPT_HTTPHEADER => ["authorization: Bearer " . $access_token],
]);
$e = curl_exec($ch1);
if (curl_error($ch1)) {
    exit(curl_error($ch1));
}
$ed = json_decode($e, true);


$currencyCode = $ed['_embedded']['payment'][0]['amount']['currencyCode'];
$invId = $ed['_embedded']['payment'][0]['merchantOrderReference'];
$amount = $ed['_embedded']['payment'][0]['amount']['value'];

$authorizationCode = $ed['_embedded']['payment'][0]['authResponse']['authorizationCode'];
$resultMessage = $ed['_embedded']['payment'][0]['authResponse']['resultMessage'];
$msg = $ed['_embedded']['payment'][0]['_embedded']['cnp:capture'][0]['state'];
$msgCode = $ed['_embedded']['payment'][0]['state'];
$invIdExploded = explode('-', $invId);


	$shpFname = cleanText($ed['billingAddress']['firstName'] . ' ' . $ed['billingAddress']['lastName']);
	$shpEmail = cleanText($ed['emailAddress']);
	$shpAddress = cleanText($ed['billingAddress']['address1']);
	$shpCity = cleanText($ed['billingAddress']['city']);
	$shpCountry = cleanText($ed['billingAddress']['countryCode']);
	$shpIp = getRealUserIp();
	$shpState = $shpZip = '';

//$msg = 'SUCCESS';	
//$msgCode = 1;

$invId = $paymentId	= $invIdExploded[1];

if($msg == 'SUCCESS' && $msgCode == 'CAPTURED'){
	
	$transactionID 		= $ed['_embedded']['payment'][0]['authResponse']['rrn'];
	$rs = $objDBCD14->queryUniqueObject("SELECT OrderPrice AS Credits, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' 
				AND PaymentStatus = 1");
	
	$id = $rs->CustomerId;
    $rowPaymentMedhod = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = 35");
    $row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '" . $id . "'");
    $fees = 0;
    $netAmount = 0;
    $rstrctdCurrId = 2;
	
	$paymentMtdName = $rowPaymentMedhod->PaymentMethod;
    if ($rstrctdCurrId > 0)
    {
        $rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
        if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
        {
            $cCurr = $rwCurr->CurrencyAbb;
            $cRate = $rwCurr->ConversionRate;
        }
        $INV_CURRENCY = $cCurr;
        $fees = ($amountUser * $rowPaymentMedhod->Fee) / 100;
        $amountUser2 = $amountUser + $fees;
        //$netAmount = roundMe($amountUser2 * $cRate);
        $netAmount = roundMe($amountUser2);
        $netAmount = number_format($netAmount, 2);
    }
    if ($row)
    {
		
		
        // This variable ($BalanceUser) is user balance in database in encrypted format Example (alBAUNLWVvuRDVSxXdf3F3YNTyOzVBqpLbOLxEWoJxahUlwblAQ=)
        $BalanceUser = $row->Balance;
        $balance = '';
        $amount = '';
        $ARR_KEYS = getDataEncKeys($objDBCD14);
        $key = $ARR_KEYS[0];
        $algo = $ARR_KEYS[1];
        $ARR_KEYS = array(
            $key,
            $algo
        );
        $userId = $id;
        $comments = $row->FirstName . ' ' . $row->LastName . ' Reseller Payment';
        //$transId = isset($_POST['txtTransactionId']) ? check_input($_POST['txtTransactionId'], $objDBCD14->dbh) : '';
        $pStatusId = 2;
        $userEmail = $row->UserName;
        $fName = $row->FirstName;
        $lName = $row->LastName;
        $currDtTm = setDtTmWRTYourCountry($objDBCD14);
        $arrCurrDt = explode(' ', $currDtTm);
        $currDt = $arrCurrDt[0];
        $arr = getEmailDetails($objDBCD14);
        $userName = $row->FirstName . ' ' . $row->LastName;
        /********************************************************* ADDING CREDITS *******************************************/
       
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
            $pckg_id = $rs->IsPckgPurchase;
            $userName = '';
            $arr = getEmailDetails($objDBCD14);
			
			
            $rowPckg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_plans_packages_prices WHERE Id = '$pckg_id'");
			$isStore = $rowPckg->IsStore;
			
			// This column will also deal as No of services.
			$days = $rowPckg->Days;
			$noOfServices = $rowPckg->NoOfServices;
			
			$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionID',ShippingFName = '$shpFname',ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',PayerEmail = '$shpEmail',Fee = '$fees', PaymentStatus = '2' WHERE OrderPaymentId = '$invId'");
				
			invoiceEmail($arr[4], 'Admin', $invId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER_LINK, $userName);
			packageOrder($invId,$arr,$objDBCD14);
			$message = "Payment has been made successfully! Package has been purchased successfully!";
			
			$objDBCD14->execute("INSERT INTO tbl_gf_users_packages_prices (PackageId, CustId, Price, InvId ,IsStore) VALUES ('$pckg_id', '$customerId', '$INV_AMOUNT', '$invId','$isStore')");
			
			// is its store package then add no of services in user table. infact update the column
			if($isStore == 1){
				$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = StoreNoOfProductsCanAdd + '$noOfServices' WHERE CustomerId = '$customerId';");
			}
			
			
            //$url = stripslashes($rwCustomer->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
            //$url = 'https://www.gsmfastest.com/invoice.php?id=' . $UNLOCKING_INV_ID . '&ac=' . $ac;
            //echo "<script>window.location = '" . $url . "'</script>";
        }
        //$redirectUrl = stripslashes($row->SecretAPIKeyURL).'/invoice.php?id='.$UNLOCKING_INV_ID.'&ac='.$ac;
        //updateCustomerBalance($invId, $id, 'add', $objDBCD14, $amountUser, $comments);
        //invoiceEmail($shpEmail, $shpFname, $invId, $amountUser, $netAmount, 'USD', $currDt, 'Paytabs', $objDBCD14, '6', '', '', $comments,$fees);
        //invoiceEmail($row->UserName, $userName, $invId, $amountUser, $netAmount, 'USD', $currDt, $paymentMtdName, $objDBCD14, 1, $BACKEND_FOLDER, $userName, '', $fees);
        //invoiceEmail($arr[4], 'Admin', $invId, $amountUser, $netAmount, 'USD', $currDt, $paymentMtdName, $objDBCD14, 1, $BACKEND_FOLDER, $userName, '', $fees);
        //echo '<script>document.location = "' . $redirectUrl . '";</script>';
		
		
		if(isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != ''){
			unset($_SESSION['redirect_invoice']);
			$redirectUrl = $BASE_URL.'invoice.php?id='.$invId.'&success=1';
			echo '<script>document.location = "' . $redirectUrl . '";</script>';
		}
		else{
			
			echo $message;
			exit;
		}
		
    }
	
	}
	else{
		
		if(isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != ''){
			unset($_SESSION['redirect_invoice']);
			$redirectUrl = $BASE_URL.'invoice.php?id='.$invId.'&msg_error=Payment has been failed';
			echo '<script>document.location = "' . $redirectUrl . '";</script>';
		}
		else{
			
			echo 'Payment Failed';
			exit;
		}
		
	}
?>
