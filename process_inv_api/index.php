<?php
include_once('../include/php/config.php');
include_once('../'.$BACKEND_FOLDER."include/php/config.php");
include_once('../'.$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include_once('../'.$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include_once('../'.$BACKEND_FOLDER.'include/php/functions.php');
require_once $HTML_PURIFIER_TYPE == '0' ? '../include/php/htmlpurifier/library/HTMLPurifier.auto.php' : '../include/php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 

$apiResult = array();
$userName_ENC = isset($_POST['business']) ? $purifier->purify(check_input($_POST['business'], $objDBCD14->dbh)) : '';
$invId_ENC = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$credits_ENC = isset($_POST['credits']) ? $purifier->purify(check_input($_POST['credits'], $objDBCD14->dbh)) : '';
$amount_ENC = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$currency_ENC = isset($_POST['currency']) ? $purifier->purify(check_input($_POST['currency'], $objDBCD14->dbh)) : '';
$token = isset($_POST['token']) ? $purifier->purify(check_input($_POST['token'], $objDBCD14->dbh)) : '';
$apiKey_ENC = isset($_POST['ak']) ? $purifier->purify(check_input($_POST['ak'], $objDBCD14->dbh)) : '';
$pmntGWID_ENC = isset($_POST['pmntGWID']) ? $purifier->purify(check_input($_POST['pmntGWID'], $objDBCD14->dbh)) : '';
$transID_ENC = isset($_POST['transID']) ? $purifier->purify(check_input($_POST['transID'], $objDBCD14->dbh)) : '';
$uName_ENC = isset($_POST['uName']) ? $purifier->purify(check_input($_POST['uName'], $objDBCD14->dbh)) : '';
$uEmail_ENC = isset($_POST['uEmail']) ? $purifier->purify(check_input($_POST['uEmail'], $objDBCD14->dbh)) : '';
$ACTION_ENC = isset($_POST['action']) ? $purifier->purify(check_input($_POST['action'], $objDBCD14->dbh)) : '';

/******************************************* DECRYPTING THE VALUES *********************************************/
$ARR_KEYS = getDataEncKeys($objDBCD14);
$USER_NAME = decryptFormData($userName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$UNLOCK_USER_NAME = decryptFormData($uName_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$USER_EMAIL = decryptFormData($uEmail_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$invId = decryptFormData($invId_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$credits = decryptFormData($credits_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$amount = decryptFormData($amount_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$currency = decryptFormData($currency_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$API_KEY = decryptFormData($apiKey_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$pmntGWID = decryptFormData($pmntGWID_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$transID = decryptFormData($transID_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
$ACTION = decryptFormData($ACTION_ENC, $ARR_KEYS[0], $ARR_KEYS[1]);
/******************************************* DECRYPTING THE VALUES *********************************************/

//if($pmntGWID != '' && $transID != '')
//{
	$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, SecretAPIKey, SecretAPIKeyURL FROM tbl_gf_customers WHERE UserName = '$USER_NAME'");
	if(isset($rowCustomer->SecretAPIKey) && $rowCustomer->SecretAPIKey != '')
	{
		$apiKey = decryptFormData($rowCustomer->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]);
		$customerId = $rowCustomer->CustomerId;
		if($apiKey == $API_KEY)
		{
			switch($ACTION)
			{
				case 'process':
					include 'masspayment.php';
					break;
				case 'transferCr':
					include 'cr_transfer.php';
					break;
			}
		}
		else
		{
			$apiResult['ERROR'][] = array( 'MESSAGE' => 'Invalid API Key!');
		}
	}	
	else
	{
		$apiResult['ERROR'][] = array( 'MESSAGE' => 'Invalid Username!');
	}
/*
}
else
{
	$apiResult['ERROR'][] = array( 'MESSAGE' => 'Invalid Payment Gateway ID or Transaction ID!');
}
*/
/*
echo '<pre>';
print_r($apiResult);
echo '</pre>';*/
$objDBCD14->close();
echo json_encode($apiResult);
?>