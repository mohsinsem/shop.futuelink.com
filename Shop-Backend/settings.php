<?php
include 'header.php';
$ADD_CREDITS_DEFAULT_VAL = 0;
$AUTO_CREDITS = 0;

require('include/php/filemanager.php');
$filemanager = new FileManager();
if(isset($_FILES['txtImageStoreDefault']) && $_FILES['txtImageStoreDefault'] != ''){
	
	$fileExt = $filemanager->getFileExtension("txtImageStoreDefault");
	if($fileExt == '.JPG' || $fileExt == '.jpg' || $fileExt == '.jpeg' || $fileExt == '.png' || $fileExt == '.PNG'  || $fileExt == '.gif' || $fileExt == '')
	{
		if ($filemanager->getFileName('txtImageStoreDefault') != '')
		{
			$file =	'store_services/store_default_img'.$fileExt;
			$objDBCD14->execute("UPDATE tbl_gf_email_settings SET StoreDefaultImage = '$file' WHERE Id = 1");
			
			$filemanager->uploadAs('txtImageStoreDefault', "../$UPLOAD_FOLDER$THEME/$file");
			$message = 'Default image added successfully.';
		}
	}
}
if(isset($_POST['txtSerDisableDays']) && $_POST['txtSerDisableDays'] != ''){
	
	$days = $_POST['txtSerDisableDays'];
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET SerDisableDays = '$days' WHERE Id = 1");
}
if(isset($_POST['txtSerHomeShowPrice']) && $_POST['txtSerHomeShowPrice'] != ''){
	
	$homePrice = $_POST['txtSerHomeShowPrice'];
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET SerHomeShowPrice = '$homePrice' WHERE Id = 1");
	
	$approval = isset($_POST['chkApproval']) ? 1 : 0;
	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET ServicesOnApproval = '$approval' WHERE Id = 1");
	
}/* 
if(isset($_POST['txtWhatsAppCost']) && $_POST['txtWhatsAppCost'] != ''){
	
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
	
} */


$row = $objDBCD14->queryUniqueObject('SELECT * FROM tbl_gf_email_settings WHERE Id = 1');
if (isset($row->Company) && $row->Company != '')
{
	$fromName = stripslashes($row->FromName);
	$fromEmail = $row->FromEmail;
	$address = $row->Address;
	$addressPk = $row->AddressPk;
	$phone = $row->Phone;
	$phonePk = $row->PhonePk;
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
	$paymentCommission = stripslashes($row->OwnerFeeComm);
	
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

	$otpType = $row->OtpType;

	$otherWebAttempt 		= $row->OtherWebAttempt;
	$otherWebAttemptTime 	= $row->OtherWebAttemptTime;
	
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
					<form action="#" class="form-horizontal" name="frmSettings" method="post" id="frmSettings">
							<?
								if($message != '')
								echo '<div class="alert alert-success">'.$message.'</div>';
							?>
                        <div class="tabbable tabbable-custom boxless">
                            <ul class="nav nav-tabs">
                                <li class="active">
                                    <a href="#tab_000" data-toggle="tab"><? echo $BE_LBL_380; ?></a>
                                </li>
								 <li>
                                    <a href="#tab_12" data-toggle="tab">Emails Un Paid</a>
                                </li>
								 <li>
                                    <a href="#tab_13" data-toggle="tab">KYC Limit</a>
                                </li>
								<li>
                                    <a href="#tab_14" data-toggle="tab">Client</a>
                                </li>
								<li>
                                    <a href="#tab_15" data-toggle="tab">Social</a>
                                </li>
								<li>
                                    <a href="#tab_17" data-toggle="tab">Profit Report Values</a>
                                </li>
								<li>
                                    <a href="#tab_31" data-toggle="tab">Notifications</a>
                                </li>
								<li>
                                    <a href="#tab_30" data-toggle="tab">Store Default Settings</a>
                                </li>
								<li>
                                    <a href="#tab_32" data-toggle="tab">Payments</a>
                                </li>
								
								<!--
								<li>
                                    <a href="#tab_16" data-toggle="tab">Maintainance Mode</a>
                                </li>
                                <li>
                                    <a href="#tab_1" data-toggle="tab"><? echo $BE_PCK_HD_5; ?></a>
                                </li>
                                <li>
                                    <a href="#tab_2" data-toggle="tab"><? echo $BE_MENU_USRS; ?></a>
                                </li>
                                <li>
                                    <a href="#tab_3" data-toggle="tab"><? echo $BE_LBL_227; ?></a>
                                </li>
								-->
                                <!--
                                <li>
                                    <a href="#tab_11" data-toggle="tab"><? echo $BE_LBL_149; ?></a>
                                </li>-->
                                <!--
								<li>
                                    <a href="#tab_4" data-toggle="tab"><? echo $BE_LBL_596; ?></a>
                                </li>
								
                                <li>
                                    <a href="#tab_5" data-toggle="tab"><? echo $BE_LBL_29; ?></a>
                                </li>
                                <li>
                                    <a href="#tab_6" data-toggle="tab"><? echo $BE_LBL_678; ?></a>
                                </li>
                                <li>
                                    <a href="#tab_7" data-toggle="tab"><? echo $BE_LBL_685; ?></a>
                                </li>
                                <li>
                                    <a href="#tab_8" data-toggle="tab"><? echo $BE_LBL_694; ?></a>
                                </li>
                                <li>
                                    <a href="#tab_10" data-toggle="tab">SMTP</a>
                                </li>
								-->
                                <?
                                if($geniePay == '1')
									echo '<li><a href="#tab_9" data-toggle="tab">'.$BE_LBL_821.'</a></li>';
								?>
                            </ul>
							
                            <div class="tab-content">
							
                                <div class="tab-pane active" id="tab_000">
                                    <? include 'settings_tab_general.php'; ?>
                                </div>
                                <div class="tab-pane" id="tab_1">
                                    <? include 'settings_tab_services.php'; ?>
                                </div>
                                <div class="tab-pane" id="tab_2">
                                    <? include 'settings_tab_user.php'; ?>
                                </div>
                               <!-- <div class="tab-pane" id="tab_3">
                                    <? //include 'settings_tab_autopmnts.php'; ?>
                                </div>-->
                                <div class="tab-pane" id="tab_4">
                                    <? include 'settings_tab_layout.php'; ?>
                                </div>
                                <div class="tab-pane" id="tab_5">
                                    <? include 'settings_tab_nl.php'; ?>
                                </div>
                                <div class="tab-pane" id="tab_6">
                                    <? include 'settings_tab_srvc_emails.php'; ?>
                                </div>
                                <div class="tab-pane" id="tab_7">
                                    <? include 'settings_tab_ip.php'; ?>
                                </div>
                                <div class="tab-pane" id="tab_8">
                                    <? include 'settings_tab_sms.php'; ?>
                                </div>
                                <div class="tab-pane" id="tab_10">
                                    <? include 'settings_tab_smtp.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_12">
                                    <? include 'settings_emails_unpaid.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_13">
                                    <? include 'kyc_limit.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_14">
                                    <? include 'client_settings.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_15">
                                    <? include 'social_settings.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_16">
                                    <? include 'maintainance_settings.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_17">
                                    <? include 'profit_report_values.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_31">
                                    <? include 'notifications.php'; ?>
                                </div>
								<div class="tab-pane" id="tab_32">
                                    <? include 'payments.php'; ?>
                                </div>
								</form>
								
								<div class="tab-pane" id="tab_30">
									
									<div class="portlet box blue">
										<div class="portlet-title">
											<div class="caption">
												<i class="fa fa-reorder"></i>Store Service Default Image
											</div>
										</div>
										<div class="portlet-body form">
										
											<form class="form-horizontal well" method="post" enctype="multipart/form-data" action="">
												<div class="form-group">
													<label class="col-md-3 control-label"><? echo 'Store Service Disable Days'; ?>:*</label>
													<div class="col-md-4">
														<input type="text" class="form-control" placeholder="Enter Days" maxlength="" name="txtSerDisableDays" id="txtSerDisableDays" value="<? echo($serviceDisableDays);?>" />
													</div>
												</div>
												
												<div class="form-group">
													<label class="col-md-3 control-label"><? echo 'Store Service home page price:'; ?>:*</label>
													<div class="col-md-4">
														<input type="text" class="form-control" placeholder="Enter Days" maxlength="" name="txtSerHomeShowPrice" id="txtSerHomeShowPrice" value="<? echo($homeShowPrice);?>" />
													</div>
												</div>
												
												<div class="form-group">
													<label for="txtImage" style="margin-top: 20px;" class="col-md-3 control-label"><? echo $BE_LBL_203; ?>:</label>
													<div class="col-md-4">
														<input type="file" style="margin-top: 20px;" id="txtImageStoreDefault" name="txtImageStoreDefault">
														<p class="help-block">
															.jpg, .gif, .png
														</p>
													</div>
													
													<?
													if($storeDefaultImage != '')
														echo '<p align="center" valign="middle"><img width="100" src="../'.$UPLOAD_FOLDER.$THEME.'/'.$storeDefaultImage.'" /></p>';
													?>
														
												</div>
												
												 <div class="form-group">
													<label class="col-md-3 control-label">Allow Freely Services on Approval:</label>
													<div class="col-md-4">
														<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
															<input type="checkbox" name="chkApproval" id="chkApproval" <?php echo $approval == 1 ? 'checked' : '';?> class="toggle"/>
														</div>
													</div>
												</div>
												
												<!--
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
														<label class="col-md-3 control-label">Telegram Message cost price to Futuelink:</label>
														<div class="col-md-4">
															<input type="text" class="form-control" placeholder="Enter Telegram Message Cost Price" name="txtTelegCost" id="txtTelegCost" value="<? echo($telegramPriceCost);?>" />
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
													<label class="col-md-3 control-label">Telegram Message sale price to Merchants:</label>
													<div class="col-md-4">
														<input type="text" class="form-control" placeholder="Enter Telegram Message Sale Price" name="txtTelegSale" id="txtTelegSale" value="<? echo($telegramPriceSale);?>" />
													</div>
													
													<div class="col-md-4">
														<span class="help-block">Price must be in USD</span>
													</div>
												</div>
												-->
												
												 <div class="form-actions fluid">
													<div class="col-md-offset-6 col-md-6">
														<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
													</div>
												</div>
												
											</form>
										</div>
									</div>
                                </div>
                                <? if($geniePay == '1') { ?>
									<div class="tab-pane" id="tab_9">
                                    	<? include 'settings_tab_geniepay.php'; ?>
	                                </div>
                                <? } ?>
                            </div>
                        </div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/emailsettings.js?v=<?=filemtime('include/js/modules/emailsettings.js');?>"></script>
<? include 'jscomponents.php'; ?>