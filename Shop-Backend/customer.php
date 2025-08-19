<?
include 'header.php';
require '../libraries/googleLib/GoogleAuthenticator.php';

$code = $messageErr = '';
$uName = $firstName = $lastName = $phone = $lastName = $message = $ip = $notes = $pwd = $webLink = $sumSubVerifiy = '';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$refresh_token = isset($_REQUEST['refresh_token']) ? check_input($_REQUEST['refresh_token'], $objDBCD14->dbh) : 0;


	
	
$checkCustomerKey = '';
if($id > 0)
{
	$rowCheckCustomerKey = $objDBCD14->queryUniqueObject("SELECT MerchantAccount,StoreConcatLink,IsDisableMerchantStore,GAuthSecret,GAuthCode,GoogleAuth,StoreConcatLink,StoreBrandName,IsSentStoreLinkEmail,StoreLocation,StoreInfoStartTime,StoreInfoEndTime,WhatsApp,Telegram,StoreLogo FROM tbl_gf_customers WHERE CustomerId = '$id'");
	$checkCustomerKey = $rowCheckCustomerKey->GAuthSecret;
	$googleAuthValueBeforeUpdate = $rowCheckCustomerKey->GoogleAuth;
	
	$isMerchant = $rowCheckCustomerKey->MerchantAccount;
	$storeName = $rowCheckCustomerKey->StoreConcatLink;
	$isDisableMerchantStore = $rowCheckCustomerKey->IsDisableMerchantStore;

	//$email = $rowCustomer->UserName;
	$webLink = $rowCheckCustomerKey->WebLink;
	$isMerchant = $rowCheckCustomerKey->MerchantAccount;
	$storeName = $rowCheckCustomerKey->StoreConcatLink;
	$storeBrandName = $rowCheckCustomerKey->StoreBrandName;
	$isSentStoreLinkEmail = $rowCheckCustomerKey->IsSentStoreLinkEmail;
	$location = $rowCheckCustomerKey->StoreLocation;
	$start_time = stripslashes($rowCheckCustomerKey->StoreInfoStartTime);
	$end_time = stripslashes($rowCheckCustomerKey->StoreInfoEndTime);
	$whatsApp = stripslashes($rowCheckCustomerKey->WhatsApp);
	$telegram = stripslashes($rowCheckCustomerKey->Telegram);

	$existingImage	= $rowCheckCustomerKey->StoreLogo;
	
	
}

if(isset($_POST['txtStoreLink']) && $_POST['txtStoreLink'] != ''){
	$storeName = $_POST['txtStoreLink'];	
	// check if store name exist.
	$rowStoreCheck = $objDBCD14->queryUniqueObject("SELECT CustomerId FROM tbl_gf_customers WHERE CustomerId != '".$id."' AND StoreConcatLink = '".$storeName."'");
	if(isset($rowStoreCheck->CustomerId) && $rowStoreCheck->CustomerId != ''){
		$messageErr = $storeName . ' store name is already used, Please use anyother name.  <br>';
	}
}
	
$google_obj = new GoogleAuthenticator();

if($checkCustomerKey){
	$secretKey = theString_Decrypt($checkCustomerKey, '800g73@uTH', 10);
}
else{
	$secretKey = $google_obj->createSecret(); // CREATING GOOGLE SECRET KEY
}

// Refresh token
if($refresh_token == 1){
	
	$rowCustomer = $objDBCD14->queryUniqueObject("SELECT UserName, CustomerId FROM tbl_gf_customers WHERE CustomerId = '$id'");
	$custEmail = $rowCustomer->UserName;
	$custId = $rowCustomer->CustomerId;
	
	$secretKey = $google_obj->createSecret(); // CREATING GOOGLE SECRET KEY
	$gAuthSecret = encryptThe_String($secretKey, '800g73@uTH', 10);
	
	$arr = getEmailDetails($objDBCD14);
	$emailMsg = '';
	$code = base64_encode(date('YmdHis'));
	
	// On Google Authenticator and send link to merchant to enable in mobile.
	
	$subject = 'New Google Authenticator Enabled Request ';
	$emailMsg .='New Google Authenticator is enabled to your account by admin, if you have any concerned please contact with admin.';
	
	$emailMsg .='<div style="background:#ffffff; border-radius:3px; border:1px solid #eaeaea; line-height:18px; margin: 25px 0px; padding:10px 20px">
	<br/>
	<a style="background: #0097da; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/g_authenticator.php?code='.$code.'" target="_blank">Click here</a><br /><br />';
	
	$emailMsg .='<p>Please click above link to set google authenticator.</p><br /> </div>';
	
	sendGeneralEmail($custEmail, $arr[0], $arr[1], $fName . ' ' . $lName, $subject . $arr[2], '', $emailMsg, $objDBCD14);
	if($custEmail == 'order@gsmsalman.com'){
		sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $fName . ' ' . $lName, $subject . $arr[2], '', $emailMsg, $objDBCD14);
	}	
	$message = "Email '<b>$custEmail</b>' is sent to merchant to reset the google authenticator."; 	
	
	$objDBCD14->execute("UPDATE tbl_gf_customers SET GAuthCode = '$code' WHERE CustomerId = '$custId'");
	
}

$website = $_SERVER['HTTP_HOST'];

$qrCodeUrl = '' ;
$qrCodeUrl = $google_obj->getQRCodeGoogleUrl($website, $secretKey, 'Futue Link');
$idDelete = isset($_REQUEST['idCountry']) ? check_input($_REQUEST['idCountry'], $objDBCD14->dbh) : 0;

$disableUser = $subscribed = $sendSMS = $creditTransfer = $chkAddFunds = $allowPayFromUrl = $restriction= $withdraw = $merchant = 0;
if(isset($_POST['txtUName']) && isset($_SESSION['PMNT_WB_BckId']) && $messageErr == '')
{
		
	$subscribe = isset($_POST['chkSubscribe']) ? 1 : 0;
	$creditTransfer = isset($_POST['chkCreditTransfer']) ? 1 : 0;
	$addFunds = isset($_POST['chkAddFunds']) ? 1 : 0;
	$allowPayFromUrl = isset($_POST['allowPayFromUrl']) ? 1 : 0;
	$restriction = isset($_POST["chkRestriction"]) ? 0 : 1;
	$withdraw = isset($_POST["chkWithDraw"]) ? 1 : 0;
	$withdrawusd = isset($_POST["chkWithUsdDraw"]) ? 1 : 0;
	$disableVal = isset($_POST['chkDisable']) ? 1 : 0;
	$allowTrading = isset($_POST['chkTrading']) ? 1 : 0;
	$allowYubikey = isset($_POST['chkYubikey']) ? 1 : 0;
	$newSystemSecurity = isset($_POST['chkNewSystemSecurity']) ? 1 : 0;
	$gAuth = isset($_POST['chkGAuth']) ? 1 : 0;
	$gAuthSecret = check_input($_POST['gAuthSecret'], $objDBCD14->dbh);
	$allowStore = isset($_POST['chkStoreEnable']) ? 0 : 1; 
	$sumSubVerifiy = isset($_POST['chkSumSubVerifiy']) ? 1 : 0; 
	
	if($disableVal == 0){
		$loginAttempts = 0;
	}
	else{
		$loginAttempts = check_input($_POST['loginAttemptsHidden'], $objDBCD14->dbh);
	}
	
	
	$sendSMS = isset($_POST['chkSMS']) ? 1 : 0;
	$phone = check_input($_POST['txtPhone'], $objDBCD14->dbh);
	$planId = check_input($_POST['planId'], $objDBCD14->dbh);
	$fName = check_input($_POST['txtFName'], $objDBCD14->dbh);
	$lName = check_input($_POST['txtLName'], $objDBCD14->dbh);
	$city = check_input($_POST['txtCity'], $objDBCD14->dbh);
	$state = check_input($_POST['txtState'], $objDBCD14->dbh);
	$zip = check_input($_POST['txtZip'], $objDBCD14->dbh);
	$country = check_input($_POST['country'], $objDBCD14->dbh);
	if($_POST['txtPass'] != '')
		$pwd = encryptThe_String(check_input($_POST['txtPass'], $objDBCD14->dbh));
	$uName = check_input($_POST['txtUName'], $objDBCD14->dbh);
	$reason = check_input($_POST['txtReason'], $objDBCD14->dbh);
	$notes = check_input($_POST['txtNotes'], $objDBCD14->dbh);
	$merchant = check_input($_POST['rdMerchant'], $objDBCD14->dbh);
	$webLink = check_input($_POST['webLink'], $objDBCD14->dbh);
	$storeName = check_input($_POST['txtStoreLink'], $objDBCD14->dbh);
	$message = '';	
	$query = "SELECT Count(CustomerId) AS TotalRecs FROM tbl_gf_customers WHERE UserName = '$uName'";
	
	
	// Send Email to user according to ON/OFF Google Auth Value
	if($gAuth != $googleAuthValueBeforeUpdate){
		
		$arr = getEmailDetails($objDBCD14);
		$emailMsg = '';
		$code = base64_encode(date('YmdHis'));
		
		
		// On Google Authenticator and send link to merchant to enable in mobile.
		if($gAuth == 1){
			
			$subject = 'Google Authenticator Enabled Request ';
			$emailMsg .='Google Authenticator is enabled to your account by admin, if you have any concerned please contact with admin.';
			
			$emailMsg .='<div style="background:#ffffff; border-radius:3px; border:1px solid #eaeaea; line-height:18px; margin: 25px 0px; padding:10px 20px">
			<br/>
			<a style="background: #0097da; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/g_authenticator.php?code='.$code.'" target="_blank">Click here</a><br /><br />';
			
			$emailMsg .='<p>Please click above link to set google authenticator.</p><br /> </div>';
		}
		else{
			
			// Off Google Authenticator 
			$subject = 'Google Authenticator Disabled Request ';
			$emailMsg .= 'Google Authenticator is disabled from your account by admin, if you have any concerned please contact with admin.';
			
			$emailMsg .='<div style="background:#ffffff; border-radius:3px; border:1px solid #eaeaea; line-height:18px; margin: 25px 0px; padding:10px 20px">
			<br/>
			<a style="background: #0097da; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/g_authenticator.php?ds=1&code='.$code.'" target="_blank">Click here</a><br /><br />';
			$emailMsg .='<p>Please click above link to disable google authenticator.</p><br /> </div>';
			
		}
		$rowCustomer = $objDBCD14->queryUniqueObject("SELECT UserName, CustomerId FROM tbl_gf_customers WHERE CustomerId = '$id'");
		$custEmail = $rowCustomer->UserName;
		sendGeneralEmail($custEmail, $arr[0], $arr[1], $fName . ' ' . $lName, $subject . $arr[2], '', $emailMsg, $objDBCD14);
		
		if($custEmail == 'order@gsmsalman.com' || $custEmail == 'salman@futuelink.com'){
			sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $fName . ' ' . $lName, $subject . $arr[2], '', $emailMsg, $objDBCD14);
		}	
	}
	
	if($id > 0)
		$query .= " AND CustomerId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if ($row->TotalRecs > 0)
	{
		$message = "Email '<b>$uName</b>' $BE_GNRL_10"; 
	}
	else
	{
		if($gAuthSecret != '')
            $gAuthSecret = encryptThe_String($gAuthSecret, '800g73@uTH', 10);
		
		
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		if($id == 0)
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_customers (StoreConcatLink,IsDisableMerchantStore,FirstName, LastName, UserName, UserPassword, Phone, DisableUser, AddedAt, PricePlanId, Comments, Subscribed, 
					SendSMS, Notes, MerchantAccount,WebLink,TransferCredits,AllowPayFromUrl,AddFunds,LoginAttempts,CanLoginFrmOtherCntry,AllowWithDraw,AllowWithDrawUsd,GoogleAuth,AllowTrading,City,State,Zip,NewSystemEmailSecurity,AllowYubikey,IsSumSubVerified) VALUES ('$storeName','$allowStore','$fName', '$lName', '$uName', '$pwd', '$phone', $disableVal, '$dtTm', '$planId', '$reason', '$subscribe', 
					'$sendSMS', '$notes', '$merchant', '$webLink', '$creditTransfer', '$allowPayFromUrl', '$addFunds', '$loginAttempts', '$restriction', '$withdraw', '$withdrawusd', '$gAuth', '$allowTrading', '$city', '$state', '$zip', '$newSystemSecurity', '$allowYubikey' ,'$sumSubVerifiy')");
			$id = $objDBCD14->lastInsertedId();
			$message =  "$BE_GNRL_11";
		}
		else
		{

			$store_name = $_POST["txtStoreName"];
			$storeBrandName = $_POST["txtStoreBrandingName"];
			
			$start_time = $_POST["txtStoreInfoStart"];
			
			$end_time = $_POST["txtStoreInfoClose"];
			
			$whatsApp = $_POST["txtWhatsApp"];
			$telegram = $_POST["txtTelegram"];
			$storeLoc = $_POST["storeLoc"];

			$objDBCD14->execute("Delete from tbl_gf_country_services_provider where CustId = '$id'");

			$countryProvidersIds	= $_POST['countryProvidersId'];

			if(count($countryProvidersIds)){
				foreach($countryProvidersIds as $singlePrId){
					// Add country services.	
					$objDBCD14->execute("INSERT INTO tbl_gf_country_services_provider (CustId, CtryId) VALUES ('$id', '$singlePrId')");
				}
			}
			
			$qry = '';
			if($pwd != '')
				$qry = ", UserPassword = '$pwd'";
			$objDBCD14->execute("UPDATE tbl_gf_customers SET FirstName = '$fName', LastName = '$lName', Phone = '$phone'".$qry.", UserName = '$uName', DisableUser = '$disableVal', 
				PricePlanId = '$planId', Subscribed = '$subscribe', SendSMS = '$sendSMS', Notes = '$notes', Comments = '$reason', MerchantAccount = '$merchant' , WebLink = '$webLink' , TransferCredits = '$creditTransfer'  , AllowPayFromUrl = '$allowPayFromUrl', AddFunds = '$addFunds', LoginAttempts = '$loginAttempts', CanLoginFrmOtherCntry = '$restriction', AllowWithDraw = '$withdraw' , AllowWithDrawUsd = '$withdrawusd' , GoogleAuth = '$gAuth' , GAuthCode = '$code' , City = '$city' , State = '$state' , Zip = '$zip' ,  AllowTrading = '$allowTrading' ,  NewSystemEmailSecurity = '$newSystemSecurity' ,  AllowYubikey = '$allowYubikey' ,  IsDisableMerchantStore = '$allowStore',  IsSumSubVerified = '$sumSubVerifiy', StoreConcatLink = '$store_name', WhatsApp = '$whatsApp', Telegram = '$telegram', StoreLocation = '$storeLoc', StoreBrandName = '$storeBrandName' WHERE CustomerId = '$id'");
			$message =  "$BE_GNRL_11";
			
			
		}
	}
}
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '$id'");
	
	if (isset($row->UserName) && $row->UserName != '')
	{
		$uName = $row->UserName;
		$firstName = stripslashes($row->FirstName);
		$reason = stripslashes($row->Comments);
		$notes = stripslashes($row->Notes);
		$lastName = stripslashes($row->LastName);
		$phone = $row->Phone;
		$disableUser = $row->DisableUser;
		$planId = $row->PricePlanId;
		$ip = $row->IP;
		$subscribed = $row->Subscribed;
//		$sendSMS = $row->SendSMS;
		$merchant = $row->MerchantAccount;
		$webLink = $row->WebLink;
		$creditTransfer = $row->TransferCredits;
		$addFunds = $row->AddFunds;
		$allowPayFromUrl = $row->AllowPayFromUrl;
		$loginAttempts = $row->LoginAttempts;
		$restriction = $row->CanLoginFrmOtherCntry;
		$countryId = $row->CountryId;
		$city = $row->City;
		$state = $row->State;
		$zip = $row->Zip;
		$withdraw = $row->AllowWithDraw;
		$withdrawusd = $row->AllowWithDrawUsd;
		$allowTrading = $row->AllowTrading;
		$allowYubikey = $row->AllowYubikey;
		$newSystemSecurity = $row->NewSystemEmailSecurity;
		$gAuth = $row->GoogleAuth;
		$allowStore = $row->IsDisableMerchantStore;
		$storeName = $row->StoreConcatLink;
		$storeEmailSent = $row->IsSentStoreLinkEmail;
		$ohHoldPaymentsDate = $row->OhHoldPaymentsDate;
		$sumSubVerifiy = $row->IsSumSubVerified;
	

		if(isset($_POST["chkWithUsdDraw"]) && $ohHoldPaymentsDate == ''){
			// Update date for onhold payments.
			$objDBCD14->execute("UPDATE tbl_gf_customers SET OhHoldPaymentsDate = '".date('Y-m-d')."' WHERE CustomerId = '".$id."'");
		}
		if($storeName != '' && $storeEmailSent == 0 && isset($_POST['txtStoreLink'])){
			if($storeName != $_POST['txtStoreLink']){
				// Send Store Email
				$arr = getEmailDetails($objDBCD14);
				storeLinkEnable($id,$arr,$objDBCD14);
				
				$objDBCD14->execute("UPDATE tbl_gf_customers SET IsSentStoreLinkEmail = '1' WHERE CustomerId = '".$id."'");
			}
		}
		
	}
}
$class = 'alert-danger';
				
if (isset($_POST['countryId']))
{
	if ($_POST['countryId'] != '0' && $_POST['countryId'] != '')
	{
		$iso = $_POST['countryId'];
		
		$objDBCD14->execute("DELETE FROM tbl_gf_user_login_countries WHERE CustId = '".$id."' AND ISO = '$iso'");
		$objDBCD14->execute("INSERT INTO tbl_gf_user_login_countries (CustId, ISO) VALUES ('".$id."', '$iso')"); 
		$message = 'Country has been added into your login countries list!';
	}
	else
		$message = 'Please select a country!';
}
if($idDelete != '0'){
	$objDBCD14->query("DELETE FROM tbl_gf_user_login_countries WHERE CustId = '".$id."' AND ISO = '$idDelete'");
	$message = 'Country has been removed from the list!';

}
$rsCntrs = $objDBCD14->query("SELECT A.ISO, Country FROM tbl_gf_user_login_countries A, tbl_gf_countries B WHERE A.ISO = B.ISO AND CustId = '".$id."' ORDER BY Country");
$count = $objDBCD14->numRows($rsCntrs);

$rsCountriesPr 		= $objDBCD14->query('SELECT * FROM tbl_gf_country_services_provider WHERE CustId = ' . $id);
$countCountriesPr 	= $objDBCD14->numRows($rsCountriesPr);
$arraySelected 		= array();

if($countCountriesPr > 0){
	while($rowCtr = $objDBCD14->fetchNextObject($rsCountriesPr)){
		$arraySelected[] = $rowCtr->CtryId;
	}
}

include 'bckdmenu.php';
?>
<link rel="stylesheet" href="../template1/newTheme/vendor/select2/css/select2.min.css">
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_LBL_851; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? 
					$USER_ID_BTNS = $id;
					if($USER_ID_BTNS > 0)
						include 'userbtns.php';	
					if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>';	
					if($messageErr != '')
                         echo '<div class="alert alert-danger">'.$messageErr.'</div>'; 
					 
					 ?>
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_LBL_851; ?>
                            </div>
                            <div class="actions">
                                <a href="customers.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn-sm default"><span class="fa fa-angle-double-left"></span> Back To List</a>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <form method="post" name="frm" id="frm">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="hidden" id="id" name="id" value="<? echo($id); ?>">				 
                                                <input type="hidden" id="loginAttempts" name="loginAttemptsHidden" value="<? echo($loginAttempts); ?>">				 
                                                <label class="control-label"><? echo $BE_LBL_345; ?></label>
                                                <input type="text" placeholder="Enter Email" maxlength="50" name="txtUName" id="txtUName" value="<? echo($uName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_6; ?></label>
                                                <input type="text" placeholder="Enter Phone" name="txtPhone" id="txtPhone" maxlength="30" value="<? echo($phone);?>" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_2; ?></label>
                                                <input type="password" autocomplete="off" placeholder="Password" name="txtPass" id="txtPass" maxlength="15" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_3; ?></label>
                                                <input type="password" autocomplete="off" placeholder="Confirm Password" name="txtCPass" id="txtCPass" maxlength="15" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_4; ?></label>
                                                <input type="text" placeholder="Enter First Name" name="txtFName" id="txtFName" maxlength="50" value="<? echo($firstName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_5; ?></label>
                                                <input type="text" placeholder="Enter Last Name" maxlength="50" name="txtLName" id="txtLName" value="<? echo($lastName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
									<div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Country</label>
                                                <select name="country" class="form-control" required>
													<option value="">Please Select Country</option>
													<? 
													FillComboId($countryId, 'SELECT CountryId, ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
											    </select>
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">City</label>
                                                <input type="text" name="txtCity" class="form-control" value="<? echo $city;?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
									<div class="row">
                                        <div class="col-md-6">
											<div class="form-group">
                                                <label class="control-label">State</label>
                                                <input type="text" name="txtState" class="form-control" value="<? echo $state;?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Zip</label>
                                                <input type="text" name="txtZip" class="form-control" value="<? echo $zip;?>" />
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                    <!--/row-->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Merchant Account:</label><br />
                                                <div class="col-md-6 radio-list">
                                                    <label class="radio-inline">
                                                    <input type="radio" name="rdMerchant" value="1" <? if($merchant == '1') echo 'checked'; ?> />Yes </label>
                                                    <label class="radio-inline">
                                                    <input type="radio" name="rdMerchant" value="0" <? if($merchant == '0') echo 'checked'; ?> />No </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_18; ?></label>
                                                <select name="planId" id="planId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_272; ?>">
                                                    <option value="-1"><? echo $BE_LBL_272; ?></option>
                                                    <? FillCombo($planId, 'SELECT PricePlanId AS Id, PricePlan AS Value FROM tbl_gf_price_plans WHERE DisablePricePlan = 0 ORDER BY PricePlan', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Allow credits Transfering in Other User Accounts: '; ?>:</label><br />
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkCreditTransfer" id="chkCreditTransfer" <? echo $creditTransfer == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Allow Add Funds: '; ?>:</label><br />
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkAddFunds" id="chkAddFunds" <? echo $addFunds == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
										
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_625; ?>:</label><br />
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkSubscribe" id="chkSubscribe" <? echo $subscribed == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Allow Pay From Url '; ?>:</label><br />
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="allowPayFromUrl" id="allowPayFromUrl" <? echo $allowPayFromUrl == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Allow Country Restriction</label>
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkRestriction" id="chkRestriction" <? echo $restriction == 0 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Allow Withdraw Amount</label>
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkWithDraw" id="chkWithDraw" <? echo $withdraw == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
										
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Allow USD Withdraw Amount</label>
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkWithUsdDraw" id="chkWithUsdDraw" <? echo $withdrawusd == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">IP</label>
                                                <p class="form-control-static"><? echo $ip == '' ? '-' : $ip; ?></p>
                                            </div>
                                        </div>
										
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_GNRL_1; ?></label><br />
                                                <div>
                                                    <input type="checkbox" name="chkDisable" id="chkDisable" <? echo $disableUser == 1 ? 'checked' : '';?> />
                                                </div>
                                            </div>
                                        </div>
										
										<div class="col-md-6" id="dvReason" <? if($disableUser == '0') echo 'style="display:none;"';?>>
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_393; ?></label>
                                                <textarea class="form-control" rows="3" id="txtReason" name="txtReason"><? echo $reason ?></textarea>
                                            </div>
                                        </div>
                                        <!--
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_695; ?>:</label><br />
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkSMS" id="chkSMS" <? //echo $sendSMS == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>-->
                                    </div>
                                    <div class="row">
                                        
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Web Link'; ?></label><br />
                                                <div>
                                                    <input type="text" class="form-control"  name="webLink" id="webLink" value="<? echo $webLink;?>" />
                                                </div>
                                            </div>
                                        </div>
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_362; ?></label>
                                                <textarea class="form-control" rows="3" name="txtNotes"><? echo $notes;  ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        
										 <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo '1st login Email'; ?></label><br />
												<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkNewSystemSecurity" id="chkNewSystemSecurity" <? echo $newSystemSecurity == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
										
										 <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Allow Trading'; ?></label><br />
												<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkTrading" id="chkTrading" <? echo $allowTrading == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
										 <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Allow Yubikey Login'; ?></label><br />
												<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkYubikey" id="chkYubikey" <? echo $allowYubikey == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
										<div class="col-md-6">
                                            <div class="form-group">
												<label class="control-label">Google Authenticator</label>
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkGAuth" id="chkGAuth" <?php echo $gAuth == 1 ? 'checked' : ''; ?> class="toggle"/>
													
                                                </div>
												<br/>
												<a style="margin-top: 10px;" href="<? echo $BASE_URL;?>customer.php?id=<? echo $_GET['id']. '&refresh_token=1'?>" class="btn blue" >Generate New and Send Email to Merchant</a>
												
												<!--
												<div id="imgGAuth" <?php if ($gAuth == '0') echo 'style="display:none;"'; ?>>
													<img src='<?php //echo $qrCodeUrl; ?>'/>
												</div>
                                                <input type="hidden" id="gAuthSecret" name="gAuthSecret" value="<?php //echo $secretKey; ?>"/>
												-->
												
                                            </div>
                                        </div>
										
                                    </div>
									
									<div class="row">
										 <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Enable Store'; ?></label><br />
												<div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkStoreEnable" id="chkStoreEnable" <? echo $allowStore == 0 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
										
										<!-- <div class="col-md-6">
                                            <div class="form-group">
												<span style="color: red;">Note: Example <b>Developer,</b> <? echo getDomainName();?>/web/developer </b></span> <br/>
                                                <label class="control-label">Store Link</label>
                                                <input type="text" autocomplete="off" placeholder="Store Link" name="txtStoreLink" id="txtStoreLink" class="form-control" value="<? echo $storeName; ?>">
												<div class="msg_store" style="width: 100%;"></div>
                                            </div>
                                        </div> -->

										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">SumSub Verifiy</label>
                                                <div class="make-switch switch-small" data-on-label="YES" data-off-label="NO">
                                                    <input type="checkbox" name="chkSumSubVerifiy" id="chkSumSubVerifiy" <? echo $sumSubVerifiy == 1 ? 'checked' : '';?> class="toggle"/>
                                                </div>
                                            </div>
                                        </div>
										
                                      </div>



									  


								<? 
								if($isDisableMerchantStore == 0){ ?>
								
									<div class="form-row" id="kyc">
										<div class="customBgCss" style="margin-top: 30px;">
											<h4 class="card-title"><b> Store Timmings Information </b> </h4>
										</div>
									</div>
									<div class="form-row">
										<div class="form-group col-md-12">
											<span style="color: red;">Note: Store name Example <b>Developer</b> so the link will be  <b><? echo $BASE_URL;?>web/developer </b></span>
											
											<? echo ($storeName ? '' : '<p style="color: #1eaae7;margin-top: 10px;background: #1eaae724; padding: 5px;"><b>Once Store Name is added, It can not be change.</b></p>'); ?>
										</div>
										
										
										<div class="msg_store" style="width: 100%;"></div>
										<div class="form-group col-md-4">
											
											<label>Branding Name <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Branding name is your bussiness name, It will show on website with your services."></i></label>

											<input type="text" class="form-control" id="txtStoreBrandingName" name="txtStoreBrandingName" value="<? echo $storeBrandName; ?>" placeholder="Set your store brand name"/>	
										</div>

										<div class="form-group col-md-4">
											<label>Store Name  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Store name link by which your store link will open."></i> </label>	
											<input type="text" class="form-control" id="txtStoreName" name="txtStoreName" value="<? echo $storeName; ?>" placeholder="Set your store name"/>	
										</div>
										
										<div class="form-group col-md-4">
											<label>Store Open Name  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Store opening time, it will publish on your store link."></i>  </label>		
											<input class="form-control timepicker" name="txtStoreInfoStart" type="text" value="<? echo $start_time; ?>" placeholder="Click here to select opening time" />	
										</div>
										<div class="form-group col-md-4">
											<label>Store Close Name  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Store closing time, it will publish on your store link."></i> </label>	
											<input type="text" class="form-control timepicker" name="txtStoreInfoClose" value="<? echo $end_time; ?>" placeholder="Click here to select closing time" />	
										</div>
										
										<div class="form-group col-md-4">
											<label>WahtsApp  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="WhatsApp Number on which customer can reach you for any query, it will publish on your store link."></i> </label>	
											<input type="text" class="form-control" name="txtWhatsApp" value="<? echo $whatsApp; ?>" placeholder="Enter WhatsApp" />	
										</div>
										
										<div class="form-group col-md-4">
											<label>Telegram  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Telegram Name on which customer can reach you for any query, it will publish on your store link."></i></label>	
											<input type="text" class="form-control" name="txtTelegram" value="<? echo $telegram; ?>" placeholder="Enter Telegram" />	
										</div>

										<div class="col-md-4">
											<div class="">
											<label>Store Logo</label>
												<div class="form-file">

												<!-- 												
													<input type="text" class="form-control" name="txtImage" class="form-file-input form-control">
													<span class="help-block text-danger"> Please add url of your image. It should be png or jpg format. <br/> Sample: <a class="help-block text-danger" href="https://sample-videos.com/img/Sample-png-image-200kb.png" target="_blank"> <strong> https://sample-videos.com/img/Sample-png-image-200kb.png </strong> </a> </span> 
												-->
												<?
													if($existingImage != '')
														echo '<p align="center" valign="middle"><img width="200" src="../'.$UPLOAD_FOLDER.$THEME.'/'.$existingImage.'" /></p>';
													?>

												</div>
											</div>
										</div>
										<div class="col-md-8">
											<div class="">
												<div class="">
													<div class="sc-21989d75-2 kiLVkU FindLocator w-100">
														<label>Store Location </label>
														
														<input type="text" class="form-control" style="color: #B1B1B1;" placeholder="Click here to set location" autocomplete="off" value="<?php echo $location; ?>" name="storeLoc">
															
														</div>
													</div>
											</div>
										</div>
										
										<div class="col-md-12">
											<div class="" id="countries">
											<label>Select Countries you want to provide services</label>
												<select name="countryProvidersId[]" id="countryProvidersId" class="form-control multi-select" required="required" multiple>
													<?
														
														$rsCountries 		= $objDBCD14->query('SELECT CountryId AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country');
														$countCountries 	= $objDBCD14->numRows($rsCountries);

														while($rowCtr = $objDBCD14->fetchNextObject($rsCountries))
														{
															$selected = '';
															if(in_array($rowCtr->Id,$arraySelected)){
																$selected = 'selected';
															}
															echo '<option value="'.$rowCtr->Id.'" '.$selected.'>'.$rowCtr->Value.'</option>';
														}
													?>	                                    
												</select>
											</div>
										</div>


									</div>
								<? } ?>	
								
										
                                </div>

								<div class="form-row col-md-12">
                                <div class="form-actions center" >
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green" id="btnSave" name="btnSave"><? echo $BE_LBL_72; ?></button>
                                    <img style="display:none;" id="statusLoader" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
                                </div>
                                </div>
							</form>
							
							
							
							
							<? if($id > 0){ ?>
								<div class="card" style=" display: inline-block; width: 100%; ">
									<div class="card-body border-bottom">
										<div class="card card-body" style="padding: 20px; margin-top:20px;  margin-bottom : 40px; background: #f1f1f1; ">
											<div class="form-row">
												<div class="col-md-12" style=" margin-top: 19px; ">
										    	<form method="post" class="form-horizontal" action="">
													<div class="form-group">
													<h3><b>Country Restriction</b></h3>
														<label style="margin-top: 12px;">Country:*</label>
														 <select id="countryId" name="countryId" class="form-control select2">
                        	                                <option value="0" selected="selected">Select Country...</option>
                                                            <? FillCombo('', 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
                        		                          </select>
														  
														  <br/>
														  <input type="submit" value="Submit" class="btn green">
													</div>
													</form>	
												</div>
											</div>
											
											
											<?
                                            if($count != 0)
                                            {	
                                            ?>
    										<div class="table-responsive table-hover fs-14" style="margin-top: 30px;">
    					                        <table class="table display mb-4 dataTablesCard " id="example5">
                                                    <th width="80%">Country</th>
                                                    <th width="20%"></th>
                									<?
                                                    if($count != 0)
                                                    {
                                                        $i = 0;
                                                        $i = 0;
                                                        while($row = $objDBCD14->fetchNextObject($rsCntrs))
                                                        {
                                                        ?>
                                                        <tr>
                                                            <td><? echo stripslashes($row->Country);?></td>
                                                            <td><a onclick="return confirm('Are you sure you want to remove this country?')" href="/customer.php?id=<? echo $id; ?>&idCountry=<? echo($row->ISO);?>" data-original-title="Delete this country" data-toggle="tooltip"><img src="../images/delete.png" /></a></td>
                                                        </tr>
                                                    <?
                                                        }
                                                    }
                                                    else
                                                        echo "<tr><td colspan='2'>$CUST_LBL_10</td></tr>";
                                                    ?>
													</tbody>
												</table>
    										</div>
    										<? } ?>
										</div>
										
									</div>
								</div>


							<? } ?>	
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<? include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/customer.js?v=<?=filemtime('include/js/modules/customer.js');?>"></script>
<script>
	
	 $("#chkGAuth").change(function() {
	   if ($(this).attr('checked')) {
		   $(this).checked = false;
		   $('#imgGAuth').fadeIn();
	   }
	   else {
		   $(this).checked = true;
		   $('#imgGAuth').fadeOut();
	   }
   });
   
	//setup before functions
	var typingTimer;                //timer identifier
	var doneTypingInterval = 1000;  //time in ms, 5 second for example
	var $input = $('#txtStoreLink');

	//on keyup, start the countdown
	$input.on('keyup', function () {
	  clearTimeout(typingTimer);
	  typingTimer = setTimeout(doneTyping, doneTypingInterval);
	});

	//on keydown, clear the countdown 
	$input.on('keydown', function () {
	  clearTimeout(typingTimer);
	});

	//user is "finished typing," do something
	function doneTyping () {
		
	  //do something
		$.ajax({
			type: "POST",
			async: false,
			url: '<? echo $BASE_URL.'include/ajax/modules/search_store_name.php'?>',
			data: {text: $input.val() , customerId: <? echo $id; ?> },
			success: function (response) {
				$('.msg_store').html(response);
			}
		});
	}
</script>

<script src="../template1/newTheme/vendor/select2/js/select2.full.min.js"></script>
    <script src="../template1/newTheme/js/plugins-init/select2-init.js"></script>
<? include 'jscomponents.php'; ?>