<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
error_reporting(0);
$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';
$message = '';
$CUST_LBL_228 = '';
$errorMsg = $restriction = '';

$user_Id = '';
$user_Id = isset($_REQUEST['tkn1']) ? check_input($_REQUEST['tkn1'], $objDBCD14->dbh) : 0;
$user_Id = urlsafe_b64decode($user_Id);
if($user_Id == $_SESSION['GSM_FUS_ECustomerId']){
	$objDBCD14->execute("UPDATE tbl_gf_customers SET AllowProfileChanges = '1' WHERE CustomerId = '".$user_Id."'");
	$message = 'You are now allow to change Profile.';
}


$rsCountries 		= $objDBCD14->query('SELECT CountryId AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country');
$countCountries 	= $objDBCD14->numRows($rsCountries);



$letMeUpdate = true;
if($_SESSION['GSM_FUS_ECustomerId'] > 0)
{
	$rowCustomer = $objDBCD14->queryUniqueObject("SELECT MerchantAccount,StoreConcatLink,IsDisableMerchantStore,IsSentStoreLinkEmail,CustomerId, StoreLocation, UserName, FirstName, AllowProfileChanges, WebLink,StoreBrandName FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	if (isset($rowCustomer->UserName) && $rowCustomer->UserName != ''){
		/* if (isset($rowCustomer->AllowProfileChanges) && $rowCustomer->AllowProfileChanges == 1){
			$letMeUpdate = true;
		} */
	}
	
	$email = $rowCustomer->UserName;
	$webLink = $rowCustomer->WebLink;
	$isMerchant = $rowCustomer->MerchantAccount;
	$storeName = $rowCustomer->StoreConcatLink;
	$storeBrandName = $rowCustomer->StoreBrandName;
	$isDisableMerchantStore = $rowCustomer->IsDisableMerchantStore;
	$isSentStoreLinkEmail = $rowCustomer->IsSentStoreLinkEmail;
	$location = $rowCustomer->StoreLocation;
}

if(isset($_POST['txtFName']) && $_SESSION['gsmfsnShop_CSRFToken'] == $csrfTkn)
{
	
	$firstName = isset($_POST["txtFName"]) ? $purifier->purify(check_input($_POST["txtFName"], $objDBCD14->dbh)) : '';
	$lastName = isset($_POST["txtLName"]) ? $purifier->purify(check_input($_POST["txtLName"], $objDBCD14->dbh)) : '';
	$phone = isset($_POST["txtPhone"]) ? $purifier->purify(check_input($_POST["txtPhone"], $objDBCD14->dbh)) : '';
	$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
	
	$countryId = isset($_POST["countryId"]) ? $purifier->purify(check_input($_POST["countryId"], $objDBCD14->dbh)) : '0';
	$address = isset($_POST["txtAddress"]) ? $purifier->purify(check_input($_POST["txtAddress"], $objDBCD14->dbh)) : '';
	$state = isset($_POST["txtState"]) ? $purifier->purify(check_input($_POST["txtState"], $objDBCD14->dbh)) : '';
	$city = isset($_POST["txtCity"]) ? $purifier->purify(check_input($_POST["txtCity"], $objDBCD14->dbh)) : '';
	$zip = isset($_POST["txtZip"]) ? $purifier->purify(check_input($_POST["txtZip"], $objDBCD14->dbh)) : '';
	
	$store_name = isset($_POST["txtStoreName"]) ? $purifier->purify(check_input($_POST["txtStoreName"], $objDBCD14->dbh)) : '';
	$storeBrandName = isset($_POST["txtStoreBrandingName"]) ? $purifier->purify(check_input($_POST["txtStoreBrandingName"], $objDBCD14->dbh)) : '';
	
	$start_time = isset($_POST["txtStoreInfoStart"]) ? $purifier->purify(check_input($_POST["txtStoreInfoStart"], $objDBCD14->dbh)) : '';
	
	$end_time = isset($_POST["txtStoreInfoClose"]) ? $purifier->purify(check_input($_POST["txtStoreInfoClose"], $objDBCD14->dbh)) : '';
	
	$whatsApp = isset($_POST["txtWhatsApp"]) ? $purifier->purify(check_input($_POST["txtWhatsApp"], $objDBCD14->dbh)) : '';
	$telegram = isset($_POST["txtTelegram"]) ? $purifier->purify(check_input($_POST["txtTelegram"], $objDBCD14->dbh)) : '';
	$storeLoc = isset($_POST["storeLoc"]) ? $purifier->purify(check_input($_POST["storeLoc"], $objDBCD14->dbh)) : '';

	$tronAddress = isset($_POST["txtTronAddress"]) ? $purifier->purify(check_input($_POST["txtTronAddress"], $objDBCD14->dbh)) : '';
	$tronpKey = isset($_POST["txtTronKey"]) ? $purifier->purify(check_input($_POST["txtTronKey"], $objDBCD14->dbh)) : '';
	
	$ipFrom = isset($_POST["ipFrom"]) ? $purifier->purify(check_input($_POST["ipFrom"], $objDBCD14->dbh)) : '';
	$ipTo = isset($_POST["ipTo"]) ? $purifier->purify(check_input($_POST["ipTo"], $objDBCD14->dbh)) : '';
	$subscribe = isset($_POST["chkSubscribe"]) ? '1' : '0';
	$restriction = isset($_POST["chkRestriction"]) ? '0' : '1';
	
	include($BACKEND_FOLDER."include/php/validation.class.php");
	$objForm = new validation();
	$errorMsg .= $objForm->name_validation($firstName, $CDVAR24);
	$errorMsg .= $objForm->name_validation($lastName, $CDVAR9);
	
	
	$proofIdentType = isset($_POST["proofIdentType"]) ? $purifier->purify(check_input($_POST["proofIdentType"], $objDBCD14->dbh)) : '';
	$proofAddType = isset($_POST["proofAddType"]) ? $purifier->purify(check_input($_POST["proofAddType"], $objDBCD14->dbh)) : '';
		
	$target_dir = "pdfs/";
	$fileIdent = '';
	$fileAdd = '';
	$messageFiles = '';
	
	$isSendEmail = false;
	if(isset($_FILES["proofIdentFile"]["name"]) && $_FILES["proofIdentFile"]["name"] != '') {
		$fileIdent = $_FILES["proofIdentFile"]["name"];
		$target_file_ident = $target_dir . basename($_FILES["proofIdentFile"]["name"]);
		$identFileType = strtolower(pathinfo($target_file_ident,PATHINFO_EXTENSION));
		// Allow certain file formats
		if($identFileType != "pdf") {
		  $errorMsg .= "Proof of identity (Only Pdf files are allowed!) <br>";
		}
		else{
			$isSendEmail = true;
			move_uploaded_file($_FILES["proofIdentFile"]["tmp_name"], $target_file_ident);
		}
		
		$messageFiles = 'Your documents will be reviewed by admin';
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
			$isSendEmail = true;
			move_uploaded_file($_FILES["proofAddFile"]["tmp_name"], $target_file_addr);
		}
		
		$messageFiles = 'Your documents will be reviewed by admin';
	}

	

	$destinationFolder = 'uplds1/storelogos/';
			
	$imageUrl = $_POST['txtImage'];
	// Validate URL
	if (filter_var($imageUrl, FILTER_VALIDATE_URL) && $_POST['txtImage'] != '') {
			// Get the file extension from the URL
			$fileExtension = strtolower(pathinfo($imageUrl, PATHINFO_EXTENSION));

			// Validate file extension
			if (!in_array($fileExtension, ['png', 'jpg', 'jpeg'])) {
				$errorMsg.= 'Invalid file extension. Only PNG, JPG, and JPEG files are allowed.';
			}else{

			// Retrieve the image from the URL
			$imageData = file_get_contents($imageUrl);
			

			$bannerId = date('Ymdhis');
			// Generate a unique file name
			$fileName = $fileNameUnlinkImg = $bannerId . '.' . $fileExtension;
			
			// Save the image to the destination folder
			file_put_contents($destinationFolder . $fileName, $imageData);
			
			$file =	'storelogos/'.'compressed_' . $fileName;
			$fileName = compressImage($destinationFolder . $fileName, $destinationFolder . 'compressed_' . $fileName, 200, 200);
			$filenameUnlink = 'uplds1/storelogos/' . $fileNameUnlinkImg; // Replace with the path to your image file

			if (file_exists($filenameUnlink)) {
				unlink($filenameUnlink);
			}	
		}
	}

	
	if($code == ''){
		$errorMsg .= 'Please select country from phone field.  <br>';
	}
	
	if($isMerchant == 1 && $isDisableMerchantStore == 0 && $store_name != ''){
		
		// check if store name exist.
		$rowStoreCheck = $objDBCD14->queryUniqueObject("SELECT CustomerId FROM tbl_gf_customers WHERE CustomerId != '".$_SESSION['GSM_FUS_ECustomerId']."' AND StoreConcatLink = '".$store_name."'");
		if(isset($rowStoreCheck->CustomerId) && $rowStoreCheck->CustomerId != ''){
			$errorMsg .= $store_name . ' store name is already used, Please use anyother name.  <br>';
		}
		else{
			if($isSentStoreLinkEmail == 0){
				// Send Store Email
				$arr = getEmailDetails($objDBCD14);
				storeLinkEnable($_SESSION['GSM_FUS_ECustomerId'],$arr,$objDBCD14);
				
				$objDBCD14->execute("UPDATE tbl_gf_customers SET IsSentStoreLinkEmail = '1' WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
				
			}
		}
	}
	
	
	if(trim($errorMsg) == '')
	{
		$phone = '+'.$code.$phone;
		
		if($letMeUpdate == true){

			$objDBCD14->execute("UPDATE tbl_gf_customers SET CountryId = '$countryId', Address = '$address', State = '$state', City = '$city', Zip = '$zip', StoreInfoStartTime = '$start_time', StoreInfoEndTime = '$end_time', Subscribed = '$subscribe', CanLoginFrmOtherCntry = '$restriction', ProofIdentType = '$proofIdentType', ProofAddType = '$proofAddType', ProofIdentFile = '$fileIdent', ProofAddFile = '$fileAdd', Phone = '$phone' , StoreConcatLink = '$store_name', WhatsApp = '$whatsApp', Telegram = '$telegram', StoreLocation = '$storeLoc', StoreBrandName = '$storeBrandName', CustomerTronAddress = '$tronAddress', CustomerTronPKey = '$tronpKey' WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");


			// Delete First
			$customerId = $_SESSION['GSM_FUS_ECustomerId'];
			$objDBCD14->execute("Delete from tbl_gf_country_services_provider where CustId = '$customerId'");

			$countryProvidersIds	= $_POST['countryProvidersId'];

			if(count($countryProvidersIds)){
				foreach($countryProvidersIds as $singlePrId){
					// Add country services.	
					$objDBCD14->execute("INSERT INTO tbl_gf_country_services_provider (CustId, CtryId) VALUES ('$customerId', '$singlePrId')");
				}
			}
			

			if($file){
				
				$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreLogo = '$file' WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
			}

			$_SESSION['EFName'] = stripslashes($firstName);
			$_SESSION['ELName'] = stripslashes($lastName);
			$message =  'Your profile has been updated successfully! ' . $messageFiles;
			
			$messageBot = 'Your profile has been updated successfully! ';
			sendBotMessage($_SESSION['GSM_FUS_ECustomerId'],$messageBot,$objDBCD14);
		
			if($isSendEmail){
				
				$objDBCD14->execute("UPDATE tbl_gf_customers SET IsManualFiles = '0' WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
				
				$ip = $_SERVER['REMOTE_ADDR'];
				updateAccountFileEmail($email, $firstName.' '.$lastName, $ip, $_SESSION['GSM_FUS_ECustomerId'], $objDBCD14,$fileIdent,$fileAdd,$proofIdentType,$proofAddType,$phone,$webLink);
			}
		}
		else{
			
			$arr = getEmailDetails($objDBCD14);
			$IP = $_SERVER['REMOTE_ADDR'];
			$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> A recent attempt to change the Profile. </p> <br />
			
			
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
			
			<a style="background: #e03434; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/shop/account?tkn1='.urlsafe_b64encode($rowCustomer->CustomerId).'" target="_blank">Click here</a><br /><br />
			
			<p>Please click above link to allow the modification of Profile.</p><br />
			
			</div>
			<br />';
			sendGeneralEmail($rowCustomer->UserName, $arr[0], $arr[1], $rowCustomer->FirstName, 'Profile Modifications '.$arr[2], '', $emailMsg, $objDBCD14);
			
			$message = 'Please confirm through email to proceed with profile updates.';
			
			$messageBot = $message;
			sendBotMessage($rowCustomer->CustomerId,$messageBot,$objDBCD14);
		
		}
	}
}

if($_SESSION['GSM_FUS_ECustomerId'] > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

	if (isset($row->UserName) && $row->UserName != '')
	{
		$email = $row->UserName;
		$userName = stripslashes($row->UserName);
		$firstName = stripslashes($row->FirstName);
		$lastName = stripslashes($row->LastName);
		$phone = stripslashes($row->Phone);
		$countryId = $row->CountryId;
		$address = stripslashes($row->Address);
		$state = stripslashes($row->State);
		$city = stripslashes($row->City);
		$zip = stripslashes($row->Zip);
		$start_time = stripslashes($row->StoreInfoStartTime);
		$end_time = stripslashes($row->StoreInfoEndTime);
		$whatsApp = stripslashes($row->WhatsApp);
		$telegram = stripslashes($row->Telegram);
		$proofIdentType = $row->ProofIdentType;
		$proofAddType = $row->ProofAddType;
		$subscribe = $row->Subscribed;
		$ipFrom = ($row->IpFrom != 0 ? $row->IpFrom : '');
		$ipTo = ($row->IpTo != 0 ? $row->IpTo : '');
		$existingImage	= $row->StoreLogo;
		$tronAddress	= $row->CustomerTronAddress;
		$tronpKey	= $row->CustomerTronPKey;
	}
}

$rsTelegramChk = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_telegram_auth WHERE UserId = '".$_SESSION['GSM_FUS_ECustomerId']."' ");


$rsCountriesPr 		= $objDBCD14->query('SELECT * FROM tbl_gf_country_services_provider WHERE CustId = ' . $_SESSION['GSM_FUS_ECustomerId']);
$countCountriesPr 	= $objDBCD14->numRows($rsCountriesPr);
$arraySelected 		= array();

if($countCountriesPr > 0){
	while($rowCtr = $objDBCD14->fetchNextObject($rsCountriesPr)){
		$arraySelected[] = $rowCtr->CtryId;
	}
}

include "template$THEME/shop-account.php";
include 'footer.php';
?>