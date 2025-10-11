<?php
require('../../php/startsession.php');
include("../../php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 

$purpose = $_REQUEST['purpose'];
@set_time_limit(0);

$rsStngs = $objDBCD14->queryUniqueObject('SELECT EncKeyPwd, EncKeyLen FROM tbl_gf_email_settings WHERE Id = 1');
$API_KEY_ENCRYPT_PWD = $rsStngs->EncKeyPwd;
$API_KEY_ENCRYPT_LEN = $rsStngs->EncKeyLen;
$msg = '';

if ($purpose == 'vc')
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_api WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND Active = '1'");

	if (isset($row->APIId) && $row->APIId != '')
	{
		$apiKey = decryptAPIKey($row->APIKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);
		
		$url = $row->APIURL;
		$apiType = $row->APIType;
		$username = $row->APIUsername;
	}
	if($apiType == '1')
	{
		require('../../../apis/dhru/dhrufusionapi.class.php');
		$api = new DhruFusion();
		$arrResponse = $api->action('accountinfo', $apiKey, $username, $url);
		if (is_array($arrResponse))
		{
			if (isset($arrResponse['SUCCESS'][0]))
				$msg = 'API has been connected successfully!';
			else if (isset($arrResponse['ERROR'][0]))
				$msg = 'Connection Error: ' . htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
		}
		else
		{
			$msg = 'Connection Error: Unknown Error!';
		}
	}
}
else if ($purpose == 'syncIMEI')
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_api WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND Active = '1'");
	if (isset($row->APIId) && $row->APIId != '')
	{
		$apiKey = decryptAPIKey($row->APIKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);
		$url = $row->APIURL;
		$apiType = $row->APIType;
		$username = $row->APIUsername;
		$id = $row->APIId;
	}
	if($apiType == '1')
	{
		require('../../../apis/dhru/dhrufusionapi.class.php');
		$api = new DhruFusion();
		include 'sync_dhru_imeiservices.php';
	}
}
else if ($purpose == 'syncSS')
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_api WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND Active = '1'");
	if (isset($row->APIId) && $row->APIId != '')
	{
		$apiKey = decryptAPIKey($row->APIKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);
		$url = $row->APIURL;
		$apiType = $row->APIType;
		$username = $row->APIUsername;
		$id = $row->APIId;
	}
	if($apiType == '1')
	{
		require('../../../apis/dhru/dhrufusionapi.class.php');
		$api = new DhruFusion();
		include 'sync_dhru_serverservices.php';
	}
}
$objDBCD14->close();
echo $msg;
?>