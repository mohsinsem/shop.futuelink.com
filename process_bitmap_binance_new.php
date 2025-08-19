<?php 
   //error_reporting(0);
   require('include/php/startsession.php');
   include 'header_includes.php';
   include 'shop-header.php';
   require_once 'libraries/binance/Binance_pay.php';
   
   require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';
    
   $BASE_URL = getBaseUrl();
   $purifier = new	HTMLPurifier();
   
	$shpFName = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : '';
	$shpLName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
	$shpFNameLname = $shpFName . ' ' . $shpLName;
	$shpEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
	$shpPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : '';
	$shpaddressCC = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
	$shpstateCC = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : '';
	$shpcityCC = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : '';
	$shpzipCC = isset($_POST['txtZip']) ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : '';
	$countryISO = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
    $code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
	$shpPhone = '+'.$code.$shpPhone;

   $invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
   $INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
   $INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';
   
   $row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '41'");
   $allowCountryVat = $row->AllowCountryVat;
   $paymentMethodId    = stripslashes($row->PaymentMethodId);
   $paymentMethodName    = stripslashes($row->PaymentMethod);
   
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
	
   $rs = $objDBCD14->queryUniqueObject("SELECT A.PaymentStatus, A.PaymentMethod, A.Fee, A.ProductName, OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat , CreatedAt, DAY(CreatedAt) AS DPED, MONTHNAME(CreatedAt) AS MPED, YEAR(CreatedAt) AS YPED FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");
   
   
   if(isset($rs)){
	   
	   $paymentStatus = $rs->PaymentStatus;
	   $invAmount = $rs->Amount;
	   $credits = $rs->OrderPrice;
	   $fee = $rs->Fee;
	   $invVat = $rs->Vat;
	   $productName = $rs->ProductName;
	   $flat = $row->Flat;
	   
	   $vat = 0;
	   $rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$countryISO."'");
	   if($rowCountryWithVat){
		$vatPercent = $rowCountryWithVat->Vat;
		$vat = ($credits * $vatPercent) / 100;
	   }
	   
	   
	   //over ride vat and vat percent if payment method Allow Country Vat is 0
		if($allowCountryVat == 0){
			$vatPercent = $vat = 0;
		}

	   // Again get all info from database and set the total amount;
	   $rstrctdCurrId = 2;
	   $rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
	   if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
	   {
		$cCurr = $rwCurr->CurrencyAbb;
		$cRate = $rwCurr->ConversionRate;
	   }
	   
	   $newAmount = ($credits + $vat + $flat + $fee);
	   $INV_CURRENCY = $cCurr;
	   
	   
	   // If invoice VAT is zero then only update VAT, its because if we dnt put this logic the VAT will always update when form suvmit with ctrl+R
	   //Update VAT and Amount of Invoice
	   if($invVat == 0){
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount' , Vat = '$vat', ShippingPhoneNo='$shpPhone' WHERE OrderPaymentId = '$invId'");
	   }
	   else{
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount', ShippingPhoneNo='$shpPhone' WHERE OrderPaymentId = '$invId'");
	   }
	   $_SESSION['amount'] = roundMe_2Digits($INV_AMOUNT);
	   
	   $payTypeId = $rs->PaymentMethod;
	   $description = 'Futuelink Collect Payment, Invoice# ' . $invId;
	   
	   $return_url = getBaseUrl().'callback_binance_new.php?event=return';
	   $cancel_url = getBaseUrl().'callback_binance_new.php?event=cancel';
	   $nonce = nonce();
	   $timestamp = round(microtime(true) * 1000);
	   $api_key = $row->APIUsername;
	   $secret_key = $row->APIPassword;
	   $currency = isset($_SESSION['currencyBinanceLink']) ? $_SESSION['currencyBinanceLink'] : 'USDT';
	   $shpIp = $_SERVER['REMOTE_ADDR'];
	   
	   $merchantTradeNo = time();
	   $objDBCD14->execute("UPDATE tbl_gf_order_payments SET MerchantTradeNoBinance = '$merchantTradeNo',ShippingEmail = '$shpEmail',PayerEmail = '$shpEmail',ShippingAddress = '$shpaddressCC',ShippingState = '$shpstateCC',ShippingCity = '$shpcityCC',ShippingZip = '$shpzipCC',ShippingCountry = '$countryISO',ShippingIp = '$shpIp',ShippingFname = '$shpFNameLname' WHERE OrderPaymentId = '$invId'");
	   $response = create_order_binance($merchantTradeNo, $newAmount, $currency,$description,$productName,$invId,$return_url,$cancel_url,$nonce,$timestamp,$secret_key,$api_key);
	   
	  
	   if($response['status'] == 'SUCCESS'){
		   
		   $checkoutUrl = $response['data']['checkoutUrl'];
		   $expireTime = $response['data']['expireTime'];
		   $expireTimeMinutes = date('m',$expireTime); 
		   echo '<script>window.location.href = "'.$checkoutUrl.'";</script>';
		   exit;
		   
	   }
   }
   
   /* echo '<pre>';print_r($response);
   exit;
    */
   
 ?>
