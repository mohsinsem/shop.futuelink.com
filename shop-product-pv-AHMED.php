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


$ARR_KEYS = getDataEncKeys($objDBCD14);
$userName = decryptFormData($userName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$invId = decryptFormData($invId_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$credits = decryptFormData($credits_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$fee = decryptFormData($fee_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$amount = decryptFormData($amount_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$currency = decryptFormData($currency_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$apiKey = decryptFormData($apiKey_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);

// Temporary check because when we come from gsm-tool site credits gets 0; so if credits becomes < 1 then use amount parameter;
if($credits < 1){
	$credits = $amount;
	$credits_ENC = $amount_ENC;
}


/*
$credits = 0.01;
$fee = 0;
$amount = 0.01;
*/

//session_start();
$_SESSION['UserFullName'] = $_POST['uNameUser'];

/*
$uName = decryptFormData($uName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$uEmail = decryptFormData($uEmail_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
*/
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
		$referral = $rs->SecretAPIKeyURL;
		$referral = str_replace('http://', '', $referral);
		$referral = str_replace('https://', '', $referral);
		$referral = str_replace('www.', '', $referral);

		
		$comingFrom = pathinfo($_SERVER['HTTP_REFERER'], PATHINFO_DIRNAME); 
		$comingFrom = str_replace('http://', '', $comingFrom);
		$comingFrom = str_replace('https://', '', $comingFrom);
		$comingFrom = str_replace('www.', '', $comingFrom);

	    $comingFrom = getDomainNameOnly($comingFrom);
		$referral = getDomainNameOnly($referral);
		/*if($comingFrom !== $referral && isset($_POST))
		{
			die("Hotlinking not permitted");
		}*/
		$rsPMethods = $objDBCD14->query("SELECT A.PaymentMethodId, PaymentMethod, ShopFee FROM tbl_gf_customer_payment_methods A, tbl_gf_payment_methods B 
				WHERE A.PaymentMethodId = B.PaymentMethodId AND CustomerId = '$customerId' ORDER BY OrderBy");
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

include "template$THEME/shop-product-pv.php";
include 'footer.php';
?>
<script language="javascript" src="<? echo $BASE_URL;?>include/js/modules/sprodpv.js?v=<?=rand_string(5);?>"></script>