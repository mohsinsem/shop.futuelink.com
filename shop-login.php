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

if(isset($_POST['txtPhoneFb']))
{
	$phone = isset($_POST["txtPhoneFb"]) ? $purifier->purify(check_input($_POST["txtPhoneFb"], $objDBCD14->dbh)) : '';
	$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
	
	$countryId = isset($_POST["countryFb"]) ? $purifier->purify(check_input($_POST["countryFb"], $objDBCD14->dbh)) : '0';
	
	if($countryId == 0){
		$errorMsg .= 'Invalid Country <br>';
	}
	if($phone == ''){
		$errorMsg .= 'Please Fill the Mobile no <br>';
	}
	
	if($_SERVER['HTTP_HOST'] != 'localhost')
	{
		// In the below file secret key is used hard coded because of version its not being passed in reaptchalib.php file.
		require_once "include/php/recaptchalib.php";
		$response = null;
		$reCaptcha = new ReCaptchaClass($GOOGLE_CAPTCHA_SECRET_KEY);
		$response = $reCaptcha->verifyResponse(
			$_SERVER["REMOTE_ADDR"],
			$_POST["g-recaptcha-response"]
		);
		
		if ($response != null && $response->success)
		{
			// DO NOTHING
		}
		else{
			$errorMsg .= 'Invalid Value for Captcha <br>';
			
			//header('Location:'.$BASE_URL.'shop/register?errorMsg='.$errorMsg);
			//exit;
			
		}
	}
	
	if(trim($errorMsg) == ''){
		
		$password = $passwordPlan = generatePassword(6,1);
		$arr = getEmailDetails($objDBCD14);
				
		$dtTm = @date('Y-m-d H:i:s');
		$password = encryptThe_String($password);
		//$disableUser = $ALLOWUSERTOLOGIN == '1' ? 0 : '1';
		$ip = getRealUserIp();
		
		$phone = $code.$phone;
		
		$email 		= $_SESSION['fbemail'];
		$firstName  = $_SESSION['fbname'];
		$fbid  = $_SESSION['fbid'];
		
		$objDBCD14->execute("INSERT INTO tbl_gf_customers (UserName, FirstName, UserPassword, AddedAt, IP, Phone, CountryId,Fbid) VALUES 
				('$email', '$firstName', '$password', '$dtTm', '$ip', '$phone', '$countryId', '$fbid')");
		$userId = $objDBCD14->lastInsertedId();
		
		if($userId){
			shopRegistrationEmailThroughFb($email, $passwordPlan , $firstName, $ip, $userId, $objDBCD14,$phone,$countryId);
			
			// Assign payment methods to New Registrations
			$rsPMs = $objDBCD14->query("SELECT PaymentMethodId FROM tbl_gf_payment_methods A,
			tbl_gf_pay_method_types B WHERE A.PayMethodTypeId = B.PayMethodTypeId AND A.PayMethodTypeId <> '17' AND DisabledAtSignUp = 0 ORDER BY OrderBy");
			$count = $objDBCD14->numRows($rsPMs);
			if($count != 0){
				while($row = $objDBCD14->fetchNextObject($rsPMs))
				{
					$objDBCD14->execute("INSERT INTO tbl_gf_customer_payment_methods (CustomerId, PaymentMethodId) VALUES ('$userId', '$row->PaymentMethodId')");
				}
			}
			
			$IP = $_SERVER['REMOTE_ADDR'];
			$countryISO = getLocationInfoByIp($IP);
			if($countryISO){
				$objDBCD14->execute("INSERT INTO tbl_gf_user_login_countries (CustId, ISO) VALUES ('$userId', '$countryISO')");
			}
			
			$message = 'An email has been sent to your email address, please check for further details!';
			
			$url = getBaseUrl().'shop/login?successMsg='.$message;
			echo "<script>window.location = '".$url."'</script>";
			exit;
		}
	}
}

if(!isset($_REQUEST['show_fb_popup'])){
		
	// Call Facebook API
	$facebook = new \Facebook\Facebook([
	  'app_id'      => '725890841768037',
	  'app_secret'     => '8c3419c959fcb663c5d60b80c38dbd6a',
	  'default_graph_version'  => 'v2.10'
	]);

	$facebook_output = '';
	$facebook_helper = $facebook->getRedirectLoginHelper();
	$url = getBaseUrl().'shop/login/';

	if(isset($_GET['code'])){
		
	 if(isset($_SESSION['access_token'])){
		$access_token = $_SESSION['access_token'];
	 }
	 else{
		$access_token = $facebook_helper->getAccessToken();
		$_SESSION['access_token'] = $access_token;
		$facebook->setDefaultAccessToken($_SESSION['access_token']);
	 }

	 $graph_response = $facebook->get("/me", $access_token);
	 $facebook_user_info = $graph_response->getGraphUser();
	
	 if($facebook_user_info){
		 
		 $curl = curl_init();
		 // Set some options - we are passing in a useragent too here
		 curl_setopt_array($curl, array(
		 CURLOPT_RETURNTRANSFER => 1,
		 CURLOPT_URL => 'https://graph.facebook.com/'.$facebook_user_info['id'].'?fields=name,email&access_token='.$access_token,
		 CURLOPT_USERAGENT => 'snooptravel via curl'
		 ));
		
		 // Send the request & save response to $resp
		 $resp = curl_exec($curl);
		 $user_fb = json_decode($resp, 1);
		 
		 if(!empty($user_fb['id']))
		 {
			$_SESSION['fbid'] = $fbid = $user_fb['id'];
		 }
		 if(!empty($user_fb['name']))
		 {
			$_SESSION['fbname'] = $fbname = $user_fb['name'];
		 }
		 if(!empty($user_fb['email']))
		 {
			$_SESSION['fbemail'] = $fbemail = $user_fb['email'];
		 }
		 
		 // Check if FB ID is added in system
		 $rowFbUser = $objDBCD14->queryUniqueObject("SELECT CustomerId,Fbid,DisableUser,UserName,FirstName,LastName,NewSystemEmailSecurity,MerchantAccount FROM tbl_gf_customers WHERE Fbid = '$fbid' AND UserName = '$fbemail'");
		 
		 if(isset($rowFbUser->Fbid)){
			 // Login him
			 if($rowFbUser->DisableUser == 1){
				$errorMsg .= 'Account is disabled. Please contact admin. <br>'; 
			 }
			 else{
				 //Check if new system email security enable
				if($rowFbUser->NewSystemEmailSecurity == 1) {
					if(isset($_COOKIE["FirstTimerCookie".$rowFbUser->CustomerId])){
						
						// Unique Login session to check and make login only once in different Systems
						$sessionCode = sha1('futue'.gethostbyaddr($_SERVER['REMOTE_ADDR']).rand_integers(8).$_SERVER['HTTP_USER_AGENT'].'link');
						$objDBCD14->execute("UPDATE tbl_gf_customers SET UserLoginSession = '".$sessionCode."' WHERE CustomerId = '".$rowFbUser->CustomerId."'");
						
						$_SESSION['GSM_FUS_ECustomerId'] = $rowFbUser->CustomerId;
						$_SESSION['UserLoginSession'] = $sessionCode;
						$_SESSION['EFName'] = stripslashes($rowFbUser->FirstName);
						$_SESSION['ELName'] = stripslashes($rowFbUser->LastName);
						$_SESSION['EUserName'] = $rowFbUser->UserName;
						$_SESSION['EMerchantAccount'] = $rowFbUser->MerchantAccount;
						//$_SESSION['EUserPriceGroupId'] = $rowUser->PricePlanId;
						$_SESSION['gsmfsnShop_CSRFToken'] = md5(uniqid(rand(), true));	
						
						
						// This is for Notification
						$tcktNo = rand_integers(8);
						$ip = $_SERVER['REMOTE_ADDR'];
						$dtTm = setDtTmWRTYourCountry($objDBCD14);
						$hstDesc = 'Successful Login at ' . $dtTm . ' From IP ' . $ip;
						$msg = convertNextLineToBRTag($hstDesc);
						$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
							 VALUES ('$tcktNo', '".$rowFbUser->CustomerId."', '-', '', '', 'Successful Login', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");
							 
						// Logs
						$objDBCD14->execute("INSERT INTO tbl_gf_customer_logs (CustId, Ip, LoginTime, LogoutTime)
						VALUES ('".$rowFbUser->CustomerId."', '".$ip."', '".$dtTm."', '')");
						$logId = $objDBCD14->lastInsertedId();
						$_SESSION['customerLogId'] = $logId;								
							 
						// Make column 0 of Allow profile update
						$objDBCD14->execute("UPDATE tbl_gf_customers SET AllowProfileChanges = 0 , IsOnline = 1  WHERE CustomerId = " .$rowFbUser->CustomerId);
						
					}
				}
			 } 
		 }
		 else{
			
			$url = getBaseUrl().'shop/login?show_fb_popup=1';
			echo "<script>window.location = '".$url."'</script>";
			exit;
			
		 }
		 
	 }
		 
	}
	else{
		// Get login url
		$facebook_permissions = ['email']; // Optional permissions
		$facebook_login_url = $facebook_helper->getLoginUrl($url, $facebook_permissions);

	}

}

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
	if(trim($errorMsg) == ''){
		include 'verifyshoplogin.php';
	}
		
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
include "template$THEME/shop-login.php";
include 'footer.php';
?>