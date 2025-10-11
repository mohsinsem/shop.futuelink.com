<?php

require_once 'vendor/facebook/vendor/autoload.php';
require('include/php/startsession.php');
include 'header_includes.php';
error_reporting(0);
/* unset($_SESSION['fbname']);
unset($_SESSION['fbid']);
unset($_SESSION['fbemail']);
unset($_SESSION['access_token']);
 echo "<pre>";
print_r($_SESSION);
exit; */


//$userName 		= isset($_POST['txtUserName']) ? $purifier->purify(check_input($_POST['txtUserName'], $objDBCD14->dbh)) : '';
//$rtlCheckout 	= isset($_POST['txtRtlCheckout']) ? $purifier->purify(check_input($_POST['txtRtlCheckout'], $objDBCD14->dbh)) : '';
$storeId 		= isset($_SESSION['storeId']) ? $purifier->purify(check_input($_SESSION['storeId'], $objDBCD14->dbh)) : '';
$pwd 			= isset($_POST['txtPassword']) ? check_input($_POST['txtPassword'], $objDBCD14->dbh) : '';
$email 			= $userName = isset($_SESSION['LoginEmail']) ? $purifier->purify(check_input($_SESSION['LoginEmail'], $objDBCD14->dbh)) : '';
$sCode   		= isset($_POST["security_code"]) ? $purifier->purify(check_input($_POST["security_code"], $objDBCD14->dbh)) : '';
$rtlCheckout	= 1;
$message = '';
$errorMsg = '';

if(!isset ($storeId))
{
	header('Location:'.$BASE_UR);
}

include 'shop-header.php';

if(isset($_REQUEST['msg']))
	$msg = $_REQUEST['msg'];

$c = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();
	
if($totalItems <= 0){
	
	$allow = 0;
	$tittle = 'Empty Cart';
	$message = 'Please select products to process.';
}


if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	header('Location:'.$BASE_URL.'shop/orders');
}

if (empty($email)) {
    $urlReg = $BASE_URL;
    echo "<script>window.location = '".$urlReg."';</script>";
    exit;
}

if(isset($_POST["security_code"])){
	if( $_SESSION['security_code'] != $sCode && !empty($_SESSION['security_code'] ) ) {
		$errorMsg = 'You have provided invalid sum of given numbers!  <br />';	

		header('Location:'.$BASE_URL.'retail-checkout-password.php?redirect=storeUrl&storeId='.$storeId.'&errorMsg='.$errorMsg);
		exit;
	}
}

if(isset($_POST['txtPassword']))
{

	include($BACKEND_FOLDER."include/php/validation.class.php");
	$objForm = new validation();
	$errorMsg = $objForm->username_validation($userName, 'Username');

	if(trim($errorMsg) == ''){
		include 'verifyshoploginpassword.php';
	}
		
}

switch($msg)
{
	case 1:
		$errorMsg = $CDVAR35;
		break;
	case 2:
		$errorMsg = $CDVAR36;
		break;
	case 3:
		$message = $CDVAR37;
		break;
	case 4:
		$errorMsg = $CDVAR63;
		break;
	case 5:
		$errorMsg = $CDVAR64;
		break;
	case 6:
		$errorMsg = $CDVAR65;
		break;
	case 7:
		$errorMsg = $CDVAR66;
		break;
	case 8:
		$errorMsg = $reason;
		break;
	case 9:
		$errorMsg = 'Your account is not approved, please contact admin';
		break;
}

include 'shop-header.php';
include "template$THEME/retail-checkout-password.php";
include 'footer.php';
?>