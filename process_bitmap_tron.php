<?php
//error_reporting(1);


$urlMain = "https://$_SERVER[HTTP_HOST]/";
$siteUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/";

include('include/php/config.php');
$BACKEND_FOLDER_URL = $urlMain.$BACKEND_FOLDER;
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER.'include/php/functions.php');
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");

$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
$connection = new mysqli($DB_SERVER, $DB_USER, $DB_PASS, $DB_BASE);

require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';

$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier();

$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '42'");
$allowCountryVat = $row->AllowCountryVat;


if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
{
	$mode = $row->IsLiveMode;
	if($mode == 1){
		$API_USERNAME = stripslashes($row->APIUsername);
		$API_PASSWORD = stripslashes($row->APIPassword);
		$outlet_id    = stripslashes($row->APISignature);
		$API_KEY 	  = stripslashes($row->SecretAPIKey);
	}
	else{
		$API_USERNAME = stripslashes($row->APIUsernameDev);
		$API_PASSWORD = stripslashes($row->APIPasswordDev);
		$outlet_id    = stripslashes($row->APISignatureDev);
		$API_KEY 	  = stripslashes($row->SecretAPIKeyDev);
	}

	
	$CallBackURL  = stripslashes(str_replace('http://','https://',$row->PaymentURL));
	$paymentMethodId    = stripslashes($row->PaymentMethodId);
	$paymentMethodName    = stripslashes($row->PaymentMethod);
}

$BASE_URL = getBaseUrl();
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
$fee = 0;


//over ride vat and vat percent if payment method Allow Country Vat is 0
if($allowCountryVat == 0){
	$vatPercent = $vat = 0;
}

$flat = $row->Flat;
$fee = ($INV_AMOUNT_DOLLAR * $row->Fee)/100;
					
$amount = $INV_AMOUNT_DOLLAR + $vat + $flat + $fee;

/* // Set up your API credentials, PayPal end point, and API version.
$objDBCD14->execute("UPDATE tbl_gf_payments SET BillingFName = '$bFName', BillingLName = '$bLName', BillingEmail = '$bEmail', BillingPhone = '$bPhone', 
		BillingAddress = '$addressCC', BillingState = '$stateCC', BillingCity = '$cityCC', BillingZip = '$zipCC', BillingCountry = '$countryISO' WHERE PaymentId = '$invId'"); */
		
		
// Update Amount Total with VAT and Flat
$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Vat = '$vat', Flat = '$flat', Amount = '$amount', Fee = '$fee', ShippingFName = '$shpFNameLname', ShippingEmail = '$shpEmail' , PayerEmail = '$shpEmail', CustPhone = '$shpPhone', ShippingAddress = '$shpaddressCC', ShippingState = '$shpstateCC', ShippingCity = '$shpcityCC', ShippingZip = '$shpzipCC', ShippingCountry = '$countryISO' WHERE OrderPaymentId = '$invId'");

$jsonId = base64_encode($invId);
//$tronUrl = $BASE_URL.'tron-transaction.php?invId='.$jsonId;

$tronUrl = $BASE_URL.'tron-laravel/tron-sdk/checkout?invId='.$jsonId;

echo "<script>window.location.href = '".$tronUrl."'</script>";
exit;

?>