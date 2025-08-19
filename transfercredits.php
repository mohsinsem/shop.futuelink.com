<?php

require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
include($BACKEND_FOLDER."include/php/crypt.php");
error_reporting(0);

//sendWhatsAppMsg('+923337276342','Hello Msg from Ahmed');

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

$MY_CURRENCY_ID = '';

$checkTransferCredits = $row->TransferCredits; 

$verified = 0;
//Check if files submited
if($row->ProofIdentFile == '' || $row->ProofAddFile == ''){
	// check if admin Manually allow
	if($row->IsManualFiles == 1){
		$verified = 1;
	}
}
else if($row->ProofIdentFile != '' || $row->ProofAddFile != ''){
	$verified = 2;
	// check if admin Manually allow
	if($row->IsManualFiles == 1){
		$verified = 1;
	}
}
$myCredits = 0; 
if ($row) {
	
	//$row->CurrencyId;
	
	$MY_CURRENCY_ID = 1;
	$ARR_KEYS = getDataEncKeys($objDBCD14);
	$myCredits = roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1]));	
	//$myCredits = $row->Balance;
}
$class="alert-danger";

$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';
$message = $errorMsg = $uName = $email = $credits = $comments = '';
$uName = isset($_POST["txtUName"]) ? check_input($_POST["txtUName"], $objDBCD14->dbh) : '';
$email = isset($_POST["txtEmail"]) ? check_input($_POST["txtEmail"], $objDBCD14->dbh) : '';
$comments = isset($_POST['txtComments']) ? check_input($_POST['txtComments'], $objDBCD14->dbh) : '';
$withFee = isset($_POST['withFee']) ? check_input($_POST['withFee'], $objDBCD14->dbh) : '';

$rowFee = $objDBCD14->queryUniqueObject('SELECT CreditsTransferFee FROM tbl_gf_email_settings WHERE Id = 1');
$crdtsTrnsfrFee = $rowFee->CreditsTransferFee == '' ? 0 : $rowFee->CreditsTransferFee;

$rowSettings = $objDBCD14->queryUniqueObject('SELECT MobTransferFunds,WaTransferFunds FROM tbl_gf_email_settings WHERE Id = 1');

if(isset($_POST['txtCredits']) && $_SESSION['gsmfsnShop_CSRFToken'] == $csrfTkn)
{
	$credits = isset($_POST['txtCredits']) ? check_input($_POST['txtCredits'], $objDBCD14->dbh) : 0;
	$creditsOriginal = $credits;
	
	if(!is_numeric($credits))
	{
		$message = 'Invalid value of Money!';
	}
	else if(is_numeric($credits) && $credits > 0)
	{
		$percentageSender = 0;	
		$percentageSender = 0;	
		
		$percentageReciever = 0;	
		$amountToBeDedReciever = 0;
		
		if($withFee == 1){
			//$percentageReciever = $credits * ($crdtsTrnsfrFee/100);
			$percentageSender = 0;
			$amountToBeDedSender = roundMe($credits + $percentageSender);
			
			$percentageReciever = $credits * ($crdtsTrnsfrFee/100);
			$amountToBeDedReciever = $credits - $percentageReciever;
			
		}
		 
		else{
			$percentageSender = $credits * ($crdtsTrnsfrFee/100);
			$amountToBeDedSender = roundMe($credits + $percentageSender);
			
			$percentageReciever = 0;
			$amountToBeDedReciever = $credits;
			
		}
		
		if($amountToBeDedSender >= $myCredits)
		{
			$message = 'Amount can not be greater than your available money!';	
		}
		else
		{
			
			$userCredits = 0;
			$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE UserName = '$uName'");
			
			$uNameLoggedIn = $_SESSION['EUserName'];
			$rowLoggedInUser = $objDBCD14->queryUniqueObject("SELECT Phone FROM tbl_gf_customers WHERE UserName = '$uNameLoggedIn'");
			
			
			if (isset($row->CustomerId) && $row->CustomerId > 0)
			{
				// Ignore this currency check
				if($_SESSION['GSM_FUS_ECustomerId'] != $row->CustomerId) // SAME CURRENCIES
				{
					$userCrypt = new crypt;
					$userCrypt->crypt_key($row->CustomerId);
					if($row->Balance != '')
						$userCredits = $row->Balance;
					$convertedCredits = roundMe($credits);
					$decUserCredits = decryptFormData($userCredits, $ARR_KEYS[0], $ARR_KEYS[1]);
					//$decUserCredits += $convertedCredits;
					$uniqueCode = date('HisYmd');
					if(is_numeric($decUserCredits))
					{
						
						$currDtTm = setDtTmWRTYourCountry($objDBCD14);
						
						//================================== Deducting Sender ====================================//
						$creditsNow = $myCredits - $amountToBeDedSender;
						
						$desc = 'Money out to '.$row->UserName;
						$encCreditsNow = encryptFormData($creditsNow, $ARR_KEYS[0], $ARR_KEYS[1]);
						
						$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$encCreditsNow' WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
						$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET ByAdmin = 0, CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."', Credits = '-$credits', Fee = '$percentageSender',
						Description = '$desc', HistoryDtTm = '$currDtTm', CreditsLeft = '$creditsNow', Comments = '$comments', WithFee = '$withFee', IsSender = 1, IsTransfer = 1, UniqueCode = '$uniqueCode'"); 
						
						// This is for Notification
						$tcktNo = rand_integers(8);
						$ip = $_SERVER['REMOTE_ADDR'];
						$dtTm = setDtTmWRTYourCountry($objDBCD14);
						$msg = convertNextLineToBRTag($desc);
						
						$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
							 VALUES ('$tcktNo', '".$_SESSION['GSM_FUS_ECustomerId']."', '', '', '', 'Money Out', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");	
							 
						if($_SESSION['EUserName'] != '')
						{
							$messageBot = '$'.$credits . ' money out to '.$row->UserName;
							sendBotMessage($_SESSION['GSM_FUS_ECustomerId'],$messageBot,$objDBCD14);
							
							transferCreditsEmail($_SESSION['EUserName'], $_SESSION['EUserName'], $convertedCredits, $creditsNow, $currDtTm, 'deducted', $objDBCD14,$percentageSender,$_SESSION['EUserName'],$row->UserName);
						}	
						
						$registerCustomerPhNo = $rowLoggedInUser->Phone;
						$mobTest = 'Hi '.$_SESSION['EUserName'].', Credits $'.$credits.' has been transferred to '.$row->UserName.' from your account.';
						if($registerCustomerPhNo){
							
							if($rowSettings->WaTransferFunds == 1){
								sendTwilioWhatsAppMessage($registerCustomerPhNo,$mobTest);
							}
							if($rowSettings->MobTransferFunds == 1){
								sendTwilioMobileMessage($registerCustomerPhNo,$mobTest);
							}
						}
						//================================== Deducting Sender ====================================//
						
						
						$desc = 'Money In From ' . $_SESSION['EUserName'];
						$newBalance = $decUserCredits + ($credits-$percentageReciever);
		
						//================================== Transferring Receiever ====================================//
						$encCredits = encryptFormData($newBalance, $ARR_KEYS[0], $ARR_KEYS[1]);
						
						$objDBCD14->execute("UPDATE tbl_gf_customers SET Balance = '$encCredits' WHERE CustomerId = '".$row->CustomerId."'");
						$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET ByAdmin = 0, CustomerId = '".$row->CustomerId."', Credits = '$amountToBeDedReciever', Fee = '$percentageReciever', 
						Description = '$desc',  HistoryDtTm = '$currDtTm', CreditsLeft = '$newBalance', Comments = '$comments', IsSender = 0, IsTransfer = 1, UniqueCode = '$uniqueCode'");
						
						$msg = convertNextLineToBRTag($desc);
						$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
							 VALUES ('$tcktNo', '".$row->CustomerId."', '', '', '', 'Money In', '$msg', '$dtTm', '$ip', 1, 0,'','',1,1)");	
							 
							 
						if($row->UserName != '')
						{
							$messageBot = '$'.$credits . ' In From ' . $_SESSION['EUserName'];
							sendBotMessage($row->CustomerId,$messageBot,$objDBCD14);
							
							transferCreditsEmail($row->UserName, $row->UserName, $convertedCredits, $newBalance, $currDtTm, 'added', $objDBCD14,$percentageReciever,$_SESSION['EUserName'],$row->UserName);
						}
						
						$registerCustomerPhNo = $row->Phone;
						$tName = $row->FirstName . ' ' . $row->LastName;
						$mobTest = 'Hi '.$tName.', Credits $'.$credits.' has been received from '.$_SESSION['EUserName'].' to your account.';
						
						if($registerCustomerPhNo){
							if($rowSettings->WaTransferFunds == 1){
								sendTwilioWhatsAppMessage($registerCustomerPhNo,$mobTest);
							}
							if($rowSettings->MobTransferFunds == 1){
								sendTwilioMobileMessage($registerCustomerPhNo,$mobTest);
							}
						}
						
						
						
						// check to whom fee is offered
						if($percentageSender > 0){
							$feePerson = $_SESSION['EUserName'];
							$feeAmount = $percentageSender;
						}
						else{
							$feePerson = $row->UserName;
							$feeAmount = $percentageReciever;
						}
						transferCreditsEmailToAdmin('Admin', 'Admin', $convertedCredits, $newBalance, $currDtTm, 'admin', $objDBCD14,$feeAmount,$_SESSION['EUserName'],$row->UserName,$feePerson);
						//================================== Transferring Receiever ====================================//
						
						$class="alert-success";
						$message = 'Money Transfer Successfully';
					}
				}
				else
				{
					$message = '<font style="color:red;text-transform:uppercase">You can not transfer the amount to your account!</font>';
				}
/*				else
				{
					$convertedCredits = convertCredits($credits, $row->CurrencyId, $objDBCD14); 
				}
*/
				
			}
			else
				$message = 'There is no customer with username or email like ' . $uName;
		}
	}
}
$CPANELTHEME = 0;
if($CPANELTHEME == '0')
	include "template$THEME/transfercr_gf.php";
else if($CPANELTHEME == '1')
	include 'transfercr_other.php';
include 'clientfooter.php';
?>