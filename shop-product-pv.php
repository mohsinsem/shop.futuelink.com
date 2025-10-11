<?php
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';


$userName_ENC = isset($_POST['business']) ? $purifier->purify(check_input($_POST['business'], $objDBCD14->dbh)) : '';
$invId_ENC = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$credits_ENC = isset($_POST['credits']) ? $purifier->purify(check_input($_POST['credits'], $objDBCD14->dbh)) : '';
$amount_ENC = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$fee_ENC = isset($_POST['fee']) ? $purifier->purify(check_input($_POST['fee'], $objDBCD14->dbh)) : '';
$currency_ENC = isset($_POST['currency']) ? $purifier->purify(check_input($_POST['currency'], $objDBCD14->dbh)) : '';
$token = isset($_POST['token']) ? $purifier->purify(check_input($_POST['token'], $objDBCD14->dbh)) : '';
$apiKey_ENC = isset($_POST['ak']) ? $purifier->purify(check_input($_POST['ak'], $objDBCD14->dbh)) : '';

$uName_ENC = isset($_POST['uName']) ? $purifier->purify(check_input($_POST['uName'], $objDBCD14->dbh)) : '';
$uEmail_ENC = isset($_POST['uEmail']) ? $purifier->purify(check_input($_POST['uEmail'], $objDBCD14->dbh)) : '';

$successUrl = isset($_POST['successurl']) ? $purifier->purify(check_input($_POST['successurl'], $objDBCD14->dbh)) : '';

$FUTUELINK_OTHER_API = isset($_POST['futuelink']) ? $purifier->purify(check_input($_POST['futuelink'], $objDBCD14->dbh)) : '0';


/* if($userName_ENC == 'Gsmshano@gmail.com'){
	echo "<pre>";
	print_r($_POST);
	exit;
} */


$ARR_KEYS = getDataEncKeys($objDBCD14);
if($FUTUELINK_OTHER_API == '0')
{
	$userName = decryptFormData($userName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$invId = decryptFormData($invId_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$credits = decryptFormData($credits_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$fee = decryptFormData($fee_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$amount = decryptFormData($amount_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$currency = decryptFormData($currency_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$apiKey = decryptFormData($apiKey_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$_SESSION['UserFullName'] = $_POST['uNameUser'];
	$uNameCustomer = decryptFormData($uName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
	$uEmailCustomer = decryptFormData($uEmail_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);

}
else if($FUTUELINK_OTHER_API == '1')
{
	//Coming From API
	$userName = $userName_ENC;
	$invId = $invId_ENC;
	$fee = 0;
	$amount = $credits = $amount_ENC;
	$currency = $currency_ENC;
	$apiKey = $apiKey_ENC;
	$_SESSION['UserFullName'] = $userName;
	
	$uNameCustomer = $uName_ENC;
	$uEmailCustomer = $uEmail_ENC;
}



// Fetch all fraud formats from DB
$fraudWords = [];
$result = $objDBCD14->query("SELECT Email FROM tbl_gf_fraud_emails_formats");
while ($row = $objDBCD14->fetchNextObject($result)) {
	$fraudWords[] = strtolower($row->Email);
}

// Check if any fraud word exists in email
$isFraud = false;
foreach ($fraudWords as $word) {
	if (strpos(strtolower($uEmailCustomer), $word) !== false) {
		$isFraud = true;
	}
}

if($isFraud == true){
	exit;
}

// Maintain logs
if($invId){
	$detailsLogs = 'User has been landed to the futue website.';
	$objDBCD14->execute("INSERT INTO order_payments_logs (PaymentId,Details) VALUES ('$invId','$detailsLogs')");
}

// Temporary check because when we come from gsm-tool site credits gets 0; so if credits becomes < 1 then use amount parameter;
if($credits < 1){
	$credits = $amount;
	$credits_ENC = $amount_ENC;
}

checkUserRequests($objDBCD14, $uNameCustomer);

/*
$credits = 0.01;
$fee = 0;
$amount = 0.01;
*/

//session_start();
//$_SESSION['UserFullName'] = $_POST['uNameUser'];

/*
$uName = decryptFormData($uName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$uEmail = decryptFormData($uEmail_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
*/
/* 
$uNameCustomer = decryptFormData($uName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$uEmailCustomer = decryptFormData($uEmail_ENC, $ARR_KEYS[0], $ARR_KEYS[1]); */

$rs = $objDBCD14->queryUniqueObject("SELECT CustomerId, FirstName, LastName, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE UserName = '$userName'");


if (isset($rs->CustomerId) && $rs->CustomerId != '')
{
	$customerId = $rs->CustomerId;
	if(decryptFormData($rs->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]) == $apiKey)
	{
		$row = $objDBCD14->queryUniqueObject("SELECT ProductId, ProductName, ProductDescription FROM tbl_gf_products WHERE ProductId = '1'");
		
		if (isset($row->ProductName) && $row->ProductName != '')
		{
			$prodId = $row->ProductId;
			$prodName = stripslashes($row->ProductName);
			$prodDesc = stripslashes($row->ProductDescription);
		}
		
		
		$merchantName = $rs->FirstName . ' ' . $rs->LastName;
		$merchantUrl = $rs->SecretAPIKeyURL;
		$referral = $rs->SecretAPIKeyURL;
		$referral = str_replace('http://', '', $referral);
		$referral = str_replace('https://', '', $referral);
		$referral = str_replace('www.', '', $referral);

		
		$comingFrom = '';
		if(isset($_SERVER['HTTP_REFERER'])){
			$comingFrom = pathinfo($_SERVER['HTTP_REFERER'], PATHINFO_DIRNAME); 
			$comingFrom = str_replace('http://', '', $comingFrom);
			$comingFrom = str_replace('https://', '', $comingFrom);
			$comingFrom = str_replace('www.', '', $comingFrom);
	
			$comingFrom = getDomainNameOnly($comingFrom);
		}
		
		$referral = getDomainNameOnly($referral);
		
		/*if($comingFrom !== $referral && isset($_POST))
		{
			die("Hotlinking not permitted");
		}*/
		
		$rsPMethods = $objDBCD14->query("SELECT B.OwnerFeeComm, B.PayImage, A.PaymentMethodId, PaymentMethod, ShopFee, B.Flat, B.Fee as 'FeePercent', B.RadarFee, B.PayMethodTypeId,B.FeeReal,B.FlatReal,B.FeeTax FROM tbl_gf_customer_payment_methods A, tbl_gf_payment_methods B WHERE A.PaymentMethodId = B.PaymentMethodId AND CustomerId = '$customerId' AND PayMethodTypeId != '28' AND PayMethodTypeId != '30' AND B.IsOtherWeb = '1'  AND DisablePaymentMethod = 0  ORDER BY OrderBy");
		$count = $objDBCD14->numRows($rsPMethods);
		if($count == 0)
		{
			die("No Payment Method allowed!");
		}
	}
	else
	{
		die("Invalid API Key");
	}
}
else
{
	die("Invalid User!");
}


function checkUserRequests($objDBCD14, $username)
{
	$rowSettings = $objDBCD14->queryUniqueObject('SELECT OtherWebAttempt, OtherWebAttemptTime FROM tbl_gf_email_settings WHERE Id = 1');

	$dbAttempts 	= $rowSettings->OtherWebAttempt ?? 3;
	$dbAttemptTime  = $rowSettings->OtherWebAttemptTime ?? 10;

    // Get timestamp for 10 minutes ago
    $timeLimit = date("Y-m-d H:i:s", strtotime("-".$dbAttemptTime." minutes"));

    // Count user requests in last 10 minutes
    $stmt = $objDBCD14->queryUniqueObject("SELECT COUNT(*) as 'requestCount' FROM other_web_requests_log WHERE username = '$username' AND created_at >= '$timeLimit'");
   
    if (isset($stmt->requestCount) && ($stmt->requestCount >= $dbAttempts)) {
        echo 'You have reached the maximum request limit.';
		exit;
    }

    // Insert new request log
    $objDBCD14->execute("INSERT INTO other_web_requests_log (username) VALUES ('$username')");
	
}
include "template$THEME/shop-product-pv.php";
include 'footer.php';
?>
<script language="javascript" src="<? echo $BASE_URL;?>include/js/modules/sprodpv.js?v=<?=rand_string(5);?>"></script>