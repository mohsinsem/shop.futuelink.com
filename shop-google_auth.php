<?php
error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
$msg = 0;
$message = '';
$usrNm = '';
$usrPwd = '';
$errorMsg = '';
if(isset($_REQUEST['msg']))
	$msg = $_REQUEST['msg'];


if($_POST) {
	if(isset($_POST['auth_code'])) {
		$auth_code = $_POST['auth_code'];
		$asec = $_POST['asec'];
		$username = $_POST['username'];
		$url = $_POST['url'];
		//require 'libraries/googleLib/GoogleAuthenticator.php';
		//$google_obj = new GoogleAuthenticator();
		
		require_once $BACKEND_FOLDER.'include/php/googleLib/Functions.php';
		$google_obj = new Functions();

		$rowUser = $objDBCD14->queryUniqueObject("SELECT City,State,Zip,Address,CustomerId, GAuthSecret,FirstName,LastName,UserName,MerchantAccount,PricePlanId FROM tbl_gf_customers WHERE UserName = '$username'");

		//if($google_obj->verifyCode(theString_Decrypt($asec, '800g73@uTH', 10), $auth_code)) {
		if(!isset($rowUser->GAuthSecret)){
			$errorMsg = 'Please Login again';
			header('Location:'.$BASE_URL.'shop/login?errorMsg='.$errorMsg);
			exit;
		}
		$checkCustomerKey	=  $rowUser->GAuthSecret;
		
		$gAuthSecret = theString_Decrypt($checkCustomerKey, '800g73@uTH', 10);
		
		// if(trim($secret) == '' || 1==1){
		// 	//$secret = $google_obj->secretKey("ClientPanel"); // CREATING GOOGLE SECRET KEY
		// 	//$gAuthSecret = $secret->getSecretKey();
		// 	//$qrCodeUrl = $ga->qrImageGenerator($secret);
		// }

		//echo "<pre> - " . $auth_code . ' - ' . $gAuthSecret;
		
		//$gAuthSecret = $secret->getSecretKey();

		$response = $google_obj->authenticate($gAuthSecret, $auth_code);
		// var_dump($response);
		// exit;

		if($google_obj->authenticate($gAuthSecret, $auth_code)){

			$_SESSION['GSM_FUS_ECustomerId'] = $rowUser->CustomerId;
			$_SESSION['EFName'] = stripslashes($rowUser->FirstName);
			$_SESSION['ELName'] = stripslashes($rowUser->LastName);
			$_SESSION['EUserName'] = $rowUser->UserName;
			$_SESSION['EMerchantAccount'] = $rowUser->MerchantAccount;
			$_SESSION['EUserPriceGroupId'] = $rowUser->PricePlanId;
			$_SESSION['gsmfsnShop_CSRFToken'] = md5(uniqid(rand(), true));
			
			$ip = $_SERVER['REMOTE_ADDR'];
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
			
			 // Logs
			$objDBCD14->execute("INSERT INTO tbl_gf_customer_logs (CustId, Ip, LoginTime, LogoutTime)
			VALUES ('".$rowUser->CustomerId."', '".$ip."', '".$dtTm."', '')");
			$logId = $objDBCD14->lastInsertedId();
			$_SESSION['customerLogId'] = $logId;
								
			$showPopUp = '';	
			if(($rowUser->Address == '') || ($rowUser->City == '') || ($rowUser->State == '') || ($rowUser->Zip == '')){
				$showPopUp = '?popup=1';
			}
			
			if(isset($_SESSION['client_last_visited_'.$_SESSION['GSM_FUS_ECustomerId']])){
				$url = $_SESSION['client_last_visited_'.$_SESSION['GSM_FUS_ECustomerId']].$showPopUp;
			}	
			else{
				$url = $BASE_URL."shop-orders.php".$showPopUp;
			}
					
			if($url!=''){
				echo "<script>window.location = '".$url."'</script>";
			}
			else{
				$errorMsg = 'Please Login again';
				header('Location:'.$BASE_URL.'shop/login?errorMsg='.$errorMsg);
				exit;
			}
		}else{
			$errorMsg= 'Invalid Code for Authenticator, Please Login again and try again';
			header('Location:'.$BASE_URL.'shop/login?errorMsg='.$errorMsg);
			exit;
		}
	}
}

include 'shop-header.php';
include "template$THEME/google_auth.php";
include 'footer.php';
?>