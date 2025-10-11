<?php

require_once 'vendor/facebook/vendor/autoload.php';
require('include/php/startsession.php');
include 'header_includes.php';
error_reporting(0);


// Show all errors
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);

use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;

require 'country-phoneno-validation-7.4/vendor/autoload.php';

// Function to get browser info
function getBrowserInfo()
{
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    return [
        'user_agent' => $userAgent,
        'ip'         => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
        'browser'    => get_browser_name($userAgent),
        'os'         => get_os($userAgent),
    ];
}

// Helper to detect browser
function get_browser_name($userAgent)
{
    if (strpos($userAgent, 'Edg') !== false) return 'Edge';
    elseif (strpos($userAgent, 'Chrome') !== false) return 'Chrome';
    elseif (strpos($userAgent, 'Safari') !== false) return 'Safari';
    elseif (strpos($userAgent, 'Firefox') !== false) return 'Firefox';
    elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) return 'Internet Explorer';
    return 'Unknown';
}

// Helper to detect OS
function get_os($userAgent)
{
    if (preg_match('/linux/i', $userAgent)) return 'Linux';
    if (preg_match('/macintosh|mac os x/i', $userAgent)) return 'Mac';
    if (preg_match('/windows|win32/i', $userAgent)) return 'Windows';
    return 'Unknown';
}


function validatePhoneNumber($phone, $countryCode)
{
    $phoneUtil = PhoneNumberUtil::getInstance();

    try {
        // Parse the number with the expected region
        $numberProto = $phoneUtil->parse($phone, strtoupper($countryCode));

        // Validate number
        if ($phoneUtil->isValidNumber($numberProto)) {
            $regionCode = $phoneUtil->getRegionCodeForNumber($numberProto);

            // Check if region matches the given country code
            return (strtoupper($regionCode) === strtoupper($countryCode));
        } else {
            return false;
        }

    } catch (NumberParseException $e) {
        // Invalid number format
        return false;
    }
}

// // ✅ Example usage:
// var_dump(validatePhoneNumber("+447700900123", "GB")); // true (UK number)
// echo '<br>';

// var_dump(validatePhoneNumber("07700900123", "GB"));   // true (UK local format)
// echo '<br>';

// var_dump(validatePhoneNumber("+923337276322", "GB")); // false (Pakistan number)
// echo '<br>';

// var_dump(validatePhoneNumber("+14155552671", "US"));  // true (USA number)
// echo '<br>';

// exit;

// Convert to JSON
$browserInfo = json_encode(getBrowserInfo(), JSON_UNESCAPED_SLASHES);
$browserInfo = stripslashes($browserInfo);

// echo $browserInfo;
// exit;

// $fromName 	= 'Futue';
// $otpCode  	= generatePin(6);
// $phone  	= '+923173664923';
// $twilioMsg 	= 'Your '.$fromName.' Registration WhatsApp OTP Code is '.$otpCode;

// //$headingLabel = ' WhatsApp';	
// sendTwilioWhatsAppMessage($phone, $twilioMsg, $otpCode);
// exit;

// Get current IP


// Fetch all fraud formats from DB
$arr = getEmailDetails($objDBCD14);

$ip = $_SERVER['REMOTE_ADDR'];

if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	header('Location:'.$BASE_URL.'shop/orders');
}

// 2 hours ago
$twoHoursAgo = date('Y-m-d H:i:s', strtotime('-4 hours'));
$query = " SELECT COUNT(*) AS total FROM tbl_gf_customers WHERE IP = '$ip' AND AddedAt >= '$twoHoursAgo' AND AddedAt <= NOW() ";
// Check if this IP has registered within the last 2 hours
$checkIpRegistration = $objDBCD14->queryUniqueObject($query);
		
if(isset($checkIpRegistration->total) && $checkIpRegistration->total > 2){
	echo ' You are not allowed to register.';
	exit;
}

$email = '';
$firstName = '';
$lastName = '';
$webLink = '';
$proofIdentType = '';
$proofAddType = '';
$proofIdentFile = '';
$proofAddFile = '';
$transferCredits = '';
$addFunds = '';
$countryId = '';
$phone = '';
$message = '';
$errorMsg = '';

$rowSettings = $objDBCD14->queryUniqueObject('SELECT OtpType,TransferFunds,AddFunds,Validation,FirstLogin,AllowPayUrl,AllowWithDraw,AdminApproval,CanLoginFrmOtherCntry FROM tbl_gf_email_settings WHERE Id = 1');

$transferCredits = $rowSettings->TransferFunds;
$addFunds = $rowSettings->AddFunds;
$allowValidation = $rowSettings->Validation;
$firstLogin = $rowSettings->FirstLogin;
$allowPayUrl = $rowSettings->AllowPayUrl;
$allowWithDraw = $rowSettings->AllowWithDraw;
$adminApproval = $rowSettings->AdminApproval;
$otherCountry = $rowSettings->CanLoginFrmOtherCntry;
$otpType = $rowSettings->OtpType;

$email = isset($_POST["txtEmail"]) ? $purifier->purify(check_input($_POST["txtEmail"], $objDBCD14->dbh)) : '';
$firstName = isset($_POST["txtFName"]) ? $purifier->purify(check_input($_POST["txtFName"], $objDBCD14->dbh)) : '';
$lastName = isset($_POST["txtLName"]) ? $purifier->purify(check_input($_POST["txtLName"], $objDBCD14->dbh)) : '';
$phone = isset($_POST["txtPhone"]) ? $purifier->purify(check_input($_POST["txtPhone"], $objDBCD14->dbh)) : '';
$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';

$countryId = isset($_POST["country"]) ? $purifier->purify(check_input($_POST["country"], $objDBCD14->dbh)) : '0';
$password = isset($_POST["txtPassword"]) ? check_input($_POST["txtPassword"], $objDBCD14->dbh) : '';
$cPwd = isset($_POST["txtRePassword"]) ? check_input($_POST["txtRePassword"], $objDBCD14->dbh) : '';
$address = isset($_POST["txtAddress"]) ? $purifier->purify(check_input($_POST["txtAddress"], $objDBCD14->dbh)) : '';
$state = isset($_POST["txtState"]) ? $purifier->purify(check_input($_POST["txtState"], $objDBCD14->dbh)) : '';
$city = isset($_POST["txtCity"]) ? $purifier->purify(check_input($_POST["txtCity"], $objDBCD14->dbh)) : '';
$zip = isset($_POST["txtZip"]) ? $purifier->purify(check_input($_POST["txtZip"], $objDBCD14->dbh)) : '';
$webLink = isset($_POST["webLink"]) ? $purifier->purify(check_input($_POST["webLink"], $objDBCD14->dbh)) : '';
$proofIdentType = isset($_POST["proofIdentType"]) ? $purifier->purify(check_input($_POST["proofIdentType"], $objDBCD14->dbh)) : '';
$proofAddType = isset($_POST["proofAddType"]) ? $purifier->purify(check_input($_POST["proofAddType"], $objDBCD14->dbh)) : '';

$phoneFull = '+'.$code.$phone;
$sCode = isset($_POST["security_code"]) ? $purifier->purify(check_input($_POST["security_code"], $objDBCD14->dbh)) : '';

if(isset($_POST['txtEmail']))
{

	$rsCountryDetails = $objDBCD14->queryUniqueObject("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE CountryId = " . $countryId);
	$countryISOCust	  = $rsCountryDetails->ISO ?? 'GB';

	include($BACKEND_FOLDER."include/php/validation.class.php");
	
	$objForm = new validation();
	$errorMsg .= $objForm->password_validation($password, 0, $CDVAR7);
	$errorMsg .= $objForm->password_validation($cPwd, 0, $CDVAR8);
	if($password != $cPwd)
		$errorMsg .= "$CDVAR7 and $CDVAR8 do not match!<br />";
	$errorMsg .= $objForm->name_validation($firstName, $CDVAR24);
	$errorMsg .= $objForm->name_validation($lastName, $CDVAR9);
	$errorMsg .= $objForm->email_validation($email, $CDVAR6);
	
	// check if Email is Fraud then dnt allow to register the user
	if(checkFraudEmail($email,$objDBCD14) != 1){

		$reasonCard = checkFraudEmail($email,$objDBCD14);
		$isReview = 1;
		$AUTO_FILL = 0;
		$makePayment = false;
		$reason = 'Registration failed due to ('.$reasonCard.'),  please check the customer trying to register with Block Email ' . $email;
		//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
		
		$errorMsg .= 'Error! Registration failed due to this email ('.$email.') was found to be fraudulent & blocked.';
		$arr = getEmailDetails($objDBCD14);
		$msg = 4;
		$emailMsg = '<p style="background:red; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; ">
		'.$reason.'</p> <br />';
		
		sendGeneralEmail($arr[4], $arr[0], $arr[1], $firstName, 'Blocked Email Registration '.$arr[2], '', $emailMsg, $objDBCD14);
	}
	
	// if( $_SESSION['security_code'] != $sCode && !empty($_SESSION['security_code'] ) ) {
	// 	$errorMsg .= 'You have provided invalid sum of given numbers!  <br />';	
	// }
	
	if(validatePhoneNumber($phoneFull, $countryISOCust) == false) {
		$errorMsg .= 'You have provided Invalid phone number format! <br />';	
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
		if (strpos(strtolower($email), $word) !== false) {
			$isFraud = true;
		}
	}

	if($isFraud == true){
		
		$reason	  = 'A customer attempted to register using a suspicious email format. The details are as follows: ' . $email;
		$emailMsg = '<p style="background:red; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; ">
		'.$reason.'</p> <br />';

		sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Wrong Email Format Registration '.$arr[2], '', $emailMsg, $objDBCD14);

		$registerLink = $BASE_URL.'shop/register';
		echo "<script>window.location = '".$registerLink."'</script>";
		exit;
	}
	
	if(substr_count($email, ".") > 4){
		
		$messageWrongEmailData = "";
		foreach ($_POST as $key => $value)
		$messageWrongEmailData .= "Field ".htmlspecialchars($key)." is ".htmlspecialchars($value)."<br>";
		
		$ip_info = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=".$_SERVER['REMOTE_ADDR']));
		foreach ($ip_info as $key => $value)
		$messageWrongEmailData .= "Field ".htmlspecialchars($key)." is ".htmlspecialchars($value)."<br>";
		
		$errorMsg .= 'Error! Registration failed <br>';
		$reason = 'Registration with wrong email format ('.$email.') please check this and remove if its invalid.';
		$arr = getEmailDetails($objDBCD14);
		$msg = 4;
		$emailMsg = '<p style="background:red; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; ">
		'.$reason.'</p> <br />';
		
		$emailMsg .= $messageWrongEmailData;
		
		//sendGeneralEmail($arr[4], $arr[0], $arr[1], $firstName, 'Wrong Email Format Registration '.$arr[2], '', $emailMsg, $objDBCD14);
		//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $firstName, 'Wrong Email Format Registration '.$arr[2], '', $emailMsg, $objDBCD14);
		
		$emailMsg2 = '';
		$emailMsg2 .= 'Captcha = ' . $_POST["g-recaptcha-response"] . '<br>';
		$emailMsg2 .= 'Response = ' . print_r($response, true ) . '<br>';
		
		//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $firstName, 'Wrong Email Format Registration Captcha'.$arr[2], '', $emailMsg2, $objDBCD14);
		
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		$objDBCD14->execute("INSERT INTO tbl_gf_blocked_ips (IP, DtTm, Comments) VALUES ('".$_SERVER['REMOTE_ADDR']."', '$dtTm', 'Wrong Email Format Registration')");
	}
			
	$target_dir = "pdfs/";
	$fileIdent = '';
	$fileAdd = '';

	if(isset($_FILES["proofIdentFile"]["name"]) && $_FILES["proofIdentFile"]["name"] != '') {
		$fileIdent = $_FILES["proofIdentFile"]["name"];
		$target_file_ident = $target_dir . basename($_FILES["proofIdentFile"]["name"]);
		$identFileType = strtolower(pathinfo($target_file_ident,PATHINFO_EXTENSION));
		// Allow certain file formats
		if($identFileType != "pdf") {
		  $errorMsg .= "Proof of identity (Only Pdf files are allowed!) <br>";
		}
		else{
			move_uploaded_file($_FILES["proofIdentFile"]["tmp_name"], $target_file_ident);
		}
	}
	else{
		if($allowValidation == 1){
			$errorMsg .= "Proof of identity file required<br>";
		}
	}
	if(isset($_FILES["proofAddFile"]["name"]) && $_FILES["proofAddFile"]["name"] != '') {
		$fileAdd = $_FILES["proofAddFile"]["name"];
		$target_file_addr  = $target_dir . basename($_FILES["proofAddFile"]["name"]);
		$addFileType   = strtolower(pathinfo($target_file_addr,PATHINFO_EXTENSION));
		
		// Allow certain file formats
		if($addFileType != "pdf") {
		  $errorMsg .= "Proof of address (Only Pdf files are allowed!) <br>";
		}
		else{
			move_uploaded_file($_FILES["proofAddFile"]["tmp_name"], $target_file_addr);
		}
	}
	else{
		if($allowValidation == 1){
			$errorMsg .= "Proof of address file required<br>";
		}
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
	
	if($code == ''){
		$errorMsg .= 'Please select country from phone field.  <br>';
	}
	if(trim($errorMsg) == '')
	{		
		$result = $objDBCD14->queryUniqueObject("SELECT CustomerId FROM tbl_gf_customers WHERE UserName = '$email'");
		if (isset($result->CustomerId) && $result->CustomerId != '')
		{
			$message = "$CDVAR67 '" .$email . "' $CDVAR68";
		}
		else
		{
			$arr = getEmailDetails($objDBCD14);
			$linkCode = substr(str_shuffle(str_repeat("abcdefghijklmnopqrstuvwxyz", 4)), 0, 4);
			$linkCode = strtoupper($linkCode);
			
			$dtTm = @date('Y-m-d H:i:s');
			$password = encryptThe_String($password);
			//$disableUser = $ALLOWUSERTOLOGIN == '1' ? 0 : '1';
			$ip = getRealUserIp();
			
			$otpCode = generatePin(6);
			$phone = '+'.$code.$phone;
			//Address, City, State, Zip

			// Temp comment on 16 August
			$objDBCD14->execute("INSERT INTO tbl_gf_customers (IsDisableMerchantStore,StoreConcatLink,UserName, FirstName, LastName, UserPassword, Phone, CountryId, AddedAt, Address, State, City, IP, 
			Zip, DisableUser,WebLink,ProofIdentType,ProofAddType,ProofIdentFile,ProofAddFile,TransferCredits,AddFunds,NewSystemEmailSecurity,AllowPayFromUrl,AllowWithDraw,CanLoginFrmOtherCntry,IsOtpVerified,OtpCode, BrowserInfo) VALUES 
			('1','$linkCode','$email', '$firstName', '$lastName', '$password', '$phone', $countryId, '$dtTm', '$address', '$state', '$city', '$ip', '$zip', '1',
			'$webLink','$proofIdentType','$proofAddType','$fileIdent','$fileAdd','$transferCredits','$addFunds','$firstLogin','$allowPayUrl','$allowWithDraw','$otherCountry','0','$otpCode','$browserInfo')");

			$userId = $objDBCD14->lastInsertedId();

			//shopRegistrationEmail($email, $firstName.' '.$lastName, $ip, $userId, $objDBCD14,$fileIdent,$fileAdd,$proofIdentType,$proofAddType,$phone,$webLink);
			
			//shopRegistrationEmail($arr[4], $firstName.' '.$lastName, $ip, $userId, $objDBCD14,$fileIdent,$fileAdd,$proofIdentType,$proofAddType,$phone,$webLink);
			
			// Save default flat price for store
			 
			 $objDBCD14->execute("INSERT INTO tbl_gf_shipping_method (CustomerId, Method, Price, DisableMethod, IsFlat) VALUES ('$userId', 'Flat Shipping', '0', '0','1')");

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
			
			
			// This is for Admin
			//shopRegistrationEmail($arr[4], 'Admin', $ip, $userId, $objDBCD14,$fileIdent,$fileAdd,$proofIdentType,$proofAddType,$phone,$webLink);
			//unlink('pdfs/'.$fileIdent); // delete file
			//unlink('pdfs/'.$fileAdd); // delete file
			
			$message = 'An email has been sent to your email address, please check for further details!';
			
			$_SESSION['customer_id_otp_verify'] = base64_encode($userId);
			
			$twilioMsg = 'Your Registration OTP Code for the FutueLink Trading account is ' . $otpCode;
			
			if($otpType == 0){
				// Ignore otp and registraion active.

				$arr = getEmailDetails($objDBCD14);
				
				$message = 'An email has been sent to your email address, please check for further details!';
				
				$result = $objDBCD14->queryUniqueObject("SELECT Phone,CustomerId,UserName,FirstName, LastName,WebLink,ProofIdentType,ProofAddType,ProofIdentFile,ProofAddFile FROM tbl_gf_customers WHERE CustomerId = '$userId'");
		
				
				if (isset($result->CustomerId) && $result->CustomerId != '')
				{
					
					$email 		= $result->UserName;
					$firstName 	= $result->FirstName;
					$lastName 	= $result->LastName;
					$webLink 	= $result->WebLink;
					$fileIdent 	= $result->ProofIdentFile;
					$fileAdd 	= $result->ProofAddFile;
					$proofIdentType = $result->ProofIdentType;
					$proofAddType 	= $result->ProofAddType;
					$phone 		= $result->Phone;
					$ip 		= getRealUserIp();
					
					$arr = getEmailDetails($objDBCD14);
					
					// Temp comment on 16 August
					$objDBCD14->execute("UPDATE tbl_gf_customers SET OtpCode = '', IsOtpVerified = '1' WHERE CustomerId = '$userId'");
					
					unlink('pdfs/'.$fileIdent); // delete file
					unlink('pdfs/'.$fileAdd); // delete file
					
					unset($_SESSION['customer_id_otp_verify']);
					
					// Temp comment on 16 August
					shopRegistrationEmail($email, $firstName.' '.$lastName, $ip, $userId, $objDBCD14,$fileIdent,$fileAdd,$proofIdentType,$proofAddType,$phone,$webLink);
				}
				
			}
			else if($otpType == 1){
				
				// Mobile

				// Temp comment on 16 August
				sendTwilioMobileMessage($phone,$twilioMsg);
				$urlOtpCode = $BASE_URL.'shop/otpverify?rtch=1';
				echo "<script>window.location = '".$urlOtpCode."'</script>";

			}
			else if($otpType == 2){
				
				//Email
				$arr = getEmailDetails($objDBCD14);

				$emailMsg .= '<h2>Verification needed!</h2> </br>
				
				<p>We have detected an account sign-in request from a device.</p> ';

				$emailMsg .= '<p style="margin-top: 15px;">To verify your account is safe, please use the following code to enable your new device.</p> 
				
				<div style="border:#ccc 4px dashed;border-radius:10px;margin:0;margin-bottom:24px;text-align:center">
					<p style="margin-bottom:0;font-size:18px;font-weight:600">Verification Code</p>
					<p style="margin-top:20px;font-size:24px;font-weight:bold;color:#000">'.$otpCode.'</p>
				</div>

				<p style="margin:0;margin-bottom:16px;font-size:24px;font-weight:600;color:#263238">That wasnt me!,</p>

				<p style="margin:0;margin-bottom:6px">If the above sign-in attempt wasnt you, please reset your password.</p>';
				
				//$email	= 'ahmedjavedsw15@gmail.com';
				
				// Temp comment on 16 August
				sendGeneralEmail($email, $arr[0], $arr[1], $firstName, 'Verification OTP '.$arr[2], '', $emailMsg, $objDBCD14);
				
				//sendTwilioMobileMessage($phone,$twilioMsg);
				$urlOtpCode = $BASE_URL.'shop/otpverify?rtch=1';
				echo "<script>window.location = '".$urlOtpCode."'</script>";

			}
			else if($otpType == 3){
				
				$twilioMsg = 'Your '.$fromName.' Registration WhatsApp OTP Code is '.$otpCode;
				//$headingLabel = ' WhatsApp';	
				
				// Temp comment on 16 August
				sendTwilioWhatsAppMessage($phone, $twilioMsg, $otpCode);
				//sendTwilioMobileMessage($phone,$twilioMsg);
				$urlOtpCode = $BASE_URL.'shop/otpverify?rtch=1';
				echo "<script>window.location = '".$urlOtpCode."'</script>";

			}
			
		}
	}
}
$rsCountries = $objDBCD14->query("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country");
//$IP = $_SERVER['REMOTE_ADDR'];
$IP = getRealUserIp();
$countryISO = '';
if($IP != '')
	$countryISO = getLocationInfoByIp($IP);

include 'shop-header.php';
include "template$THEME/retail-checkout-register.php";
include 'footer.php';
?>