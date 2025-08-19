<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];
include("../../php/crypt.php");
$crypt = new crypt;

if($purpose == 'save')
{
	$qry = '';
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$transactionId = check_input($_POST['transactionId'], $objDBCD14->dbh);
	$pMethodId = check_input($_POST['pMethodId'], $objDBCD14->dbh);
	$pStatusId = check_input($_POST['pStatusId'], $objDBCD14->dbh);
	$comments = check_input($_POST['comments'], $objDBCD14->dbh);
	$transferCredits = check_input($_POST['transferCredits'], $objDBCD14->dbh);
	$pEmail = isset($_POST['pEmail']) ? check_input($_POST['pEmail'], $objDBCD14->dbh) : '';
	$notify = $_POST['notify'];
	$msg = '';

	if($transferCredits == '1')
	{
		$rwPm = $objDBCD14->queryUniqueObject("SELECT UserId, CreditsTransferred, Credits FROM tbl_gf_payments WHERE PaymentId = '$id'");
		if (isset($rwPm->CreditsTransferred) && $rwPm->CreditsTransferred != '1')
		{
			if (isset($rwPm->UserId) && $rwPm->UserId != '')
			{
				$userId = $rwPm->UserId;
				$crypt->crypt_key($userId);
				$myCredits = $crypt->decrypt($rwPm->Credits);
				if($myCredits == '')
					$myCredits = '0';
	
				$credits = 0;
				$rw = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_users WHERE UserId = '$userId'");
				if (isset($rw->Credits) && $rw->Credits != '')
					$credits = $rw->Credits;
				$decCredits = $crypt->decrypt($credits);
				$decCredits += $myCredits;
				$encCredits = $crypt->encrypt($decCredits);
	
				$objDBCD14->execute("UPDATE tbl_gf_users SET Credits = '$encCredits' WHERE UserId = '$userId'");
				$currDtTm = setDtTmWRTYourCountry($objDBCD14);
	
				$hstDesc = "+ Add Funds (Invoice #$id)";
				$objDBCD14->execute("INSERT INTO tbl_gf_credit_history SET ByAdmin = 1, UserId = '$userId', Credits = '$myCredits', Description = '$hstDesc',
				IMEINo = '', HistoryDtTm = '$currDtTm', CreditsLeft = '$encCredits', PaymentId = '$id'");
				$qry = ", CreditsTransferred = 1";
				send_push_notification($myCredits.' Credits have been added in your account!', $userId, $objDBCD14);
			}
		}
	}
	
	$rwPm = $objDBCD14->queryUniqueObject("SELECT A.UserId, A.Credits, CodeId, B.UserName, UserEmail, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, C.PaymentMethod 
				FROM tbl_gf_payments A, tbl_gf_users B, tbl_gf_payment_methods C WHERE A.UserId = B.UserId AND A.PaymentMethod = C.PaymentMethodId AND PaymentId = '$id'");
	if($notify == '1')
	{
		$notificationType = $_POST['notificationType'];
		if($notificationType == '0')
		{
			$invType = 3;
		}
		else if($notificationType == '1')
		{
			$invType = 4;
		}
		$userId = $rwPm->UserId;
		$crypt->crypt_key($userId);
		$myCredits = $crypt->decrypt($rwPm->Credits);
		if($myCredits == '')
			$myCredits = '0';
		$INV_AMOUNT = $crypt->decrypt($rwPm->Amount);
		$INV_CURRENCY = stripslashes($rwPm->Currency);
		$PAYMENT_METHOD = stripslashes($rwPm->PaymentMethod);
		$INV_DT = $rwPm->PaymentDtTm;
		invoiceEmail($rwPm->UserEmail, $rwPm->UserName, $id, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, $invType);
		//sendGeneralEmail($rwPm->UserEmail, $arr[0], $arr[1], 'Customer', $subject, $msg, '', $objDBCD14);
	}

	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	$strCol = '';
	if($pStatusId == '2')
	{
		$strCol = ", PaidDtTm = '$dtTm'";
	}
	else if($pStatusId == '3')
	{
		rebateUserCredits($id, $crypt, $objDBCD14);
	}
	$objDBCD14->execute("UPDATE tbl_gf_payments SET PaymentMethod = '$pMethodId', PaymentStatus = '$pStatusId', TransactionId = '$transactionId' $qry, 
				UpdatedAt = '$dtTm', PayerEmail = '$pEmail', Comments = '$comments' $strCol WHERE PaymentId = '$id'");
	$msg =  $BE_GNRL_11;
}	
else if ($purpose == 'syncProds')
{
	$url = check_input($_POST['url'], $objDBCD14->dbh);	
	require('../../../../apis/gsmfusionapi/api/api.php');
	$objAPI = new API();
	$objAPI->doAction($url);
	if($objAPI->apiError() != '')
	{
		$msg = $objAPI->apiError();
	}
	else
	{
		$objAPI->XmlToArray($objAPI->getResult());
		$arrayData = $objAPI->createArray();
		if(isset($arrayData['error']) && sizeof($arrayData['error']) > 0)
		{
			$msg = '<b>'.$arrayData['error'][0].'</b>';
		}
		else
		{
			$RESPONSE_ARR = array();
			if(isset($arrayData['Products']['Product']) && sizeof($arrayData['Products']['Product']) > 0)
				$RESPONSE_ARR = $arrayData['Products']['Product'];
			$total = count($RESPONSE_ARR);
			$msg = "<option value='' selected>Please select</option>";
			for($count = 0; $count < $total; $count++)
			{
				$productName = check_input($RESPONSE_ARR[$count]['ProductName'], $objDBCD14->dbh);
				$productId = check_input($RESPONSE_ARR[$count]['ProductId'], $objDBCD14->dbh).'|'.$productName;
				$msg .= "<option value='$productId'>$productName</option>";
			}
		}
	}
}
else if ($purpose == 'emailinvoice')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$email = check_input($_POST['email'], $objDBCD14->dbh);
	$arr = getEmailDetails($objDBCD14);
	$emailMsg = "Please find attached your invoice.<br /><br />";
	sendGeneralEmail($email, $arr[0], $arr[1], 'Customer', "Invoice # $id", '', $emailMsg, $objDBCD14, '', '', "../../../invoices/invoice-$id.pdf");
	$msg = "Invoice has been emailed successfully!";
}
$objDBCD14->close();
echo $msg;
?>