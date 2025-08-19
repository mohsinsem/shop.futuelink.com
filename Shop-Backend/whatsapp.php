<?php
include 'header.php';
$ADD_CREDITS_DEFAULT_VAL = 0;
$AUTO_CREDITS = 0;


$message = ''; 
if(isset($_POST['txtWhatsAppCost']) && $_POST['txtWhatsAppCost'] != ''){
	
	$message = 'Prices has been updated successfully'; 
	$wtsAppPriceCost = $_POST['txtWhatsAppCost'];
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET MerchantWhatsAppCost = '$wtsAppPriceCost' WHERE Id = 1");
	
}
if(isset($_POST['txtTelegCost']) && $_POST['txtTelegCost'] != ''){
	
	$telegramPriceCost = $_POST['txtTelegCost'];
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET MerchantTelegramCost = '$telegramPriceCost' WHERE Id = 1");
	
}
if(isset($_POST['txtWhatsAppSale']) && $_POST['txtWhatsAppSale'] != ''){
	
	$wtsAppPriceSale = $_POST['txtWhatsAppSale'];
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET MerchantWhatsAppSale = '$wtsAppPriceSale' WHERE Id = 1");
	
}
if(isset($_POST['txtTelegSale']) && $_POST['txtTelegSale'] != ''){
	
	$telegramPriceSale = $_POST['txtTelegSale'];
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET MerchantTelegramSale = '$telegramPriceSale' WHERE Id = 1");
	
}


$row = $objDBCD14->queryUniqueObject('SELECT * FROM tbl_gf_email_settings WHERE Id = 1');
if (isset($row->Company) && $row->Company != '')
{
	$fromName = stripslashes($row->FromName);
	$fromEmail = $row->FromEmail;
	$address = $row->Address;
	$phone = $row->Phone;
	$sendAdminEmail = $row->SendAdminEmail;
	$sendMerchantEmail = $row->SendMerchantEmail;
	$retail = $row->Retail;
	$company = stripslashes($row->Company);
	$url = $row->SiteURL;
	$chkSm = $row->CheckSumIMEI;
	$payTo = $row->PayTo;
	$customDesign = $row->CustomDesign;
	$ffPwdChDays = $row->ForcefullPwdChangeDays;
	$theme = $row->Theme;
	$faqs = $row->FAQs;
	$lang = $row->LocalLanguage;
	$sendSMS = $row->SendSMS;
	$imeiFType = $row->IMEIFieldType;
	$newClients = $row->AllowNewUserToLogIn;
	//$ipCheckAtLogin = $row->CountryIPCheckAtLogin;
	$loginAttempts = $row->LoginAttempts;	
	$imeiDD = $row->IMEIOrderDropDownType;
	$fileDD = $row->FileOrderDropDownType;
	$serverDD = $row->ServerOrderDropDownType;
	$autoCredits = $row->AutoCredits;
	$ipRestriction = $row->IPRestriction;
	$minCredits = $row->MinCredits;
	$maxCredits = $row->MaxCredits;
	$SHOW_IMEI_SERVICES = $row->IMEIServices;
	$SHOW_FILE_SERVICES = $row->FileServices;
	$SHOW_SERVER_SERVICES = $row->ServerServices;
	$pinCode = $row->PinCode;
//	$canBuyCredits = $row->CanBuyCredits;
	$sendNL = $row->SendNLViaCron;
	$SHOW_PRICES = $row->ShowPricesAtWeb;
	$SHOW_EPRICES = $row->ShowEPricesAtWeb;
	$IMEI_ORDER_EMAIL = $row->SendNewIMEIOrderEmail;
	$FILE_ORDER_EMAIL = $row->SendNewFileOrderEmail;
	$SRVR_ORDER_EMAIL = $row->SendNewServerOrderEmail;
	$IMEI_SUCCESS_ORDER_EMAIL = $row->SendSuccessIMEIOrderEmail;
	$FILE_SUCCESS_ORDER_EMAIL = $row->SendSuccessFileOrderEmail;
	$SRVR_SUCCESS_ORDER_EMAIL = $row->SendSuccessSrvrOrderEmail;
	$IMEI_FAILURE_ORDER_EMAIL = $row->SendFailureIMEIOrderEmail;
	$FILE_FAILURE_ORDER_EMAIL = $row->SendFailureFileOrderEmail;
	$SRVR_FAILURE_ORDER_EMAIL = $row->SendFailureSrvrOrderEmail;
	$knowledgeBase = $row->KnowledgeBase;
	$ticketSys = $row->TicketSystem;
	$videos = $row->Videos;
	$registration = $row->Registeration;
	$adminApproval = $row->AdminApproval;
	$validation = $row->Validation;
	$firstLogin = $row->FirstLogin;
	$payUrl = $row->AllowPayUrl;
	$withdraw = $row->AllowWithDraw;
	$otherCountry = $row->CanLoginFrmOtherCntry;
	$loginWithFb = $row->CanLoginFrmFb;
	$loginWithGoogle = $row->CanLoginFrmGoogle;
	$themeStyle = $row->ThemeStyle;
	$geniePay = $row->GeniePay;
	$ppTrnsfrFee = $row->PPTransferFee;
	$crdtsTrnsfrFee = $row->CreditsTransferFee;
	$minWithrawAmount = $row->MinWithrawAmount;
	$smtp = $row->SMTP;
	$smtpAuth = $row->SMTPAuth;
	$smtpHost = stripslashes($row->SMTPHost);
	$smtpPort = stripslashes($row->SMTPPort);
	$smtpUN = stripslashes($row->SMTPUN);
	$smtpPwd = stripslashes($row->SMTPPwd);
	$priceEmails = $row->ServicePriceEmails;
	$homePage = $row->HomePage;
	$toEmail = stripslashes($row->ToEmail);
	$signature = stripslashes($row->EmailSignature);
	$gCaptchaSiteKey = $row->GoogleCaptchaSiteKey;
	$gCaptchaSecretKey = $row->GoogleCaptchaSecretKey;	
	$adminCaptcha = $row->AdminLoginCaptcha;
	$userCaptcha = $row->ClientLoginCaptcha;
	$rgstrCaptcha = $row->RegisterCaptcha;
	$cntctCaptcha = $row->ContactCaptcha;
	$gTransU = $row->GTranslatorU;
	$gTransS = $row->GTranslatorS;
	$rushPmnt = $row->RushPaymentNotification;
	$invsNotify = $row->AdminInvoiceNotification;
	$apiIPRstrct = $row->RestrictAPIIP;
	$aTitle = stripslashes($row->AdminTitle);
	$sTitle = stripslashes($row->SiteTitle);
	$shopSTitle = stripslashes($row->ShopSiteTitle);
	$copyRights = stripslashes($row->Copyrights);
	$contactEmail = stripslashes($row->ContactUsEmail);
	$joinTelegramLink = stripslashes($row->JoinTelegramLink);
	$facebookPage = stripslashes($row->FacebookPage);
	$youtube = stripslashes($row->Youtube);
	$linkedin = stripslashes($row->Linkedin);
	$twitter = stripslashes($row->Twitter);
	$gmail = stripslashes($row->Gmail);
	$pintrest = stripslashes($row->Pintrest);
	$telegramSocialLink = stripslashes($row->EnableTelegramSocialLink);
	$notesDeleteDays = stripslashes($row->NotesDeleteDays);
	$minStockLeftPercent = stripslashes($row->MinStockLeftPercent);
	
	$firstDueDate = stripslashes($row->FirstDueDate);
	$secondDueDate = stripslashes($row->SecondDueDate);
	$thirdDueDate = stripslashes($row->ThirdDueDate);
	$cancelAfterDue = stripslashes($row->CancelAfterDue);
	$deleteAfterDue = stripslashes($row->DeleteAfterDue);
	
	$kycLimit1 = stripslashes($row->KycLimit1);
	$kycLimit2 = stripslashes($row->KycLimit2);
	$kycLimit3 = stripslashes($row->KycLimit3);
	
	$transferFunds = stripslashes($row->TransferFunds);
	$addFunds = stripslashes($row->AddFunds);
	$bankName = stripslashes($row->BankName);
	$accountInfo = stripslashes($row->AccountNo);
	$maintainanceMode = stripslashes($row->MaintainanceMode);
	$content = stripslashes($row->MaintModeContent);
	$timerMaintMode = stripslashes($row->TimerMaintMode);
	$creditCost = stripslashes($row->CostCredits);
	$creditSell = stripslashes($row->SellCredits);
	$refundNote = stripslashes($row->NoteRefund);
	$defaultServices = stripslashes($row->DefaultServicesAdd);
	$storeDefaultImage = $row->StoreDefaultImage;
	$serviceDisableDays = $row->SerDisableDays;
	$homeShowPrice = $row->SerHomeShowPrice;
	$approval = $row->ServicesOnApproval;
	$mob_new_order = $row->MobNewOrder;
	$mob_payments = $row->MobNewPayment;
	$mob_success_login = $row->MobSuccesfulLogin;
	$mob_failure_login = $row->MobFailureLogin;
	$mob_block_account = $row->MobBlockAccount;
	$mob_transfer = $row->MobTransferFunds;
	$wa_new_order = $row->WaNewOrder;
	$wa_payments = $row->WaNewPayment;
	$wa_success_login = $row->WaSuccesfulLogin;
	$wa_failure_login = $row->WaFailureLogin;
	$wa_block_account = $row->WaBlockAccount;
	$wa_transfer = $row->WaTransferFunds;
	$on_hold = $row->UsdPaymentOnHoldDays;
	
	$wtsAppPriceCost = $row->MerchantWhatsAppCost;
	$telegramPriceCost = $row->MerchantTelegramCost;
	
	$wtsAppPriceSale = $row->MerchantWhatsAppSale;
	$telegramPriceSale = $row->MerchantTelegramSale;
	
	$arr = explode('|', $row->TimeDifference);
	if(is_array($arr))
	{
		if(isset($arr[0]))
			$dtTmDiffType = $arr[0];
		if(isset($arr[1]))
			$dtTmDiffHours = $arr[1];
		if(isset($arr[2]))
			$dtTmDiffMins = $arr[2];
	}
}
$rsUsrs = $objDBCD14->query("DESCRIBE tbl_gf_users");
while($rw = $objDBCD14->fetchNextObject($rsUsrs))
{
	if ($rw->Field == 'AutoFillCredits')
	{
        $AUTO_CREDITS = $rw->Default;
	}
	if ($rw->Field == 'CanAddCredits')
	{
		$ADD_CREDITS_DEFAULT_VAL = $rw->Default;
	}
}
include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><?php echo $BE_MR_HD_8; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<?
						if($message != '')
						echo '<div class="alert alert-success">'.$message.'</div>';
					?>
                     <div class="portlet box blue">
										<div class="portlet-title">
											<div class="caption">
												<i class="fa fa-reorder"></i>Merchant WhatsApp and Telegram Costing
											</div>
										</div>
										<div class="portlet-body form">
										
											<form class="form-horizontal well" method="post" enctype="multipart/form-data" action="">
												<div class="bg-info" style=" background: aliceblue; padding: 10px; ">
													<div class="form-group">
														<label class="col-md-3 control-label">WhatsApp Message cost price to Futuelink:</label>
														<div class="col-md-4">
															<input type="text" class="form-control" placeholder="Enter WhatsApp Message Cost Price" name="txtWhatsAppCost" id="txtWhatsAppCost" value="<? echo($wtsAppPriceCost);?>" />
														</div>
														<div class="col-md-4">
															<span class="help-block">Price must be in USD</span>
														</div>
													</div>
													
													<div class="form-group">
														<label class="col-md-3 control-label">Mobile Message cost price to Futuelink:</label>
														<div class="col-md-4">
															<input type="text" class="form-control" placeholder="Enter Mobile Message Cost Price" name="txtTelegCost" id="txtTelegCost" value="<? echo($telegramPriceCost);?>" />
														</div>
														
														<div class="col-md-4">
															<span class="help-block">Price must be in USD</span>
														</div>
													</div>
												</div>
												
												
												
												<div class="form-group">
													<label class="col-md-3 control-label">WhatsApp Message sale price to Merchants:</label>
													<div class="col-md-4">
														<input type="text" class="form-control" placeholder="Enter WhatsApp Message Sale Price" name="txtWhatsAppSale" id="txtWhatsAppSale" value="<? echo($wtsAppPriceSale);?>" />
													</div>
													<div class="col-md-4">
														<span class="help-block">Price must be in USD</span>
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label">Mobile Message sale price to Merchants:</label>
													<div class="col-md-4">
														<input type="text" class="form-control" placeholder="Enter Mobile Message Sale Price" name="txtTelegSale" id="txtTelegSale" value="<? echo($telegramPriceSale);?>" />
													</div>
													
													<div class="col-md-4">
														<span class="help-block">Price must be in USD</span>
													</div>
												</div>
												
												 <div class="form-actions fluid">
													<div class="col-md-offset-6 col-md-6">
														<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
													</div>
												</div>
												
											</form>
										</div>
									</div>
					
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/emailsettings.js?v=<?=filemtime('include/js/modules/emailsettings.js');?>"></script>
<? include 'jscomponents.php'; ?>