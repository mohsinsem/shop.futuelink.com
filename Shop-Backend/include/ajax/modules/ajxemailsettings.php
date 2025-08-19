<?php
require('../../php/startsession.php');
if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	require('../../../switchlanguage.php');
	include("../../php/db_c_n_f_g.php");
	include("../../php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../php/functions.php");
	$purpose = $_POST['purpose'];
	
	if($purpose == 'save')
	{
		$fName = check_input($_POST['fName'], $objDBCD14->dbh);
		$fEmail = check_input($_POST['fEmail'], $objDBCD14->dbh);
		$tEmail = check_input($_POST['tEmail'], $objDBCD14->dbh);
		$cuEmail = check_input($_POST['cuEmail'], $objDBCD14->dbh);
		$company = check_input($_POST['company'], $objDBCD14->dbh);
		$url = check_input($_POST['url'], $objDBCD14->dbh);
		$dtTmDiffType = check_input($_POST['dtTmDiffType'], $objDBCD14->dbh);
		$dtTmDiffHours = check_input($_POST['dtTmDiffHours'], $objDBCD14->dbh);
		$dtTmDiffMins = check_input($_POST['dtTmDiffMins'], $objDBCD14->dbh);
		//$payTo = check_input($_POST['payTo'], $objDBCD14->dbh);
		$chkSm = check_input($_POST['chkSm'], $objDBCD14->dbh);
		$customDesign = check_input($_POST['customDsgn'], $objDBCD14->dbh);
		$theme = check_input($_POST['theme'], $objDBCD14->dbh);
		$design = 0;
		$txtDir = 0;//check_input($_POST['txtDir'], $objDBCD14->dbh);
		$design = 0;//check_input($_POST['design'], $objDBCD14->dbh);
		$imeiFType = check_input($_POST['imeiFType'], $objDBCD14->dbh);
		$loginAttempts = check_input($_POST['loginAttempts'], $objDBCD14->dbh);
		$imeiDDType = check_input($_POST['imeiDDType'], $objDBCD14->dbh);
		$fileDDType = check_input($_POST['fileDDType'], $objDBCD14->dbh);
		$serverDDType = check_input($_POST['serverDDType'], $objDBCD14->dbh);
		$imeiServices = check_input($_POST['imeiServices'], $objDBCD14->dbh);
		$fileServices = check_input($_POST['fileServices'], $objDBCD14->dbh);
		$serverServices = check_input($_POST['serverServices'], $objDBCD14->dbh);
		$minCredits = check_input($_POST['minCredits'], $objDBCD14->dbh);
		$maxCredits = check_input($_POST['maxCredits'], $objDBCD14->dbh);
		$mPlanId = 0;//check_input($_POST['mPlanId'], $objDBCD14->dbh);
		$frmDt = '';//check_input($_POST['dtFrm'], $objDBCD14->dbh);
		$toDt = '';//check_input($_POST['dtTo'], $objDBCD14->dbh);
		$lang = check_input($_POST['lang'], $objDBCD14->dbh);
		$phone = check_input($_POST['phone'], $objDBCD14->dbh);
		$phonePk = check_input($_POST['phonePk'], $objDBCD14->dbh);
		$gCSiteKey = check_input($_POST['gCSiteKey'], $objDBCD14->dbh);
		$gCSecKey = check_input($_POST['gCSecKey'], $objDBCD14->dbh);
		$address = check_input($_POST['address'], $objDBCD14->dbh);
		$addressPk = check_input($_POST['addressPk'], $objDBCD14->dbh);
		$newClients = check_input($_POST['newClients'], $objDBCD14->dbh);
		$adminCaptcha = check_input($_POST['adminCaptcha'], $objDBCD14->dbh);
		$userCaptcha = check_input($_POST['userCaptcha'], $objDBCD14->dbh);
		$pinCode = check_input($_POST['pinCode'], $objDBCD14->dbh);
		$showPrices = check_input($_POST['showPrices'], $objDBCD14->dbh);
		$showEPrices = check_input($_POST['showEPrices'], $objDBCD14->dbh);
		$rushPmnt = check_input($_POST['rushPmnt'], $objDBCD14->dbh);
		$ffPwdChDays = check_input($_POST['ffPwdChDays'], $objDBCD14->dbh);
		$invsNotify = check_input($_POST['invsNotify'], $objDBCD14->dbh);
		$imeiOrdrEmail = check_input($_POST['imeiOrdrEmail'], $objDBCD14->dbh);
		$fileOrdrEmail = check_input($_POST['fileOrdrEmail'], $objDBCD14->dbh);
		$srvrOrdrEmail = check_input($_POST['srvrOrdrEmail'], $objDBCD14->dbh);
		$sendNL = check_input($_POST['sendNL'], $objDBCD14->dbh);
		$imeiScsOrdrEmail = check_input($_POST['imeiScsOrdrEmail'], $objDBCD14->dbh);
		$fileScsOrdrEmail = check_input($_POST['fileScsOrdrEmail'], $objDBCD14->dbh);
		$srvrScsOrdrEmail = check_input($_POST['srvrScsOrdrEmail'], $objDBCD14->dbh);
		$imeiRejOrdrEmail = check_input($_POST['imeiRejOrdrEmail'], $objDBCD14->dbh);
		$fileRejOrdrEmail = check_input($_POST['fileRejOrdrEmail'], $objDBCD14->dbh);
		$srvrRejOrdrEmail = check_input($_POST['srvrRejOrdrEmail'], $objDBCD14->dbh);
		$knowledgeBase = check_input($_POST['knowledgeBase'], $objDBCD14->dbh);
		$ticketSystem = check_input($_POST['ticketSystem'], $objDBCD14->dbh);
		$faqs = check_input($_POST['faqs'], $objDBCD14->dbh);
		$retail = check_input($_POST['retail'], $objDBCD14->dbh);
		$videos = check_input($_POST['videos'], $objDBCD14->dbh);
		
		$homePage = check_input($_POST['homePage'], $objDBCD14->dbh);	
		$signature = check_input($_POST['signature'], $objDBCD14->dbh);	
		$crdtsTrnsfrFee = isset($_POST['crdtsTrnsfrFee']) ? check_input($_POST['crdtsTrnsfrFee'], $objDBCD14->dbh) : '0';
		$minWithrawAmount = isset($_POST['minWithrawAmount']) ? check_input($_POST['minWithrawAmount'], $objDBCD14->dbh) : '0';
		$sendEmails = isset($_POST['sendEmails']) ? check_input($_POST['sendEmails'], $objDBCD14->dbh) : '1';
		$autoCredits = check_input($_POST['autoCredits'], $objDBCD14->dbh);
		$canBuyCr = check_input($_POST['canBuyCr'], $objDBCD14->dbh);
		$gTransU = check_input($_POST['gTransU'], $objDBCD14->dbh);
		$gTransS = check_input($_POST['gTransS'], $objDBCD14->dbh);
		$rgstrCaptcha = check_input($_POST['rgstrCaptcha'], $objDBCD14->dbh);
		$cntctCaptcha = check_input($_POST['cntctCaptcha'], $objDBCD14->dbh);
		$aTitle = check_input($_POST['aTitle'], $objDBCD14->dbh);
		$sTitle = check_input($_POST['sTitle'], $objDBCD14->dbh);
		$shTitle = check_input($_POST['shTitle'], $objDBCD14->dbh);
		$copyRights = check_input($_POST['copyRights'], $objDBCD14->dbh);
		$bankName = check_input($_POST['bankName'], $objDBCD14->dbh);
		$accDetails = check_input($_POST['accDetails'], $objDBCD14->dbh);
		$notesDeleteDays = check_input($_POST['notesDeleteDays'], $objDBCD14->dbh);
		$minStockLeftPercent = check_input($_POST['minStockLeftPercent'], $objDBCD14->dbh);
		//$paymentCommission = check_input($_POST['paymentCommission'], $objDBCD14->dbh);
		$paymentCommission = 0;
		
		$strTheme = ", Theme = '$theme'"; 
		if($customDesign == '1')
			$strTheme = '';

		$timeDiff = $dtTmDiffType.'|'.$dtTmDiffHours.'|'.$dtTmDiffMins;
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET Company = '$company', FromName = '$fName', FromEmail = '$fEmail', ToEmail = '$tEmail', SiteURL = '$url', 
				LocalLanguage = '$lang', TimeDifference = '$timeDiff', CheckSumIMEI = '$chkSm', ShowEPricesAtWeb = '$showEPrices', AutoAdminArchived = '0', 
				Design = '$design', TextDirection = '$txtDir', IMEIFieldType = '$imeiFType', Phone = '$phone', PhonePk = '$phonePk', Retail = '$retail', GoogleCaptchaSiteKey = '$gCSiteKey', 
				Address = '$address', AddressPk = '$addressPk', PinCode = '$pinCode', IMEIOrderDropDownType = '$imeiDDType', FAQs = '$faqs', GoogleCaptchaSecretKey = '$gCSecKey', 
				FileOrderDropDownType = '$fileDDType', ServerOrderDropDownType = '$serverDDType', AllowNewUserToLogIn = '$newClients', CreditsTransferFee = '$crdtsTrnsfrFee', MinWithrawAmount = '$minWithrawAmount', 
				LoginAttempts = '$loginAttempts', IMEIServices = '$imeiServices', FileServices = '$fileServices', ServicePriceEmails = '$sendEmails', 
				ServerServices = '$serverServices', MinCredits = '$minCredits', MaxCredits = '$maxCredits', AdminLoginCaptcha = '$adminCaptcha', 
				ShowPricesAtWeb = '$showPrices', ForcefullPwdChangeDays = '$ffPwdChDays', SendNewIMEIOrderEmail = '$imeiOrdrEmail', SendNLViaCron = '$sendNL', 
				SendNewFileOrderEmail = '$fileOrdrEmail', SendNewServerOrderEmail = '$srvrOrdrEmail', SendSuccessIMEIOrderEmail = '$imeiScsOrdrEmail', GTranslatorU = '$gTransU',
				SendSuccessFileOrderEmail = '$fileScsOrdrEmail', SendSuccessSrvrOrderEmail = '$srvrScsOrdrEmail', SendFailureIMEIOrderEmail = '$imeiRejOrdrEmail',
				SendFailureFileOrderEmail = '$fileRejOrdrEmail', SendFailureSrvrOrderEmail = '$srvrRejOrdrEmail', Videos = '$videos', GTranslatorS = '$gTransS', 
				KnowledgeBase = '$knowledgeBase', TicketSystem = '$ticketSystem', HomePage = '$homePage', EmailSignature = '$signature', ClientLoginCaptcha = '$userCaptcha', 
				RushPaymentNotification = '$rushPmnt', AdminInvoiceNotification = '$invsNotify', RegisterCaptcha = '$rgstrCaptcha', ContactCaptcha = '$cntctCaptcha', 
				AdminTitle = '$aTitle', SiteTitle = '$sTitle', ShopSiteTitle = '$shTitle', Copyrights = '$copyRights', BankName = '$bankName', AccountNo = '$accDetails', ContactUsEmail = '$cuEmail', NotesDeleteDays = '$notesDeleteDays', MinStockLeftPercent = '$minStockLeftPercent'  $strTheme WHERE Id = '1'");
	
		$objDBCD14->execute("ALTER TABLE `tbl_gf_users` CHANGE `AutoFillCredits` `AutoFillCredits` TINYINT(1) NULL DEFAULT '$autoCredits'");
		$objDBCD14->execute("ALTER TABLE `tbl_gf_users` CHANGE `CanAddCredits` `CanAddCredits` TINYINT(1) NULL DEFAULT '$canBuyCr'");
	
		$_SESSION['LANGUAGE_BE'] = $lang;
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'client')
	{
		$validation = check_input($_POST['validation'], $objDBCD14->dbh);
		$transferfunds = check_input($_POST['transferFunds'], $objDBCD14->dbh);
		$addfunds = check_input($_POST['addFunds'], $objDBCD14->dbh);
		$registration = check_input($_POST['registration'], $objDBCD14->dbh);
		$firstLogin = check_input($_POST['firstLogin'], $objDBCD14->dbh);
		$allowPayUrl = check_input($_POST['allowPayUrl'], $objDBCD14->dbh);
		$allowWithDraw = check_input($_POST['allowWithDraw'], $objDBCD14->dbh);
		$adminApproval = check_input($_POST['adminApproval'], $objDBCD14->dbh);
		$otherCountry = check_input($_POST['otherCountry'], $objDBCD14->dbh);
		$refundNote = check_input($_POST['refundNote'], $objDBCD14->dbh);
		$defaultServices = check_input($_POST['defaultServices'], $objDBCD14->dbh);
		$fbLogin = check_input($_POST['fbLogin'], $objDBCD14->dbh);
		$googleLogin = check_input($_POST['googleLogin'], $objDBCD14->dbh);
		$chkOtp = check_input($_POST['chkOtp'], $objDBCD14->dbh);
		
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET Registeration = '$registration', Validation = '$validation', Transferfunds = '$transferfunds', Addfunds = '$addfunds', FirstLogin = '$firstLogin', AllowPayUrl = '$allowPayUrl', AllowWithDraw = '$allowWithDraw', AdminApproval = '$adminApproval', CanLoginFrmOtherCntry = '$otherCountry', NoteRefund = '$refundNote', DefaultServicesAdd = '$defaultServices', CanLoginFrmFb = '$fbLogin', CanLoginFrmGoogle = '$googleLogin', OtpType = '$chkOtp' WHERE Id = '1'");
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'notification')
	{
		$mobNewOrder = check_input($_POST['mobNewOrder'], $objDBCD14->dbh);
		$mobNewPayment = check_input($_POST['mobNewPayment'], $objDBCD14->dbh);
		$mobSuccessLogin = check_input($_POST['mobSuccessLogin'], $objDBCD14->dbh);
		$mobFailureLogin = check_input($_POST['mobFailureLogin'], $objDBCD14->dbh);
		$mobBlockAcc = check_input($_POST['mobBlockAcc'], $objDBCD14->dbh);
		$mobTransFund = check_input($_POST['mobTransFund'], $objDBCD14->dbh);
		$waNewOrder = check_input($_POST['waNewOrder'], $objDBCD14->dbh);
		$waNewPayment = check_input($_POST['waNewPayment'], $objDBCD14->dbh);
		$waSuccessLogin = check_input($_POST['waSuccessLogin'], $objDBCD14->dbh);
		$waFailureLogin = check_input($_POST['waFailureLogin'], $objDBCD14->dbh);
		$waBlockAcc = check_input($_POST['waBlockAcc'], $objDBCD14->dbh);
		$waTransFund = check_input($_POST['waTransFund'], $objDBCD14->dbh);
		
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET MobNewOrder = '$mobNewOrder', MobNewPayment = '$mobNewPayment', MobSuccesfulLogin = '$mobSuccessLogin', MobFailureLogin = '$mobFailureLogin', MobBlockAccount = '$mobBlockAcc', MobTransferFunds = '$mobTransFund', WaNewOrder = '$waNewOrder', WaNewPayment = '$waNewPayment', WaSuccesfulLogin = '$waSuccessLogin', WaFailureLogin = '$waFailureLogin', WaBlockAccount = '$waBlockAcc', WaTransferFunds = '$waTransFund' WHERE Id = '1'");
		
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'social')
	{
		$telegramLink = check_input($_POST['telegramLink'], $objDBCD14->dbh);
		$fbPage = check_input($_POST['fbPage'], $objDBCD14->dbh);
		$youtube = check_input($_POST['youtube'], $objDBCD14->dbh);
		$linkedin = check_input($_POST['linkedin'], $objDBCD14->dbh);
		$twitter = check_input($_POST['twitter'], $objDBCD14->dbh);
		$gmail = check_input($_POST['gmail'], $objDBCD14->dbh);
		$pintrest = check_input($_POST['pintrest'], $objDBCD14->dbh);
		$enableLink = check_input($_POST['enableLink'], $objDBCD14->dbh); 
		
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET JoinTelegramLink = '$telegramLink', FacebookPage = '$fbPage', EnableTelegramSocialLink = '$enableLink', Youtube = '$youtube', Linkedin = '$linkedin', Twitter = '$twitter', Gmail = '$gmail', Pintrest = '$pintrest' WHERE Id = '1'");
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'saveIPRes')
	{
		$ipRestriction = isset($_POST['ipRestriction']) ? check_input($_POST['ipRestriction'], $objDBCD14->dbh) : '0';
		$apiIPRstrct = isset($_POST['apiIPRstrct']) ? check_input($_POST['apiIPRstrct'], $objDBCD14->dbh) : '0';
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET IPRestriction = '$ipRestriction', RestrictAPIIP = '$apiIPRstrct' WHERE Id = '1'");
		$objDBCD14->execute("UPDATE tbl_gf_users SET CanLoginFrmOtherCntry = '$ipRestriction'");
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'saveSMS')
	{
		$sendSMS = isset($_POST['sendSMS']) ? check_input($_POST['sendSMS'], $objDBCD14->dbh) : '0';
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET SendSMS = '$sendSMS' WHERE Id = '1'");
		$objDBCD14->execute("UPDATE tbl_gf_users SET SendSMS = '$sendSMS'");
		$objDBCD14->execute("UPDATE tbl_gf_retail_services SET SendSMS = '$sendSMS'");
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'saveGP')
	{
		$ppTrnsfrFee = isset($_POST['ppTrnsfrFee']) ? check_input($_POST['ppTrnsfrFee'], $objDBCD14->dbh) : '0';
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET PPTransferFee = '$ppTrnsfrFee' WHERE Id = '1'");
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'maintainance')
	{
		$mMode = $_REQUEST['mMode'];
		$content = check_input($_REQUEST['content'], $objDBCD14->dbh);
		$timer = check_input($_REQUEST['timer'], $objDBCD14->dbh);
		
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET MaintainanceMode = '$mMode', MaintModeContent = '$content', TimerMaintMode = '$timer' WHERE Id = '1'");
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'reports_value')
	{
		$cost = check_input($_REQUEST['cost'], $objDBCD14->dbh);
		$sell = check_input($_REQUEST['sell'], $objDBCD14->dbh);
		
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET CostCredits = '$cost', SellCredits = '$sell' WHERE Id = '1'");
		$msg =  "$BE_GNRL_11!~0";
	}
	
	else if($purpose == 'on_hold')
	{
		$onholddays = check_input($_REQUEST['onholddays'], $objDBCD14->dbh);
		
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET UsdPaymentOnHoldDays = '$onholddays' WHERE Id = '1'");
		$msg =  "$BE_GNRL_11!~0";
	}
	else if($purpose == 'saveSMTP')
	{
		$smtp = isset($_POST['smtp']) ? check_input($_POST['smtp'], $objDBCD14->dbh) : '0';
		$smtpAuth = isset($_POST['smtpAuth']) ? check_input($_POST['smtpAuth'], $objDBCD14->dbh) : '0';
		$smtpHost = isset($_POST['smtpHost']) ? check_input($_POST['smtpHost'], $objDBCD14->dbh) : '0';
		$smtpPort = isset($_POST['smtpPort']) ? check_input($_POST['smtpPort'], $objDBCD14->dbh) : '0';
		$smtpUN = isset($_POST['smtpUN']) ? check_input($_POST['smtpUN'], $objDBCD14->dbh) : '0';
		$smtpPwd = isset($_POST['smtpPwd']) ? check_input($_POST['smtpPwd'], $objDBCD14->dbh) : '0';
	
		$objDBCD14->execute("UPDATE tbl_gf_email_settings SET SMTP = '$smtp', SMTPAuth = '$smtpAuth', SMTPHost = '$smtpHost', SMTPPort = '$smtpPort', SMTPUN = '$smtpUN', 
					SMTPPwd = '$smtpPwd' WHERE Id = '1'");
		$msg =  "$BE_GNRL_11!~0";
	}
	$objDBCD14->close();
	echo $msg;
}
else
{
    echo 'Direct access not allowed.';
} 
?>