<?php

require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
include($BACKEND_FOLDER."include/php/crypt.php");
error_reporting(0);

//sendWhatsAppMsg('+923337276342','Hello Msg from Ahmed');

if($_SESSION['GSM_FUS_ECustomerId']) // SAME CURRENCIES
{
	$customerId = $_SESSION['GSM_FUS_ECustomerId'];
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

	$ARR_KEYS = getDataEncKeys($objDBCD14);
	$userCrypt = new crypt;
	$userCrypt->crypt_key($row->CustomerId);
	if($row->Balance != '')
		$userCredits = $row->Balance;
	$convertedCredits = roundMe($credits);
	$decUserCredits = decryptFormData($userCredits, $ARR_KEYS[0], $ARR_KEYS[1]);
}	
$class="alert-danger";

$cat = isset($_REQUEST['catType']) ? check_input($_REQUEST['catType'], $objDBCD14->dbh) : 0;
$typeId = isset($_REQUEST['typeId']) ? check_input($_REQUEST['typeId'], $objDBCD14->dbh) : 0;
$txtDesc = isset($_REQUEST['txtDesc']) ? check_input($_REQUEST['txtDesc'], $objDBCD14->dbh) : 0;
$sendType = isset($_REQUEST['sendType']) ? check_input($_REQUEST['sendType'], $objDBCD14->dbh) : 0;
$scheduleDate = isset($_REQUEST['scheduleDate']) ? check_input($_REQUEST['scheduleDate'], $objDBCD14->dbh) : '';
$scheduleTime = isset($_REQUEST['scheduleTime']) ? check_input($_REQUEST['scheduleTime'], $objDBCD14->dbh) : '';
$mobType = isset($_REQUEST['mobType']) ? check_input($_REQUEST['mobType'], $objDBCD14->dbh) : '';
$numbers = isset($_REQUEST['txtEmails']) ? check_input($_REQUEST['txtEmails'], $objDBCD14->dbh) : '';

$message = $messageError = '';

if($sendType == 1){
	$scheduleDate = '';
}
else{
	$scheduleDate = $scheduleDate . ' ' . $scheduleTime;
}

$rowSetting = $objDBCD14->queryUniqueObject('SELECT MerchantWhatsAppSale,MerchantTelegramSale FROM tbl_gf_email_settings WHERE Id = 1');

$wtsAppPriceSale 	= $rowSetting->MerchantWhatsAppSale;
$telegramPriceSale 	= $rowSetting->MerchantTelegramSale;

if (isset($_POST['txtEmails']))
{	
	$groupIds[] = 4;
	
	if($groupIds){
		
		$groupIdsDb = implode(',',$groupIds);
		
		if($scheduleDate == '' || $scheduleDate == '1970-01-01'){
			//$scheduleDate = date('Y-m-d h:i');
		}
		
		if($scheduleDate != ''){
			$scheduleDate = date('Y-m-d H:i',strtotime($scheduleDate));
		}
		
		$numbersExploded = explode(',',$numbers);
		
		$totalCosting = 0;
		$totalNumbers = count($numbersExploded);
		
		// Check total costing based on type and numbers.
		if($mobType == 1){
			$totalCosting = $totalNumbers * $wtsAppPriceSale;
		}
		else if($mobType == 2){
			$totalCosting = $totalNumbers * $telegramPriceSale;
		}
		else if($mobType == 3){
			$totalCosting += $totalNumbers * $wtsAppPriceSale;
			$totalCosting += $totalNumbers * $telegramPriceSale;
		}	
		
		if($totalCosting <= $decUserCredits){
			$uniqueNo = generatePin(8);
			
			$creditsNow = $decUserCredits - $totalCosting;
			$comments = 'Message services.';
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			
			$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET ByAdmin = 0, CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."', Credits = '-$totalCosting', Fee = '0',Description = '$txtDesc', HistoryDtTm = '$currDtTm', CreditsLeft = '$creditsNow', Comments = '$comments', UniqueCode = '$uniqueCode'");
			
			$objDBCD14->execute("INSERT INTO tbl_gf_schedule_messages (GroupIds, Description, ScheduleDate,Type,TotalRecords,UniqueId,Category,Numbers,MobType,CustomerId) VALUES ('4', '$txtDesc', '$scheduleDate','$typeId','$totalRecords','$uniqueNo','$cat','$numbers','$mobType','$customerId')");
			
			$newBalance = encryptFormData($creditsNow, $ARR_KEYS[0], $ARR_KEYS[1]);
			$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$newBalance' WHERE CustomerId = '$customerId'");
							
							
			if($scheduleDate){
				$message = 'Message has been schedule successfully on date ' . date('M d Y h:i',strtotime($scheduleDate));
			}
			else{
				$message = 'Message has been sent.';
			}
		}
		else{
			$messageError = 'You do not have enough balance.';
		}
			
	}
	else{
		$messageError = 'Please fill the fields.';
	}
}



include "template$THEME/reminders.php";

include 'clientfooter.php';
?>