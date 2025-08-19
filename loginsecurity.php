<?

require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
#require 'libraries/googleLib/GoogleAuthenticator.php';
require_once $BACKEND_FOLDER.'include/php/googleLib/Functions.php';

/* $arr = getEmailDetails($objDBCD14);
$emailMsg = 'Testing Email';
$subject = 'Testing Multiple Emails';
$email = 'ahmedjavedsw15@gmail.com';
sendMail($objDBCD14, $email, $arr[0], $arr[1], $subject, $emailMsg, $arr[4], ''); */

$class = 'alert-danger';
$errorMsg = '';
$message = '';
$messageGoogle = '';
$gAuth = 0;
$code = '';
$checkCustomerKey = '';
$errorMsgCountry = $secret = $gAuthSecret = '';

$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$refresh_token = isset($_REQUEST['refresh_token']) ? $purifier->purify(check_input($_REQUEST['refresh_token'], $objDBCD14->dbh)) : '0';

$rowCheckCustomerKey = $objDBCD14->queryUniqueObject("SELECT UserName,FirstName,LastName,GAuthSecret,GAuthCode,GoogleAuth FROM tbl_gf_customers WHERE CustomerId = " . $_SESSION['GSM_FUS_ECustomerId']);
$checkCustomerKey = $rowCheckCustomerKey->GAuthSecret;
$googleAuthValueBeforeUpdate = $rowCheckCustomerKey->GoogleAuth;
$gAuth = $rowCheckCustomerKey->GoogleAuth;

//$google_obj = new GoogleAuthenticator();
$ga = new Functions();

if($checkCustomerKey){
	$secret = theString_Decrypt($checkCustomerKey, '800g73@uTH', 10);

	if(trim($secret) == '' || 1==1){
		$secret = $ga->secretKey("ClientPanel"); // CREATING GOOGLE SECRET KEY
		$gAuthSecret = $secret->getSecretKey();
		//$qrCodeUrl = $ga->qrImageGenerator($secret);
	}

}
else{
	//$secretKey = $google_obj->createSecret(); // CREATING GOOGLE SECRET KEY

	$secret = $ga->secretKey("ClientPanel"); // CREATING GOOGLE SECRET KEY
	
	$gAuthSecret = $secret->getSecretKey();

	
	//echo 'Secret Key: ' . '<pre>' . print_r($secret) . '<br>';
	//echo 'Auth Secret Key: ' . $gAuthSecret;

	$qrCodeUrl = $ga->qrImageGenerator($secret);

}

$secretKey = $gAuthSecret;

// Refresh token
if($refresh_token == 1){
	
	//$secretKey = $google_obj->createSecret(); // CREATING GOOGLE SECRET KEY
	//$gAuthSecret = encryptThe_String($secretKey, '800g73@uTH', 10);

	$secret = $ga->secretKey("ClientPanel"); // CREATING GOOGLE SECRET KEY
	$gAuthSecret = $secret->getSecretKey();

	//$objDBCD14->execute("UPDATE tbl_gf_customers SET GAuthSecret = '$gAuthSecret' ,  GoogleAuth = '1' WHERE CustomerId = '$custId'");		
	$messageGoogle =  "Google Authenticator New Scan is generated, Please scan again and submit";
	$gAuth = 1;
}


if(isset($_POST['gAuthSecret'])){
	
	$auth_code = isset($_REQUEST['auth_code']) ? $purifier->purify(check_input($_REQUEST['auth_code'], $objDBCD14->dbh)) : '0';
	$custId = $_SESSION['GSM_FUS_ECustomerId'];
	$gAuthSecret = isset($_REQUEST['gAuthSecret']) ? check_input($_REQUEST['gAuthSecret'], $objDBCD14->dbh) : '';
	
	// echo $gAuthSecret . '<br>';
	// echo $auth_code;
	
	if(isset($_POST['chkGAuth'])){
		//if($google_obj->verifyCode($gAuthSecret, $auth_code)) {

		//$response = $ga->authenticate($gAuthSecret, $auth_code);

		// echo $auth_code . ' - ' . $gAuthSecret . " <pre>";
		// var_dump($response);
		// exit;
		
		if($ga->authenticate($gAuthSecret, $auth_code)){	
			if($gAuthSecret != ''){

				$gAuthSecretTemp	= $gAuthSecret;
				$gAuthSecret = encryptThe_String($gAuthSecret, '800g73@uTH', 10);
				$objDBCD14->execute("UPDATE tbl_gf_customers SET GAuthSecret = '$gAuthSecret' ,  GoogleAuth = '1' WHERE CustomerId = '$custId'");	
			}
			
			$messageGoogle =  "Google Authenticator is set to your account";
			$gAuth = 1;
			
			$messageBot = $messageGoogle;
			sendBotMessage($custId,$messageBot,$objDBCD14);
		}
		else{
			$errorMsg =  "Google Authenticator code is invalid, Please scan again and proceed with code.";
			$messageBot = $errorMsg;
			sendBotMessage($custId,$messageBot,$objDBCD14);
		}
	}
	else{

		//$objDBCD14->execute("UPDATE tbl_gf_customers SET GAuthSecret = '' ,  GoogleAuth = '0' WHERE CustomerId = '$custId'");	
			
		$arr = getEmailDetails($objDBCD14);
		$emailMsg = '';
		$code = base64_encode(date('YmdHis'));
		
		$custEmail = $rowCheckCustomerKey->UserName;
		$fName = $rowCheckCustomerKey->FirstName;
		$lName = $rowCheckCustomerKey->LastName;
		
		$objDBCD14->execute("UPDATE tbl_gf_customers SET GAuthCode = '$code' WHERE UserName = '$custEmail'");

		// Off Google Authenticator 
		$subject = 'Google Authenticator Disabled Request ';
		$emailMsg .= 'Google Authenticator is disabled from your account, if you have any concerned please contact with admin.';
		
		$emailMsg .='<div style="background:#ffffff; border-radius:3px; border:1px solid #eaeaea; line-height:18px; margin: 25px 0px; padding:10px 20px">
		<br/>
		<a style="background: #0097da; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/g_authenticator.php?ds=1&code='.$code.'" target="_blank">Click here</a><br /><br />';
		$emailMsg .='<p>Please click above link to disable google authenticator.</p><br /> </div>';
	
		$messageGoogle =  "Email is sent to remove Google Authenticator";
		//$gAuth = 0;
		
		//$custEmail = 'ahmedjavedsw15@gmail.com';

		sendGeneralEmail($custEmail, $arr[0], $arr[1], $fName . ' ' . $lName, $subject . $arr[2], '', $emailMsg, $objDBCD14);
		
		$messageBot = $messageGoogle;
		sendBotMessage($_SESSION['GSM_FUS_ECustomerId'],$messageBot,$objDBCD14);
	}
}

		
$website = $BASE_URL;

$qrCodeUrl = '' ;
//$qrCodeUrl = $ga->getQRCodeGoogleUrl($website, $secretKey, 'Futue Link');

$qrCodeUrl = $ga->qrImageGenerator($secret);

$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';

$user_Id = '';
$user_Id = isset($_REQUEST['tkn1']) ? check_input($_REQUEST['tkn1'], $objDBCD14->dbh) : 0;
$user_Id = urlsafe_b64decode($user_Id);
if($user_Id == $_SESSION['GSM_FUS_ECustomerId']){
	$objDBCD14->execute("UPDATE tbl_gf_customers SET AllowProfileChanges = '1' WHERE CustomerId = '".$user_Id."'");
	$message = 'You are now allow to add country restriction.';
}

$letMeUpdate = false;
if($_SESSION['GSM_FUS_ECustomerId'] > 0)
{
	$rowCustomer = $objDBCD14->queryUniqueObject("SELECT CustomerId, UserName, FirstName, AllowProfileChanges,IpFrom,IpTo FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	if (isset($rowCustomer->UserName) && $rowCustomer->UserName != ''){
		if (isset($rowCustomer->AllowProfileChanges) && $rowCustomer->AllowProfileChanges == 1){
			$letMeUpdate = true;
		}
	}
}

if($id != '0')
{

	$objDBCD14->query("DELETE FROM tbl_gf_user_login_countries WHERE CustId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ISO = '$id'");
	$message = 'Country has been removed from the list!';
	
	$messageBot = $message;
	sendBotMessage($_SESSION['GSM_FUS_ECustomerId'],$messageBot,$objDBCD14);

}

if (isset($_POST['countryId']))

{

	if ($_POST['countryId'] != '0' && $_POST['countryId'] != '')

	{

			if($letMeUpdate == true){
				$iso = $purifier->purify(check_input($_POST['countryId'], $objDBCD14->dbh));

				$objDBCD14->execute("DELETE FROM tbl_gf_user_login_countries WHERE CustId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ISO = '$iso'");

				$objDBCD14->execute("INSERT INTO tbl_gf_user_login_countries (CustId, ISO) VALUES ('".$_SESSION['GSM_FUS_ECustomerId']."', '$iso')"); 

				$message = 'Country has been added into your login countries list!';
				
				$messageBot = $message;
				sendBotMessage($_SESSION['GSM_FUS_ECustomerId'],$messageBot,$objDBCD14);
			}
			else{
				
				$arr = getEmailDetails($objDBCD14);
				$IP = $_SERVER['REMOTE_ADDR'];
				$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> A recent attempt to change the Country Restriction. </p> <br />
				
				<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
				
				<p>Details of the attempt are below</p><br />
				<table width="98%" cellspacing="0" cellpadding="0" border="0">
					<tbody>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Changes Attempt At:</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.setDtTmWRTYourCountry($objDBCD14).'</p>
						  </td>
					   </tr>
					   <tr>
						  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">IP Address</p>
						  </td>
						  <td valign="top" align="left">
							 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$IP.'</p>
						  </td>
					   </tr>
					</tbody>
				</table>
				
				<br />
				
				<a style="background: #e03434; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/loginsecurity.php?tkn1='.urlsafe_b64encode($rowCustomer->CustomerId).'" target="_blank">Click here</a><br /><br />
				
				<p>Please click above link to allow the modification of Country Restriction.</p><br />
				
				</div>';
				sendGeneralEmail($rowCustomer->UserName, $arr[0], $arr[1], $rowCustomer->FirstName, 'Country Restriction Modifications '.$arr[2], '', $emailMsg, $objDBCD14);
				
				$message = 'Please confirm through email to proceed the login security updates.';
				
				$messageBot = $message;
				sendBotMessage($_SESSION['GSM_FUS_ECustomerId'],$messageBot,$objDBCD14);
				
			}

	}

	else

		$errorMsgCountry = 'Please select a country!';

}


$rsCntrs = $objDBCD14->query("SELECT A.ISO, Country FROM tbl_gf_user_login_countries A, tbl_gf_countries B WHERE A.ISO = B.ISO AND CustId = '".$_SESSION['GSM_FUS_ECustomerId']."' ORDER BY Country");

$count = $objDBCD14->numRows($rsCntrs);



include "template$THEME/lsecurity_other.php";;

include 'footer.php';

?>