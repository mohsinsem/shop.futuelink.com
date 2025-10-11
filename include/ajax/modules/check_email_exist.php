<?php
require('../../php/startsession.php');
include("../../php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 

$email 	 = isset($_REQUEST['email']) ? $_REQUEST['email'] : '';
$captcha = isset($_REQUEST['g-recaptcha-response']) ? $_REQUEST['g-recaptcha-response'] : '';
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
		
	}
}
$objDBCD14->close();
echo $msg;
?>