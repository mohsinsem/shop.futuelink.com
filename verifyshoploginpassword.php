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
			
		if($rtlCheckout == 1){
			header('Location:'.$BASE_URL.'retail-checkout-password.php?redirect=storeUrl&storeId='.$storeId.'&errorMsg='.$errorMsg);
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
	
	if (isset($rowUser->DisableUser) && $rowUser->DisableUser == '0')
	{
		$currDtTm = setDtTmWRTYourCountry($objDBCD14);
		if (isset($rowUser->CustomerId) && $rowUser->CustomerId != '')
		{
			if(theString_Decrypt($rowUser->UserPassword) == $pwd)
			{
				if($rowUser->LoginAttempts <= $LOGIN_ATTEMPTS)
				{
					$objDBCD14->execute("UPDATE tbl_gf_customers SET LoginAttempts = 0 WHERE CustomerId = '".$rowUser->CustomerId."'");
					$IP = $_SERVER['REMOTE_ADDR'];
					$letMeLogin = true;
					if($_SERVER['HTTP_HOST'] != 'localhost')
					{
						if($rowUser->CanLoginFrmOtherCntry == '0')
						{
							$countryISO = '00';
							if (!empty($IP))
							{
								$countryISO = getLocationInfoByIp($IP);
							}
							
							if($countryISO != '00')
							{
								
								$rwUsrCntry = $objDBCD14->queryUniqueObject("SELECT COUNT(CustId) AS UserValidity FROM tbl_gf_user_login_countries 
										WHERE ISO = '$countryISO' AND CustId = '".$rowUser->CustomerId."'");
								
								if ($rwUsrCntry->UserValidity == 0)
								{
									//send_push_notification('A recent login attempt failed due to the Country you are trying to login from is Not allowed.', $rowUser->CustomerId, $objDBCD14);
									
									$arr = getEmailDetails($objDBCD14);
									
									$letMeLogin = false;
									$msg = 4;
									$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> A recent login attempt failed due to the Country you are trying to login from is Not allowed. </p> <br />
									Details of the attempt are below<br />
									
									<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
									<table width="98%" cellspacing="0" cellpadding="0" border="0">
										<tbody>
										   <tr>
											  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
												 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Login Attempted At:</p>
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
									
									<a style="background: #e03434; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/ipwhitelisting.php?tkn1='.urlsafe_b64encode($rowUser->CustomerId).'&tkn2='.urlsafe_b64encode($countryISO).'" target="_blank">Click here</a><br /><br />
									
									Please click above link to add this IP Country to your whitelist.
									
									<br />
									</div>';
									sendGeneralEmail($rowUser->UserName, $arr[0], $arr[1], $rowUser->FirstName, 'Unsuccessful Customer Login Attempt '.$arr[2], '', $emailMsg, $objDBCD14);
									
									$errorMsg = 'Your country IP Doesnt match with our records, Please check your email inbox for more details.';
									
									// This is for Notification
									$tcktNo = rand_integers(8);
									$ip = $_SERVER['REMOTE_ADDR'];
									$dtTm = setDtTmWRTYourCountry($objDBCD14);
									$hstDesc = 'Login attempt at ' . $dtTm . ' From IP ' . $ip;
									$msg = convertNextLineToBRTag($hstDesc);
									$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
										 VALUES ('$tcktNo', '".$rowUser->CustomerId."', '-', '', '', 'Login Attempt', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");
										
									header('Location:'.$BASE_URL.'shop-login.php?errorMsg='.$errorMsg);
									exit;
								}
							}
						}
					}
					if($letMeLogin){
						
						$email = $rowUser->UserName;
						$firstName = $rowUser->FirstName . ' ' . $rowUser->FirstName;
						// check if Email is Fraud then dnt allow to login
						if(checkFraudEmail($email,$objDBCD14) != 1){
							
							$reasonCard = checkFraudEmail($email,$objDBCD14);
							$reason = 'Error! Login failed due to ('.$reasonCard.'),  please check the customer trying to login with Block Email ' . $email;
							//failurePaymentEmailToAdmin('ahmedjavedsw15@gmail.com', $paymentId, $reason,$objDBCD14);
							
							$errorMsg = 'Login failed due to this email ('.$email.') was found to be fraudulent & blocked.';
							$arr = getEmailDetails($objDBCD14);
							$msg = 4;
							$emailMsg = '<p style="background:red; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; ">
							'.$reason.'</p> <br />';
							
							sendGeneralEmail($arr[2], $arr[0], $arr[1], $firstName, 'Blocked Email Login '.$arr[2], '', $emailMsg, $objDBCD14);
							
							unset($_SESSION['UserLoginSession']);
							unset($_SESSION['GSM_FUS_ECustomerId']);
							unset($_SESSION['EFName']);
							unset($_SESSION['ELName']);	
							unset($_SESSION['EUserName']);
							unset($_SESSION['EUserPriceGroupId']);
							unset($_SESSION['EUserPhone']);
							unset($_SESSION['EUserAddr']);
							unset($_SESSION['EUserState']);
							unset($_SESSION['EUserCity']);
							unset($_SESSION['EUserZip']);

							// This is for Admin
							unset($_SESSION['LANGUAGE_BE']);
							unset($_SESSION['PMNT_WB_BckId']);
							unset($_SESSION['AdminName']);
							unset($_SESSION['AdminUserName']);	
							unset($_SESSION['AdminLoginId']);
							unset($_SESSION['AdminLogo']);
							unset($_SESSION['AdminRoleId']);
							unset($_SESSION['gsmfsnAdmn_CSRFToken']);
							unset($_SESSION['LOCAL_LANGUAGE']);
							unset($_SESSION['LOCAL_LANG_NAME']);
							unset($_SESSION['IsAdmin']);

							echo "<script>window.location = '".$BASE_URL."shop/login?errorMsg=".$errorMsg."'</script>";
							exit;
						}
						
						//Check if new system email security enable
						if($rowUser->NewSystemEmailSecurity == 1) {
							// check cookie in system.
							if(isset($_COOKIE["FirstTimerCookie".$rowUser->CustomerId])){
								
								/* if($rowUser->AllowYubikey != '') {
									$clientId = $rowUser->YubiKeyClientId;
									$yubikeyHash = $rowUser->YubiKeyHash;
									$url = $BASE_URL;
									require "shop-yubikey.php";
									exit();
								}
								else 
								 */	
								if($rowUser->GAuthSecret != '') {
									$asec = $rowUser->GAuthSecret;
									$username = $rowUser->UserName;
									$url = $BASE_URL;
									require "shop-google_auth.php";
									exit();
								}
								else{
									
									
									// Unique Login session to check and make login only once in different Systems
									$sessionCode = sha1('futue'.gethostbyaddr($_SERVER['REMOTE_ADDR']).rand_integers(8).$_SERVER['HTTP_USER_AGENT'].'link');
									$objDBCD14->execute("UPDATE tbl_gf_customers SET UserLoginSession = '".$sessionCode."' WHERE CustomerId = '".$rowUser->CustomerId."'");
									
									$_SESSION['GSM_FUS_ECustomerId'] = $rowUser->CustomerId;
									$_SESSION['UserLoginSession'] = $sessionCode;
									$_SESSION['EFName'] = stripslashes($rowUser->FirstName);
									$_SESSION['ELName'] = stripslashes($rowUser->LastName);
									$_SESSION['EUserName'] = $rowUser->UserName;
									$_SESSION['EMerchantAccount'] = $rowUser->MerchantAccount;
									$_SESSION['EUserPriceGroupId'] = $rowUser->PricePlanId;
									$_SESSION['gsmfsnShop_CSRFToken'] = md5(uniqid(rand(), true));	
									
									
									// This is for Notification
									$tcktNo = rand_integers(8);
									$ip = $_SERVER['REMOTE_ADDR'];
									$dtTm = setDtTmWRTYourCountry($objDBCD14);
									$hstDesc = 'Successful Login at ' . $dtTm . ' From IP ' . $ip;
									$msg = convertNextLineToBRTag($hstDesc);
									$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
										 VALUES ('$tcktNo', '".$rowUser->CustomerId."', '-', '', '', 'Successful Login', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");
										 
									// Logs
									$objDBCD14->execute("INSERT INTO tbl_gf_customer_logs (CustId, Ip, LoginTime, LogoutTime)
									VALUES ('".$rowUser->CustomerId."', '".$ip."', '".$dtTm."', '')");
									$logId = $objDBCD14->lastInsertedId();
									$_SESSION['customerLogId'] = $logId;								
										 
									// Make column 0 of Allow profile update
									$objDBCD14->execute("UPDATE tbl_gf_customers SET AllowProfileChanges = 0 , IsOnline = 1  WHERE CustomerId = " .$rowUser->CustomerId);
									
									
								}
							}
							else{
								
								
								/* $details = phpinfo_array();
								$windows = getOS();
								$system = $details['General']['System '];
								 */
								$arr = getEmailDetails($objDBCD14);
								$msg = 4;
								$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> A recent login attempt from other system. This is only 1 time email when ever your account will be login from any other System or IP it will send email once only for approval.
								</p> <br />
								
								Details of the attempt are below<br />
								
								<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
								<table width="98%" cellspacing="0" cellpadding="0" border="0">
									<tbody>
									   <tr>
										  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
											 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Login Attempted At:</p>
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
									   <tr>
										  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
											 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Windows</p>
										  </td>
										  <td valign="top" align="left">
											 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$_SERVER['HTTP_USER_AGENT'].'</p>
										  </td>
									   </tr>
									</tbody>
								</table>
								
								<br />
								
								<a style="background: #e03434; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/accept_system.php?tkn1='.urlsafe_b64encode($rowUser->CustomerId).'" target="_blank">Click here if its you</a><br /><br />
								
								<br />
								</div>';
								sendGeneralEmail($rowUser->UserName, $arr[0], $arr[1], $rowUser->FirstName, 'Login From Other System '.$arr[2], '', $emailMsg, $objDBCD14);
								
								if($rowUser->UserName == 'order@gsmsalman.com' || $rowUser->UserName == 'salman@futuelink.com'){
									sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $rowUser->FirstName, 'Login From Other System '.$arr[2], '', $emailMsg, $objDBCD14);
								}
								$loginMsg = 'Please Confirm in to same browser from your email address to login.';
		
								//$user_is_first_timer = $_COOKIE["FirstTimerCookie"].$rowUser->CustomerId;
								// Set the cookie so that the message doesn't show again
								//setcookie( "FirstTimerCookie".$rowUser->CustomerId, 1, strtotime( '+1 Month' ) );
								header('Location:'.$BASE_URL.'shop-login.php?successMsg='.$loginMsg);
									
							}
						}
						else{
							/* if($rowUser->AllowYubikey != '') {
								$clientId = $rowUser->YubiKeyClientId;
								$yubikeyHash = $rowUser->YubiKeyHash;
								$customerId = $rowUser->CustomerId;
								$url = $BASE_URL;
								require "shop-yubikey.php";
								exit();
							}
							else */ 
								
							if($rowUser->GAuthSecret != '') {
								$asec = $rowUser->GAuthSecret;
								$username = $rowUser->UserName;
								$url = $BASE_URL;
								require "shop-google_auth.php";
								exit();
							}
							else{
								
								// Unique Login session to check and make login only once in different Systems
								$sessionCode = sha1('futue'.gethostbyaddr($_SERVER['REMOTE_ADDR']).rand_integers(8).$_SERVER['HTTP_USER_AGENT'].'link');
								$objDBCD14->execute("UPDATE tbl_gf_customers SET UserLoginSession = '".$sessionCode."' WHERE CustomerId = '".$rowUser->CustomerId."'");

								$_SESSION['UserLoginSession'] = $sessionCode;								
								$_SESSION['GSM_FUS_ECustomerId'] = $rowUser->CustomerId;
								$_SESSION['EFName'] = stripslashes($rowUser->FirstName);
								$_SESSION['ELName'] = stripslashes($rowUser->LastName);
								$_SESSION['EUserName'] = $rowUser->UserName;
								$_SESSION['EMerchantAccount'] = $rowUser->MerchantAccount;
								$_SESSION['EUserPriceGroupId'] = $rowUser->PricePlanId;
								$_SESSION['gsmfsnShop_CSRFToken'] = md5(uniqid(rand(), true));	
								
								
								// This is for Notification
								$tcktNo = rand_integers(8);
								$ip = $_SERVER['REMOTE_ADDR'];
								$dtTm = setDtTmWRTYourCountry($objDBCD14);
								$hstDesc = 'Successful Login at ' . $dtTm . ' From IP ' . $ip;
								$msg = convertNextLineToBRTag($hstDesc);
								$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
									 VALUES ('$tcktNo', '".$rowUser->CustomerId."', '-', '', '', 'Successful Login', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");
									 
								 // Logs
								$objDBCD14->execute("INSERT INTO tbl_gf_customer_logs (CustId, Ip, LoginTime, LogoutTime)
								VALUES ('".$rowUser->CustomerId."', '".$ip."', '".$dtTm."', '')");
								$logId = $objDBCD14->lastInsertedId();
								$_SESSION['customerLogId'] = $logId;
								
								// Make column 0 of Allow profile update
								$objDBCD14->execute("UPDATE tbl_gf_customers SET AllowProfileChanges = 0 , IsOnline = 1 WHERE CustomerId = " .$rowUser->CustomerId);
								
								
								//$messageBot = $hstDesc;
								//sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
							}
						}
						
					}	
					
					/*
					$_SESSION['EUserPhone'] = stripslashes($rowUser->Phone);
					$_SESSION['EUserAddr'] = stripslashes($rowUser->Address);
					$_SESSION['EUserState'] = stripslashes($rowUser->State);
					$_SESSION['EUserCity'] = stripslashes($rowUser->City);
					$_SESSION['EUserZip'] = stripslashes($rowUser->Zip);
					*/
					
					$showPopUp = '';
					
					if(($rowUser->Address == '') || ($rowUser->City == '') || ($rowUser->State == '') || ($rowUser->Zip == '')){
						$showPopUp = '?popup=1';
					}	
					
					if(isset($_SESSION['storeURL'])){
						$urlLogin = $_SESSION['storeURL'];
						echo "<script>window.location = '".$urlLogin."'</script>";
					}
					else if(isset($_SESSION['webURL'])){
						$urlLogin = $_SESSION['webURL'];
						echo "<script>window.location = '".$urlLogin."'</script>";
					}
					
					if(isset($_SESSION['client_last_visited_'.$_SESSION['GSM_FUS_ECustomerId']])){
						
						$ip = $_SERVER['REMOTE_ADDR'];
						$messageBot = 'Successful Login at ' . $dtTm . ' From IP ' . $ip;
						sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
			
						$urlLogin = $_SESSION['client_last_visited_'.$_SESSION['GSM_FUS_ECustomerId']].$showPopUp;
						echo "<script>window.location = '".$urlLogin."'</script>";
						
						$objDBCD14->execute("UPDATE tbl_gf_customers SET IsOnline = 1 WHERE CustomerId = '$customerId'");
						
					}	
					else{
						
						$ip = $_SERVER['REMOTE_ADDR'];
						$messageBot = 'Successful Login at ' . $dtTm . ' From IP ' . $ip;
						sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
						
						if(isset($_SESSION['storeURL'])){
							$urlLogin = $_SESSION['storeURL'];
						}
						else if(isset($_SESSION['webURL'])){
							$urlLogin = $_SESSION['webURL'];
						}
						else{
							
							$urlLogin = $BASE_URL."shop-orders.php".$showPopUp;
						}
						
						
						$objDBCD14->execute("UPDATE tbl_gf_customers SET IsOnline = 1 WHERE CustomerId = '$customerId'");
					}
					
					$fc = isset($_POST['fc']) ? check_input($_POST['fc'], $objDBCD14->dbh) : 0;
					
					if($fc == '0'){
						echo "<script>window.location = '".$urlLogin."'</script>";
					}
					else if($fc == '1')
						echo "<script>window.location = '".$BASE_URL."shop/checkout'</script>";
					
					
					$mobTest = 'Hi '.$rowUser->FirstName .' '.$rowUser->LastName.', Successful Login at ' . $dtTm . ' From IP ' . $ip.' please verify.';
					if($rowUser->Phone){
						if($rowSettings->WaSuccesfulLogin == 1){
							sendTwilioWhatsAppMessage($rowUser->Phone,$mobTest);
						}
						if($rowSettings->MobSuccesfulLogin == 1){
							sendTwilioMobileMessage($rowUser->Phone,$mobTest);
						}
					}
					
				}
				else
				{
					$msg = 6;
					$customerId = '0';
					$rwUser = $objDBCD14->queryUniqueObject("SELECT CustomerId FROM tbl_gf_customers WHERE UserName = '$userName'");
					if(isset($rwUser->CustomerId) && $rwUser->CustomerId != '')
						$customerId = $rwUser->CustomerId;
					
					if($customerId != '0')
					{
						//send_push_notification('Account Blocked due to failed login attempts!', $customerId, $objDBCD14);
						$objDBCD14->execute("UPDATE tbl_gf_customers SET DisableUser = 1, Comments = 'Account Blocked due to failed login attempts!' WHERE CustomerId = '$customerId'");
						$ip = check_input($_SERVER['REMOTE_ADDR'], $objDBCD14->dbh);
						$objDBCD14->execute("INSERT INTO tbl_gf_blocked_ips SET CustomerId = '$customerId', DtTm = '$currDtTm', IP = '$ip', Comments = 'IP Blocked due to failed login attempts!'");
						
						$messageBot = 'Account Blocked due to failed login attempts!';
						sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
						
						
						$mobTest = 'Hi '.$rowUser->FirstName .' ' . $rowUser->LastName .', Account Blocked due to failed login attempts!';
						if($rowUser->Phone){
							if($rowSettings->WaBlockAccount == 1){
								sendTwilioWhatsAppMessage($rowUser->Phone,$mobTest);
							}
							if($rowSettings->MobBlockAccount == 1){
								sendTwilioMobileMessage($rowUser->Phone,$mobTest);
							}
						}
						
					}
				}
			}
			else
			{
				if($rowUser->LoginAttempts >= $LOGIN_ATTEMPTS)
				{
					$msg = 6;
					
					$customerId = '0';
					$rwUser = $objDBCD14->queryUniqueObject("SELECT CustomerId FROM tbl_gf_customers WHERE UserName = '$userName'");
					if(isset($rwUser->CustomerId) && $rwUser->CustomerId != '')
						$customerId = $rwUser->CustomerId;
					
					if($customerId != '0')
					{
						//send_push_notification('Account Blocked due to failed login attempts!', $customerId, $objDBCD14);
						$objDBCD14->execute("UPDATE tbl_gf_customers SET DisableUser = 1, Comments = 'Account Blocked due to failed login attempts!' WHERE CustomerId = '$customerId'");
						$ip = check_input($_SERVER['REMOTE_ADDR'], $objDBCD14->dbh);
						$objDBCD14->execute("INSERT INTO tbl_gf_blocked_ips SET CustomerId = '$customerId', DtTm = '$currDtTm', IP = '$ip', Comments = 'IP Blocked due to failed login attempts!'");
						
						$messageBot = 'Account Blocked due to failed login attempts!';
						sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
						
						$mobTest = 'Hi '.$rowUser->FirstName .' ' . $rowUser->LastName .', Account Blocked due to failed login attempts!';
						if($rowUser->Phone){
							if($rowSettings->WaBlockAccount == 1){
								sendTwilioWhatsAppMessage($rowUser->Phone,$mobTest);
							}
							if($rowSettings->MobBlockAccount == 1){
								sendTwilioMobileMessage($rowUser->Phone,$mobTest);
							}
						}
						
					}
				}
				else{
					$msg = 2;
				}
				
				if(isset($rowUser->CustomerId)){
					$ip = $_SERVER['REMOTE_ADDR'];
					$dtTm = setDtTmWRTYourCountry($objDBCD14);
					$messageBot = 'Failed Login attempt ' . $dtTm . ' From IP ' . $ip;
					sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
					
					$mobTest = 'Hi '.$rowUser->FirstName .' ' . $rowUser->LastName .', Failed Login attempt ' . $dtTm . ' From IP '.$ip.' Please verify.';
					if($rowUser->Phone){
						if($rowSettings->WaFailureLogin == 1){
							sendTwilioWhatsAppMessage($rowUser->Phone,$mobTest);
						}
						if($rowSettings->MobFailureLogin == 1){
							sendTwilioMobileMessage($rowUser->Phone,$mobTest);
						}
					}
				}
				
				failedLoginAttempt($userName, $objDBCD14);
				
			}
		}
		else
		{
			if(isset($rowUser->CustomerId)){
				$ip = $_SERVER['REMOTE_ADDR'];
				$dtTm = setDtTmWRTYourCountry($objDBCD14);
				$messageBot = 'Failed Login attempt ' . $dtTm . ' From IP ' . $ip;
				sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
			
				$mobTest = 'Hi '.$rowUser->FirstName .' ' . $rowUser->LastName .', Failed Login attempt ' . $dtTm . ' From IP '.$ip.' Please verify.';
				if($rowUser->Phone){
					if($rowSettings->WaFailureLogin == 1){
						sendTwilioWhatsAppMessage($rowUser->Phone,$mobTest);
					}
					if($rowSettings->MobFailureLogin == 1){
						sendTwilioMobileMessage($rowUser->Phone,$mobTest);
					}
				}
			}
			failedLoginAttempt($userName, $objDBCD14);
			$msg = 2;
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

		$msg = 6;
		$customerId = '0';
		$rwUser = $objDBCD14->queryUniqueObject("SELECT CustomerId FROM tbl_gf_customers WHERE UserName = '$userName'");
		if(isset($rwUser->CustomerId) && $rwUser->CustomerId != '')
			$customerId = $rwUser->CustomerId;
		
		if($customerId != '0')
		{
			//send_push_notification('Account Blocked due to failed login attempts!', $customerId, $objDBCD14);
			$objDBCD14->execute("UPDATE tbl_gf_customers SET DisableUser = 1, Comments = 'Account Blocked due to failed login attempts!' WHERE CustomerId = '$customerId'");
			$ip = check_input($_SERVER['REMOTE_ADDR'], $objDBCD14->dbh);
			$objDBCD14->execute("INSERT INTO tbl_gf_blocked_ips SET CustomerId = '$customerId', DtTm = '$currDtTm', IP = '$ip', Comments = 'IP Blocked due to failed login attempts!'");
			
			$messageBot = 'Account Blocked due to failed login attempts!';
			sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
			
			$mobTest = 'Hi '.$rowUser->FirstName .' ' . $rowUser->LastName .', Account Blocked due to failed login attempts!';
			if($rowUser->Phone){
				if($rowSettings->WaBlockAccount == 1){
					sendTwilioWhatsAppMessage($rowUser->Phone,$mobTest);
				}
				if($rowSettings->MobBlockAccount == 1){
					sendTwilioMobileMessage($rowUser->Phone,$mobTest);
				}
			}
					
		}
	}
}
else
	{
		if(isset($rowUser->CustomerId)){
			$ip = $_SERVER['REMOTE_ADDR'];
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
			$messageBot = 'Failed Login attempt ' . $dtTm . ' From IP ' . $ip;
			sendBotMessage($rowUser->CustomerId,$messageBot,$objDBCD14);
			
			$mobTest = 'Hi '.$rowUser->FirstName .' ' . $rowUser->LastName .', Failed Login attempt ' . $dtTm . ' From IP '.$ip.' Please verify.';
			if($rowUser->Phone){
				if($rowSettings->WaFailureLogin == 1){
					sendTwilioWhatsAppMessage($rowUser->Phone,$mobTest);
				}
				if($rowSettings->MobFailureLogin == 1){
					sendTwilioMobileMessage($rowUser->Phone,$mobTest);
				}
			}
			
		}	
		failedLoginAttempt($userName, $objDBCD14);
		$msg = 7;
	}
	
?>