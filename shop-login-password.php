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

$redirectUrl = isset($_REQUEST['redirect']) ? check_input($_REQUEST['redirect'], $objDBCD14->dbh) : '';
if($redirectUrl != ''){
	$_SESSION['webURL'] = $BASE_URL . "shop/checkout";
}
$phone = $countryId = $errorMsg = '';

$fbname = '';
$fbemail = '';
$fbid = '';

$msg = 0;
$message = '';
$usrNm = '';
$usrPwd = '';
$errorMsg = '';


// Render Facebook login button
$fc = isset($_REQUEST['fc']) ? $purifier->purify(check_input($_REQUEST['fc'], $objDBCD14->dbh)) : 0;
if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	if($fc == '0')
		header('Location:'.$BASE_URL.'shop/orders');
	else if($fc == '1')
		header('Location:'.$BASE_URL.'shop/checkout');
}
include 'shop-header.php';

$userName = isset($_POST['txtUserName']) ? $purifier->purify(check_input($_POST['txtUserName'], $objDBCD14->dbh)) : '';
$pwd = isset($_POST['txtPassword']) ? check_input($_POST['txtPassword'], $objDBCD14->dbh) : '';
$email = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';

if(isset($_REQUEST['msg']))
	$msg = $_REQUEST['msg'];
if(isset($_POST['txtUserName']))
{
	
	include($BACKEND_FOLDER."include/php/validation.class.php");
	$objForm = new validation();
	$errorMsg = $objForm->username_validation($userName, 'Username');
	if(trim($errorMsg) == '')
		include 'verifyshoploginpassword.php';
}
if(isset($_POST['txtEmail']))
{
	$phone = isset($_POST["txtPhone"]) ? $purifier->purify(check_input($_POST["txtPhone"], $objDBCD14->dbh)) : '';
	$firstName = isset($_POST["txtFName"]) ? $purifier->purify(check_input($_POST["txtFName"], $objDBCD14->dbh)) : '';
	$lastName = isset($_POST["txtLName"]) ? $purifier->purify(check_input($_POST["txtLName"], $objDBCD14->dbh)) : '';
	$password = isset($_POST["txtPassword"]) ? check_input($_POST["txtPassword"], $objDBCD14->dbh) : '';
	$cPwd = isset($_POST["txtRePassword"]) ? check_input($_POST["txtRePassword"], $objDBCD14->dbh) : '';
	include($BACKEND_FOLDER."include/php/validation.class.php");
	$objForm = new validation();
	$errorMsg = $objForm->email_validation($email, 'E-mail Address');
	$errorMsg .= $objForm->name_validation($firstName, $CDVAR24);
	$errorMsg .= $objForm->name_validation($lastName, $CDVAR9);
	$errorMsg .= $objForm->password_validation($password, 0, $CDVAR7);
	$errorMsg .= $objForm->password_validation($cPwd, 0, $CDVAR8);
	if($password != $cPwd)
		$errorMsg .= "$CDVAR7 and $CDVAR8 do not match!<br />";
	
	if(trim($errorMsg) == '')
	{
		$result = $objDBCD14->queryUniqueObject("SELECT CustomerId FROM tbl_gf_customers WHERE UserName = '$email'");
		if (isset($result->CustomerId) && $result->CustomerId != '')
		{
			$errorMsg = "$CDVAR67 '" .$email . "' $CDVAR68";
		}
		else
		{
			$dtTm = @date('Y-m-d H:i:s');
			$password = encryptThe_String($password);
			$ip = $_SERVER['REMOTE_ADDR'];
			$objDBCD14->execute("INSERT INTO tbl_gf_customers (UserName, FirstName, LastName, UserPassword, AddedAt, IP, Phone) VALUES 
					('$email', '$firstName', '$lastName', '$password', '$dtTm', '$ip', '$phone')");
			$userId = $objDBCD14->lastInsertedId();
			$_SESSION['GSM_FUS_ECustomerId'] = $userId;
			$_SESSION['EFName'] = $firstName;
			$_SESSION['ELName'] = $lastName;
			$_SESSION['EUserName'] = $email;
			$_SESSION['EUserPriceGroupId'] = 0;
			eRegistrationEmail($email, $firstName.' '.$lastName, $ip, $userId, $email, $objDBCD14);
			//changePricesAsPerCustomer($currencyId, $objDBCD14);
			echo "<script>window.location = '".$BASE_URL."shop/checkout'</script>";
		}
	}
}
switch($msg)
{
	case 1:
		$errorMsg = $CDVAR35;
		break;
	case 2:
		$errorMsg = $CDVAR183;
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
include "template$THEME/shop-login-password.php";
include 'footer.php';
?>