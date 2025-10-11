<?php
include 'header.php';
include("include/php/crypt.php");
$USER_ID_BTNS = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$message = $phone = '';
$totalReceipts = $transferCredits = $addFunds = $allowPayFromUrl = $allowWithDraw = $allowWithDrawUsd = $allowTrading = $restriction = $addFunds = $filesManual =  $allowBackend = $allowOtp = 0;

$rsTelegramChk = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_telegram_auth WHERE UserId = '".$USER_ID_BTNS."' ");

if (isset($_POST['txtDesc']))
{
	
	$txtDesc = isset($_REQUEST['txtDesc']) ? check_input($_REQUEST['txtDesc'], $objDBCD14->dbh) : '';
	$subject = isset($_REQUEST['txtSubject']) ? check_input($_REQUEST['txtSubject'], $objDBCD14->dbh) : '';
	
	// Get Email template of spark whose Id is 53.
	$arr = getEmailDetails($objDBCD14);
	$emailTemplateDetails = list($subject, $contents, $sendCopy) = getEmailContents(53, $objDBCD14);
	$arrSMTP = getSMTPDetails($objDBCD14);
	$url = "https://" . $_SERVER['SERVER_NAME'];

	$fromEmail = 'info@futuelink.com';

	$rwLogo = $objDBCD14->queryUniqueObject("SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = '4'");
	$logoPath = $url."/uplds$THEME/".$rwLogo->LogoPath;
	
	$rwUser = $objDBCD14->queryUniqueObject("SELECT CustomerId,UserName, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_customers WHERE CustomerId = '$USER_ID_BTNS'");
	
	$ch = curl_init();	
	$customerId = $rwUser->CustomerId;
	$customerEmail = $rwUser->UserName;
	$customerName = $rwUser->Name;
	
	if($customerEmail != ''){
	
		$placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#","#BANNER#","#LOGO_LINK#", "#COMPANY_EMAIL_ADDRESS#");
		$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$logoPath,$bannerUrl,$url,'<a href="mailto:'.$fromEmail.'" style="color: #0f68b4; font-weight: bold; text-decoration: none">'.$fromEmail.'</a>');
		$subject = str_replace($placeholders, $replacedData, $subject);
		$subject = isset($_REQUEST['txtSubject']) ? check_input($_REQUEST['txtSubject'], $objDBCD14->dbh) : '';
		$emailMsg = str_replace($placeholders, $replacedData, $contents);
		
		//$customerEmail = "ahmedjavedsw15@gmail.com";
		$RequestParameters = new \stdClass();
		$RequestParameters->options = new \stdClass();
		$RequestParameters->options->sandbox = "false";
		$RequestParameters->content = new \stdClass();
		$RequestParameters->content->from = $fromEmail;
		$RequestParameters->content->subject = $subject;
		$RequestParameters->content->html = $emailMsg;
		$RequestParameters->recipients[]['address'] = $customerEmail;
			
		curl_setopt($ch, CURLOPT_URL, 'https://api.sparkpost.com/api/v1/transmissions');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($RequestParameters));
		$headers = array();
		$headers[] = 'Accept: application/json';
		$headers[] = 'Authorization: 9e89c9981ec44330524782d101664159462a5649';
		$headers[] = 'Content-Type: application/json';
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$result = curl_exec($ch);
		if (curl_errno($ch)) {
			echo 'Error:' . curl_error($ch);
		}
		
		// This is for Notification
		$tcktNo = rand_integers(8);
		$ip = $_SERVER['REMOTE_ADDR'];
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		$hstDesc = $txtDesc;
		$msg = convertNextLineToBRTag($hstDesc);
		$msg = check_input($msg, $objDBCD14->dbh, 1);
			 
		$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
			 VALUES ('$tcktNo', '".$customerId."', '-', '', '', '$subject', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");
	}
	curl_close($ch);
	$message = 'Email has been sent successfully';
	
}

if(isset($_REQUEST['txtIP']) && $_REQUEST['txtIP'] != '')
{
	$ip = check_input($_REQUEST['txtIP'], $objDBCD14->dbh);
	$comments = check_input($_REQUEST['txtComments'], $objDBCD14->dbh);
	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	$arrIPs = explode(',', $ip);
	$strData = '';
	foreach ($arrIPs as $value)
	{
		if($value != '')
		{
			if($strData != '')
				$strData .= ',';
			$strData .= "('".$value."','".$dtTm."','".$comments."','".$USER_ID_BTNS."')";
		}
	} 
	$objDBCD14->execute("INSERT INTO tbl_gf_blocked_ips (IP, DtTm, Comments, CustomerId) VALUES ".$strData);
	$comments = '';
	$ip = '';
	$message = $BE_GNRL_11;
}
else if(isset($_REQUEST['txtIP']) && $_REQUEST['txtIP'] == '')
	$message = $BE_LBL_392;


if(isset($_POST['hdRmvPMs']))
{
	//========================================== REMOVING PAYMENT METHODS ==========================================//
	$selectedIds = sizeof($_POST['pMethodIds']);
	$strData = '';
	for($k = 0; $k < $selectedIds; $k++)
	{
		if($k > 0)
			$strData .= ',';
		$strData .= "('$USER_ID_BTNS',".check_input($_POST['pMethodIds'][$k], $objDBCD14->dbh).")";
	}
	$objDBCD14->execute("DELETE FROM tbl_gf_customer_payment_methods WHERE CustomerId = '$USER_ID_BTNS'");
	if($strData != '')
	{
		$objDBCD14->execute("INSERT INTO tbl_gf_customer_payment_methods (CustomerId, PaymentMethodId) VALUES $strData");
	}
	//========================================== REMOVING PAYMENT METHODS ==========================================//
	$message = $BE_GNRL_11;
}
$crypt = new crypt;
$crypt->crypt_key($USER_ID_BTNS);
$paidInvoices_user = $paidInvoices_admin = $unpaidInvoices_user = $unpaidInvoices_admin = $cancelledInvoices_user = $customerCredits = 0;
$ARR_KEYS = getDataEncKeys($objDBCD14);

$rwUser = $objDBCD14->queryUniqueObject("SELECT IsOtpVerified,AllowPublishServToHome,StoreConcatLink,UserName, FirstName, LastName,MerchantAccount, IsDisableMerchantStore, IsReqMerchant ,AllowBackend, BackendRoldId, NewSystemEmailSecurity, CONCAT(FirstName, ' ', LastName) AS Name, Phone, AddedAt, Country, Comments,CommentsCreditTransfer,CommentsAddFunds,CommentsPayURL, IsManualFiles, Balance, DisableUser, AllowTrading,AllowWithDraw,AllowWithDrawUsd,AllowPayFromUrl,AddFunds,CanLoginFrmOtherCntry,TransferCredits,WebLink,City,State,Zip,Fax,Company,Address,ProofIdentType,ProofIdentFile,ProofAddType,ProofAddFile FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId =  '$USER_ID_BTNS'");


$rsCntrs = $objDBCD14->query("SELECT A.ISO, Country FROM tbl_gf_user_login_countries A, tbl_gf_countries B WHERE A.ISO = B.ISO AND CustId = '".$id."' ORDER BY Country");
$count = $objDBCD14->numRows($rsCntrs);

if (isset($rwUser->UserName) && $rwUser->UserName != '')
{
	$userName = $rwUser->UserName;
	$name = $rwUser->Name;
	$firstName = $rwUser->FirstName;
	$lastName = $rwUser->LastName;
	$dt = $rwUser->AddedAt;
	$Phone = $rwUser->Phone;
	$country = $rwUser->Country;
	$status = $rwUser->DisableUser;
	$webLink = $rwUser->WebLink;
	$city = $rwUser->City;
	$state = $rwUser->State;
	$zip = $rwUser->Zip;
	$fax = $rwUser->Fax;
	$company = $rwUser->Company;
	$address = $rwUser->Address;
	$merchant = $rwUser->MerchantAccount;
	$merchantStore = $rwUser->IsDisableMerchantStore;
	$allowServToHome = $rwUser->AllowPublishServToHome;
	$allowOtp = $rwUser->IsOtpVerified;
	$isReqMerchant = $rwUser->IsReqMerchant;
	$allowBackend = $rwUser->AllowBackend;
	$backendRoldId = $rwUser->BackendRoldId;
	$newSystemSecurity = $rwUser->NewSystemEmailSecurity;
	
	$reason = stripslashes($rwUser->Comments);
	$reasonTransferCredits = stripslashes($rwUser->CommentsCreditTransfer);
	$reasonAddFunds = stripslashes($rwUser->CommentsAddFunds);
	$reasonPayFromUrl = stripslashes($rwUser->CommentsPayURL);
	$transferCredits = $rwUser->TransferCredits;
	$restriction = $rwUser->CanLoginFrmOtherCntry;
	$filesManual = $rwUser->IsManualFiles;
	$addFunds = $rwUser->AddFunds;
	$allowPayFromUrl = $rwUser->AllowPayFromUrl;
	$allowWithDraw = $rwUser->AllowWithDraw;
	$allowWithDrawUsd = $rwUser->AllowWithDrawUsd;
	$allowTrading = $rwUser->AllowTrading;
	$customerCredits = $rwUser->Balance != '' ? roundMe(decryptFormData($rwUser->Balance, $ARR_KEYS[0], $ARR_KEYS[1])) : 0;

	$API_ALLOWED = $rwUser->MerchantAccount;
	if($customerCredits != '')
		$customerCredits = number_format($customerCredits, 2, '.', '');
	if($customerCredits == '')
		$customerCredits = '0.00';
	
	$storeName = $fullNameLink = '';
	if($rwUser->StoreConcatLink && $rwUser->StoreConcatLink != ''){
		$storeName = $rwUser->StoreConcatLink;
		$fullNameLink = $rwUser->StoreConcatLink;
		$fullNameLink = str_replace(' ','-',strtolower($fullNameLink));
	}
	
}
$currency = '$';
include 'bckdmenu.php';

$rwUserPaidInv = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) AS Amount, SUM(OrderPrice) AS OrderPrice, COUNT(*) AS total_records FROM tbl_gf_order_payments WHERE ByAdmin = 0 AND PaymentStatus = '2' AND CustomerId = '$USER_ID_BTNS'");

$paidInvoices_user 				= $rwUserPaidInv->Amount == '' ? 0 : $rwUserPaidInv->Amount;
$paidInvoices_user_without_fee  = $rwUserPaidInv->OrderPrice == '' ? 0 : $rwUserPaidInv->OrderPrice;
$rwUserPaidInvCount 			= $rwUserPaidInv->total_records == '' ? 0 : $rwUserPaidInv->total_records;

$rwUserUnPaidInv = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) AS Amount, COUNT(*) AS total_records FROM tbl_gf_order_payments WHERE ByAdmin = 0 AND PaymentStatus = '1' AND CustomerId = '$USER_ID_BTNS'");
$unpaidInvoices_user = $rwUserUnPaidInv->Amount == '' ? 0 : $rwUserUnPaidInv->Amount;
$unpaidInvoices_userCount = $rwUserUnPaidInv->total_records == '' ? 0 : $rwUserUnPaidInv->total_records;

$rwAdminUnPaidInv = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) AS Amount, COUNT(*) AS total_records FROM tbl_gf_order_payments WHERE ByAdmin = 1 AND PaymentStatus = '1' AND CustomerId = '$USER_ID_BTNS'");
$unpaidInvoices_admin 		 = $rwAdminUnPaidInv->Amount == '' ? 0 : $rwAdminUnPaidInv->Amount;
$unpaidInvoices_adminCount   = $rwAdminUnPaidInv->total_records == '' ? 0 : $rwAdminUnPaidInv->total_records;

$rwAdminPaidInv = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) AS Amount, COUNT(*) AS total_records FROM tbl_gf_order_payments WHERE ByAdmin = 1 AND PaymentStatus = '2' AND CustomerId = '$USER_ID_BTNS'");
$paidInvoices_admin 			= $rwAdminPaidInv->Amount == '' ? 0 : $rwAdminPaidInv->Amount;
$paidInvoices_adminCount 		= $rwAdminPaidInv->total_records == '' ? 0 : $rwAdminPaidInv->total_records;

$rsTotalReceipts = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) As Amount, COUNT(*) AS total_records FROM tbl_gf_order_payments WHERE CustomerId = '$USER_ID_BTNS'");
$totalReceipts 		= $rsTotalReceipts->Amount == '' ? 0 : $rsTotalReceipts->Amount;
$totalReceiptsCount = $rsTotalReceipts->total_records == '' ? 0 : $rsTotalReceipts->total_records;


$qrySt = "SELECT 
    SUM(
        CASE 
            WHEN Comments NOT LIKE '%We rebated%Total credits deducted%' 
            THEN Credits 
            ELSE 0 
        END
    ) AS total_cancel,

    COUNT(
        CASE 
            WHEN Comments NOT LIKE '%We rebated%Total credits deducted%' 
            THEN 1 
        END
    ) AS total_cancel_count,

    SUM(
        CASE 
            WHEN Description LIKE '%Rebate%' 
                AND Description NOT LIKE '%Cancel%'
                AND Comments NOT LIKE '%payment is deducted from your balance%'
                AND Comments NOT LIKE '%We rebated%Total credits deducted%'
            THEN Credits 
            ELSE 0 
        END
    ) AS total_rebate,

    COUNT(
        CASE 
            WHEN Description LIKE '%Rebate%' 
                AND Description NOT LIKE '%Cancel%'
                AND Comments NOT LIKE '%payment is deducted from your balance%'
                AND Comments NOT LIKE '%We rebated%Total credits deducted%'
            THEN 1 
        END
    ) AS total_rebate_count

FROM tbl_gf_customer_statement WHERE CustomerId = '$USER_ID_BTNS'";

$rowSt = $objDBCD14->queryUniqueObject($qrySt);

$rowUserCurrentPackage = $objDBCD14->queryUniqueObject("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title FROM tbl_gf_users_packages_prices LEFT JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.CustId = " . $USER_ID_BTNS . "  AND tbl_gf_users_packages_prices.IsStore = 0 ORDER BY tbl_gf_users_packages_prices.Id DESC");

$packagePrice = '';	
$packageName = '';	
if($rowUserCurrentPackage){
	
	$dt1 = strtotime(date('Y-m-d')); //Enter your first date
	$dt2 = strtotime(date('Y-m-d',strtotime($rowUserCurrentPackage->CreatedAt))); //Enter your second date
	$daysLeft =  $rowUserCurrentPackage->Days - abs(($dt1 - $dt2) / (60 * 60 * 24));
	$textPckg = '';
	if($daysLeft > 0){
		
		$packagePrice = $rowUserCurrentPackage->Price;
		$packageName = $rowUserCurrentPackage->Title;
		$textPckg =  '<p class="text-center alert alert-success" style="margin-top: 10px; padding: 0px;position: relative;/* width: auto; *//* margin: 0 auto; */float: none;background: #fcfeff;color:Purple; font-size:16px; font-weight:bold; border: none; text-align: left;">Current Trading package is '.$rowUserCurrentPackage->Title.' and will expire after '.$daysLeft.' Days</p>';
	}
}

$rowUserCurrentPackageStore = $objDBCD14->queryUniqueObject("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title FROM tbl_gf_users_packages_prices LEFT JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.CustId = " . $USER_ID_BTNS . "  AND tbl_gf_users_packages_prices.IsStore = 1 ORDER BY tbl_gf_users_packages_prices.Id DESC");

$packagePriceStore = '';	
$packageNameStore = '';	
if($rowUserCurrentPackageStore){
	
	$dt1 = strtotime(date('Y-m-d')); //Enter your first date
	$dt2 = strtotime(date('Y-m-d',strtotime($rowUserCurrentPackageStore->CreatedAt))); //Enter your second date
	$daysLeftStore =  $rowUserCurrentPackageStore->Days - abs(($dt1 - $dt2) / (60 * 60 * 24));
	$textPckgStore = '';
	if($daysLeftStore > 0){
		
		$packagePriceStore = $rowUserCurrentPackageStore->Price;
		$packageNameStore = $rowUserCurrentPackageStore->Title;
		$textPckgStore =  '<p class="text-center alert alert-success" style="margin-top: 10px; padding: 0px;position: relative;/* width: auto; *//* margin: 0 auto; */float: none;background: #fcfeff;color:Purple; font-size:16px; font-weight:bold; border: none; text-align: left;">Current Store package is '.$rowUserCurrentPackageStore->Title.' and will expire after '.$daysLeftStore.' Days</p>';
	}
}		
?>

<style>
	.profile ul.profile-nav a span {
		padding: 2px 9px !important;
		margin-top: 5px !important;
	}
	.sale-summary li .sale-num {
		font-weight: 400 !important;
	}
	.actions img{
		width: 40px;
		margin-top: 10px;
	}
	.reject{
		width: 35px !important;
	}
</style>
<link href="../assets/css/pages/profile.css" rel="stylesheet" type="text/css"/>
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">
					Customer Profile
					</h3>
				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="customers.php?frmId=26&fTypeId=5" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
				</div>
			</div>
            <?
            if($USER_ID_BTNS > 0)
                include 'userbtns.php';
			if($message != '')
				 echo '<div class="alert alert-success">'.$message.'</div>';
			?>
			<div class="row profile">
				<div class="col-md-12">
					<div class="tabbable tabbable-custom tabbable-full-width">
						<ul class="nav nav-tabs">
							<li class="active">
								<a href="#tab_1_1" data-toggle="tab"><? echo $BE_LBL_324; ?></a>
							</li>
							<li>
								<a href="#tab_1_3" data-toggle="tab"><? echo $BE_LBL_230; ?></a>
							</li>
							<li>
								<a href="#tab_1_4" data-toggle="tab"><? echo $BE_LBL_315; ?></a>
							</li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane active" id="tab_1_1">
								<div class="row">
									<div class="col-md-3">
										<ul class="list-unstyled profile-nav">
											<li>
												<img src="../assets/img/profile/profile-img.png" class="img-responsive" alt="" width="200px"/>
											</li>
											<li>
												<a href="JavaScript:void(0);"><? echo $name;?> <span><? echo $status == '1' ? 'In-Active' : 'Active'; ?></span> </a>
												
											</li>
											<li>
												<a href="JavaScript:void(0);"><? echo $userName; ?></a>
											</li>
											<li>
												<a href="JavaScript:void(0);"><? echo $Phone; ?></a>
											</li>
											<li>
												<a href="JavaScript:void(0);"><? echo $country; ?></a>
											</li>
										</ul>
									</div>
									<div class="col-md-9">
										<div class="row">
											<div class="col-md-8 profile-info">
												<? 
												$verified = 0;
												//Check if files submited
												if($rwUser->ProofIdentFile == '' || $rwUser->ProofAddFile == ''){
													// check if admin Manually allow
													if($rwUser->IsManualFiles == 1){
														$verified = 1;
													}
												}
												else if($rwUser->ProofIdentFile != '' || $rwUser->ProofAddFile != ''){
													$verified = 2;
													// check if admin Manually allow
													if($rwUser->IsManualFiles == 1){
														$verified = 1;
													}
												}
												?>
												
												<ul class="list-inline" style=" display: flex; ">
													<li>
														<h1>
															<span style="display: block;"><? echo $name . '</span>';?>
															
														</h1>
													</li>
													<? 
														if($merchant == '1'){
															echo '<li><span style=" font-size: 15px; color: #fff; font-size: 16px; padding: 2px 12px; background: #0b94ea; margin-left: 10px;"> Merchant</span></li>';
														}
														if($verified == 0){
															echo '<li><span class="alert-danger" style="font-size: 16px; background:none; padding: 5px; text-align: center; width: 100%; display: block; font-weight: 700" >Account Not Verified</span></li>';
														}
														else if($verified == 1){
															echo '<li><span class="alert-success" style="font-size: 16px; background:none; padding: 5px; text-align: center; width: 100%; display: block; font-weight: 700">Account Verified</span></li>';
														}
														else{
															echo '<li><span class="alert-warning" style="font-size: 16px; background:none; padding: 5px;  text-align: center; width: 100%; display: block; font-weight: 700">Account Pending</span></li>';
														}
																
													?>
												</ul>
												
												<p>
													<? echo "Username and Email Address of $name is <b>$userName</b>";?>
                                                    <?
													if($phone != '')
				                                        echo "Contact # is <b>$phone</b>";?>
												</p>
												<ul class="list-inline">
													<li>
														<i class="fa fa-map-marker"></i><? echo $country != '' ? $country : '-'; ?>
													</li>
													<li>
														<i class="fa fa-calendar"></i> <? echo convertDate($dt); ?>
													</li>
													<li>
														<i class="fa fa-dollar"></i> <? echo $currencyAbb; ?>
													</li>
													<li>
														<i class="fa fa-star"></i>
                                                        <?
                                                        if($status == '1')
                                                        {
                                                            echo "<font style='color:red; font-size:16px; font-weight:bold;'>In-Active<br />
                                                            ".$reason."</font>";
                                                        }
                                                        else
                                                            echo "<font style='color:green; font-size:16px; font-weight:bold;'>Active</font>";
                                                        ?>
													</li>
													<li>
														<i class="fa fa-star"></i>
                                                        <?
                                                        if($API_ALLOWED == '1')
                                                            echo "<font style='color:Purple; font-size:16px; font-weight:bold;'>API Allowed<br />".$reason."</font>";
                                                        else
                                                            echo "<font style='color:red; font-size:16px; font-weight:bold;'>API Not Allowed</font>";
                                                        ?>
                                                        
													</li>
												</ul>
												
												<? 
													echo $textPckg; 
													echo $textPckgStore; 
												
													
													if($merchant == '0' && $isReqMerchant > 0){
														echo '<span style=" font-size: 15px; color: #fff; font-size: 16px; padding: 2px 12px; background: #0b94ea; margin-left: 10px;">Requested for merchant account</span>';
														
														echo '<div class="actions">';
														echo '<a href="javascript:void(0);" class="acceptRejectLink" data-id="'.$USER_ID_BTNS.'" data-type="accept"> <img src="img/accept.jpg" class="accept"></img></a>';
														echo '<a href="javascript:void(0);" class="acceptRejectLink" style="margin-left: 10px;" data-id="'.$USER_ID_BTNS.'" data-type="reject"><img src="img/reject.jpg" class="reject"></img></a>';
														echo '</div>';
													}
													
													
													echo '<a class="btn btn-primary resendEmail" href="javascript:void(0)" data-id="'.$USER_ID_BTNS.'"> Resend Registration Email</a>'
												?>
													
													<?php if($rsTelegramChk->UserId != '' && $rsTelegramChk->TelegramId != ''){?>	
														<a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDeleteTelegram()"> 
														  <i class="fa fa-times" aria-hidden="true"></i> Disconnect from telegram</a>
													<? } ?>
												
												
											</div>
											<!--end col-md-8-->
											<? include 'overview_sales_summary.php'; ?>
										</div>
										<!--end row-->
										<? //include 'overview_topservices.php'; ?>
										

									</div>
								</div>
							</div>
							<!--tab_1_2-->
							<? include 'overview_quickactions.php';?>
							<div class="tab-pane" id="tab_1_4">
								<? include 'overview_invoices.php';?>
							</div>
							<!--end tab-pane-->
						</div>
					</div>
					<!--END TABS-->
				</div>
			</div>
			<!-- END PAGE CONTENT-->
		</div>
	</div>
	<!-- END CONTENT -->
</div>
<!-- END CONTAINER -->


<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/overview.js?v=<?=filemtime('include/js/modules/overview.js');?>"></script>
<script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js "></script>

<link rel="stylesheet" href="../template1/vendor/sweetalert2/dist/sweetalert2.min.css">	

<script>
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	$(document).ready(function(){
		$(document).on('click','a.showPayTabCustomerLink',function (){
			var id = $(this).attr('data-id');
			var name = $(this).attr('data-name');
			var link = url+'/paytabs_payments/getCustomerPayments.php?text='+id;
			$('#showModal').modal('show');
			$('.modal-title').html('Customer ' +name);
			$('.modal-body').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
			$('.modal-body').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
			
		});
	});
	$(document).ready(function(){
		$(document).on('click','a.showStoreCustomerLink',function (){
			var name = $(this).attr('data-name');
			var store = $(this).attr('store-name');
			var link = '';
			if(store != ''){
				link = url+'/web/'+$(this).attr('data-link');
			}
			$('#showModal').modal('show');
			$('.modal-title').html('Customer ' +name + "<? echo $storeName == '' ? '<p> Store link is not set by merchant yet</p>' : ''; ?>");
			$('.modal-body').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
			$('.modal-body').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
			
		});
	});
	
	$(document).on('click','.acceptRejectLink',function (){
		var id = $(this).attr('data-id');
		var type = $(this).attr('data-type');
		$.ajax
		({ 
			url: url+'/apply_for_sales.php',
			data: {"id": id , "type": type},
			type: 'post',
			dataType: "json",
			cache: false,
			success: function(result)
			{
				if(result.status){
					showStickyErrorToast(result.msg, '', 'success');
				}
			}
		});
	});
	$(document).on('click','.resendEmail',function (){
		var id = $(this).attr('data-id');
		
		if ( confirm("Are you sure?")) {
			$.ajax
			({ 
				url: '/Shop-Backend/include/ajax/modules/resendregistrationemail.php',
				data: {"id": id},
				type: 'post',
				cache: false,
				success: function(result)
				{
					showStickyErrorToast('Email has been sent', '', 'success');
				}
			});
		}
	});

	
	function confirmDeleteTelegram() {

		var requestData = {
			id: '<?php echo $USER_ID_BTNS; ?>',
		};
		
		Swal.fire({
		title: "Are you sure you want to de-activate Telegram?",
		type: "warning",
		showCancelButton: true,
		confirmButtonColor: "#DD6B55",
		confirmButtonText: "Yes, de-activate it!",
		closeOnConfirm: false
		}).then((result) => {
		if (result.isConfirmed){
			$.ajax({
			url: "/include/ajax/modules/ajxremovetelegram.php",
			type: "POST",
			data: requestData,
			dataType: "html",
			success: function (data) {
				
				Swal.fire({
				title: "Done!",
				text: "Telegram has been succesfully removed!",
				icon: "success"
				});

				setTimeout(function() {
				location.reload();
				}, 3000);
			}
			});
		}
		});

		}
</script>
<? include 'jscomponents.php'; ?>