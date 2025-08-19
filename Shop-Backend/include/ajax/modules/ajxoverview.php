<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if($purpose == 'chPwd')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	if($id != '0')
	{
		$pwd = generatePassword(10, 2);
		$encPwd = encryptThe_String($pwd);
		$objDBCD14->execute("UPDATE tbl_gf_customers SET UserPassword = '$encPwd', DisableUser = 0, LoginAttempts = 0 WHERE CustomerId = '$id'");
		$objDBCD14->execute("DELETE FROM tbl_gf_blocked_ips WHERE CustomerId = '$id'");
		$arr = getEmailDetails($objDBCD14);
		$result = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, UserName FROM tbl_gf_customers WHERE CustomerId = '$id'");
		if (isset($result->UserName) && $result->UserName != '')
		{
			$emailMsg = 'Your '.$arr[2].' account password is <b>'.$pwd.'</b>';
			sendGeneralEmail($result->UserName, $arr[0], $arr[1], stripslashes($result->FirstName).' '.stripslashes($result->LastName), 'Your '.$arr[2].' Password Information', 
			$emailMsg, '', $objDBCD14);
		}
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid User!";
}	
else if($purpose == 'changePwd')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	if($id != '0')
	{
		
		$pwd = isset($_POST['pwd']) ? check_input($_POST['pwd'], $objDBCD14->dbh) : '';
		$encPwd = encryptThe_String($pwd);
		$objDBCD14->execute("UPDATE tbl_gf_customers SET UserPassword = '$encPwd' WHERE CustomerId = '$id'");
		$arr = getEmailDetails($objDBCD14);
		$result = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, UserName FROM tbl_gf_customers WHERE CustomerId = '$id'");
		if (isset($result->UserName) && $result->UserName != '')
		{
			$emailMsg = 'Your '.$arr[2].' account password has been reset.';
			
			$message2 = '
             <table width="100%" cellspacing="0" cellpadding="0" bgcolor="#F4F4F4" style="background: #F4F4F4; padding: 10px 10px">
			  <tbody>
				 <tr>
					<td bgcolor="#F4F4F4" style="background: #F4F4F4">
					   <table width="100%" border="0" cellspacing="0" cellpadding="0">
						  <tbody>
							 <tr>
								<td style="font: 14px Arial,Helvetica,sans-serif; color: #383838">
								   <div >
									  <div style=" padding: 10px 20px; background: #fff; border: 1px solid #eaeaea; border-radius: 3px">
										 <table width="100%" cellspacing="0" cellpadding="0" border="0">
											<tbody>
											   <tr>
												  <td width="120" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
													 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Username:</p>
												  </td>
												  <td valign="top" align="left">
													 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$result->UserName.'</p>
												  </td>
											   </tr>
											   <tr>
												  <td width="120" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
													 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Password:</p>
												  </td>
												  <td valign="top" align="left">
													 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$pwd.'</p>
												  </td>
											   </tr>
											</tbody>
										 </table>
									  </div>
								   </div>
								</td>
							 </tr>
						  </tbody>
					   </table>
					</td>
				 </tr>
			  </tbody>
			</table>';
			sendGeneralEmail($result->UserName, $arr[0], $arr[1], stripslashes($result->FirstName).' '.stripslashes($result->LastName), 'Your '.$arr[2].' Password Information', 
			$emailMsg, $message2, $objDBCD14);
		}
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid User!";
}	
else if($purpose == 'sendEml')
{
	$id = isset($_POST['userId']) ? check_input($_POST['userId'], $objDBCD14->dbh) : '0';
	$ltrId = isset($_POST['ltrId']) ? check_input($_POST['ltrId'], $objDBCD14->dbh) : 0;
	if($id != '0' && $ltrId > 0)
	{
		$row = $objDBCD14->queryUniqueObject("SELECT NewsLtrTitle, NewsLtr FROM tbl_gf_news_letter WHERE NewsLtrId = '$ltrId'");
		if (isset($row->NewsLtrTitle) && $row->NewsLtrTitle != '')
		{
			$newsLtrTitle = stripslashes($row->NewsLtrTitle);
			$newsLtr = decodeHTML(stripslashes($row->NewsLtr));
		}
		$arr = getEmailDetails($objDBCD14);
		$rwUsr = $objDBCD14->queryUniqueObject("SELECT UserName FROM tbl_gf_customers WHERE CustomerId = '$id'");		
		sendGeneralEmail($rwUsr->UserName, $arr[0], $arr[1], 'Customer', $newsLtrTitle, '', $newsLtr, $objDBCD14);
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid User or Newsletter!";
}	
else if($purpose == 'chPin')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	if($id != '0')
	{
		$pin = generatePin(4);
		$encPin = encryptThe_String($pin);
		$objDBCD14->execute("UPDATE tbl_gf_customers SET PinCode = '$encPin' WHERE CustomerId = '$id'");
		$arr = getEmailDetails($objDBCD14);
		$result = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName, UserName FROM tbl_gf_customers WHERE CustomerId = '$id'");
		if (isset($result->UserName) && $result->UserName != '')
		{
			$emailMsg = 'Your '.$arr[2].' account pin code is <b>'.$pin.'</b>';
			sendGeneralEmail($result->UserName, $arr[0], $arr[1], stripslashes($result->FirstName).' '.stripslashes($result->LastName), 'Your '.$arr[2].' Pin Code Information', 
			$emailMsg, '', $objDBCD14);
		}
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid User!";
}	
else if($purpose == 'save')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$autoFllCrdts = isset($_POST['autoFllCrdts']) ? check_input($_POST['autoFllCrdts'], $objDBCD14->dbh) : 0;
	$allowCrdsTrnsfr = isset($_POST['allowCrdsTrnsfr']) ? check_input($_POST['allowCrdsTrnsfr'], $objDBCD14->dbh) : 0;
	$allowFunds = isset($_POST['addfunds']) ? check_input($_POST['addfunds'], $objDBCD14->dbh) : 0;
	$allowWithDraw = isset($_POST['allowWithDraw']) ? check_input($_POST['allowWithDraw'], $objDBCD14->dbh) : 0;
	$allowWithDrawUsd = isset($_POST['allowWithDrawUsd']) ? check_input($_POST['allowWithDrawUsd'], $objDBCD14->dbh) : 0;
	$allowTrading = isset($_POST['allowTrading']) ? check_input($_POST['allowTrading'], $objDBCD14->dbh) : 0;
	$allowCountryRest = isset($_POST['allowCountryRest']) ? check_input($_POST['allowCountryRest'], $objDBCD14->dbh) : 0;
	$allowPayURL = isset($_POST['allowPayURL']) ? check_input($_POST['allowPayURL'], $objDBCD14->dbh) : 0;
	$rmvAllSrvcs = isset($_POST['rmvAllSrvcs']) ? check_input($_POST['rmvAllSrvcs'], $objDBCD14->dbh) : 0;
	$allowAPI = isset($_POST['allowAPI']) ? check_input($_POST['allowAPI'], $objDBCD14->dbh) : 0;
	$disableUser = isset($_POST['disableUser']) ? check_input($_POST['disableUser'], $objDBCD14->dbh) : 0;
	$allowBackend = isset($_POST['allowBackend']) ? check_input($_POST['allowBackend'], $objDBCD14->dbh) : 0;
	$planId = isset($_POST['planId']) ? check_input($_POST['planId'], $objDBCD14->dbh) : 0;
	$reason = isset($_POST['reason']) ? check_input($_POST['reason'], $objDBCD14->dbh) : '';
	$reasonCreditTransfer = isset($_POST['reasonCreditTransfer']) ? check_input($_POST['reasonCreditTransfer'], $objDBCD14->dbh) : '';
	$reasonAddFunds = isset($_POST['reasonAddFunds']) ? check_input($_POST['reasonAddFunds'], $objDBCD14->dbh) : '';
	$reasonPayURL = isset($_POST['reasonPayURL']) ? check_input($_POST['reasonPayURL'], $objDBCD14->dbh) : '';
	$buyCr = isset($_POST['buyCr']) ? check_input($_POST['buyCr'], $objDBCD14->dbh) : 0;
	$merchant = isset($_POST['merchant']) ? check_input($_POST['merchant'], $objDBCD14->dbh) : 0;
	$newSystemSecurity = isset($_POST['newSystemSecurity']) ? check_input($_POST['newSystemSecurity'], $objDBCD14->dbh) : 0;
	$manualFiles = isset($_POST['manualFiles']) ? check_input($_POST['manualFiles'], $objDBCD14->dbh) : 0;
	$roleId = isset($_POST['adminGroupId']) ? check_input($_POST['adminGroupId'], $objDBCD14->dbh) : 0;
	$isDisable = isset($_POST['isDisable']) ? check_input($_POST['isDisable'], $objDBCD14->dbh) : 0;
	$allowServToHome = isset($_POST['allowPublishServToHome']) ? check_input($_POST['allowPublishServToHome'], $objDBCD14->dbh) : 0;
	$allowOtp = isset($_POST['allowOtp']) ? check_input($_POST['allowOtp'], $objDBCD14->dbh) : 0;
	
	if($id != '0')
	{			
		$objDBCD14->execute("UPDATE tbl_gf_customers SET TransferCredits = '$allowCrdsTrnsfr', 
		DisableUser = '$disableUser',Comments = '$reason',CommentsCreditTransfer = '$reasonCreditTransfer',CommentsAddFunds = '$reasonAddFunds',CommentsPayURL = '$reasonPayURL',  AddFunds = '$allowFunds', AllowPayFromUrl = '$allowPayURL', CanLoginFrmOtherCntry = '$allowCountryRest', AllowTrading = '$allowTrading', AllowWithDraw = '$allowWithDraw', AllowWithDrawUsd = '$allowWithDrawUsd', MerchantAccount = '$merchant', NewSystemEmailSecurity = '$newSystemSecurity', IsManualFiles = '$manualFiles', AllowBackend = '$allowBackend', BackendRoldId = '$roleId', IsDisableMerchantStore = '$isDisable', AllowPublishServToHome = '$allowServToHome', IsOtpVerified = '$allowOtp' WHERE CustomerId = '$id'");
		
		if($allowServToHome == 0){
			// Disable Services from home.
			
			$objDBCD14->execute("UPDATE tbl_gf_store_services SET IsShowMAinSiteHome = '0' , DisableFromHomeAfterDays = 0 WHERE DisableFromHomeAfterDays = 10000 AND CustId = '$id'");
		}
		$rowUser = $objDBCD14->queryUniqueObject("SELECT UserName,FirstName,LastName,Phone,OhHoldPaymentsDate FROM tbl_gf_customers WHERE CustomerId = '$id'");
		
		if(isset($_POST["allowWithDrawUsd"]) && $rowUser->OhHoldPaymentsDate == ''){
			// Update date for onhold payments.
			$objDBCD14->execute("UPDATE tbl_gf_customers SET OhHoldPaymentsDate = '".date('Y-m-d')."' WHERE CustomerId = '".$id."'");
		}

		$phone = $rowUser->Phone;
		$email = $rowUser->UserName;
		$fName = $rowUser->FirstName;
		$lName = $rowUser->LastName;
		$pwd = bFEncrypt(123456, $objDBCD14->dbh);
			
		if($allowBackend == 1 && $roleId != ''){
			// check if not exist then insert new record
			
			$rowAdminUser = $objDBCD14->queryUniqueObject("SELECT AdminId FROM tbl_gf_admin WHERE AdminUserName = '$email'");
			if(!isset($rowAdminUser->AdminId)){
				$objDBCD14->execute("INSERT INTO tbl_gf_admin (FirstName, LastName, AdminUserName, AdminUserPassword, RoleId, Phone, DisableAdmin) VALUES 
				('$fName', '$lName', '$email', '$pwd', '$roleId', '$phone', '0')");
			}
		}
		else if($allowBackend == 0){
			$objDBCD14->execute("UPDATE tbl_gf_admin SET DisableAdmin = '1' WHERE AdminUserName	 = '$email'");
		}	
			
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid User!";
}	
else if($purpose == 'sendCEml')
{
	$subject = isset($_POST['subject']) ? check_input($_POST['subject'], $objDBCD14->dbh) : '';
	$msg = isset($_POST['msg']) ? check_input($_POST['msg'], $objDBCD14->dbh) : '';
	$id = isset($_POST['userId']) ? check_input($_POST['userId'], $objDBCD14->dbh) : '0';
	if($subject != '' && $msg != '' && $id > 0)
	{
		$arr = getEmailDetails($objDBCD14);
		$rwUsr = $objDBCD14->queryUniqueObject("SELECT FirstName, UserName FROM tbl_gf_customers WHERE CustomerId = '$id'");
		sendGeneralEmail($rwUsr->UserName, $arr[0], $arr[1], $rwUsr->FirstName, $subject, $msg, '', $objDBCD14, '', $subject);
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid Data!";
}	
else if($purpose == 'sendEml_rtl')
{
	$email = isset($_POST['email']) ? check_input($_POST['email'], $objDBCD14->dbh) : '';
	$ltrId = isset($_POST['ltrId']) ? check_input($_POST['ltrId'], $objDBCD14->dbh) : 0;
	if($email != '' && $ltrId > 0)
	{
		$row = $objDBCD14->queryUniqueObject("SELECT NewsLtrTitle, NewsLtr FROM tbl_gf_news_letter WHERE NewsLtrId = '$ltrId'");
		if (isset($row->NewsLtrTitle) && $row->NewsLtrTitle != '')
		{
			$newsLtrTitle = stripslashes($row->NewsLtrTitle);
			$newsLtr = decodeHTML(stripslashes($row->NewsLtr));
		}
		$arr = getEmailDetails($objDBCD14);
		sendGeneralEmail($email, $arr[0], $arr[1], 'Customer', $newsLtrTitle, '', $newsLtr, $objDBCD14);
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid User or Newsletter!";
}	
else if($purpose == 'sendCEml_rtl')
{
	$subject = isset($_POST['subject']) ? check_input($_POST['subject'], $objDBCD14->dbh) : '';
	$msg = isset($_POST['msg']) ? check_input($_POST['msg'], $objDBCD14->dbh) : '';
	$email = isset($_POST['email']) ? check_input($_POST['email'], $objDBCD14->dbh) : '';
	if($subject != '' && $msg != '' && $email != '')
	{
		$arr = getEmailDetails($objDBCD14);
		sendGeneralEmail($email, $arr[0], $arr[1], 'Customer', $subject, $msg, '', $objDBCD14, '', $subject);
		$msg =  $BE_GNRL_11;
	}
	else
		$msg =  "Invalid Data!".$email;
}	
$objDBCD14->close();
echo $msg;
?>