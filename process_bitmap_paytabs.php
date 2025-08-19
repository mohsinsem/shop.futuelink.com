<?php 
//error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';

require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';

$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier();

function removeSpecificCharacters($string) {
    // Define the characters you want to remove
    $charactersToRemove = array(',', "'", '"', '`');
    
    // Replace them with an empty string
    return str_replace($charactersToRemove, '', $string);
}

$bFName  = isset($_POST['txtFName']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtFName']), $objDBCD14->dbh)) : '';
$bLName = isset($_POST['txtLName']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtLName']), $objDBCD14->dbh)) : '';
$bEmail = $shpEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
$bPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : '';
$addressCC = $shpAddress = isset($_POST['txtAddress']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtAddress']), $objDBCD14->dbh)) : '';
$stateCC = $shpState = isset($_POST['txtState']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtState']), $objDBCD14->dbh)) : '';
$cityCC = $shpCity = isset($_POST['txtCity']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtCity']), $objDBCD14->dbh)) : '';
$zipCC = $shpZip = isset($_POST['txtZip']) ? $purifier->purify(check_input(removeSpecificCharacters($_POST['txtZip']), $objDBCD14->dbh)) : '';
$countryISO = $shpCountry = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
$shpIp = getRealUserIp();
$shpFname = $bFName . ' ' . $bLName;
$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';
$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
$bPhone = '+'.$code.$bPhone;

$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';

$idWithName =  base64_decode($text);	
$explodedValues = explode('|',$idWithName);

$id = $explodedValues[0];
$name = $explodedValues[1];
			
$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PayMethodTypeId = '24'");
$mode = $row->IsLiveMode;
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

$rs = $objDBCD14->queryUniqueObject("SELECT A.Fee, A.ProductName, OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");

$invAmount = $rs->Amount;
$credits = $rs->OrderPrice;
$fee = $rs->Fee;
$invVat = $vat = $rs->Vat;
$flat = $row->Flat;


/* 
$vat = 0;
$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$countryISO."'");
if($rowCountryWithVat){
	$vatPercent = $rowCountryWithVat->Vat;
	$vat = ($credits * $vatPercent) / 100;
} */


//over ride vat and vat percent if payment method Allow Country Vat is 0
/* if($allowCountryVat == 0){
	$vatPercent = $vat = 0;
} */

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
$INV_AMOUNT = roundMe($newAmount * $cRate);
$INV_AMOUNT = number_format($INV_AMOUNT, 2);

// If invoice VAT is zero then only update VAT, its because if we dnt put this logic the VAT will always update when form suvmit with ctrl+R
//Update VAT and Amount of Invoice
if($invVat == 0){
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount' , Vat = '$vat' , ShippingPhoneNo='$bPhone' WHERE OrderPaymentId = '$invId'");
}
else{
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount', ShippingPhoneNo='$bPhone' WHERE OrderPaymentId = '$invId'");
}
//$_SESSION['amount'] = roundMe_2Digits($INV_AMOUNT);

if($mode == 1){
	$serverKey = $row->APISignature;
	$profile_id = $row->APIUsername;
}
else{
	$serverKey = $row->APISignatureDev;
	$profile_id = $row->APIUsernameDev;
}

 $url = 'https://secure.paytabs.com/payment/request';
 $tran_type = 'sale';
 $tran_class = 'ecom';
 
 //$cart_id = '4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca';
 $cart_id = date('YmdHis').'-'.$INV_AMOUNT_DOLLAR.'-'.getRealUserIp().'-'.$invId;
 $cart_description = 'Payment for ' . $rs->ProductName;
 $Email 			= $bEmail;
 $cart_currency = 'AED';
 //$callback = $siteUrl.'yourcallback.php';
 $return = $BASE_URL.'paytabs_payments/response_paytabs.php?text='.base64_encode($idWithName.'|'.$INV_AMOUNT_DOLLAR);
 
 $ch = curl_init();
 
 $fields = array( 'profile_id'=>$profile_id
 , 'tran_type'=>$tran_type 
 , 'tran_class'=>$tran_class 
 , 'cart_id'=>$cart_id 
 , 'cart_description'=>$cart_description
 , 'cart_currency'=>$cart_currency 
 , 'cart_amount'=>$INV_AMOUNT  
 , 'callback'=>'' 
 , 'return'=>$return,
	 "customer_details" => array (		            
		"street1" => $addressCC,  
		 "city" => $cityCC,
		 "country" => "",
		 "email" =>  $Email,            
		 "full_name" =>  $bFName . ' ' .$bLName,            
		 "name" =>  $bFName,
		 "phone" => $bPhone,            
		 "state" => $stateCC,
		 "province" => "ON",
		 "zip" => $zipCC
	 ),
	 "shipping_details" => array (            
		"city" => $cityCC,            
		"country" => "",            
		"email" =>  $Email,            
		"full_name" =>  $bFName . ' ' .$bLName,            
		"name" =>  $bFName,        
		"phone" => $bPhone,            
		"state" => $stateCC,           
		"province" => "ON",			
		"street1" => $addressCC,            
		"zip" => $zipCC,
		"ip" => getRealUserIp()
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
	header("location:".$resultDecode->redirect_url."");
 }
 curl_close($ch);

// Update VAT and FLAT of Invoice
?>
