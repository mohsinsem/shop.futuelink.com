<?php

$rowUser = $objDBCD14->queryUniqueObject("SELECT Phone,City,State,Zip,Address,NewSystemEmailSecurity,CustomerId, Comments, FirstName, LastName, UserName, UserPassword, PricePlanId, DisableUser, MerchantAccount,LoginAttempts,CanLoginFrmOtherCntry,GoogleAuth,GAuthSecret,AllowYubikey,YubiKeyClientId,YubiKeyHash FROM tbl_gf_customers WHERE IsOtpVerified = 1 AND UserName = '$userName'");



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
		$errorMsg = 'Invalid Value for Captcha';
			
		// when process from checkout
		if($rtlCheckout == 1){
			header('Location:'.$BASE_URL.'retail-checkout.php?redirect=storeUrl&storeId='.$storeId.'&errorMsg='.$errorMsg);
		}
		else{
			header('Location:'.$BASE_URL.'shop-login.php?errorMsg='.$errorMsg);
		}
		exit;
		
	}
}
if(!ipBlocked($objDBCD14))	//CHECK IF IP IS BLOCKED OR NOT
{
	$rowSettings = $objDBCD14->queryUniqueObject('SELECT LoginAttempts,MobSuccesfulLogin,WaSuccesfulLogin,MobFailureLogin,WaFailureLogin,MobBlockAccount,WaBlockAccount FROM tbl_gf_email_settings WHERE Id = 1');
	$LOGIN_ATTEMPTS = $rowSettings->LoginAttempts;
	
	if (isset($rowUser->CustomerId)){
		if (isset($rowUser->DisableUser) && $rowUser->DisableUser == '0')
		{
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			if (isset($rowUser->CustomerId) && $rowUser->CustomerId != '')
			{
				$_SESSION['LoginEmail']  = $userName;
				$_SESSION['RtlCheckout'] = $rtlCheckout;
				
				// when process from checkout
				if($rtlCheckout == 1){
					$urlPass = $BASE_URL."retail-checkout-password.php?prc=1";
				}
				else{
					$urlPass = $BASE_URL."shop-login-password.php";
				}

				echo "<script>window.location = '".$urlPass."'</script>";
				exit;
				
			}
		}
		else if (isset($rowUser->DisableUser) && $rowUser->DisableUser == '1')
		{
			if($rowUser->Comments != '')
			{
				$msg = 8;
				$reason = $rowUser->Comments;
			}
			else
				$msg = 9;
		}
		else{
			$msg = 2;
		}
	}
	else{
		$msg = 2;
	}
}
else{
	$msg = 7;
}
?>