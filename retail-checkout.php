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

$storeId = isset($_REQUEST['storeId']) ? check_input($_REQUEST['storeId'], $objDBCD14->dbh) : '';
$message = '';
$errorMsg = '';

if(!isset ($storeId))
{
	header('Location:'.$BASE_UR);
}

if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	header('Location:'.$BASE_URL.'shop/orders');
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

$userName 		= isset($_POST['txtUserName']) ? $purifier->purify(check_input($_POST['txtUserName'], $objDBCD14->dbh)) : '';
$rtlCheckout 	= isset($_POST['txtRtlCheckout']) ? $purifier->purify(check_input($_POST['txtRtlCheckout'], $objDBCD14->dbh)) : '';
$storeId 		= isset($_POST['storeId']) ? $purifier->purify(check_input($_POST['storeId'], $objDBCD14->dbh)) : '';

if(isset($_POST['txtUserName']))
{

	include($BACKEND_FOLDER."include/php/validation.class.php");
	$objForm = new validation();
	$errorMsg = $objForm->username_validation($userName, 'Username');

	if(trim($errorMsg) == ''){

		$rowUserCheck = $objDBCD14->queryUniqueObject("SELECT CustomerId, UserName FROM tbl_gf_customers WHERE UserName = '$userName'");

		// check if doesnot exist in system then redirect to quick retail register page.
		if(!isset($rowUserCheck->CustomerId)){

			$urlReg = $BASE_URL."retail-checkout-register.php";
			echo "<script>window.location = '".$urlReg."'</script>";
			exit;
		}
		else{

			// check email verifications etc
			include 'verifyshoplogin.php';
		}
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
include "template$THEME/retail-checkout.php";
include 'footer.php';
?>